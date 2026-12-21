# Runbook gangguan basis data katalog arsip

Kelompok 7, Informatika 5A. Disusun pada 21 Desember 2026 untuk lab lokal. Usulan peran latihan mencakup Yoga sebagai komandan insiden (IC), Ismoyo sebagai Operasi, Dafan sebagai Komunikasi dan Bagus sebagai notulis sekaligus fasilitator.

## 1. Gejala dan dasbor

Buka Grafana > Alerting > Alert rules > tb-kel7-arsip > error rate 5xx > 5%. Periksa label layanan dan rentang waktu. Rasio galat server satu menit dievaluasi setiap 10 detik dan harus melebihi 5% selama 30 detik. Lihat History untuk urutan Pending, Alerting dan Normal. Kontak empty tidak mengirim pesan.

Pengujian teknis D.2 pada 21 Desember 2026 (WIB) mencatat stop db pukul 12.44.27, Pending pukul 12.44.50 (+23 detik), Firing pukul 12.45.20 (+53 detik), start db pukul 12.45.53 dan respons sehat pukul 12.45.56. History kembali Normal pukul 12.47.00, yakni 67 detik setelah start db.

## 2. Cek cepat dalam lima menit

Pastikan terminal mengarah ke folder salinan lab milik sendiri. Gunakan terminal yang sama dengan saat menyalakan lab agar NIM dan nama proyek Compose sesuai. Aktifkan konfigurasi worker bawaan. Pastikan port Grafana tetap privat dan gunakan data fiktif.

```bash
export TZ=Asia/Jakarta
if [ -z "$NIM" ]; then read -rp "NIM pemilik lab: " NIM; fi
export NIM
: "${NIM:?Isi NIM pemilik lab}"
export COMPOSE_FILE=docker-compose.yml:docker-compose.otel.yml
export URL=http://127.0.0.1:8080
date +%T
docker compose ps -a
for path in /healthz /health /; do
  curl -sS --max-time 5 -o /dev/null -w "$path %{http_code}\n" "$URL$path"
done
docker compose logs --tail 20 app
docker compose logs --tail 20 db
```

Jika /healthz merespons 200 sedangkan /health dan katalog merespons 503, periksa PostgreSQL terlebih dahulu. Jika semua rute gagal, periksa status app dan port. Hindari menyebarkan isi log mentah. Jika db masih berjalan, periksa kesehatan PostgreSQL dan koneksi app sebelum memilih mitigasi. Untuk produksi, periksa tab Logs di layanan Render dan riwayat deploy satu jam terakhir di GitHub Actions.

## 3. Mitigasi

Jika status db adalah Exited di lab, Operasi menyalakannya kembali dan mencatat waktu. Jalankan blok ini setelah cek cepat. Jangan hapus volume.

```bash
date +%T
docker compose start db
for i in $(seq 1 30); do
  health=$(curl -sS --max-time 4 -o /dev/null -w '%{http_code}' "$URL/health")
  katalog=$(curl -sS --max-time 6 -o /dev/null -w '%{http_code}' "$URL/")
  printf '%s health=%s katalog=%s\n' "$(date +%T)" "$health" "$katalog"
  if [ "$health" = 200 ] && [ "$katalog" = 200 ]; then break; fi
  sleep 2
done
```

Jika db aktif tetapi aplikasi gagal, periksa log koneksi, status layanan dan perubahan terakhir. Jika kegagalan mengikuti deploy dan bukti menunjukkan regresi, minta keputusan IC untuk langkah 5. Jangan menguji beban atau menghentikan database produksi.

## 4. Eskalasi dan komunikasi

IC menetapkan SEV berdasarkan cakupan dan kriteria slide 31. Komunikasi menyampaikan fungsi terdampak, waktu mulai, langkah mitigasi dan jadwal pembaruan di grup kelompok. Jika 15 menit belum pulih, hubungi Yoga melalui grup kelompok. Untuk dampak data pribadi, eskalasikan segera kepada IC dan pihak pengendali. Dafan menyiapkan informasi tertulis dan Bagus mencatat waktu, dampak, keputusan serta pelaksana. Batasi informasi pada fakta yang telah diverifikasi.

## 5. Rollback dan validasi

Untuk regresi produksi yang dikonfirmasi dan disetujui, periksa kompatibilitas skema, pilih deploy sehat sebelumnya pada halaman layanan Render, lakukan rollback dan catat SHA. Jangan melakukan rollback selama latihan DB lokal. Verifikasi /health dan katalog kembali 200, trafik teramati dan status alert kembali Normal. Catat waktu pemulihan layanan terpisah dari pemulihan alert.


## 6. Bukti penutupan

Notulis menyimpan waktu penghentian db secara terpisah sampai latihan berakhir. Catat kapan tim pertama kali melihat alert, waktu dan alasan SEV, aksi Operasi, pembaruan Komunikasi, respons 200 pertama pada kedua rute dan waktu Normal di History. Cocokkan semua jam dalam WIB. Simpan ringkasan k6 beserta tangkapan layar tanpa kredensial. Jika aturan kembali Normal karena tidak ada trafik, pastikan trafik sudah kembali dan kueri menunjukkan layanan sehat sebelum menutup insiden.
