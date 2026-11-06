<template>
  <div class="view-so-2 wo-r-wrap view-so-mobile">
    <!-- Mobile view: akan diisi nanti -->
    <fab-speed-dial v-if="true" :items="[]" />
  </div>
</template>

<script>
import salesOrderView2 from './view2-mixin.js';
import FabSpeedDial from '@/components/fab_speed_dial.vue';

export default {
  name: 'SalesOrderViewMobile',
  mixins: [salesOrderView2],
  components: { FabSpeedDial },
  data() {
    return { activeTab: 'details' };
  },
}
</script>
<style scoped>
.view-so-mobile { }
</style>