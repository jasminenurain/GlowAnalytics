# Modul Dashboard

## Status dan komponen

Dashboard adalah halaman ringkasan visual statis yang hanya dapat dibuka melalui route terautentikasi.

- Route: `GET /dashboard`
- Handler: closure pada `routes/web.php`
- View: `resources/views/dashboard.blade.php`
- Grafik: Chart.js dari CDN

## Panduan penggunaan

1. Login, lalu buka Dashboard dari menu.
2. Gunakan menu untuk menuju kategori, produk, responden, catatan penggunaan, atau laporan.
3. Gunakan tombol Logout untuk mengakhiri session.

Kartu total, angka tren, profil bernama tetap, responden terbaru, produk populer, dan data grafik masih hard-coded. Dashboard tidak mengambil ringkasan database dan nilainya bukan laporan operasional. Grafik juga memerlukan akses ke CDN Chart.js.

## UML (sequence)

```mermaid
sequenceDiagram
    actor Pengelola
    participant Browser
    participant AuthMiddleware
    participant DashboardRoute
    participant DashboardView
    participant CDN as Chart.js CDN
    Pengelola->>Browser: Buka /dashboard
    Browser->>AuthMiddleware: GET /dashboard
    alt Session terautentikasi
        AuthMiddleware->>DashboardRoute: Teruskan request
        DashboardRoute->>DashboardView: Render view statis
        DashboardView-->>Browser: HTML ringkasan contoh
        Browser->>CDN: Muat library Chart.js
        CDN-->>Browser: Library grafik
    else Belum login
        AuthMiddleware-->>Browser: Redirect ke login
    end
```

## Catatan pemeliharaan

Saat mengganti data contoh dengan data hidup, dokumentasikan definisi setiap KPI, sumber query, periode agregasi, dan keadaan tanpa data. Nama pengguna harus berasal dari akun aktif bila dashboard menampilkan profil.
