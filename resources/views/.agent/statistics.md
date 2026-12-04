# Modul Statistik dan Laporan

## Status dan komponen

Laporan statistik membaca data langsung dari database. `/reports` adalah alias halaman yang sama.

- Route: `GET /statistics`, `GET /reports`; keduanya mewajibkan autentikasi
- Controller: `StatisticController`
- View: `statistics/index`
- Grafik: Chart.js dari CDN

## Panduan penggunaan

1. Login dan buka **Laporan Statistik** dari dashboard atau kunjungi `/statistics`.
2. Baca kartu jumlah responden, produk, catatan penggunaan, dan total pengeluaran.
3. Tinjau grafik penggunaan per produk, tren bulanan, frekuensi, produk terpopuler, dan tabel rincian produk.
4. Jika belum ada catatan, bagian produk populer dan tabel menampilkan kondisi kosong.
5. Gunakan tombol kembali untuk kembali ke dashboard.

Angka produk dihitung dari jumlah catatan yang memiliki relasi produk. Pengeluaran dijumlahkan dari `monthly_expense` semua catatan. Tren bulanan mengelompokkan `created_at` (bulan pembuatan catatan), bukan `usage_date`; halaman tidak menyediakan filter periode.

## UML (sequence)

```mermaid
sequenceDiagram
    actor Pengelola
    participant Browser
    participant AuthMiddleware
    participant StatisticController
    participant Database
    participant StatisticsView
    Pengelola->>Browser: Buka /statistics atau /reports
    Browser->>AuthMiddleware: GET laporan
    AuthMiddleware->>StatisticController: Teruskan jika login
    StatisticController->>Database: Hitung total responden, produk, catatan, pengeluaran
    StatisticController->>Database: Agregasi penggunaan per produk
    StatisticController->>Database: Agregasi frekuensi
    StatisticController->>Database: Agregasi bulanan dari created_at
    Database-->>StatisticController: Hasil agregasi
    StatisticController->>StatisticsView: Kirim ringkasan, tabel, dan label grafik
    StatisticsView-->>Browser: Render laporan
```

## Catatan pemeliharaan

Pastikan definisi periode dan tanggal analitik disepakati sebelum menambah filter. Data laporan bergantung pada pencatatan yang berhasil; periksa gap `usage_date` di [usage_records.md](usage_records.md). Query nama produk mendukung beberapa kandidat kolom namun migration sekarang menggunakan `product_name`.
