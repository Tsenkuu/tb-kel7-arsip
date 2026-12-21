# Gangguan akses katalog arsip saat PostgreSQL berhenti

Kelompok 7 · 21 Desember 2026 · WIB · Draf E.3

Catatan ini memisahkan hasil simulasi teknis D.2 dan uji runbook di main dari latihan bersama E.2. Tingkat SEV dan keputusan tim belum ditetapkan. Dokumen perlu diperbarui dengan hasil E.2 sebelum disahkan.

## Ringkasan dan dampak D.2

Penghentian PostgreSQL di Docker Compose memutus akses ke katalog lab. Pada beban 20 pengguna virtual selama lima menit, k6 mencatat 1.688 kegagalan dari 5.512 permintaan (30,62%). Layanan lab menggunakan arsip fiktif. Pengujian tidak diarahkan ke layanan produksi.

Selang dari perintah stop hingga respons sehat pertama adalah 89 detik (1,48 menit). Ini pendekatan batas durasi, karena waktu persis permintaan pertama yang gagal tidak dicatat. Dengan SLO 99,9% selama 30 hari, anggaran waktu henti adalah 43,2 menit. Ekuivalen dampak uji = 89 ÷ (43,2 × 60) × 100% = 3,43%. Anggaran produksi tidak berkurang akibat uji lokal.

## Linimasa teknis D.2

| Waktu WIB | Bukti dan peristiwa | Selisih dari stop |
| --- | --- | --- |
| 12.44.27 | Terminal menjalankan stop db | 0 detik |
| 12.44.50 | Grafana Pending, rasio galat 17,66% | 23 detik |
| 12.45.20 | Grafana Alerting, rasio galat 84,65% | 53 detik |
| 12.45.53 | Terminal menjalankan start db | 86 detik |
| 12.45.56 | Pemeriksaan kesehatan berhasil | 89 detik |
| 12.47.00 | History kembali Normal | 153 detik |

Deteksi otomatis memerlukan 0,88 menit. Pemulihan dimulai 1,43 menit setelah perintah stop. Alarm tetap aktif 64 detik setelah respons sehat pertama karena jendela satu menit masih memuat galat dan evaluasi berlangsung tiap 10 detik. Waktu pertama tim melihat alarm harus dicatat terpisah pada E.2.

## Penyebab dan faktor pendukung

Katalog, laporan dan pemeriksaan kesehatan mendalam memerlukan koneksi ke satu PostgreSQL. Saat proses basis data berhenti, aplikasi tidak dapat menyelesaikan kueri. Pemeriksaan dangkal hanya mengecek proses aplikasi. Jika pemantauan mengandalkan rute dangkal, gangguan pada dependensi bisa luput.

## Verifikasi perbaikan prosedur

Pada commit main 88247fc, perintah dari [runbook PR #11](https://github.com/Tsenkuu/tb-kel7-arsip/pull/11) commit 747caad diuji di proyek lokal terpisah. Pukul 15.06.57 db dihentikan. Rute /healthz menjawab 200, sedangkan /health dan / menjawab 503. Pukul 15.06.58 db dinyalakan kembali. Pukul 15.07.00 kedua rute kembali 200 dan pemeriksaan basis data menunjukkan tiga arsip. Uji singkat ini memeriksa diagnosis dan pemulihan tanpa menunggu Firing.

## Evaluasi dan tindak lanjut

Deteksi otomatis memenuhi ambang 120 detik. Pemisahan pemeriksaan proses dan dependensi membantu diagnosis. Volume data tersedia setelah pemulihan sehingga tidak diperlukan pemulihan dari cadangan. Contact point kosong di lab mengharuskan pemantau memperhatikan Grafana secara langsung.

| Usulan perbaikan | Pemilik usulan | Tenggat usulan | Bukti selesai |
| --- | --- | --- | --- |
| Periksa runbook dan tautannya di Grafana | Ismoyo | Sebelum E.2 | Ulasan PR dan tautan aktif sesudah merge |
| Catat kegagalan pertama, waktu deteksi manusia dan respons sehat pertama | Bagus | Saat E.2 | Linimasa WIB dan tangkapan layar |
| Validasi keputusan SEV dan durasi dampak | Yoga | H+1 latihan | Alasan berdasarkan slide 31 dan perhitungan ulang |
| Perbaiki langkah yang membingungkan | Dafan | H+2 latihan | PR revisi berdasarkan catatan tim |

## Bukti yang harus menyertai E.2

Fasilitator merahasiakan waktu gangguan sampai evaluasi. Notulis menyatukan jam stop, pengamatan pertama, triase dan alasan SEV, pembaruan komunikasi, tindakan Operasi, keberhasilan kedua rute dan status Normal. Gunakan ringkasan k6 latihan kedua untuk menghitung ulang jumlah permintaan gagal dan durasi dampak. Catat hal yang berhasil, hambatan dan tindak lanjut yang disepakati tanpa menyalahkan individu.
