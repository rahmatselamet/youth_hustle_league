<template>
  <div>
    <!-- ============================================================
         DISPATCHER (pengatur tampilan) — mode lihat WORK ORDER
         - desktop >= 1033px   -> view-wo-desktop
         - tablet  541-1032px  -> view-wo-tablet
         - HP      <= 540px    -> view-wo-desktop (SEMENTARA;
                                  fase 3 menyusul -> view-wo-mobile)
         Event dari tampilan child DITERUSKAN otomatis ke container
         role lewat v-on="$listeners".
         Modal VehicleHistory TETAP di sini (cukup 1 untuk semua view).
    ============================================================ -->
    <component
      :is="activeView"
      :models="models"
      :role="role"
      :user_id="user_id"
      v-on="$listeners"
    />

    <b-modal id="VehicleHistoryModal" size="xl" hide-footer hide-header>
      <b-card class="position-relative">
        <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('VehicleHistoryModal')"></i>
        <h5 class="my-4 form-subtitle">Vehicle History</h5>
        <ReportUnitService
          v-if="models.vehicle_detail && models.vehicle_detail.vehicle_number"
          :vehicleNumber="models.vehicle_detail.vehicle_number"
          :fromViewWo="true"
          @close="$bvModal.hide('VehicleHistoryModal')"
        />
      </b-card>
    </b-modal>
  </div>
</template>
<script>
import ReportUnitService from '@/views/report/unit_service/index.vue';
import ViewWoDesktop from './device/view/view2-desktop.vue';
import ViewWoTablet from './device/view/view2-tablet.vue';
import ViewWoMobile from './device/view/view2-mobile.vue';

export default {
  name: 'ViewWo',
  components: {
    ReportUnitService,
    ViewWoMobile,
    ViewWoDesktop,
    ViewWoTablet,
  },
  props: {
    models: { type: Object },
    role: { type: String, default: 'service_advisor' },
    user_id: { type: Number, default: 0 },
  },
  data() {
    return {
      // ==== RESPONSIVE : deteksi lebar layar (pola estimation) ====
      isTabletView: false,     // 541 - 1032 px
      isMobileView: false,     // <= 540 px (fase 3)
      viewportQueries: null,
      viewportHandler: null,
    };
  },
  computed: {
    activeView() {
      // Fase 2 : tablet pakai view tablet, sisanya desktop
      // (mobile masih desktop sampai fase 3)
      if (this.isTabletView) return 'ViewWoTablet';
      if (this.isMobileView) return 'ViewWoMobile';
      return 'ViewWoDesktop';
    },
  },
  mounted() {
    this.bindViewport();
  },
  beforeDestroy() {
    this.unbindViewport();
  },
  methods: {
    syncViewport() {
      const width = typeof window !== 'undefined' ? window.innerWidth : 999;
      this.isMobileView = width <= 540;
      this.isTabletView = width > 540 && width <= 1032;
    },
    bindViewport() {
      if (typeof window === 'undefined') return;
      this.syncViewport();
      if (window.matchMedia) {
        this.viewportQueries = [
          window.matchMedia('(max-width: 1032px)'),
          window.matchMedia('(max-width: 540px)'),
        ];
        this.viewportQueries.forEach((q) => {
          if (q.addEventListener) q.addEventListener('change', this.syncViewport);
          else q.addListener(this.syncViewport);
        });
        return;
      }
      this.viewportHandler = this.syncViewport;
      window.addEventListener('resize', this.viewportHandler);
    },
    unbindViewport() {
      if (this.viewportQueries) {
        this.viewportQueries.forEach((q) => {
          if (q.removeEventListener) q.removeEventListener('change', this.syncViewport);
          else q.removeListener(this.syncViewport);
        });
        this.viewportQueries = null;
      } else if (this.viewportHandler) {
        window.removeEventListener('resize', this.viewportHandler);
        this.viewportHandler = null;
      }
    },
  },
}
</script>