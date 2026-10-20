<template>
  <div class="view-wof-2">
    <!-- ============================================================
         DESKTOP (>= 1033px) — mode lihat WORK ORDER FACTURE
         2 KOLOM : kiri 60% (5 area) | kanan 40% (menyusul)
         AREA 1 = FACTURE INFORMATION (3 baris) — sudah diisi.
    ============================================================= -->
    <div class="wof2-cols">

      <!-- ==================== KOLOM KIRI : 60% ==================== -->
      <div class="wof2-col-left">

        <!-- ============ AREA 1 : FACTURE INFORMATION ============ -->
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

          <!-- BARIS 3 : ARC progress + status (kiri) | foto kasir (kanan) -->
          <div class="wof2-row wof2-row3">
            <!-- KIRI : arc setengah lingkaran + persentase di tengah -->
            <div class="wof2-cell-l wof2-cell-arc">
              <div class="wof2-arc-block">
                <div class="wof2-arc">
                  <svg class="wof2-arc-svg" viewBox="0 0 200 110">
                    <defs>
                      <linearGradient id="wofArcGradD" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#006400" />
                        <stop offset="50%" stop-color="#32cd32" />
                        <stop offset="100%" stop-color="#a8ff78" />
                      </linearGradient>
                    </defs>
                    <!-- TRACK (abu, penuh) -->
                    <path
                      class="wof2-arc-track"
                      d="M 10 100 A 90 90 0 0 1 190 100"
                    />
                    <!-- ISI (hijau, mengikuti persentase bayar) -->
                    <path
                      class="wof2-arc-fill"
                      d="M 10 100 A 90 90 0 0 1 190 100"
                      :style="{
                        strokeDasharray: arcLength,
                        strokeDashoffset: arcLength * (100 - paymentPercent) / 100
                      }"
                    />
                  </svg>
                  <!-- PERSENTASE : tepat di tengah setengah lingkaran -->
                  <div class="wof2-arc-pct">{{ paymentPercent }}%</div>
                </div>
                <!-- STATUS + alasan cancel : tepat di bawah persentase -->
                <div class="wof2-arc-status">{{ models.status_display || '-' }}</div>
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
                  <img
                    :src="kasirPhoto"
                    :alt="kasirName"
                    @error="kasirPhotoError = true"
                  />
                </div>
                <div class="wof2-kasir-info">
                  <span class="wof2-kasir-role">{{ kasirRoleName }}</span>
                  <span class="wof2-kasir-name">{{ kasirName }}</span>
                </div>
              </div>
            </div>
          </div>
          <!-- /AREA 1 -->
        </div>

        <!-- AREA 2 - 5 : MENYUSUL -->

      </div>
      <!-- /kiri 60% -->

      <!-- ==================== KOLOM KANAN : 40% ==================== -->
      <div class="wof2-col-right">
        <!-- MENYUSUL -->
      </div>
      <!-- /kanan 40% -->

    </div>
  </div>
</template>

<script>
export default {
  name: 'ViewWofDesktop',
  props: {
    models: { type: Object, default: () => ({}) },
    // daftar role (di-fetch di container view2.vue) utk resolve role_id -> name
    roles: { type: Array, default: () => [] },
  },
  data() {
    return {
      kasirPhotoError: false,   // photo error -> fallback male/female.jpeg
    };
  },
  computed: {
    kasir() {
      return this.models.kasir_detail || {};
    },
    kasirName() {
      return this.kasir.name || '-';
    },
    // photo kasir ; kalau kosong/error -> ikut gender (pola dashboard.vue)
    kasirPhoto() {
      if (!this.kasirPhotoError && this.kasir.photo) return this.kasir.photo;
      if (this.kasir.gender === 'L' || this.kasir.gender === 'Male') {
        return '/img/avatars/male.jpeg';
      }
      return '/img/avatars/female.jpeg';
    },
    // role_id (snapshot user) -> nama role dari master role
    kasirRoleName() {
      const found = (this.roles || []).find(
        r => Number(r.id) === Number(this.kasir.role_id)
      );
      return found ? found.name : '-';
    },
    // persentase bayar = total_payment / grand_total (0 s/d 100, dibulatkan)
    paymentPercent() {
      const total = Number(this.models.grand_total) || 0;
      const paid = Number(this.models.total_payment) || 0;
      if (total <= 0) return 0;
      return Math.min(100, Math.max(0, Math.round((paid / total) * 100)));
    },
    // keliling setengah lingkaran r=90  ->  pi * 90
    arcLength() {
      return Math.PI * 90;
    },
  },
};
</script>

<style scoped>
/* =============================================================
   DESKTOP WORK ORDER FACTURE — KHUSUS halaman ini (root .view-wof-2)
   Layout 2 kolom (kiri 60% | kanan 40%) + AREA 1 Facture Info.
   Semua nilai pakai variabel/knob supaya gampang di-adjust.
   ============================================================= */
.view-wof-2 {
  width: 100%;
  box-sizing: border-box;

  /* ---------- KNOB : lebar 2 kolom ---------- */
  --wof2-left-w: 55%;
  --wof2-right-w: 45%;
  --wof2-col-gap: 12px;        /* jarak antar kolom */
  --wof2-area-gap: 12px;       /* jarak antar area (di kolom) */
  --wof2-area-pad: 12px 14px;  /* padding dalam area-box */

  /* ---------- KNOB : ARC ---------- */
  --wof2-arc-w: 150px;         /* lebar arc (tinggi ikut rasio viewBox) */
  --wof2-arc-track-w: 14px;    /* tebal garis arc */
  --wof2-arc-track-bg: rgba(185, 77, 31, 0.15);
  --wof2-arc-pct-size: 30px;   /* ukuran tulisan persen */
  --wof2-arc-status-size: 14px;

  /* ---------- KNOB : foto kasir ---------- */
  --wof2-kasir-avatar: 56px;   /* diameter foto kasir */
}

