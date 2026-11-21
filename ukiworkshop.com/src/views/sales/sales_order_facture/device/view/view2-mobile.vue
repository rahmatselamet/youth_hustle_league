<template>
  <div class="view-sof-2 view-sof-mobile">
    <div class="area-box sof2-area">
      <h6 class="area-title">Mobile View</h6>
      <p>Sales Order Facture Mobile View (placeholder)</p>
    </div>
  </div>
</template>

<script>
import sofView2 from './view2-mixin.js';

export default {
  name: 'SalesOrderFactureViewMobile',
  mixins: [sofView2],
  props: {
    models: { type: Object, default: () => ({}) }
  },
};
</script>
