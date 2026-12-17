# Keputusan solusi cloud

## Syarat wajib

Dinas kabupaten adalah PSE lingkup publik. Berdasarkan [PP 71/2019 Pasal 20](https://www.kemhan.go.id/itjen/wp-content/uploads/2025/06/PP-Nomor-71-Tahun-2019.pdf), pengelolaan, pemrosesan dan penyimpanan harus di Indonesia untuk skenario ini. Teknologi tersedia di dalam negeri. Region Singapura GUGUR sebelum pembobotan. Verifikasi lokasi pemulihan, log, kunci, salinan dan akses dukungan sebelum kontrak. Penuhi pendaftaran menurut [Permenkomdigi 5/2025](https://jdih.komdigi.go.id/produk_hukum/view/id/962/t/peraturan%2Bmenteri%2Bkomunikasi%2Bdan%2Bdigital%2Bnomor%2B5%2Btahun%2B2025).

SK dan surat dapat memuat identitas pribadi. Sesuai UU 27/2022 dan Tabel R modul, dokumentasikan dasar tugas pelayanan publik per seri, minimalkan metadata, tunjuk petugas PDP, batasi akses per unit, enkripsi dan siapkan notifikasi tertulis insiden maksimal 3 × 24 jam sesuai ketentuan. Siapkan penerapan PP 33/2026 per 16 Januari 2027. Tinjau jadwal retensi bersama arsiparis sebelum mengunci data. Jangan hapus otomatis saat tahun kesepuluh.

## Alternatif di Jakarta

|Pola|Google Cloud|AWS|
|---|---|---|
|A · IaaS|Compute Engine + PostgreSQL mandiri|EC2 + PostgreSQL mandiri|
|B · PaaS|Cloud Run + Cloud SQL|Fargate di ECS + RDS|
|C · Kubernetes|GKE + Cloud SQL|EKS + RDS|

Semua menyimpan PDF di Cloud Storage atau S3. Pembanding AWS memakai ap-southeast-3. Estimasi di bawah memakai Google Cloud asia-southeast2 untuk semua pola agar perbandingan konsisten.

## Estimasi TCO bulanan

Simulasi USD pada akhir tahun pertama untuk 100 pegawai, web 1 vCPU dan 2 GB, DB kecil terpisah, 730 jam per bulan. Nilai masukan adalah asumsi anggaran kelas, belum penawaran resmi. Validasi SKU dan biaya HA dengan [kalkulator Google Cloud](https://cloud.google.com/products/calculator) sebelum pengadaan.

|Komponen dalam USD per bulan|A|B|C|
|---|---|---|---|
|Web atau node dan kontrol klaster|32|18|115|
|DB dan cadangan metadata|28|65|65|
|PDF 1.280 GB × 0,025|32|32|32|
|Trafik 50 GB × 0,12|6|6|6|
|Operasi objek, audit dan kunci|10|10|10|
|Tenaga 5 USD/jam × 6, 3, 9 jam|30|15|45|
|Total|138|146|273|

Dibandingkan alternatif A (VM), alternatif B (PaaS) memiliki kenaikan biaya basis data dan backup sebesar 37 USD per bulan. Namun, penghematan biaya web dan klaster sebesar 14 USD serta penghematan biaya tenaga sebesar 15 USD dapat menutupi sebagian kenaikan tersebut. Dengan demikian, total biaya PaaS menjadi 146 USD per bulan, sedangkan VM sebesar 138 USD per bulan. Selisih biaya akhir adalah 8 USD per bulan berdasarkan asumsi tahun pertama.
Trafik setara 25.000 unduhan per bulan. B mengasumsikan permintaan interaktif pada jam kerja. C memasukkan biaya node minimum. Belum termasuk pajak, pemindaian fisik, lokasi pemulihan kedua atau migrasi awal. Harga penyimpanan pada 5.600 dan 48.800 GB menjadi 140 dan 1.220 USD per bulan sebelum menghitung ulang komputasi.

## Matriks keputusan

Skor 1 berarti sangat lemah dan 5 sangat baik. Integritas paling penting karena satu SK hilang bisa merusak bukti selama sepuluh tahun. Residensi sudah menjadi syarat mutlak. Audit menilai kemudahan pembuktian setelah syarat itu lolos.

|Kriteria|Bobot|A|B|C|
|---|---|---|---|---|
|Integritas dan pemulihan|35|3|5|5|
|Kepatuhan dan audit|20|3|5|4|
|Biaya bulanan|15|5|4|2|
|Kemudahan operasi|15|2|5|2|
|Skala puncak|10|3|5|5|
|Portabilitas|5|5|3|4|
|Total|100|3,25|4,75|3,85|

## Alasan tiap skor

- Integritas. A (3) memerlukan skrip pemulihan DB sendiri. B (5) dan C (5) menggunakan pemulihan titik waktu terkelola serta objek terkunci.
- Audit. A (3) memerlukan pengumpulan log OS dan DB. B (5) memusatkan identitas layanan dan log. C (4) menambah kebijakan akses klaster yang harus diperiksa.
- Biaya. A (5) termurah pada 138 USD. B (4) lebih mahal 8 USD. C (2) mencapai 273 USD, hampir dua kali A.
- Operasi. A (2) memerlukan patch OS dan DB. B (5) cukup merilis image dan migrasi. C (2) menambah pengelolaan versi, node dan jaringan.
- Skala. A (3) perlu konfigurasi grup VM. B (5) menambah instans berdasar permintaan. C (5) memakai autoscaling pod dan node.
- Portabilitas. A (5) memakai Linux dan PostgreSQL standar. B (3) bergantung pada IAM dan pemicu layanan. C (4) membawa manifest lintas klaster tetapi integrasi storage perlu diganti.

## Uji kepekaan dan pilihan

Jumlah bobot × skor dibagi 100. Tukar 10 poin antara integritas dan biaya.

|Integritas / biaya|A|B|C|
|---|---|---|---|
|25 / 25|3,45|4,65|3,55|
|35 / 15|3,25|4,75|3,85|
|45 / 5|3,05|4,85|4,15|

Pilih B di public cloud Google Cloud Jakarta (asia-southeast2). Akses tetap internal. Pemulihan DB terkelola, jejak audit terpusat dan operasi ringan sepadan dengan kenaikan 8 USD. Selisih terkecil dengan C masih 0,70 poin.

Kurangi ketergantungan IAM dan API objek melalui adaptor, ekspor pg_dump dan inventaris objek berisi versi serta hash. Uji impor ke penyedia Indonesia sebelum memutus layanan lama. Tinjau ulang saat jumlah pegawai mencapai 1.000, biaya melampaui 180 USD selama dua bulan, uji pemulihan gagal atau kebijakan pemerintah berubah.
