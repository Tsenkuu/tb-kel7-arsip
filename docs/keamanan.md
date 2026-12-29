# Evaluasi keamanan · Kelompok 7 · 29 Desember 2026 (P12)

Arsip Digital Dinas Pemda • Informatika 5A • Draf audit awal main  
Versi lab yang ditetapkan: Trivy 0.76.0, Composer 2.10.3, PHPStan 2.3.1, Semgrep 1.182.1.

## 1. Ringkasan
Dockerfile produksi hanya menyalin index.php ke direktori web. Perubahan isi konteks build tidak otomatis membuat berkas lain tersedia melalui HTTP. Compose tidak memublikasikan port basis data ke host. Pemeriksaan kode menunjukkan tiga prioritas yang perlu diuji kembali setelah perubahan.

## 2. Temuan (Tabel 7)
|ID|Gejala dan bukti|Penyebab dan dampak|Penilaian awal|
|---|---|---|---|
|K7-01|Dockerfile L1 memakai tag PHP tanpa digest|Isi tag dapat bergeser sehingga build sulit direproduksi|K2 × D2 = 4, sedang, A03|
|K7-02|Compose L8,15 dan k8s/app.yaml L16,41 memuat kredensial lab|Konfigurasi statis dapat digunakan ulang secara keliru di luar lab|K3 × D1 = 3, sedang, A02|
|K7-03|Dua Deployment k8s/app.yaml tanpa securityContext|Manifest tidak mewajibkan proses non-root sehingga hak proses bergantung pada image|K1 × D2 = 2, rendah, A02|
|K7-04|Header lokal memuat versi Apache dan PHP|Konfigurasi bawaan membuka detail teknologi|K3 × D1 = 3, sedang, A02|
|K7-05|Trivy mendeteksi paket tanpa perbaikan|Base image membawa paket terdampak, keterjangkauan belum diuji|K2 × D3 = 6, sedang, A03|
|K7-06|Semgrep menemukan tag checkout pada uji.yml|Rujukan dapat berubah sehingga hasil CI dapat bergeser|K2 × D2 = 4, sedang, A03|
|K7-07|Trivy config pada bucket-p4 menemukan AWS-0089, AWS-0090 dan AWS-0132|Log akses, versioning dan kunci kelolaan pelanggan belum disetel. Dampak terbatas pada simulasi lokal.|K1 × D2 = 2, rendah, A09/A08/A04|

## 3. Rekap (Tabel 8)
Yoga, 29 Desember 2026. Trivy 0.76.0 mencatat 4 CRITICAL dan 204 HIGH. Filter perbaikan menghasilkan 0. Sebanyak 117 HIGH terkait linux-libc-dev. SBOM berisi 188 library. Audit lock dan PHPStan level 5 bersih. Semgrep menemukan 4 kontrol Kubernetes yang hilang dan 1 tag action yang bisa berubah. D.2 bersih, D.3 memunculkan 5 HIGH termasuk contoh URL dalam komentar index.php L7. Empat lokasi literal dikelompokkan menjadi K7-02. IaC: db-dev 51 pemeriksaan lulus, bucket-p4 1 HIGH, 1 MEDIUM dan 1 LOW. Rekap tujuh kelompok temuan: 5 sedang dan 2 rendah.

## 4. Kepatuhan
Butir 4, 5, 8 (seluruh workflow) dan 9 gagal pada baseline. Butir 3 dan 11 lulus lokal. PR #14 mengunci digest PHP. Target 18 dari 20. Nilai final = 5 × jumlah butir lulus. Butir tanpa bukti tetap terbuka.

## 5. Target dan hasil (Tabel 9)
CRITICAL 0 dan HIGH memiliki rencana penanganan. Batas perbaikan 3 dan 14 hari sejak temuan. Target lain: kepatuhan 90%, port DB publik 0, MFA 100%, secret dan dependensi rentan 0. Compose tidak mendeklarasikan publikasi port DB. Port DB tidak dipublikasikan menurut docker compose ps. Audit lock 0. CRITICAL melampaui target sebanyak 4. Pantau advisori setiap hari dan pindai ulang ketika digest berubah. MFA Yoga aktif, cakupan tim belum diketahui.

## 6. Keputusan risiko
K7-02 diterima sementara hanya untuk lab lokal yang terisolasi setelah pemilik memastikan tidak ada penggunaan ulang. Migrasi langsung ke pengelola secret ditunda karena lab bersifat sementara. Konsekuensinya setiap pembaca konfigurasi mengetahui kredensial lab. Tinjau sebelum P13 atau saat jangkauan jaringan berubah. Jika dipakai di luar lab, keputusan batal dan pemilik perlu merotasi kredensial terkait.

AWS-0089: terima sementara di LocalStack tanpa data pribadi. Penampungan log terpisah ditunda sehingga akses lama tidak dapat ditelusuri. Tinjau sebelum P14.

AWS-0090: rencanakan versioning di P14 untuk memulihkan objek yang tertimpa.

AWS-0132: terima hanya di simulasi lokal. KMS pelanggan ditunda karena biaya dan pengelolaan izin. Kontrol kunci per pengguna terbatas. Tinjau sebelum memakai data nyata atau P14, mana yang lebih dahulu.

## 7. Prioritas P13 (Tabel 11)
|PIC|ID dan kuadran|Jenis dan tindakan|Baseline → target|
|---|---|---|---|
|Yoga|K7-01, kerjakan dulu|Hardening, pin digest PHP|1 FROM tanpa digest → 0|
|Ismoyo|K7-02, kerjakan dulu|Hardening, pisahkan konfigurasi Compose|2 lokasi literal → 0|
|Dafan|K7-03, rencanakan|Hardening, uji konteks keamanan kedua Deployment|0 → 2 Deployment dengan kontrol eksplisit dan readiness lulus|
|Bagus|K7-02, rencanakan|Hardening, gunakan secretKeyRef pada manifest lab|2 lokasi literal → 0|
