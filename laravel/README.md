# Arsiva — Arsip Digital Dinas Pemda

Aplikasi Laravel 13 untuk Kelompok 7. Versi ini berdiri sendiri di direktori laravel. Data praktikum PHP, arsip metadata lama, dan pipeline deployment di root tidak diubah.

## Jalankan di laptop

Siapkan PHP 8.4.1 atau lebih baru dengan PDO SQLite, fileinfo, DOM, XML, tokenizer, dan mbstring. Gunakan Composer 2 jika mengunduh dari GitHub. ZIP siap coba menyertakan vendor.

1. Ekstrak ZIP. Buka terminal di folder yang memuat start.php. Dari checkout repo, masuk ke folder laravel dahulu.
2. Jalankan `php start.php`. Saat pertama kali, perintah ini membuat konfigurasi lokal, kunci acak, kode undangan dan tabel SQLite. Jangan bagikan .env.
3. Buka http://127.0.0.1:8000 lalu pilih **Daftar**. Pakai kode undangan dari terminal. Untuk menguji pengiriman, buat akun kedua lewat jendela privat menggunakan kode yang sama.
4. Tekan Ctrl+C untuk menghentikan server. Data lokal disimpan di database/database.sqlite dan tidak terhapus ketika server berhenti.

## Alur pengiriman

- Pilih **Unggah file** atau seret maksimal lima dokumen. Setiap file maksimal 10 MB, kuota logis per akun 500 MB termasuk sampah. Format PDF, Word, Excel, PowerPoint, JPG, PNG, TXT dan CSV.
- Klik ikon bagikan. Masukkan email akun tim yang sudah terdaftar. Di akun penerima, buka **Diterima**. Pengiriman terjadi di dalam aplikasi, tanpa email keluar.
- Pilih **Buat tautan** untuk akses unduh tanpa login selama 24 jam. Salin sebelum menutup dialog. Membuat tautan baru menggantikan yang lama. Siapa pun yang memegang tautan dapat mengunduh.
- **Dibagikan** menampilkan file dengan akses aktif. Cabut penerima atau tautan secara terpisah. Memindahkan ke sampah mencabut keduanya. Memulihkan file tidak mengembalikan akses lama.
- Pada mode lokal, tautan hanya bisa digunakan di laptop yang menjalankan server. Agar bisa berbagi lintas perangkat gunakan satu server HTTPS bersama.

## Docker dan PostgreSQL

Gunakan direktori laravel sebagai build context dan root service baru. Dockerfile menjalankan migrasi pada startup. Siapkan database PostgreSQL khusus dan variabel lingkungan berikut lewat panel hosting.

| Variabel | Nilai |
| --- | --- |
| APP_KEY | Kunci unik dan tetap, hasil php artisan key:generate --show |
| APP_URL | URL HTTPS layanan |
| ARSIVA_INVITE | Kode acak panjang yang hanya dibagikan ke tim |
| DB_URL | URL PostgreSQL privat dari provider, termasuk pengaturan TLS |
| SESSION_SECURE_COOKIE | true |
| PORT | 8080 atau port dari provider |

Gunakan satu replika dengan sesi file. Periksa /health setelah startup. Gunakan HTTPS dan pastikan proxy mempertahankan host publik. Koneksi database harus mendukung ukuran unggahan. Konten disimpan sebagai base64 di tabel terpisah sehingga ruang aktual lebih besar dari ukuran file. Untuk skala besar gunakan object storage privat.

## Batas pemakaian

Gunakan berkas latihan. Registrasi menggunakan kode bersama dan belum memverifikasi kepemilikan email. Pastikan identitas penerima sebelum berbagi. Belum ada pemindaian malware dokumen, SSO, audit akses, atau kebijakan retensi untuk dokumen dinas nyata. Jangan mengekspos server pengembangan ke internet.
