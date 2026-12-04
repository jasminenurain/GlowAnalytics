# Modul Kategori

## Status dan komponen

Kategori adalah master data untuk pengelompokan produk; CRUD memakai route web dan `CategoryController`.

- Route: `GET /categories`, `GET /categories/create`, `POST /categories`, `GET /categories/{id}/edit`, `PUT /categories/{id}`, `DELETE /categories/{id}`
- Model/tabel: `Category` / `categories`
- Field: `category_name` wajib (maks. 255 karakter), `description` opsional
- View: `categories/index`, `categories/create`, `categories/edit`

Route kategori saat ini tidak dibungkus middleware autentikasi.

## Panduan penggunaan

1. Buka `/categories` untuk melihat semua kategori.
2. Pilih tambah kategori, isi nama dan opsional deskripsi, lalu simpan.
3. Pilih edit untuk memperbarui kategori, atau hapus untuk menghapus.
4. Form kategori pada produk memakai kategori yang telah tersimpan.

**Peringatan penghapusan:** database menghapus produk terkait saat kategori dihapus (`ON DELETE CASCADE`); catatan penggunaan untuk produk tersebut juga dapat terhapus melalui relasi produk-catatan.

## UML (sequence)

```mermaid
sequenceDiagram
    actor Pengelola
    participant Browser
    participant CategoryController
    participant Category
    participant Database
    Pengelola->>Browser: Buka daftar kategori
    Browser->>CategoryController: GET /categories
    CategoryController->>Category: all()
    Category->>Database: SELECT categories
    Database-->>Browser: Render daftar
    Pengelola->>Browser: Kirim form create/update
    Browser->>CategoryController: POST /categories atau PUT /categories/{id}
    CategoryController->>CategoryController: Validasi nama dan deskripsi
    CategoryController->>Database: INSERT atau UPDATE
    Database-->>Browser: Redirect daftar + notifikasi
    Pengelola->>Browser: Hapus kategori
    Browser->>CategoryController: DELETE /categories/{id}
    CategoryController->>Database: DELETE kategori (cascade ke produk terkait)
    Database-->>Browser: Redirect daftar + notifikasi
```

## Catatan pemeliharaan

Gunakan database cascade dengan hati-hati. Sebelum mengubah kebijakan, pastikan kebutuhan retensi data historis telah diputuskan.
