# Modul Catatan Penggunaan

## Status dan komponen

Modul menghubungkan satu responden dengan satu produk serta menyimpan frekuensi dan pengeluaran.

- Route resource: `/usage-records` kecuali `show`
- Controller: `UsageRecordController`
- Tabel: `usage_records`
- View: `usage_records/index`, `usage_records/create`, `usage_records/edit`
- Relasi database: `respondent_id` ke `respondents`, `product_id` ke `products`

Route saat ini tidak dibungkus middleware autentikasi.

## Panduan penggunaan

1. Pastikan responden dan produk sudah tersedia.
2. Buka `/usage-records/create`, pilih responden dan produk, isi frekuensi serta pengeluaran bulanan minimal 0.
3. Simpan untuk melihat catatan pada daftar; gunakan edit atau hapus sesuai kebutuhan.
4. Laporan statistik menggunakan catatan ini sebagai sumber agregasi.

## Keterbatasan blocker

Migration mewajibkan `usage_date` tanpa default, tetapi form/controller tidak meminta atau menyimpan tanggal. Akibatnya operasi create pada schema standar dapat gagal. Dokumentasi ini tidak menganggap create berfungsi penuh; tanggal perlu ditambahkan atau aturan schema disepakati sebelum workflow digunakan. Controller update dan penghapusan juga tidak memastikan record ditemukan terlebih dahulu.

## UML (sequence)

```mermaid
sequenceDiagram
    actor Pengelola
    participant Browser
    participant UsageRecordController
    participant Database
    Pengelola->>Browser: Buka form catatan
    Browser->>UsageRecordController: GET /usage-records/create
    UsageRecordController->>Database: Ambil responden dan produk
    Database-->>Browser: Render pilihan responden/produk
    Pengelola->>Browser: Submit responden, produk, frekuensi, biaya
    Browser->>UsageRecordController: POST /usage-records
    UsageRecordController->>UsageRecordController: Validasi field yang dikirim
    UsageRecordController->>Database: INSERT tanpa usage_date
    alt Schema mewajibkan usage_date tanpa default
        Database-->>Browser: Operasi dapat gagal
    else Schema telah diselaraskan
        Database-->>Browser: Redirect daftar + notifikasi sukses
    end
```

## Catatan pemeliharaan

Selaraskan migration, form, validation, penyimpanan create/update, dan statistik pada keputusan tanggal yang sama. Setelah perbaikan, tambahkan test untuk insert valid, input invalid, tanggal, dan ID relasi yang tidak ada.
