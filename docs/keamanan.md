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

## 3. Rekap (Tabel 8)
Tinjauan manual: 2 sedang, 1 rendah. Empat lokasi konfigurasi lab dihitung sebagai satu akar masalah. Angka CVE, IaC, secret dan analisis kode menunggu keluaran alat per NIM.

## 4. Kepatuhan
Butir 9 gagal pada baseline. Butir 11 sesuai secara konfigurasi, perlu konfirmasi saat berjalan. Target 18 dari 20. Nilai final = 5 × jumlah butir lulus. Butir tanpa bukti tetap terbuka.

## 5. Target dan hasil (Tabel 9)
CRITICAL 0 dan HIGH memiliki rencana penanganan. Batas perbaikan 3 dan 14 hari sejak temuan. Target lain: kepatuhan 90%, port DB publik 0, MFA 100%, secret dan dependensi rentan 0. Compose tidak mendeklarasikan publikasi port DB. Pengukuran runtime dan bukti akun masih diperlukan.

## 6. Keputusan risiko
K7-02 diterima sementara hanya untuk lab lokal yang terisolasi setelah pemilik memastikan tidak ada penggunaan ulang. Migrasi langsung ke pengelola secret ditunda karena lab bersifat sementara. Konsekuensinya setiap pembaca konfigurasi mengetahui kredensial lab. Tinjau sebelum P13 atau saat jangkauan jaringan berubah. Jika dipakai di luar lab, keputusan batal dan pemilik perlu merotasi kredensial terkait.

## 7. Prioritas P13 (Tabel 11)
|PIC|ID dan kuadran|Jenis dan tindakan|Baseline → target|
|---|---|---|---|
|Yoga|K7-01, kerjakan dulu|Hardening, pin digest PHP|1 FROM tanpa digest → 0|
|Ismoyo|K7-02, kerjakan dulu|Hardening, pisahkan konfigurasi Compose|2 lokasi literal → 0|
|Dafan|K7-03, rencanakan|Hardening, uji konteks keamanan kedua Deployment|0 → 2 Deployment dengan kontrol eksplisit dan readiness lulus|
|Bagus|K7-02, rencanakan|Hardening, gunakan secretKeyRef pada manifest lab|2 lokasi literal → 0|
