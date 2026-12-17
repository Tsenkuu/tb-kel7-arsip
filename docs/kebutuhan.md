# Kebutuhan arsip digital

## Beban kerja

1. Pegawai mencari SK, surat dan peta melalui web. Petugas memindai berkas secara bertahap. Verifikasi salinan berjalan sebagai batch.
2. Pencarian mengikuti jam kantor. Pemindaian menumpuk menjelang penutupan berkas bulanan. Ini hipotesis yang perlu diuji lewat log.
3. Perkiraan pukul 14.00–16.00 pada akhir bulan, 10 dari 100 pegawai aktif bersamaan dibanding 2 biasanya. Dengan satu permintaan tiap 10 detik untuk membaca hasil, beban naik 5 kali dari 0,2 menjadi 1 RPS.
4. Kapasitas penyimpanan tumbuh walau arsip jarang dibuka. Unggahan serentak menekan koneksi kantor lebih dulu daripada pencarian metadata.
5. Pisahkan PDF dari indeks, batasi unggahan paralel, antrekan pemeriksaan checksum dan jadwalkan pemeriksaan ulang di luar jam layanan. Tambah instans web saat antrean atau latensi naik. Batasi koneksi sesuai kapasitas basis data.

## Asumsi dan sumber

Modul P09 Tabel K kasus 7 memberi 200.000 PDF × 2 MB = 400 GB awal dan 10.000 PDF × 2 MB = 20 GB baru per bulan. Gunakan satuan desimal. Retensi minimal 10 tahun menghasilkan 1,4 juta dokumen atau 2,8 TB primer dan 5,6 TB dengan satu salinan. Belum termasuk versi, indeks dan log.

Hasil docker stats dan ab P8 belum tersedia. Gunakan 50 ms CPU per permintaan sesuai B.2, RAM aplikasi 512 MB sebagai alokasi sementara untuk PHP dan Apache, serta OS 500 MB menurut B.3. Anggaran halaman 100 KB untuk 50 baris teks dan antarmuka tanpa PDF. Validasi dengan Network, ab dan docker stats pada beban yang sama. Ganti waktu CPU dengan (CPU% / 100) / RPS dalam detik.

## Kapasitas puncak

|Perhitungan|100 pegawai|1.000 pengguna|10.000 pengguna|
|---|---|---|---|
|Aktif 10%|10|100|1.000|
|RPS = aktif / 10 detik|1|10|100|
|vCPU = RPS × 0,05|0,05|0,50|5,00|
|Tambah 30%|0,065|0,65|6,50|
|Kapasitas web|1 vCPU|1 vCPU|8 × 1 vCPU|
|RAM tiap instans|2 GB|2 GB|2 GB|
|PDF baru per bulan|20 GB|200 GB|2.000 GB|
|Primer akhir tahun 1|640 GB|2.800 GB|24.400 GB|
|Dengan cadangan|1.280 GB|5.600 GB|48.800 GB|
|Halaman × 8 × RPS|0,8 Mbps|8 Mbps|80 Mbps|

### Cara menguji asumsi beban pencarian

Untuk menguji perkiraan beban 1 RPS pada 100 pegawai, dilakukan pengamatan permintaan pencarian selama 10 menit pada pukul 14.00–16.00 di akhir bulan. Jumlah seluruh permintaan pencarian dibagi dengan 600 detik untuk memperoleh nilai RPS aktual. Aktivitas unggah PDF dicatat secara terpisah agar tidak memengaruhi perhitungan beban pencarian. Hasil pengamatan dibandingkan dengan asumsi awal 1 RPS untuk mengetahui apakah kapasitas yang direncanakan sudah sesuai. Angka 1 RPS pada tabel merupakan perkiraan, bukan hasil pengukuran.
Pengamatan juga perlu mencatat waktu permintaan, jumlah pengguna aktif, dan jumlah pencarian yang berhasil agar hasil pengujian dapat dibandingkan pada periode berikutnya.

RAM per instans = (512 + 500) × 1,3 = 1.315,6 MB, dibulatkan ke 2 GB. Angka ini untuk web saja. Pada layanan terkelola, ukur ulang kebutuhan tanpa menghitung OS penyedia dua kali.

Simulasi perluasan dinas mengasumsikan 20 GB / 100 = 0,2 GB per pengguna per bulan. Primer = 400 + pengguna × 0,2 × 12 GB. Jika hanya pembaca yang bertambah, volume tetap 640 GB pada tahun pertama. Unduhan 2 MB per detik menambah 16 Mbps di luar tabel.

## Fungsi dan target

- Petugas mendaftarkan nomor unik, judul, jenis, tanggal dan PDF hasil pindai.
- Pegawai mencari berdasarkan nomor, kata, kategori atau tahun.
- Pegawai berwenang mengunduh versi yang sesuai dengan unitnya.
- Auditor menelusuri pengguna, waktu dan tindakan pada arsip.
- Arsiparis memulihkan versi lalu membandingkan SHA-256.

Target ketersediaan bulanan 99,9% atau maksimal 43,2 menit gagal dalam 30 hari. Ukur p95 pencarian di bawah 1,5 detik pada beban puncak dengan galat di bawah 1%. Target RPO nol untuk PDF yang dikonfirmasi setelah dua salinan tervalidasi, RPO metadata 15 menit, RTO katalog 4 jam. Uji pemulihan tiap triwulan. RTO bencana dapat melampaui anggaran gangguan bulanan dan tetap dicatat sebagai pelanggaran SLO.
