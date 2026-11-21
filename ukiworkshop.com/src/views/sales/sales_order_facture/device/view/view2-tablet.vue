<template>
  <div class="view-sof-2 view-sof-tablet">
    <div class="sof2-col-left">
      <div class="area-box sof2-area">
        <h6 class="area-title">Tablet View</h6>
        <p>Sales Order Facture Tablet View (placeholder)</p>
      </div>
    </div>
  </div>
</template>

<script>
import sofView2 from './view2-mixin.js';

export default {
  name: 'SalesOrderFactureViewTablet',
  mixins: [sofView2],
  props: {
    models: { type: Object, default: () => ({}) }
  },
};
</script>
