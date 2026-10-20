<template>
  <div class="view-wof-2">
    <!-- ============================================================
         DESKTOP (>= 1033px) — mode lihat WORK ORDER FACTURE
         2 KOLOM : kiri 55% | kanan 45% (menyusul)
         DI DALAM KOLOM KIRI ada 2 AREA berdampingan :
           - AREA kiri  = FACTURE INFORMATION (baris 1 + baris 2)
           - AREA kanan = ARC progress + foto kasir (role & nama)
    ============================================================= -->
    <div class="wof2-cols">

      <!-- ==================== KOLOM KIRI : 55% ==================== -->
      <div class="wof2-col-left">

        <!-- ===== 2 AREA BERDAMPINGAN : kiri | kanan ===== -->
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
            <!-- AREA BERIKUTNYA DI SUB KOLOM KIRI : MENYUSUL -->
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
                      <!-- STATUS : DI DALAM arc, rata bawah di bawah persentase -->
                      <div class="wof2-arc-status">{{ models.status_display || '-' }}</div>
                    </div>
                    <!-- ALASAN CANCEL : tetap di bawah arc (di luar) -->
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

            </div>
            <!-- AREA BERIKUTNYA DI SUB KOLOM KANAN : MENYUSUL -->
          </div>

        </div>
        <!-- /2 area berdampingan -->
        <!-- ===== BARIS BARU : VEHICLE PIC (kiri) + CUSTOMER/PIC info-5 (kanan) ===== -->
        <!-- rangka .wo-row-up dipakai ulang dari WO : vehicle 40% | info 60% -->
        <div class="wo-row-up wof2-row-veh">
          <vehicle-pic :models="vehiclePicModels" @open-history="openVehicleHistoryModal" />

          <div class="wo-info wof2-wo-info">
            <!-- ATAS : area kosong -> judul (mengisi sisa ruang di atas info-5) -->
            <div class="area-box wof2-cust-title">
              <h6 class="area-title">Customer Information</h6>
            </div>

            <div class="info-5 wof2-info5">
              <div
                class="area-box area-box-info-5"
                :style="{ backgroundImage: 'url(' + cloudBackground + ')' }"
              >
                <div class="wo-info5-weather">
                  <img :src="weatherIcon" alt="Weather" />
                </div>
                <div class="wo-info5-overlay"></div>
                <div class="wo-info5-content" v-if="factureCustomer && factureCustomer.name">
                  <div class="wo-info5-customer">
                    <div class="wo-info5-avatar">
                      <img src="/img/user.png" alt="Customer" />
                    </div>
                    <div class="wo-info5-nama">
                      <p class="wo-info5-name">{{ factureCustomer.name }}</p>
                      <p class="wo-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ factureCustomer.phone }}</p>
                      <p class="wo-info5-line"><i class="fa fa-user text-muted"></i> PIC : {{ picName }} | {{ picPhone }}</p>
                    </div>
                  </div>
                  <div class="wo-info5-address">
                    <i class="fa fa-map-marker text-danger"></i>
                    <span>
                      {{ factureCustomer.address }}<br>
                      <template v-if="factureCustomer.city && factureCustomer.province">
                        {{ factureCustomer.city.name }} - {{ factureCustomer.province.name }}
                      </template>
                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /baris vehicle -->

        <!-- MODAL : Vehicle History (lokal di file ini, pola WO) -->
        <b-modal id="WofVehicleHistoryModal" size="xl" hide-footer hide-header>
          <b-card class="position-relative">
            <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('WofVehicleHistoryModal')"></i>
            <h5 class="my-4 form-subtitle">Vehicle History</h5>
            <ReportUnitService
              v-if="vehicleNumber"
              :vehicleNumber="vehicleNumber"
              :fromViewWo="true"
              @close="$bvModal.hide('WofVehicleHistoryModal')"
            />
          </b-card>
        </b-modal>
        <!-- AREA LAIN (full width) DI KOLOM KIRI : MENYUSUL -->

      </div>
      <!-- /kiri 55% -->

      <!-- ==================== KOLOM KANAN : 45% ==================== -->
      <div class="wof2-col-right">
        <!-- MENYUSUL -->
      </div>
      <!-- /kanan 45% -->

    </div>
  </div>
</template>

<script>
import VehiclePic from '@/components/vehicle_pic.vue';
import ReportUnitService from '@/views/report/unit_service/index.vue';

