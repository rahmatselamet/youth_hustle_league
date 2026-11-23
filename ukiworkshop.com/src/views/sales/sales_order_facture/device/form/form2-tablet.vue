<template>
  <div class="view-sof-2 view-sof-form view-sof-form-tablet">
    <!-- ============================================================
         TEMPLATE TABLET — MASIH KOSONG (tahap pondasi)
         ------------------------------------------------------------
         Semua data & aksi SUDAH tersedia lewat form2-mixin.js :
           props   : models, isEdit, discountMap,
                     showForceLimitToggle, branchLimits
           computed: soDetail, sofCustomer, statusDisplay,
                     statusBadgeClass, cloudBackground, weatherIcon
           method  : searchSalesOrder(), onDateChange(),
                     onQtyChange(k), openDiscountModal(k),
                     openVoucherModal(), removeDiscount(key),
                     removeItem(k), openPriceHistory(partId),
                     partOf(v), partIdOf(v), hasPartDiscount(id)
         Isi mengikuti pola form2-desktop.vue saat siap.
         ============================================================ -->
  </div>
</template>

<script>
import sofForm2 from './form2-mixin.js';

export default {
  name: 'SalesOrderFactureFormTablet',
  mixins: [sofForm2],
};
</script>

<style scoped>
/* KNOB TABLET (nanti) : override ukuran font / padding / tinggi info-5
   dan lebar kolom, mengikuti pola view2-tablet.vue. */
</style>
