#!/bin/sh
set -eu
url=http://127.0.0.1:8080
jar=$(mktemp)
trap 'rm -f "$jar"' EXIT
curl -fsS --retry 12 --retry-connrefused --retry-delay 3 "$url/health" | grep '"db":"ok"'
token=$(curl -fsS -c "$jar" "$url/" | sed -n 's/.*name="token" value="\([^"]*\)".*/\1/p')
test -n "$token"
nomor="UJI-$(date +%s)"
simpan() {
  curl -sS -o /dev/null -w "%{http_code}" -b "$jar" -d "token=$token&nomor=$nomor&jenis=Peta&tanggal=2026-01-05&judul=Desa+Contoh" "$url/"
}
test "$(simpan)" = 303
test "$(simpan)" = 409
curl -fsS "$url/?q=$nomor" | grep -q 'Desa Contoh'
echo "Uji katalog lulus"
