#!/usr/bin/env bash
export TZ=Asia/Jakarta
URL=${URL:-http://localhost:8080}
while true; do
 printf '%s ' "$(date '+%F %T WIB')"
 curl -s -o /dev/null -m 5 -w '%{http_code}\n' "${URL%/}/health"
 sleep 2
done
