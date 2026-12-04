# Modul Autentikasi

## Status dan komponen

Alur login/logout menggunakan autentikasi session bawaan Laravel. Akun tersimpan pada tabel `users`; password diproses oleh mekanisme autentikasi Laravel.

- Route: `GET /login`, `POST /login`, `POST /logout`
- Controller: `AuthController`
- View: `auth.login`
- Proteksi saat ini: hanya `/dashboard`, `/statistics`, dan `/reports` memakai middleware `auth`.

## Panduan penggunaan

1. Buka `/login`.
2. Isi email valid dan password, lalu pilih **Login**.
3. Jika kredensial benar, session diperbarui dan pengguna dialihkan ke dashboard.
4. Jika gagal, pesan kesalahan tampil dan email tetap terisi.
5. Untuk keluar, gunakan tombol **Logout** dari dashboard.

Tidak ada alur lupa password yang disambungkan. Kotak **Ingat saya** ditampilkan, tetapi controller tidak meneruskan opsi tersebut ke `Auth::attempt`, jadi jangan mengandalkannya. View register tersedia sebagai file, tetapi belum ada route/controller registrasi aktif.

## UML (sequence)

```mermaid
sequenceDiagram
    actor Pengelola
    participant Browser
    participant AuthController
    participant LaravelAuth
    participant Session
    Pengelola->>Browser: Buka /login dan isi kredensial
    Browser->>AuthController: POST /login
    AuthController->>AuthController: Validasi email dan password
    AuthController->>LaravelAuth: attempt(credentials)
    alt Kredensial benar
        LaravelAuth-->>AuthController: Berhasil
        AuthController->>Session: Regenerate session
        AuthController-->>Browser: Redirect /dashboard
    else Kredensial salah
        LaravelAuth-->>AuthController: Gagal
        AuthController-->>Browser: Kembali dengan error email
    end
    Pengelola->>Browser: Submit logout
    Browser->>AuthController: POST /logout
    AuthController->>LaravelAuth: Logout
    AuthController->>Session: Invalidate dan regenerate CSRF token
    AuthController-->>Browser: Redirect /login
```

## Catatan pemeliharaan

Jika mengaktifkan registrasi atau remember-me, tambahkan perilaku controller dan pengujian sebelum memperbarui panduan. Lindungi semua route data, bukan hanya dashboard/laporan, sebelum aplikasi digunakan dengan data nyata.
