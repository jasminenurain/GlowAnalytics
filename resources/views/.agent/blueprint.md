# Blueprint GlowAnalytics

> Dokumen ini merangkum implementasi yang ditemukan pada route, controller, model, migration, dan view. Bagian **Roadmap** adalah usulan tahapan pengembangan, bukan pernyataan bahwa fitur tersebut sudah tersedia.

## 1. Tujuan sistem

GlowAnalytics adalah aplikasi web Laravel untuk mencatat katalog produk perawatan kulit, profil responden, dan penggunaan produk, lalu menampilkan ringkasan statistik penggunaan dan pengeluaran. Pengguna aplikasi mengelola data melalui halaman web; laporan diringkas dari catatan penggunaan yang tersimpan.

## 2. Peran dan batas akses saat ini

- **Pengelola**: satu-satunya peran operasional yang tergambar; menggunakan akun Laravel untuk masuk dan mengelola data.
- Belum ada role, permission, atau workflow persetujuan.
- Middleware `auth` saat ini membatasi `/dashboard`, `/statistics`, dan `/reports`.
- Route kategori, produk, responden, dan catatan penggunaan belum dikelompokkan di balik middleware autentikasi. Jangan menganggap seluruh data terlindungi hanya karena ada halaman login.
- Tabel `users` mendukung login. View register ada, tetapi tidak ada route/controller registrasi yang mengaktifkannya.

## 3. Domain dan relasi data

| Entitas | Data utama | Hubungan |
|---|---|---|
| User | nama, email, password | Akun autentikasi Laravel |
| Category | nama kategori, deskripsi | Satu kategori memiliki banyak produk |
| Product | nama, brand, kategori, harga, deskripsi | Milik satu kategori; memiliki banyak catatan penggunaan |
| Respondent | nama, usia, gender, tipe kulit, pekerjaan | Memiliki banyak catatan penggunaan melalui foreign key |
| UsageRecord | responden, produk, frekuensi, pengeluaran bulanan, tanggal penggunaan | Milik satu responden dan satu produk |

Foreign key produk ke kategori dan catatan penggunaan ke produk/responden menggunakan `ON DELETE CASCADE`. Menghapus kategori dapat menghapus produk di dalamnya dan catatan penggunaan terkait; menghapus produk atau responden juga menghapus catatan penggunaan terkait. Ini adalah perilaku aktual database saat ini dan perlu dipertimbangkan sebelum mengubah penghapusan.

## 4. Proses bisnis dan workflow yang tersedia

### A. Akses aplikasi

1. `/` mengalihkan ke `/dashboard`.
2. Dashboard meminta autentikasi; pengguna yang belum masuk diarahkan melalui middleware Laravel ke login.
3. Pengguna mengirim email dan password ke `/login`. Validasi memeriksa email dan keberadaan password; autentikasi berhasil meregenerasi session dan mengalihkan ke dashboard.
4. Logout mengakhiri session, meregenerasi token CSRF, lalu mengalihkan ke login.

### B. Menyiapkan katalog

1. Pengelola membuat kategori (nama wajib, deskripsi opsional).
2. Pengelola membuat produk dengan memilih kategori yang ada, lalu mengisi nama, brand, harga non-negatif, dan deskripsi opsional.
3. Pengelola dapat mengubah atau menghapus kategori/produk. Penghapusan mengikuti cascade foreign key sebagaimana dijelaskan di atas.

### C. Menyiapkan responden dan mencatat penggunaan

1. Pengelola mendaftarkan data responden: nama, usia minimal 1, gender, tipe kulit, pekerjaan opsional.
2. Pengelola membuat catatan dengan memilih responden dan produk yang tersedia, kemudian mengisi frekuensi dan pengeluaran bulanan non-negatif.
3. Catatan dapat dilihat, diubah, atau dihapus.
4. **Keterbatasan penting:** kolom `usage_records.usage_date` diwajibkan oleh migration tanpa nilai default, tetapi form dan controller catatan penggunaan tidak meminta/menyimpan kolom ini. Karena itu pembuatan catatan melalui implementasi standar saat ini dapat gagal di database. Ini harus diperbaiki sebelum alur pencatatan dianggap siap.

### D. Melihat analitik

1. Pengelola membuka `/statistics` atau alias `/reports` setelah login.
2. Sistem menghitung jumlah responden, produk, dan catatan serta total pengeluaran bulanan dari `usage_records`.
3. Sistem mengelompokkan catatan berdasarkan produk dan frekuensi. Grafik bulanan dikelompokkan dari `created_at`, bukan dari `usage_date`.
4. Produk pertama dalam urutan jumlah penggunaan ditampilkan sebagai produk paling banyak digunakan.

### Diagram alur utama

```mermaid
flowchart TD
    A[Pengelola membuka aplikasi] --> B{Sudah login?}
    B -- Tidak --> C[Login]
    C --> D{Kredensial valid?}
    D -- Tidak --> C
    D -- Ya --> E[Dashboard]
    B -- Ya --> E
    E --> F[Kelola kategori]
    F --> G[Kelola produk]
    E --> H[Kelola responden]
    G --> I[Catat penggunaan]
    H --> I
    I --> J[Laporan statistik]
    G -. cascade saat dihapus .-> I
    H -. cascade saat dihapus .-> I
```

### Diagram relasi data saat ini

