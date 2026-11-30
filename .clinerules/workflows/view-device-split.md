<task_objective>
Membuat / mengubah satu halaman Vue 2 menjadi 3 tampilan device (desktop, tablet, mobile)
memakai pola "dispatcher + mixin + komponen per-device + scss bersama + FAB mobile"
yang SUDAH ADA di project ini (acuan: modul sales_order), TANPA menghilangkan detail,
handler, atau fungsi apa pun.
</task_objective>

<referensi_pola>
Baca seperlunya (jangan baca seluruh file bila tidak relevan):
- views/sales/sales_order/view2.vue                  -> dispatcher: data, fetch, permission, modal, fabItems
- views/sales/sales_order/device/view/view2-mixin.js -> props + helper tampilan bersama
- views/sales/sales_order/device/view/view2-desktop.vue | view2-tablet.vue | view2-mobile.vue
- assets/scss/_so-layout.scss                        -> style bersama + "knob" CSS variable
- components/fab_speed_dial.vue                      -> tombol mengambang untuk mobile
- assets/scss/style.scss (baris 13-26)               -> tempat @import layout baru
- routers/<grup>/<modul>.js                          -> import komponen halaman (view / view2)
Modul lain yang sudah memakai pola ini: sales_order_facture, estimation, work_order (sa2/partman2),
work_order_facture. Pilih acuan yang paling dekat dengan modul yang dikerjakan.
</referensi_pola>

<detailed_sequence_of_steps>
1. INVENTARIS dulu (tampilkan sebelum kode). Dari file yang akan diubah, catat:
   a. data + props yang dipakai template
   b. methods, computed, watch
   c. semua pemanggilan API (endpoint + tujuan)
   d. event handler di template (@click/@change -> method)
   e. blok v-if / v-for beserta kondisinya
   f. permission gate ($store.state.permission.*), modal, tombol footer
   g. helper format tampilan (currency, formatDate, label status)
   Tandai mana yang WAJIB ada di semua device.

2. TANYA maksimal 3 hal: (a) prefix class modul (contoh so- / sof- / wo- / wof-),
   (b) bagian yang memang harus beda struktur per device, (c) tabel mana yang di mobile jadi card,
   (d) aksi apa saja yang pindah ke FAB. Bila user tidak menjawab, pakai default pola sales_order
   dan tulis satu baris `ASUMSI: ...`.

3. PENAMAAN (ikuti yang sudah ada, jangan bikin variasi baru):
   - halaman : <modul>/view2.vue  (view.vue lama TETAP disimpan sebagai cadangan)
   - device  : <modul>/device/view/view2-{desktop|tablet|mobile}.vue + view2-mixin.js
   - scss    : assets/scss/_<prefix>-layout.scss, di-@import di style.scss
   - class   : root `view-<prefix>-2`, elemen `<prefix>-*` (contoh: view-so-2, so-area, so-col-left)

4. PEMBAGIAN TANGGUNG JAWAB (inti pola, jangan dilanggar):
   - view2.vue (induk): SEMUA fetch API, data mentah, computed permission/status, modal,
     tombol footer desktop, dan computed `fabItems` untuk mobile.
   - view2-mixin.js   : HANYA props (models + data pendukung) dan helper tampilan murni
     (badge class, label status). DILARANG menaruh fetch/permission di sini.
     JANGAN deklarasikan data() dengan nama sama seperti props (memicu warning Vue).
   - file device      : HANYA markup + <style scoped>. Tanpa axios, tanpa fetch.
     Aksi dikirim ke induk lewat $emit (contoh: @click="$emit('openPriceHistory', v.part.id)").

5. DISPATCHER & VIEWPORT di view2.vue:
   - <component :is="activeView" :models="models" ... @openPriceHistory="openPriceHistory" />
   - satu syncViewport() (default: mobile <= 540px, tablet 541-1032px, desktop > 1032px)
   - bindViewport() di mounted (matchMedia + fallback resize), unbindViewport() di beforeDestroy
   - WAJIB beforeDestroy (Vue 2), BUKAN beforeUnmount
   - bila device butuh data tambahan: tambahkan prop di mixin, jangan ambil data sendiri di device

6. SCSS BERSAMA:
   - hanya style yang IDENTIK antar device; override per device di <style scoped> masing-masing
   - ukuran yang mungkin berbeda antar device lewat CSS variable ("knob") di root class,
     lalu ditimpa di file device (contoh: --so-arc-w, --so-part-thumb-size)
   - daftarkan @import di style.scss + satu komentar penanda modul

7. MOBILE:
   - tabel besar -> card (contoh so-part-card); status/tag memakai side-bar vertikal
   - aksi pindah ke <fab-speed-dial :items="fabItems" />, hanya dirender saat isMobileView
   - fabItems dibangun di induk dan WAJIB memakai aturan permission + status yang SAMA
     dengan tombol footer desktop (jangan beda aturan antar device)

8. HINDARI DUPLIKASI BESAR: bila blok markup identik diulang di 3 file (> 80 baris),
   tawarkan ekstraksi ke komponen bersama di <modul>/device/view/partials/.
   Jangan lakukan tanpa persetujuan user.

9. OUTPUT KODE: satu blok per file, urut dependensi:
   _<prefix>-layout.scss -> style.scss -> view2-mixin.js -> view2-desktop/tablet/mobile.vue
   -> view2.vue -> routers/<grup>/<modul>.js.
   Format wajib: `### FILE: <path relatif>` lalu `CARI:` / `GANTI DENGAN:` untuk file existing,
   isi utuh untuk file baru. Dilarang placeholder, `...`, atau "sisanya sama".

10. VERIFIKASI (wajib, sebelum menutup jawaban): bandingkan INVENTARIS langkah 1 SEBELUM vs
    SESUDAH. Setiap baris yang hilang/berubah harus dijelaskan. Tutup dengan pernyataan eksplisit
    "tidak ada handler/field/API yang hilang" atau daftar pengecualian yang disetujui user.

11. TESTING: 3 lebar layar (desktop >= 1200px, tablet 768-1031px, mobile <= 540px) + checklist:
    semua data tampil, semua tombol berfungsi, modal terbuka, filter/format angka benar,
    permission tersembunyi sesuai role, print/export jalan, tidak ada scroll ganda,
    tidak ada warning Vue di console, resize antar device tidak error.

12. LARANGAN: mengubah endpoint/response API, mengubah nama method existing tanpa alasan,
    menjalankan npm/artisan, menyentuh modul lain, menghapus view.vue lama,
    memakai beforeUnmount di komponen Vue 2.
</detailed_sequence_of_steps>

<jebakan_yang_sudah_terbukti>
- view2-desktop.vue dan view2-tablet.vue modul sales_order memakai beforeUnmount() (hook Vue 3)
  di komponen Vue 2, sehingga listener resize tidak pernah dilepas. Untuk file baru WAJIB
  beforeDestroy(). Jangan menyalin jebakan ini.
- id <linearGradient> pada SVG arc masih generik (soArcGradD) dan dipakai di 3 file device.
  Untuk modul baru pakai id unik ber-prefix (contoh <prefix>ArcGrad) agar tidak bentrok bila
  dua komponen hidup bersamaan (modal/dialog).
- data() di device component tidak boleh memakai nama yang sama dengan props dari mixin.
- Router meng-import halaman secara statis di routers/<grup>/<modul>.js; ganti import
  view -> view2 di file itu, dan biarkan view.vue lama tetap ada untuk rollback cepat.
</jebakan_yang_sudah_terbukti>