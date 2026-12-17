# P10 · Arsip Digital Dinas Pemda
Kelompok 7 · Informatika 5A. Catat URL publik, SHA, waktu WIB dan pelaksana. Gunakan data fiktif. Tanda — berarti belum diukur.

## Tabel 1 · Kriteria sebelum uji
|Kebutuhan P9|Skenario|Lulus|
|---|---|---|
|Katalog dan validasi|F-01 sampai F-08, sesi valid|8 dari 8 sesuai|
|Pencarian|GET /?q=Peta pada Compose, 1, 25, 50, 100 VU|p95 < 1500 ms dan galat < 1% pada tiap tingkat|
|Ketersediaan|/health tiap 5 menit selama 24–48 jam|Target P9 99,9% per bulan. Sampel singkat hanya indikasi|
|Pemulihan|3 gangguan DB lokal|Usulan MTTR < 5 menit untuk simulasi. RTO katalog P9 4 jam untuk bencana|

## Tabel 2 · Hasil fungsi
|ID|Uji|Target|Awal|Ulang|Status|
|---|---|---|---|---|---|
|F-01|Buka /|200 dan formulir|—|—|—|
|F-02|Simpan data valid|303|—|—|—|
|F-03|Judul kosong|422|—|—|—|
|F-04|judul[]=x dengan token sah|400 tanpa menyimpan|—|—|—|
|F-05|Rute tidak ada|404|—|—|—|
|F-06|/health|200 dan db ok|—|—|—|
|F-07|Nomor duplikat|409|—|—|—|
|F-08|Cari nomor|200 dan judul cocok|—|—|—|

## Tabel 3 · k6 lokal
|VU|Durasi|Rata-rata ms|p95 ms|req/s|Galat %|Status|
|---|---|---|---|---|---|---|
|1|30s|—|—|—|—|—|
|25|1m|—|—|—|—|—|
|50|1m|—|—|—|—|—|
|100|1m|—|—|—|—|—|

## Tabel 4 · Uptime dan pemulihan
|Ukuran|Hasil|Bukti|
|---|---|---|
|Awal, akhir, lama, jumlah cek|—|F.1|
|Sukses / total × 100%|—|F.2|
|Jam gangguan → 200 pertama, tiga kali|—|F.3 lokal|
|MTTR = (t1 + t2 + t3) / 3|—|F.3 lokal|
|Kode selain 200 dan jam saat deploy|—|F.3 Render|

## Tabel 5 · Evaluasi
|Kriteria|Target|Hasil|Status dan catatan|
|---|---|---|---|
|Fungsi|8/8|—|Belum diverifikasi|
|p95|<1500 ms|—|Belum diverifikasi|
|Galat|<1%|—|Belum diverifikasi|
|Uptime|99,9% bulanan|—|Jendela pengamatan belum cukup|
|MTTR lokal|<300 s|—|Belum diverifikasi|

## Tabel 6 · Usulan P11
|SLI|P10|Usulan SLO awal dari P9|
|---|---|---|
|Ketersediaan /health|—|≥99,9% per bulan|
|p95 pencarian 100 VU|—|<1500 ms|
|Galat pencarian|—|<1%|
