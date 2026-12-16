# 0002 · Memisahkan katalog PostgreSQL dari PDF terkunci

Status: Diusulkan · Tanggal: 2026-12-17

## Konteks

Sebanyak 200.000 PDF berkembang menjadi 1,4 juta dalam sepuluh tahun. Pemulihan katalog tidak boleh menunggu penyalinan 2,8 TB berkas primer.

## Keputusan

Gunakan Cloud SQL PostgreSQL untuk nomor unik, unit, judul, versi, lokasi objek dan SHA-256. Terapkan indeks nomor dan pencarian teks. Pakai Cloud Storage berversi dengan retensi minimal sepuluh tahun serta salinan di proyek terpisah.

## Alternatif yang ditolak

A (3,25) mengandalkan pemulihan DB mandiri. C (3,85) menawarkan penyimpanan setara tetapi menambah biaya klaster. Menaruh PDF sebagai BLOB memperbesar pemulihan DB dan tidak dinilai terpisah.

## Konsekuensi

Tidak ada transaksi tunggal lintas DB dan objek. Verifikasi dua salinan sebelum konfirmasi dan jadwalkan pemulihan sampel. Kunci retensi menyulitkan koreksi dan migrasi. Gunakan versi baru serta ekspor hash.

Rujukan: [Matriks solusi](../keputusan.md) · [Kapasitas](../kebutuhan.md)
