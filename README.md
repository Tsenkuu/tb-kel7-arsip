# Arsip Digital Dinas Pemda · Kelompok 7 (Kasus No. 7)

**Cloud Computing · Informatika 5A · Praktikum 9**

Sistem informasi kearsipan digital untuk memindai, menyimpan, dan mencari dokumen SK, surat, dan peta pada Dinas Kearsipan Kabupaten.

## Anggota

| NIM         | Nama               | Peran (Tabel 0)           |
| ----------- | ------------------ | ------------------------- |
| 24161562003 | Pixel Yoga Pratama | Penulis ADR / Koordinator |
| 24161562026 | Dafan Andriansyah  | Analis Kebutuhan          |
| 24161562029 | Bagus Permadi      | Analis Solusi & Biaya     |
| 24161562022 | M. Nur Ismoyo      | Perancang Diagram         |

## Aplikasi dasar

Kami mengadaptasi [buku tamu P7 Pixel Yoga Pratama](https://github.com/Tsenkuu/cc-24161562003-app) karena pemisahan PHP dan PostgreSQL memudahkan penggantian tabel tamu dengan katalog. Compose sudah menunggu database siap dan menyediakan volume lokal. Manifest kind disusun ulang untuk versi katalog.

Demo ini menyimpan nomor unik, judul, jenis dan tanggal. Cari berdasarkan kata kunci atau tahun. Gunakan data fiktif saja. SSO, PDF, audit dan retensi masih dalam rancangan.

## Menjalankan demo

```sh
docker compose up -d --build
sh uji.sh
```

Buka http://localhost:8080. Uji otomatis menambahkan satu peta fiktif, memeriksa penolakan duplikat dan mencari hasilnya. Hentikan dengan `docker compose down`.

## Alternatif lokal dengan kind

Gunakan klaster kind default yang sudah aktif. Hentikan Compose agar porta 8080 bebas.

```sh
docker build -t arsip-pemda:p9 .
kind load docker-image arsip-pemda:p9
kubectl apply -f k8s/app.yaml
kubectl rollout status deployment/arsip
kubectl port-forward service/arsip 8080:8080
```

Sesi PHP memakai satu pod. Database kind bersifat sementara. Kata sandi latihan hanya untuk lingkungan lokal.

## Dokumen desain

[Kebutuhan](docs/kebutuhan.md) · [Keputusan](docs/keputusan.md) · [Matriks](docs/Matriks.xlsx) · [Arsitektur](docs/arsitektur.md) · [ADR](docs/adr/)

Setiap anggota memeriksa bagiannya, membuat perubahan lewat branch sendiri, membuka satu PR dan meninjau PR rekan. Cantumkan tautan PR yang sudah digabung dan tinjauan nyata di laporan.
