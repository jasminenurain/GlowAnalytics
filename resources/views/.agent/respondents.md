# Modul Responden

## Status dan komponen

Responden menyimpan profil dasar orang yang datanya dianalisis.

- Route bernama: `respondents.index/create/store/edit/update/destroy`
- Controller/model/tabel: `RespondentController` / `Respondent` / `respondents`
- Field wajib: nama, usia integer minimal 1, gender, tipe kulit
- Field opsional: pekerjaan
- View: `respondents/index`, `respondents/create`, `respondents/edit`

Route responden saat ini tidak dibungkus middleware autentikasi.

## Panduan penggunaan

1. Buka `/respondents` untuk melihat responden.
2. Pilih tambah responden dan isi field wajib; pekerjaan boleh dikosongkan.
3. Simpan responden sebelum membuat catatan penggunaan untuknya.
4. Edit atau hapus responden dari daftar.

Menghapus responden menghapus catatan penggunaan terkait karena foreign key menggunakan cascade.

## UML (sequence)

```mermaid
sequenceDiagram
    actor Pengelola
    participant Browser
    participant RespondentController
    participant Respondent
    participant Database
    Pengelola->>Browser: Buka /respondents
    Browser->>RespondentController: GET index
    RespondentController->>Respondent: latest()
    Respondent->>Database: SELECT respondents ORDER BY created_at DESC
    Database-->>Browser: Render daftar
    Pengelola->>Browser: Submit create/update
    Browser->>RespondentController: POST /respondents atau PUT /respondents/{id}
    RespondentController->>RespondentController: Validasi profil
    RespondentController->>Database: INSERT atau UPDATE respondents
    Database-->>Browser: Redirect daftar + notifikasi
    Pengelola->>Browser: Hapus responden
    Browser->>RespondentController: DELETE /respondents/{id}
    RespondentController->>Database: DELETE responden (cascade ke usage_records)
```

## Catatan pemeliharaan

Gender dan tipe kulit saat ini hanya divalidasi sebagai string wajib; pilihan nilai baku/enum belum ditetapkan oleh controller. Tetapkan definisi domain sebelum menambahkan filter atau analitik berdasarkan nilai tersebut.