```mermaid
classDiagram
    class User {
      +id
      +name
      +email
      +password
    }
    class Category {
      +id
      +category_name
      +description
    }
    class Product {
      +id
      +category_id
      +product_name
      +brand
      +price
      +description
    }
    class Respondent {
      +id
      +name
      +age
      +gender
      +skin_type
      +occupation
    }
    class UsageRecord {
      +id
      +respondent_id
      +product_id
      +usage_frequency
      +monthly_expense
      +usage_date
    }
    Category "1" --> "0..*" Product : mengelompokkan
    Product "1" --> "0..*" UsageRecord : tercatat pada
    Respondent "1" --> "0..*" UsageRecord : melakukan
```

## 5. Peta modul

| Modul | Route utama | Dokumen |
|---|---|---|
| Autentikasi | `GET/POST /login`, `POST /logout` | [autentikasi.md](autentikasi.md) |
| Dashboard | `GET /dashboard` (wajib login) | [dashboard.md](dashboard.md) |
| Kategori | `/categories` | [categories.md](categories.md) |
| Produk | `/products` | [products.md](products.md) |
| Responden | `/respondents` | [respondents.md](respondents.md) |
| Catatan penggunaan | `/usage-records` | [usage_records.md](usage_records.md) |
| Statistik/laporan | `/statistics`, `/reports` (wajib login) | [statistics.md](statistics.md) |
| API akun | `GET /api/user` (wajib Sanctum) | [api.md](api.md) |

## 6. Status dan keterbatasan yang diketahui

- Dashboard saat ini menggunakan angka, nama profil, data responden, daftar produk populer, dan dataset grafik statis di Blade; bukan ringkasan dari database.
- Statistik laporan mengambil data database, tetapi tren bulanan memakai waktu pembuatan record (`created_at`).
- Route manajemen data belum dilindungi autentikasi.
- Registrasi tidak memiliki workflow aktif meskipun ada file view register.
- CRUD catatan penggunaan belum mengisi `usage_date` yang wajib di database.
- Tidak ada proses impor/ekspor, audit perubahan, filter laporan, role pengguna, maupun workflow validasi responden yang terlihat di kode saat ini.
- Halaman menggunakan Chart.js melalui CDN; akses grafik bergantung pada ketersediaan CDN di browser.

## 7. Roadmap pengembangan yang diusulkan

Tahapan ini menyarankan urutan implementasi berdasarkan dependensi dan gap yang ditemukan. Urutan/tanggal rilis belum ditetapkan.

### Milestone 1 — Menstabilkan pencatatan inti

- Sepakati makna bisnis tanggal penggunaan; tambahkan input dan validasi tanggal pada form/controller, atau tentukan nilai default yang memang sesuai kebutuhan dan selaraskan migration.
- Pastikan create, edit, dan statistik konsisten menggunakan tanggal penggunaan yang dipilih.
- Tambahkan pengujian feature untuk validasi dan CRUD, termasuk kasus data relasi tidak valid.
- Definisikan konsekuensi penghapusan; tambahkan konfirmasi UI dan/atau kebijakan arsip bila data historis tidak boleh hilang.

### Milestone 2 — Keamanan akses dan akun

- Lindungi route seluruh CRUD dengan middleware autentikasi.
- Putuskan secara eksplisit apakah registrasi publik diperlukan; jika ya, aktifkan validasi, hashing, dan alurnya; jika tidak, hilangkan tautan/view yang menyesatkan atau dokumentasikan pembuatan akun admin.
- Tambahkan otorisasi peran bila ada lebih dari satu kelas pengguna.
- Periksa seluruh form, session, dan endpoint terhadap standar keamanan aplikasi.

### Milestone 3 — Dashboard berbasis data

- Ganti angka, grafik, responden terbaru, dan produk populer hard-coded dengan agregasi database.
- Pastikan metrik dan periode memiliki definisi yang disepakati dan penanganan data kosong.
- Tambahkan navigasi konsisten serta status nama pengguna dari session, bukan teks tetap.

### Milestone 4 — Pelaporan operasional

- Tambahkan filter periode/kategori/produk yang dibutuhkan pengguna dan definisikan apakah laporan menghitung berdasarkan tanggal penggunaan.
- Tambahkan ekspor hanya setelah format dan perlindungan data responden disepakati.
- Optimalkan query dan pagination untuk volume data yang meningkat.

### Milestone 5 — Kesiapan produksi dan pemeliharaan

- Tambahkan audit trail, backup/retensi, logging operasional, dan prosedur pemulihan sesuai kebutuhan organisasi.
- Perluas automated tests untuk alur lintas modul dan kontrol akses; dokumentasikan setup, deployment, dan pemantauan.

## 8. Aturan dokumentasi untuk agent

Sebelum bekerja, baca blueprint ini dan manual modul yang relevan. Setiap modul baru atau yang diubah wajib memiliki atau memperbarui `resources/views/.agent/{nama_module}.md` dengan:

1. Status fitur dan lokasi route/controller/model/view/schema yang relevan.
2. Langkah penggunaan pengguna serta validasi dan efek samping yang penting.
3. Diagram UML Mermaid yang konsisten dengan alur nyata.
4. Keterbatasan/gap yang diketahui; tandai usulan sebagai roadmap, bukan kemampuan aktif.

Perbarui blueprint saat perubahan mengubah workflow lintas modul, batas akses, relasi data, atau milestone.