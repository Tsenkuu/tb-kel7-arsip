#!/usr/bin/env bash
# Jalankan dari repo di Codespace atau laptop sendiri, tanpa menyentuh Compose lain.
set -euo pipefail
cd "$(dirname "$0")/../.."
export COMPOSE_PROJECT_NAME="p10k6$$"
export IMAGE="$COMPOSE_PROJECT_NAME:dev"
file=$(mktemp)
trap 'docker compose -f "$file" --project-directory "$PWD" down -v >/dev/null 2>&1 || true; rm -f "$file"' EXIT
# Tidak memublikasikan port 8080 ke host. k6 masuk melalui jaringan internal.
sed '/^    ports:/d' docker-compose.yml > "$file"
dc=(docker compose -f "$file" --project-directory "$PWD")
"${dc[@]}" up -d --build --wait
net="${COMPOSE_PROJECT_NAME}_default"
"${dc[@]}" exec -T db psql -U app -d app -v ON_ERROR_STOP=1 <<'SQL'
CREATE TABLE IF NOT EXISTS arsip (nomor varchar(60) PRIMARY KEY, judul varchar(180) NOT NULL, jenis varchar(12) NOT NULL, tanggal date NOT NULL);
INSERT INTO arsip SELECT 'LAT-'||i, 'Peta contoh '||i, 'Peta', DATE '2026-01-01' FROM generate_series(1,50) AS i;
SQL
image=grafana/k6:1.8.2
docker pull "$image"
out=$(mktemp -d)
echo "Log: $out"
for v in 1 25 50 100; do
  if [ "$v" = 1 ]; then d=30s; else sleep 60; d=1m; fi
  date -u
  echo "Mulai $v VU selama $d"
  rc=0
  docker run --rm -i --network "$net" -e TINGKAT="$v" "$image" run --quiet --vus "$v" --duration "$d" - < tests/k6/uji.js | tee "$out/$v.txt" || rc=$?
  if [ "$rc" != 0 ] && [ "$rc" != 99 ]; then exit "$rc"; fi
  if [ "$v" = 1 ] && [ "$rc" != 0 ]; then exit "$rc"; fi
done
cat "$out"/{1,25,50,100}.txt
python3 tests/k6/laporan.py "$out"