export default {
  name: 'ViewWofDesktop',
  components: {
    VehiclePic,
    ReportUnitService,
  },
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
    vehiclePicModels() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return {
        vehicle_detail: wod.vehicle_detail || {},
        odometer_in: wod.odometer_in,
      };
    },
    // ---- CUSTOMER info-5 : relasi milik Facture, fallback ke snapshot WO ----
    factureCustomer() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return this.models.customer || wod.customer_detail || {};
    },
    // ---- PIC : kolom work_orders, adanya di dalam work_order_detail ----
    picName() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return wod.pic_name || '-';
    },
    picPhone() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return wod.pic_phone || '-';
    },
    vehicleNumber() {
      const wod = (this.models && this.models.work_order_detail) || {};
      return (wod.vehicle_detail && wod.vehicle_detail.vehicle_number) || '';
    },
    // ---- BACKGROUND AWAN + ICON CUACA (salinan view2-mixin.js WO) ----
    cloudBackground() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10) return '/img/cloud/morning.png';
      else if (hour >= 10 && hour < 15) return '/img/cloud/noon.png';
      else if (hour >= 15 && hour < 18) return '/img/cloud/evening.png';
      else return '/img/cloud/night.png';
    },
    weatherIcon() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10) return '/img/icon/cloud.png';
      else if (hour >= 10 && hour < 17) return '/img/icon/day_mode.png';
      else return '/img/icon/cloudy_night.png';
    },
  },
  methods: {
    openVehicleHistoryModal() {
      this.$bvModal.show('WofVehicleHistoryModal');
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
  /* ---------- KNOB : 2 area berdampingan di kolom kiri ---------- */
  --wof2-subcol-l-grow: 1;     /* bobot lebar area kiri  */
  --wof2-subcol-r-grow: 1;     /* bobot lebar area kanan */

  /* ---------- KNOB : ARC ---------- */
  --wof2-arc-w: 160px;         /* lebar arc (tinggi ikut rasio viewBox) */
  --wof2-arc-track-w: 14px;    /* tebal garis arc */
  --wof2-arc-track-bg: rgba(185, 77, 31, 0.15);
  --wof2-arc-pct-size: 24px;   /* ukuran tulisan persen */
  --wof2-arc-status-size: 13px;

  /* ---------- KNOB : foto kasir ---------- */
  --wof2-kasir-avatar: 56px;   /* diameter foto kasir */
  --wof2-info5-pct: 65;        /* porsi tinggi info-5 thd kolom wo-info (SATUAN: angka 0-100, tanpa %). Area judul otomatis = 100 - nilai ini */
  --wof2-info5-min: 220px;     /* pengaman: info-5 tidak boleh lebih pendek dari ini */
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
   2 AREA BERDAMPINGAN DI DALAM KOLOM KIRI (kiri | kanan)
   ============================================================= */
.wof2-subcols {
  display: flex;
  flex-direction: row;
  align-items: stretch;
  gap: var(--wof2-area-gap, 12px);
  min-width: 0;
  box-sizing: border-box;
}
.wof2-subcol {
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: var(--wof2-area-gap, 12px);
}
.wof2-subcol-l {
  flex: var(--wof2-subcol-l-grow, 1) 1 0;
}
.wof2-subcol-r {
  flex: var(--wof2-subcol-r-grow, 1) 1 0;
}
/* kotak area ikut tinggi area yang paling tinggi (rata atas-bawah) */
.wof2-subcol > .wof2-area {
  flex: 1 1 auto;
}
/* isi area kanan (arc + foto) dipusatkan secara vertikal */
.wof2-area.wof2-area-progress {
  justify-content: center;
}
/* area kanan : arc & foto berdampingan; kalau ruang sempit foto turun
   baris (wrap) supaya tidak saling dorong */
.wof2-area-progress .wof2-row3 {
  flex-wrap: wrap;
  justify-content: center;
  row-gap: 10px;
}
/* area kiri : tanggal/WO boleh turun baris kalau ruang sempit */
.wof2-subcol-l .wof2-row {
  flex-wrap: wrap;
  row-gap: 4px;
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
/* STATUS : di DALAM arc, diabsolutkan rata bawah di bawah persentase.
   Dasar setengah lingkaran (chord) berada di y=100/110 => ±9% dari bawah,
   jadi bottom:8% membuat teks nempel rapi di dasar busur. */
.wof2-arc-status {
  position: absolute;
  left: 50%;
  bottom: 8%;                 /* KNOB : jarak status dari dasar arc */
  transform: translateX(-50%);
  width: 88%;                 /* batas lebar teks agar tidak keluar busur */
  font-size: var(--wof2-arc-status-size, 13px);
  font-weight: 700;
  text-align: center;
  line-height: 1.1;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  pointer-events: none;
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

/* BARIS VEHICLE FACTURE : pakai rangka global WO (.wo-row-up = 40% | 60%).
   min-height global 400px dibatalkan supaya baris ikut isi (arc/kasir di atas
   yang menentukan tinggi kolom kiri). */
.view-wof-2 .wof2-row-veh {
  min-height: 0;
  max-height: none;
  margin-top: var(--wof2-area-gap, 12px);
}
/* KOLOM wo-info di baris vehicle : flex vertikal.
   Judul (atas) + info-5 (bawah, rata bawah) berbagi tinggi kolom
   sesuai knob --wof2-info5-pct. flex-basis 0 + grow proporsional =
   pembagian PERSIS mengikuti persen, bukan sekadar sisa ruang. */
.view-wof-2 .wof2-row-veh .wo-info.wof2-wo-info {
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  gap: var(--wof2-area-gap, 12px);
  align-self: stretch;
  min-height: 0;
  min-width: 0;
}
/* ATAS : area judul — porsi = 100 - info5-pct. Menimpa height:100% global. */
.view-wof-2 .wof2-cust-title {
  flex: calc(100 - var(--wof2-info5-pct, 65)) 1 0;
  min-height: 0;
  min-width: 0;
  height: auto;
  padding: var(--wof2-area-pad, 12px 14px);
  justify-content: flex-start;
  overflow: hidden;
}
.view-wof-2 .wof2-cust-title .area-title {
  margin: 0;
}
/* BAWAH : info-5 rata bawah — porsi = info5-pct. */
.view-wof-2 .wof2-info5 {
  width: 100%;
  flex: var(--wof2-info5-pct, 65) 1 0;
  min-height: var(--wof2-info5-min, 220px);
  min-width: 0;
  display: flex;
  flex-direction: column;
  padding: 0;
}
.view-wof-2 .wof2-info5 .area-box-info-5 {
  height: 100%;
  min-height: 0;
  flex: 1 1 auto;
}

/* SAMAKAN ukuran gambar vehicle dengan WO desktop.
   (Pola specificity sama seperti WO : .view-xxx .vehicle-pic 0-3-0
    menang atas scoped component 0-2-0, tidak bocor ke halaman lain.) */
.view-wof-2 .vehicle-pic {
  --veh-img-h: 200px;
  --veh-img-out: 0.54;
  --veh-card-h: 300px;
}
</style>