/* ----- KERANGKA 2 KOLOM ----- */
.wof2-cols {
  display: flex;
  flex-direction: row;
  align-items: stretch;
  gap: var(--wof2-col-gap, 12px);
  width: 100%;
  box-sizing: border-box;
}
.wof2-col-left {
  width: var(--wof2-left-w, 60%);
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: var(--wof2-area-gap, 12px);
}
.wof2-col-right {
  width: var(--wof2-right-w, 40%);
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: var(--wof2-area-gap, 12px);
}

/* ----- AREA BOX (menimpa height:100% global -> ikut isi) ----- */
.wof2-area {
  height: auto;
  padding: var(--wof2-area-pad, 12px 14px);
  justify-content: flex-start;
}

/* =============================================================
   3 BARIS AREA 1
   ============================================================= */
.wof2-row {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  min-width: 0;
  box-sizing: border-box;
}
/* pemisah baris (dashed, sama nuansa dengan footer WO/estimation) */
.wof2-row + .wof2-row {
  margin-top: 8px;
  padding-top: 8px;
  border-top: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
}

/* sel kiri : isi rata kiri */
.wof2-cell-l {
  flex: 1 1 auto;
  min-width: 0;
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: flex-start;
  text-align: left;
}
/* sel kanan : isi rata kanan (tumpukan vertikal) */
.wof2-cell-r {
  flex: 0 0 auto;
  min-width: 0;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  justify-content: center;
  text-align: right;
}

/* --- BARIS 1 --- */
.wof2-no {
  font-size: 16px;
  font-weight: 700;
  padding: 6px 14px;
  white-space: nowrap;
}
.wof2-wo-no {
  margin: 0;
  font-size: 16px;
  font-weight: 700;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 100%;
}
.wof2-wo-type {
  margin: 2px 0 0 0;
  font-size: 13px;
  font-weight: 600;
  color: #888;
}

/* --- BARIS 2 --- */
.wof2-date {
  font-size: 14px;
  font-weight: 600;
  white-space: nowrap;
}

/* =============================================================
   BARIS 3 KIRI : ARC SETENGAH LINGKARAN
   - SVG : viewBox 200x110, setengah lingkaran r=90 (M 10 100 A 90 90 0 0 1 190 100)
   - Persentase diabsolutkan DI TENGAH busur
   - status + cancel_reason di bawah persentase (mengikuti blok arc)
   ============================================================= */
.wof2-row3 .wof2-cell-arc {
  justify-content: center;      /* arc dipusatkan di kolom kiri */
}
.wof2-arc-block {
  width: var(--wof2-arc-w, 200px);
  max-width: 100%;
  text-align: center;
}
.wof2-arc {
  position: relative;
  width: 100%;
}
.wof2-arc-svg {
  display: block;
  width: 100%;
  height: auto;
}
.wof2-arc-track {
  fill: none;
  stroke: var(--wof2-arc-track-bg, rgba(185, 77, 31, 0.15));
  stroke-width: var(--wof2-arc-track-w, 14);
  stroke-linecap: round;
}
.wof2-arc-fill {
  fill: none;
  stroke: url(#wofArcGradD);     /* gradasi hijau (spt status bar WO) */
  stroke-width: var(--wof2-arc-track-w, 14);
  stroke-linecap: round;
  transition: stroke-dashoffset 0.6s ease;
}
/* PERSENTASE : pas di tengah setengah lingkaran */
.wof2-arc-pct {
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
  font-size: var(--wof2-arc-pct-size, 30px);
  font-weight: 700;
  line-height: 1;
  white-space: nowrap;
  pointer-events: none;
}
/* STATUS di bawah persentase */
.wof2-arc-status {
  margin-top: 2px;
  font-size: var(--wof2-arc-status-size, 13px);
  font-weight: 700;
  overflow-wrap: break-word;
  word-break: break-word;
}
.wof2-arc-cancel {
  margin-top: 2px;
  font-size: 11px;
  font-weight: 600;
  color: #d60000;
  overflow-wrap: break-word;
  word-break: break-word;
}

/* =============================================================
   BARIS 3 KANAN : FOTO KASIR (lingkaran) | role (atas) + nama (bawah)
   ============================================================= */
.wof2-kasir {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 10px;
  min-width: 0;
}
.wof2-kasir-avatar img {
  width: var(--wof2-kasir-avatar, 64px);
  height: var(--wof2-kasir-avatar, 64px);
  border-radius: 50%;
  object-fit: cover;
  display: block;
  background: rgba(255, 255, 255, 0.6);
  border: 2px solid #ffffff;
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.15);
}
.wof2-kasir-info {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  min-width: 0;
  text-align: left;
}
.wof2-kasir-role {
  font-size: 11px;
  font-weight: 500;
  color: #888;
  line-height: 1.2;
}
.wof2-kasir-name {
  font-size: 14px;
  font-weight: 700;
  line-height: 1.3;
  overflow-wrap: break-word;
  word-break: break-word;
}
</style>