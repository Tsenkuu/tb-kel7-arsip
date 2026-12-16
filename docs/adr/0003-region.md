# 0003 · Menempatkan sistem dan data di Jakarta

Status: Diusulkan · Tanggal: 2026-12-17

## Konteks

Dinas adalah PSE publik dengan arsip berisi identitas pribadi. PP 71/2019 Pasal 20 menjadi syarat gugur untuk data primer serta salinannya. Audit berbobot 20%.

## Keputusan

Pilih Google Cloud Jakarta asia-southeast2 untuk pola B (4,75). Batasi region data, log, kunci dan cadangan serta verifikasi kontrak pengelolaan di Indonesia.

## Alternatif yang ditolak

Singapura gugur tanpa skor. A (3,25) dan C (3,85) di Jakarta lolos lokasi tetapi kalah secara operasional. AWS Jakarta memungkinkan migrasi dan belum dinilai sebagai provider terpisah.

## Konsekuensi

Gangguan regional memerlukan salinan tambahan di lokasi lain di Indonesia. Uji migrasi image, pg_dump dan PDF beserta checksum. Laptop, kind dan layanan gratis hanya boleh memakai data fiktif. Tinjau lagi bila kebijakan lokasi berubah.

Rujukan: [Matriks solusi](../keputusan.md) · [Kapasitas](../kebutuhan.md)
