#!/usr/bin/env bash
set -eu
url=${URL:-http://localhost:8080}
url=${url%/}
tmp=$(mktemp -d)
trap 'rm -rf "$tmp"' EXIT
fail=0
testcase(){
  id=$1; want=$2; shift 2
  got=$(curl --max-time 95 -sS -o "$tmp/body" -w '%{http_code}' "$@")
  state=Lulus
  if [[ "$got" != "$want" ]]; then state=Gagal; fail=1; fi
  echo "$id | target $want | aktual $got | $state"
}
testcase F-06 200 "$url/health"
cat "$tmp/body"; echo
grep -q '"db":"ok"' "$tmp/body" || fail=1
testcase F-01 200 -c "$tmp/c" "$url/"
token=$(sed -n 's/.*name="token" value="\([^"]*\)".*/\1/p' "$tmp/body")
test -n "$token" || { echo 'Token formulir tidak ditemukan'; exit 2; }
n="P10-$(date +%s)-$RANDOM"
post(){ testcase "$1" "$2" -b "$tmp/c" -d "token=$token&nomor=$3&jenis=Peta&tanggal=2026-01-05&$4" "$url/"; }
post F-02 303 "$n" 'judul=Peta+Uji'
post F-03 422 "$n-K" 'judul='
post F-04 400 "$n-A" 'judul[]=x'

# Pastikan nomor dari POST yang ditolak tidak tersimpan.
testcase F-04b 200 -b "$tmp/c" "$url/?q=$n-A"
if grep -Fq "<article>Peta · $n-A" "$tmp/body"; then
  echo "F-04 Gagal: nomor ditemukan dalam katalog"
  fail=1
else
  echo "F-04 | nomor tidak ditemukan dalam katalog | Lulus"
fi
testcase F-05 404 "$url/tidak-ada"
post F-07 409 "$n" 'judul=Peta+Uji'
testcase F-08 200 "$url/?q=$n"
grep -q 'Peta Uji' "$tmp/body" && echo 'Judul ditemukan' || { echo 'F-08 Gagal: judul tidak ditemukan'; fail=1; }
exit "$fail"
