<template>
  <div class="view-wof-2 wo-r-wrap view-wof-mobile">

    <!-- ============================================================
         1. SUBCOLS (MOBILE : ditumpuk vertikal)
           baris 1 = wof2-subcol-l  (Facture Information)
           baris 2 = wof2-subcol-r  (Progress + Foto Kasir)
    ============================================================ -->
    <div class="wof2-subcols">

      <!-- ============ AREA KIRI : FACTURE INFORMATION ============ -->
      <div class="wof2-subcol wof2-subcol-l">
        <div class="area-box wof2-area">

          <!-- BARIS 1 : No facture (kiri) | No WO + tipe WO (kanan) -->
          <div class="wof2-row">
            <div class="wof2-cell-l">
              <span class="badge badge-primary wof2-no">{{ models.no || '-' }}</span>
            </div>
            <div class="wof2-cell-r">
              <p class="wof2-wo-no">{{ (models.work_order_detail && models.work_order_detail.no) || '-' }}</p>
              <p class="wof2-wo-type">{{ (models.work_order_detail && models.work_order_detail.type) || '-' }}</p>
            </div>
          </div>

          <!-- BARIS 2 : Tanggal facture (kiri) | Expired (kanan) -->
          <div class="wof2-row">
            <div class="wof2-cell-l wof2-date">Date : {{ models.date | formatDate }}</div>
            <div class="wof2-cell-r wof2-date">Expired Date : {{ models.expired_at | formatDate }}</div>
          </div>

        </div>
      </div>

      <!-- ============ AREA KANAN : PROGRESS + FOTO KASIR ============ -->
      <div class="wof2-subcol wof2-subcol-r">
        <div class="area-box wof2-area wof2-area-progress">

          <!-- BARIS : ARC progress + status (kiri) | foto kasir (kanan) -->
          <div class="wof2-row wof2-row3">
            <!-- KIRI : arc setengah lingkaran + persentase di tengah -->
            <div class="wof2-cell-l wof2-cell-arc">
              <div class="wof2-arc-block">
                <div class="wof2-arc">
                  <svg class="wof2-arc-svg" viewBox="0 0 200 110">
                    <defs>
                      <linearGradient id="wofArcGradM" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#006400" />
                        <stop offset="50%" stop-color="#32cd32" />
                        <stop offset="100%" stop-color="#a8ff78" />
                      </linearGradient>
                    </defs>
                    <path class="wof2-arc-track" d="M 10 100 A 90 90 0 0 1 190 100" />
                    <path
                      class="wof2-arc-fill"
                      d="M 10 100 A 90 90 0 0 1 190 100"
                      :style="{
                        strokeDasharray: arcLength,
                        strokeDashoffset: arcLength * (100 - paymentPercent) / 100
                      }"
                    />
                  </svg>
                  <div class="wof2-arc-pct">{{ paymentPercent }}%</div>
                  <div class="wof2-arc-status">{{ models.status_display || '-' }}</div>
                </div>
                <div
                  v-if="models.status === 'cancel' && models.cancel_reason"
                  class="wof2-arc-cancel"
                >{{ models.cancel_reason }}</div>
              </div>
            </div>

            <!-- KANAN : foto kasir + role + nama -->
            <div class="wof2-cell-r">
              <div class="wof2-kasir">
                <div class="wof2-kasir-avatar">
                  <img :src="kasirPhoto" :alt="kasirName" @error="kasirPhotoError = true" />
                </div>
                <div class="wof2-kasir-info">
                  <span class="wof2-kasir-role">{{ kasirRoleName }}</span>
                  <span class="wof2-kasir-name">{{ kasirName }}</span>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>

    <!-- ============================================================
         2. TAB BAR
    ============================================================ -->
    <div class="wof2-tab-bar">
      <button type="button" class="wof2-tab-btn" :class="{ 'is-active': activeTab === 'details' }" @click="activeTab = 'details'">
        Details
      </button>
      <button type="button" class="wof2-tab-btn" :class="{ 'is-active': activeTab === 'payment' }" @click="activeTab = 'payment'">
        Payment
      </button>
    </div>

  </div>
</template>

<script>
import wofView2 from './view2-mixin.js';
import FabSpeedDial from '@/components/fab_speed_dial.vue';

export default {
  name: 'ViewWofMobile',
  mixins: [wofView2],
  components: {
    FabSpeedDial,
  },
  data() {
    return {
      activeTab: 'details',
    };
  },
  methods: {
    openPaymentArea() {
      this.activeTab = 'payment';
      wofView2.methods.openPaymentArea.call(this);
    },
    openViewPaymentArea(row) {
      this.activeTab = 'payment';
      wofView2.methods.openViewPaymentArea.call(this, row);
    },
  },
};
</script>

<style scoped>
.view-wof-mobile {
  --wof2-arc-w: 130px;
  --wof2-info5-min: 180px;
  --wof2-info5-avatar: 52px;
  --wof2-info5-name-size: 14px;
  --wof2-info5-line-size: 11px;
  --wof2-info5-address-size: 10px;
  --wof2-issue-min: 160px;
  --wof2-service-maxh: 260px;
  --wof2-parts-maxh: 260px;
  --wof2-table-font: 12px;
}

/* subcols ditumpuk vertikal (baris 1 = l, baris 2 = r) */
.view-wof-mobile .wof2-subcols {
  flex-direction: column;
  gap: 10px;
}

.view-wof-mobile .wof2-subcol-l,
.view-wof-mobile .wof2-subcol-r {
  flex: 1 1 auto;
  width: 100%;
}

/* row-veh: vehicle-pic & wo-info sejajar (lebih kecil) */
.view-wof-mobile .wo-row-up.wof2-row-veh {
  flex-wrap: nowrap;
  gap: 0;
}
.view-wof-mobile .wo-row-up.wof2-row-veh .wo-vehicle-pic {
  width: 40%;
  flex: 0 0 40%;
}
.view-wof-mobile .wo-row-up.wof2-row-veh .wo-info.wof2-wo-info {
  width: 60%;
  flex: 1 1 60%;
}
.view-wof-mobile .vehicle-pic {
  --veh-img-h: 90px;
  --veh-card-h: 220px;
}

/* tab bar */
.view-wof-mobile .wof2-tab-bar {
  display: flex;
  gap: 8px;
  margin: 10px 0;
}
.view-wof-mobile .wof2-tab-btn {
  flex: 1 1 0;
  padding: 8px 10px;
  border: none;
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.6);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  font-weight: 600;
  cursor: pointer;
}
.view-wof-mobile .wof2-tab-btn.is-active {
  background: var(--uki-brand, rgba(185, 77, 31, 0.8));
  color: #ffffff;
}

/* col-right full width */
.view-wof-mobile .wof2-col-right {
  width: 100%;
  max-width: 100%;
}
</style>