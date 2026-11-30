<task_objective>
Menambahkan modul CRUD baru (master data) mengikuti pola existing project UKI Workshop,
sampai siap copy-paste oleh user.
</task_objective>

<detailed_sequence_of_steps>
1. Ikuti aturan di `.clinerules/20-backend-laravel-api.md` dan `.clinerules/30-frontend-vue2.md`.
2. Tanyakan dulu (maksimal 3 pertanyaan): nama modul, nama tabel/kolom wajib,
   apakah perlu approval/export/import, dan apakah modul ini perlu menu baru.
3. Baca 1 modul existing paling mirip sebagai acuan pola, misal Brand/Color/Asset:
   - routes/api.php (pola group v1 + jwt.auth)
   - Controller terkait
   - Model terkait (scopeOrder + scopeFilter)
   - view Vue terkait + entri di src/utils/api.js
4. Sajikan kode dengan urutan dependensi, satu blok per file, memakai format
   `### FILE:` + `CARI:`/`GANTI DENGAN:`/`SISIPKAN SETELAH:`:
   a. routes/api.php
   b. Controller (index/show/store/update/delete, try/catch, successResp/errorResp)
   c. Model baru ($fillable + scopeOrder + scopeFilter)
   d. src/utils/api.js
   e. view Vue + route frontend (jika perlu)
   f. database/seeders/MenuSeeder.php (jika perlu menu baru; user menjalankan seeder sendiri)
5. Jangan mengubah migration existing. Jika butuh kolom/tabel baru:
   tampilkan file migration baru + jelaskan dampaknya, jangan jalankan.
6. Tutup dengan TESTING: endpoint (method, URL, body, expected response)
   dan langkah uji di browser + hasil yang diharapkan.
</detailed_sequence_of_steps>