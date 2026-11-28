---
paths:
  - "ukiworkshop.com/src/**"
---

# 30 - Frontend Vue 2

Fakta stack dan konvensi dasar ada di `10-identitas-project.md`.

## Aturan wajib

- Vue **2** dengan Options API (`data`, `methods`, `mounted`, `computed`, `watch`).
  Dilarang sintaks Vue 3: `<script setup>`, `setup()`, `defineProps`, `ref/reactive` sebagai pola default.
- Gunakan paket UI yang sudah ada (CoreUI, bootstrap-vue). Jangan menambah library UI.
- Endpoint baru/modul baru WAJIB ditambahkan ke `src/utils/api.js` (peta nama -> URI).
- Response API berbentuk `{status, message, data, total}`. Cek `status`, bukan `success`.
- Sebelum menulis kode, baca satu halaman sejenis di `src/views` dan komponen terkait
  untuk mengikuti pola pemanggilan API, penanganan loading, dan penanganan error yang sudah ada.

## Batasan perubahan

- Jangan mengubah UI atau perilaku yang tidak berkaitan dengan task.
- Jangan mengubah `src/routers` atau `src/store` tanpa menjelaskan alasan dan dampaknya.
- Jika backend juga berubah, jelaskan perubahan backend dan frontend secara terpisah
  (endpoint, request, response), dan tampilkan blok backend lebih dulu.
- Pastikan nama field mengikuti response backend yang ada; jangan mengarang field baru
  tanpa memastikan endpoint-nya mengembalikan field tersebut.
