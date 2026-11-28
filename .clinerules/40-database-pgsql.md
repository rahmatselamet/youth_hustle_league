---
paths:
  - "api.ukiworkshop.com/database/**"
---

# 40 - Database PostgreSQL

Database dianggap data penting dan sistem ini sudah berjalan.

## Sebelum mengusulkan migration

- Periksa migration dan struktur existing yang relevan (`database/migrations`) agar tidak
  membuat kolom/tabel duplikat.
- Jelaskan dampak perubahan struktur ke database sebelum user menjalankannya.
- Ingat kemungkinan migration sudah tercatat executed tetapi struktur database belum sesuai.
  Jangan berasumsi `php artisan migrate` selalu jawaban yang tepat.

## Aturan PostgreSQL

- Gunakan sintaks yang kompatibel PostgreSQL. Jangan menulis pola MySQL-only:
  backtick, `unsigned`, `AUTO_INCREMENT`, `ENGINE=InnoDB`, `enum` di migration.
- Pencarian case-insensitive memakai `ilike` (sudah jadi konvensi di `scopeFilter`).
- Perhatikan tipe data: `jsonb`, `timestamp with time zone`, `numeric` untuk uang.

## Dilarang

- `migrate:fresh`, `migrate:refresh`, `db:wipe`, `TRUNCATE`, `DROP` sebagai solusi default.
- Menjalankan migration, seeder, atau query yang mengubah data tanpa instruksi eksplisit user.
- Mengubah atau menghapus data existing. Seeder seperti `MenuSeeder.php` memakai `truncate()`,
  jadi jalankan hanya jika user meminta.
- Menaruh logika bisnis di migration.
