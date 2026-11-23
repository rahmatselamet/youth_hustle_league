<template>
  <div class="view-sof-2 view-sof-form view-sof-form-mobile">
    <!-- ============================================================
         TEMPLATE MOBILE — MASIH KOSONG (tahap pondasi)
         ------------------------------------------------------------
         FAB (Save / Back) SUDAH disediakan di form2.vue saat
         isMobileView = true, jadi tombol aksi tetap ada walau
         template device ini belum diisi.
         Props / computed / method yang tersedia = sama seperti
         form2-tablet.vue (lihat form2-mixin.js).
         ============================================================ -->
  </div>
</template>

<script>
import sofForm2 from './form2-mixin.js';

export default {
  name: 'SalesOrderFactureFormMobile',
  mixins: [sofForm2],
};
</script>

<style scoped>
/* KNOB MOBILE (nanti) : override ukuran font / padding / radius,
   mengikuti pola view2-mobile.vue. */
</style>
