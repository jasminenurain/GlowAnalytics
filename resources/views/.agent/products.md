# Modul Produk

## Status dan komponen

Produk adalah katalog item skincare yang harus terkait dengan kategori.

- Route: CRUD pada `/products`
- Controller/model/tabel: `ProductController` / `Product` / `products`
- Relasi: `Product belongsTo Category`; `Product hasMany UsageRecord`
- Field wajib: nama produk, brand, kategori yang ada, harga numerik minimal 0
- Field opsional: deskripsi
- View: `products/index`, `products/create`, `products/edit`

Route produk saat ini tidak dibungkus middleware autentikasi.

## Panduan penggunaan

1. Buat kategori terlebih dahulu jika belum tersedia.
2. Buka `/products`, lalu pilih tambah produk.
3. Isi nama, brand, kategori, harga, dan opsional deskripsi.
4. Simpan; produk muncul pada daftar dan dapat dipilih dalam formulir catatan penggunaan.
5. Gunakan edit untuk memperbarui atau hapus untuk menghapus produk.

Menghapus produk menyebabkan catatan penggunaan terkait ikut terhapus melalui foreign key cascade.

## UML (sequence)

```mermaid
sequenceDiagram
    actor Pengelola
    participant Browser
    participant ProductController
    participant Product
    participant Category
    participant Database
    Pengelola->>Browser: Minta form produk
    Browser->>ProductController: GET /products/create
    ProductController->>Category: Ambil semua kategori
    Category->>Database: SELECT categories
    ProductController-->>Browser: Form dengan pilihan kategori
    Pengelola->>Browser: Submit detail produk
    Browser->>ProductController: POST /products
    ProductController->>ProductController: Validasi field dan category_id
    ProductController->>Product: create(validated)
    Product->>Database: INSERT products
    Database-->>Browser: Redirect ke daftar produk
    Pengelola->>Browser: Hapus produk
    Browser->>ProductController: DELETE /products/{id}
    ProductController->>Database: DELETE produk (cascade ke usage_records)
```

## Catatan pemeliharaan

Migration produk menggunakan kolom `product_name`; laporan dan pencatatan penggunaan juga mencari kandidat nama produk yang kompatibel. Perubahan nama kolom perlu diselaraskan pada semua pemakai query tersebut.
