# Prosedur uji pemulihan

Gunakan lingkungan uji terisolasi di Indonesia, data sintetis dan kredensial khusus. Catat waktu awal simulasi gangguan dan waktu transaksi terakhir yang berhasil.

1. Siapkan 30 PDF contoh, masing-masing sepuluh SK, surat dan peta. Simpan nomor, versi dan SHA-256 awal di inventaris terpisah.
2. Pulihkan salinan katalog ke database uji. Hitung selisih transaksi terakhir dengan titik pemulihan. Target maksimal 15 menit.
3. Baca ketiga puluh versi dari salinan terkunci. Cocokkan hash setiap berkas dengan inventaris. Target 30 cocok dan nol berkas terkonfirmasi hilang.
4. Uji pencarian berdasarkan nomor dan tahun serta penolakan akses dari unit lain. Catat waktu hingga katalog dapat digunakan kembali. Target maksimal empat jam.
5. Bila satu hash berbeda, hentikan penerimaan hasil, pertahankan salinan asal, telusuri log dan ulangi dari versi tervalidasi. Dokumentasikan temuan dan penanggung jawab.

|Tanggal|Penguji|Hash cocok|RPO|RTO|Bukti|Status|
|---|---|---|---|---|---|---|
|—|—|—|—|—|—|Belum diuji|
