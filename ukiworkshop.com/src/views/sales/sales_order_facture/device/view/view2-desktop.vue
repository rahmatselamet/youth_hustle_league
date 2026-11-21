<template>
  <div class="view-sof-2">
    <div class="sof2-cols">
      <!-- ==================== KOLOM KIRI ==================== -->
      <div class="sof2-col-left">

        <!-- BARIS PERTAMA : 2 subkolom berdampingan -->
        <div class="sof2-subcols">

          <!-- SUB KOLOM KIRI : Informasi Faktur -->
          <div class="sof2-subcol sof2-subcol-l">
            <div class="area-box sof2-area">
              <div class="sof2-row">
                <div class="sof2-cell-l">
                  <span class="badge badge-primary sof2-no">{{ models.no || '-' }}</span>
                </div>
                <div class="sof2-cell-r">
                  <p class="sof2-wo-no">{{ models.sales_order && models.sales_order.sales_number || '-' }}</p>
                  <p class="sof2-wo-date mb-0">{{ models.sales_order && models.sales_order.date | formatDate }}</p>
                </div>
              </div>
              <div class="sof2-row">
                <div class="sof2-cell-l sof2-date">Date : {{ models.date | formatDate }}</div>
                <div class="sof2-cell-r sof2-date">Expired Date : {{ models.expired_at | formatDate }}</div>
              </div>
            </div>
          </div>

          <!-- SUB KOLOM KANAN : Arc Progress + Foto / Created By / Nama -->
          <div class="sof2-subcol sof2-subcol-r">
            <div class="area-box sof2-area sof2-area-progress">
              <div class="sof2-row sof2-row3">
                <div class="sof2-cell-l sof2-cell-arc">
                  <div class="sof2-arc-block">
                    <div class="sof2-arc">
                      <svg class="sof2-arc-svg" viewBox="0 0 200 110">
                        <defs>
                          <linearGradient id="sofArcGradD" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" stop-color="#006400" />
                            <stop offset="50%" stop-color="#32cd32" />
                            <stop offset="100%" stop-color="#a8ff78" />
                          </linearGradient>
                        </defs>
                        <path class="sof2-arc-track" d="M 10 100 A 90 90 0 0 1 190 100" />
                        <path class="sof2-arc-fill" d="M 10 100 A 90 90 0 0 1 190 100" :style="{ strokeDasharray: arcLength, strokeDashoffset: arcLength * (100 - paymentPercent) / 100 }" />
                      </svg>
                      <div class="sof2-arc-pct">{{ paymentPercent }}%</div>
                      <div class="sof2-arc-status">{{ statusDisplay }}</div>
                    </div>
                    <div v-if="models.status === 'cancel' && models.cancel_reason" class="sof2-arc-cancel">{{ models.cancel_reason }}</div>
                  </div>
                </div>
                <div class="sof2-cell-r">
                  <div class="sof2-kasir">
                    <div class="sof2-kasir-avatar">
                      <img :src="kasirPhoto" :alt="kasirName" />
                    </div>
                    <div class="sof2-kasir-info">
                      <span class="sof2-kasir-role">Created By</span>
                      <span class="sof2-kasir-name">{{ kasirName }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
        <!-- AREA BERIKUTNYA DI KOLOM KIRI : MENYUSUL -->

      </div>

      <!-- ==================== KOLOM KANAN ==================== -->
      <div class="sof2-col-right">
        <!-- Area payment, subtotal, grand total akan disusulkan -->
      </div>

    </div>
  </div>
</template>

<script>
import sofView2 from './view2-mixin.js';

export default {
  name: 'SalesOrderFactureViewDesktop',
  mixins: [sofView2],
  props: {
    models: { type: Object, default: () => ({}) }
  },
  computed: {
    partman() {
      // partman_detail dari backend dikirim sebagai JSON string,
      // jadi perlu di-parse dulu baru bisa diakses propertinya.
      const raw = this.models.partman_detail;
      if (!raw) return {};
      if (typeof raw === 'string') {
        try {
          return JSON.parse(raw);
        } catch (e) {
          return {};
        }
      }
      return raw;
    },
    kasirPhoto() {
      const p = this.partman;
      const photo = p.photo || null;
      if (!photo || photo === 'null' || photo === '') {
        const gender = String(p.gender || '');
        if (gender === 'L' || gender === 'Male') return '/img/avatars/male.jpeg';
        return '/img/avatars/female.jpeg';
      }
      return photo;
    },
    kasirName() {
      return this.partman.name || '-';
    },
  },
};
</script>
<style scoped>
.view-sof-2 {
  /* ---------- KNOB : foto kasir (desktop) ---------- */
  --sof2-kasir-avatar: 56px;   /* diameter foto kasir */

  /* ---------- KNOB : ARC ukuran ---------- */
  --sof2-arc-pct-size: 24px;
  --sof2-arc-status-size: 12px;
}

/* Override avatar jika diperlukan di desktop */
.view-sof-2 .sof2-kasir-avatar img {
  width: var(--sof2-kasir-avatar, 56px);
  height: var(--sof2-kasir-avatar, 56px);
}
</style>