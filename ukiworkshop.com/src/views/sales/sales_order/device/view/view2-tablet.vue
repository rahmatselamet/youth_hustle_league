<template>
  <div class="view-so-2 view-so-tablet">
    <!-- Tablet view: akan diisi nanti -->
  </div>
</template>

<script>
import salesOrderView2 from './view2-mixin.js';

export default {
  name: 'SalesOrderViewTablet',
  mixins: [salesOrderView2],
  data() {
    return { activeTab: 'details' };
  },
}
</script>
<style scoped>
.view-so-tablet { }
</style>