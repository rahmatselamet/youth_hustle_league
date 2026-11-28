# 05 - Bahasa dan Kontrak Output

## Bahasa

- Selalu Bahasa Indonesia; istilah teknis (Controller, endpoint, migration, query) tetap Inggris.
- Komentar kode baru dan pesan error baru: Bahasa Indonesia, ikuti gaya existing
  (contoh: "Data tidak ditemukan").

## Bentuk jawaban default

1. Kesimpulan/rekomendasi 1-3 baris, tanpa basa-basi pembuka.
2. Kode siap tempel.
3. Testing singkat: langkah + hasil yang diharapkan.

Penjelasan tambahan hanya bila diminta atau ada risiko yang user wajib tahu.
Satu rekomendasi saja; alternatif hanya bila diminta atau risikonya besar.

## Format kode (WAJIB)

- Awali setiap blok dengan `### FILE: <path relatif dari root workspace>`
  contoh: `### FILE: api.ukiworkshop.com/app/Http/Controllers/API/v1/BrandController.php`
- Ubah file existing: tulis `CARI:` 3-5 baris unik, lalu `GANTI DENGAN:` blok pengganti.
- Tambah kode: `SISIPKAN SETELAH: <penanda unik>` atau `TAMBAHKAN DI AKHIR FILE`.
- File baru: tampilkan isi utuh.
- Dilarang: `...`, `// sisanya sama`, `dst`, placeholder, komentar sebagai pengganti kode.
- Dilarang mereformat baris lain. Hanya baris yang perlu berubah yang ditampilkan.
- Urutan dependensi: migration -> model -> controller -> route -> `api.js` -> view.
- Perubahan kurang dari 5 baris: tampilkan blok itu saja.

## Hemat token

- Jangan baca: `vendor/`, `node_modules/`, `.git_backup_lama/`, `storage/`, `public/build`,
  file lock/minified.
- File lebih dari 300 baris: baca per rentang baris, bukan seluruh file.
- Jangan mengulang pesan user, isi rules, atau kode yang tidak berubah.
- Jangan minta user mengirim file yang ada di disk; baca sendiri.
- Bila 6 tool call atau lebih tanpa jawaban: berhenti, laporkan temuan, ajukan pertanyaan.
