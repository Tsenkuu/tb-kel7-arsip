#!/usr/bin/env bash
set -eu
docker compose up -d --build --wait
net=$(docker inspect -f '{{range $k,$v := .NetworkSettings.Networks}}{{$k}}{{end}}' "$(docker compose ps -q app)")
test -n "$net"
for v in 1 25 50 100; do
  d=1m
  if [ "$v" = 1 ]; then d=30s; else sleep 60; fi
  echo "VU=$v durasi=$d"
  docker run --rm -i --network "$net" grafana/k6:1.8.2 run --summary-trend-stats='avg,p(95)' --vus "$v" --duration "$d" - < tests/k6/uji.js || { rc=$?; [ "$rc" = 99 ] || exit "$rc"; echo 'Ambang belum tercapai'; }
done
