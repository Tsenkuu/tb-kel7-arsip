# Arsitektur arsip digital
Dinas Kearsipan Kabupaten mengelola arsip digital berupa SK, surat, dan peta yang harus disimpan dalam jangka panjang. Petugas arsip bertugas mendaftarkan dokumen hasil pindai dan memastikan klasifikasinya benar. Pegawai dinas dapat mencari serta membaca arsip sesuai unit kerja masing-masing, sedangkan auditor memeriksa riwayat akses untuk memastikan keamanan dan akuntabilitas. Sistem dirancang menggunakan layanan Google Cloud di wilayah Jakarta dengan penyimpanan dokumen dan mekanisme pemulihan arsip. Penjelasan kebutuhan dan keputusan desain dapat dilihat pada [Kebutuhan](kebutuhan.md), [Keputusan](keputusan.md), dan [ADR](adr/).
## C4 tingkat 1 · Konteks

![Diagram C4 tingkat 1](c4-0.svg)

<details>
<summary>Lihat kode dan pratinjau Mermaid</summary>

```mermaid
flowchart TB
  P["Petugas arsip"] -->|"Mendaftarkan hasil pindai"| A["Arsip Digital Dinas Pemda"]
  U["Pegawai dinas"] -->|"Mencari dan membaca arsip unit"| A
  R["Auditor"] -->|"Memeriksa riwayat akses"| A
  A -->|"Memeriksa identitas dan unit"| S["Sistem identitas pemda"]
  A -.->|Salinan pemulihan| D["Pusat pemulihan pemda di Indonesia"]
  style A fill:#103449,color:#fff
  classDef luar stroke-dasharray:5 5,fill:#eef4f6
  class S,D luar
```

</details>

Petugas bertanggung jawab atas klasifikasi. Pegawai hanya melihat hasil yang lolos pemeriksaan unit. Auditor membaca jejak akses tanpa hak mengubah isi.

## C4 tingkat 2 · Container

![Diagram C4 tingkat 2](c4-1.svg)

<details>
<summary>Lihat kode dan pratinjau Mermaid</summary>

```mermaid
flowchart TB
  U["Petugas, pegawai dan auditor · browser"] -->|"HTTPS"| W
  subgraph cloud["Google Cloud Jakarta · asia-southeast2"]
    W["Web PHP · Cloud Run"] -->|"SQL melalui TLS"| M[("Cloud SQL PostgreSQL · katalog dan antrean")]
    W -->|"HTTPS PUT dan GET"| F[("Cloud Storage · PDF berversi")]
    W -->|"HTTPS"| L[("Cloud Logging · audit regional")]
    J["Pekerja verifikasi · Cloud Run Jobs"] -->|"SQL melalui TLS"| M
    J -->|"HTTPS GET dan SHA-256"| F
    J -->|"HTTPS PUT"| B[("Cloud Storage · proyek cadangan terkunci")]
  end
  W -->|"OIDC melalui HTTPS"| S["SSO pemda"]
  J -.->|HTTPS dengan mTLS| D["Pusat pemulihan pemda di Indonesia"]
  classDef luar stroke-dasharray:5 5,fill:#eef4f6
  class S,D luar
```

</details>

Web menyimpan metadata berstatus menunggu. Pekerja memverifikasi hash kedua objek sebelum mengubah status menjadi tersedia. Bila gagal, ulangi dengan ID dan versi yang sama. Rekonsiliasi harian menemukan objek yatim. Cadangan dalam satu region masih rentan terhadap gangguan regional. Salinan ke pusat pemulihan dinas memerlukan uji koneksi dan biaya tersendiri.

Rancangan produksi mengikuti [kebutuhan](kebutuhan.md), [pilihan B](keputusan.md) dan [ADR](adr/). Demo lokal hanya menerapkan web dan katalog PostgreSQL.
