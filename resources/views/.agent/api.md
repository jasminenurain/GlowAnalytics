# Modul API

## Status dan komponen

API saat ini hanya memiliki endpoint standar untuk mengembalikan pengguna yang sedang terautentikasi melalui Sanctum. Belum tersedia endpoint API untuk kategori, produk, responden, catatan penggunaan, atau laporan.

- Route: `GET /api/user`
- Middleware: `auth:sanctum`
- Definisi: `routes/api.php`
- Respons berhasil: representasi pengguna terautentikasi dari `$request->user()`

## Panduan penggunaan

1. Dapatkan token Sanctum melalui mekanisme autentikasi/token yang diizinkan aplikasi. Pembuatan token tidak didefinisikan oleh route API yang ada saat ini.
2. Kirim request `GET /api/user` dengan kredensial Sanctum yang valid.
3. Jika tidak terautentikasi, middleware menolak request; endpoint tidak dapat dipakai untuk mengambil data domain.

Saat ini tidak ada panduan pemanggilan endpoint yang menghasilkan token karena alur penerbitan token belum diimplementasikan.

## UML (sequence)

```mermaid
sequenceDiagram
    actor Client
    participant Sanctum as Sanctum Middleware
    participant UserRoute as GET /api/user
    participant User
    Client->>Sanctum: GET /api/user + kredensial Sanctum
    alt Kredensial valid
        Sanctum->>UserRoute: Teruskan request terautentikasi
        UserRoute->>User: Ambil request user
        User-->>Client: Data pengguna
    else Tidak terautentikasi
        Sanctum-->>Client: Tolak request
    end
```

## Catatan pemeliharaan

Sebelum menambah endpoint domain, tentukan kontrak request/response, otorisasi, validasi, serta pengujian API. Jangan menganggap seluruh CRUD web sudah tersedia sebagai API.
