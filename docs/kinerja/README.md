# P10 — Bagian E: Uji kinerja pencarian arsip

M. Nur Ismoyo · Kelompok 7

## Lingkungan dan sumber

- k6 1.8.2, Docker Compose lokal di Codespace kelompok `studious eureka` (akun Yoga, 2 inti CPU), bukan Render.
- GET `/?q=Peta`, 50 arsip fiktif, konfigurasi skrip k6 dengan jeda 1 detik per iterasi.
- Referensi versi pada keluaran: [226a29f](https://github.com/Tsenkuu/tb-kel7-arsip/commit/226a29f313fb24379c2b73cab9f2b6b6b289c1fd).
- Data ditranskripsi dari screenshot ringkasan terminal yang diberikan kelompok pada 17 Desember 2026; laporan dan grafik disusun dengan bantuan AI. Log mentah tidak tersedia dalam PR ini. Screenshot asli disimpan kelompok untuk lampiran.

## Tabel hasil

| VU | Durasi aktual (s) | Rerata (ms) | p95 (ms) | Maks (ms) | req/s | Galat (%) | Permintaan | Threshold |
|---:|---:|---:|---:|---:|---:|---:|---:|---|
| 1 | 30.5 | 14.248 | 19.922 | 20.788 | 0.985 | 0 | 30 | Lulus |
| 25 | 60.9 | 70.209 | 63.435 | 4990.125 | 23.167 | 0 | 1411 | Lulus |
| 50 | 61 | 98.972 | 152.303 | 5951.384 | 45.035 | 0 | 2748 | Lulus |
| 100 | 61.1 | 372.966 | 594.497 | 8296.136 | 72.097 | 0 | 4406 | Lulus |

![Grafik p95 terhadap VU](p95.svg)

## Analisis

- Seluruh tingkat beban memenuhi target p95 < 1.500 ms dan galat < 1%. Total 8.595 permintaan, galat 0% pada ringkasan.
- Dari 50 ke 100 VU, p95 meningkat dari 152,303 menjadi 594,497 ms (sekitar 3,90 kali), sedangkan throughput naik dari 45,035 menjadi 72,097 req/s (sekitar 60%). Ini mengindikasikan titik lutut pada rentang 50–100 VU, tetapi belum membuktikan kapasitas maksimum.
- Pada 100 VU, maksimum 8.296,136 ms jauh di atas p95. Beberapa permintaan lambat tetap terjadi meskipun seluruh threshold lulus. Pada 25 VU, maksimum 4.990,125 ms menjelaskan mengapa rerata dapat melebihi p95.
- Kesimpulan terbatas pada konfigurasi, dataset dan durasi pengujian ini; tidak digeneralisasi ke layanan produksi.
