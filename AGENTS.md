# Panduan Agent

Sebelum melakukan pekerjaan apa pun di repository ini:

1. Baca `resources/views/.agent/blueprint.md` untuk memahami proses bisnis, batasan implementasi saat ini, dan roadmap.
2. Baca dokumen modul terkait di `resources/views/.agent/` sebelum mengubah modul tersebut.
3. Setelah mengubah atau menambah modul, perbarui atau buat `resources/views/.agent/{nama_module}.md`. Setiap dokumen modul wajib memuat panduan penggunaan dan diagram UML Mermaid yang mencerminkan implementasi terbaru.
4. Bedakan dengan tegas perilaku yang sudah tersedia, keterbatasan yang diketahui, dan usulan roadmap. Jangan mendokumentasikan fitur rencana sebagai fitur aktif.
5. Jika perubahan berdampak pada alur lintas modul atau milestone, perbarui blueprint.
6. Verifikasi dokumen terhadap route, controller, model, migration, dan view yang berlaku; jalankan validasi yang relevan untuk perubahan kode.
