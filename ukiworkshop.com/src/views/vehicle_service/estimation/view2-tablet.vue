<template>
  <div class="view-estimation-2 est2-responsive est2-tablet">
    <!-- ============================================================
         BAGIAN ATAS : section & isi SAMA dengan desktop
         (icon, img, caption, plate, odo, engine, customer dipertahankan)
         hanya POSITIONING diatur ulang utk tablet :
           baris 1 = info-1 | info-2 | info-3   (15% : 15% : 70%)
           baris 2 = wo-vehicle-pic (60%) | info-4 (40%) — tinggi sama
           baris 3 = info-5 (100%)
    ============================================================ -->

    <!-- ---------- BARIS 1 : info-1 | info-2 | info-3 ---------- -->
    <div class="est2t-row1">
      <div class="info-1">
        <div class="area-box area-box-type">
          <div class="type-badge">
            <span class="type-abbr-info1">{{ helpers.typeAbbr }}</span>
            <span class="type-full-info1">{{ models.type }}</span>
          </div>
        </div>
      </div>
      <div class="info-2">
        <div class="area-box area-box-type">
          <div class="type-badge">
            <span class="type-full-info2"><i class="fa fa-user"></i> Estimator</span>
            <span class="type-abbr-info2">{{ models.created_by ? models.created_by.name : '-' }}</span>
          </div>
        </div>
      </div>
      <div class="info-3">
        <div class="area-box">
          <!-- KOLOM KIRI : No + Date of Receive Car -->
          <div class="info-3-left">
            <div class="badge badge-primary info-3-no">{{ models.no }}</div>
            <div class="info-3-date">
              <p class="info-3-date-title">Date of Receive Car</p>
              <p class="info-3-date-val">{{ models.submission_date | formatDate }}</p>
            </div>
          </div>
          <!-- KOLOM KANAN : judul halaman + estimation date / expire date -->
          <div class="info-3-right">
            <div class="area-title-info-3">{{ $route.meta.label }}</div>
            <div class="input-group align-items-center info-3-dates" style="justify-content: flex-end; text-align: right;">
              <div class="group-item">
                <p class="input-title">Estimation Date</p>
                <p>{{ models.date | formatDate }}</p>
              </div>
              <div class="separator text-muted">
                /
              </div>
              <div class="group-item">
                <p class="input-title">Expire Date</p>
                <p>{{ models.expired_at | formatDate }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ---------- BARIS 2 : wo-vehicle-pic (60%) | info-4 (40%) ---------- -->
    <div class="est2t-row2">
      <div class="wo-vehicle-pic">
        <div class="area-box area-vehicle-pic">
          <div class="wo-pic-wrapper">
            <!-- GAMBAR kendaraan (sama desktop) -->
            <img
              v-if="models.vehicle_detail.model_detail && models.vehicle_detail.model_detail.image"
              :src="models.vehicle_detail.model_detail.image"
              class="wo-pic-img"
              alt="Vehicle Picture"
            />
            <div v-else class="wo-pic-noimage">
              <i class="fa fa-car"></i>
              <p>Vehicle Picture</p>
            </div>
            <!-- CAPTION : brand / type / model + VIN (sama desktop) -->
            <div class="wo-pic-caption">
              <div class="wo-pc-top">
                <p class="wo-pc-brand" v-if="models.vehicle_detail.brand_detail">{{ models.vehicle_detail.brand_detail.name }}</p>
                <p class="wo-pc-type" v-if="models.vehicle_detail.type_detail">{{ models.vehicle_detail.type_detail.name }}</p>
                <p class="wo-pc-model" v-if="models.vehicle_detail.model_detail">
                  {{ models.vehicle_detail.model_detail.model }} | {{ models.vehicle_detail.year_production }}<br>
                  <img class="wo-pc-ic-img-small" src="/img/icon/color_wheel.png"/> {{ models.vehicle_detail.color_detail ? models.vehicle_detail.color_detail.name : 'N/A' }}
                </p>
              </div>
              <div class="wo-pc-row">
                <img class="wo-pc-ic-img" src="/img/icon/chassis.png" alt="VIN" />
                <div class="wo-pc-info">
                  <span class="wo-pc-label">VIN</span>
                  <span class="wo-pc-val">{{ models.vehicle_detail.chassis_number }}</span>
                </div>
              </div>
            </div>
            <!-- PLAT NOMOR (sama desktop) -->
            <div class="wo-pic-plate">
              <p class="wo-plate-nopol">{{ models.vehicle_detail.vehicle_number }}</p>
              <span class="wo-plate-line"></span>
              <p class="wo-plate-stnk">{{ models.vehicle_detail.stnk_date | formatDate }}</p>
            </div>
            <!-- ODOMETER + HISTORY (sama desktop) -->
            <div class="wo-pic-odo">
              <div class="wo-odo-block">
                <img class="wo-odo-img" src="/img/icon/odo.png" alt="Odometer" />
                <div class="wo-odo-info">
                  <span class="wo-odo-label">Odometer</span>
                  <span class="wo-odo-val">{{ models.odometer_in | currency }}</span>
                </div>
              </div>
              <button type="button" class="wo-odo-history" @click="actions.openVehicleHistoryModal()" title="Vehicle History">
                <img class="wo-odo-img" src="/img/icon/history.png" alt="History" />
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="info-4">
        <div class="area-box area-box-info-4">
          <!-- 5 item engine + icon : SAMA PERSIS dengan desktop -->
          <div class="wo-info4-grid" v-if="models.vehicle_detail.model_detail">
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/engine.png" alt="Engine" /></div>
              <div class="info4-info">
                <p class="info4-title">Engine Name</p>
                <p class="info4-value">{{ models.vehicle_detail.model_detail.engine_name }}</p>
              </div>
            </div>
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/eight.png" alt="Engine Number" /></div>
              <div class="info4-info">
                <p class="info4-title">Engine Number</p>
                <p class="info4-value">{{ models.vehicle_detail.engine_number }}</p>
              </div>
            </div>
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/cc.png" alt="Volume" /></div>
              <div class="info4-info">
                <p class="info4-title">Volume</p>
                <p class="info4-value">{{ models.vehicle_detail.model_detail.cc }} CC</p>
              </div>
            </div>
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/piston.png" alt="Cylinder" /></div>
              <div class="info4-info">
                <p class="info4-title">Cylinder</p>
                <p class="info4-value">{{ models.vehicle_detail.model_detail.cylinder }}</p>
              </div>
            </div>
            <div class="info4-item">
              <div class="info4-icon">
                <img
                  v-if="(models.vehicle_detail.transmission || '').toUpperCase() === 'MT'"
                  src="/img/icon/mt.png"
                  alt="MT"
                />
                <img v-else src="/img/icon/at.png" alt="AT" />
              </div>
              <div class="info4-info">
                <p class="info4-title">Transmission</p>
                <p class="info4-value">{{ models.vehicle_detail.transmission }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ---------- BARIS 3 : info-5 (customer, 100%) ---------- -->
    <div class="info-5">
      <div
        class="area-box area-box-info-5"
        :style="{ backgroundImage: 'url(' + helpers.cloudBackground + ')' }"
      >
        <!-- icon cuaca (sama desktop) -->
        <div class="wo-info5-weather">
          <img :src="helpers.weatherIcon" alt="Weather" />
        </div>
        <!-- overlay gradien (sama desktop) -->
        <div class="wo-info5-overlay"></div>
        <!-- isi customer (sama desktop) -->
        <div class="wo-info5-content" v-if="models.customer_detail">
          <div class="wo-info5-customer">
            <div class="wo-info5-avatar">
              <img src="/img/user.png" alt="Customer" />
            </div>
            <div class="wo-info5-nama">
              <p class="wo-info5-name">{{ models.customer_detail.name }}</p>
              <p class="wo-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ models.customer_detail.phone }}</p>
              <p class="wo-info5-line"><i class="fa fa-user text-muted"></i> PIC : {{ models.pic_name }} | {{ models.pic_phone }}</p>
            </div>
          </div>
          <div class="wo-info5-address">
            <i class="fa fa-map-marker text-danger"></i>
            <span>
              {{ models.customer_detail.address }}<br>
              <template v-if="models.customer_detail.city && models.customer_detail.province">
                {{ models.customer_detail.city.name }} - {{ models.customer_detail.province.name }}
              </template>
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- ========== 4. ISSUE INFORMATION ========== -->
    <div class="area-box">
      <h6 class="area-title">Issue Information</h6>
      <div class="table-responsive">
        <table class="table b-table table-striped issue-table">
          <thead>
            <tr>
              <th width="70%">Issue</th>
              <th width="30%">Status</th>
            </tr>
          </thead>
          <tbody>
            <template v-if="models.complaints.length > 0">
              <tr v-for="(v,k) in models.complaints" :key="'iss'+k">
                <td>{{ v.complaint }}</td>
                <td>
                  <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-info')">{{ v.status }}</span>
                </td>
              </tr>
            </template>
            <tr v-else>
              <td colspan="2" align="center">No Data Available</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="est2-instr">
        <h6 class="area-title">Instruction</h6>
        <div class="est2-instr-text">{{ models.instruction || "-" }}</div>
      </div>
    </div>

    <!-- ========== 5. SERVICE INFORMATION ========== -->
    <div class="area-box">
      <h6 class="area-title">Service Information</h6>
      <div class="table-responsive">
        <table class="table b-table table-striped service-table">
          <thead>
            <tr>
              <th width="60%">Service</th>
              <th width="40%">Price</th>
            </tr>
          </thead>
          <tbody>
            <template v-if="models.services.length > 0">
              <tr v-for="(v,k) in models.services" :key="'svc'+k">
                <td>
                  <template v-if="v.service_detail">
                    <p class="m-0 fw-700">{{ v.service_detail.code }}</p>
                    <p class="m-0 fw-500">{{ v.service_detail.service_name }}</p>
                    <div class="est2-sub">{{ v.service_detail.other_name }}</div>
                    <i class="fa fa-clock-o mr-1"></i> <b>{{ v.service_detail.service_time }} Hours</b>
                    <div class="est2-sub" v-if="v.service_detail.other_information">{{ v.service_detail.other_information }}</div>
                  </template>
                </td>
                <td>
                  {{ v.service_price | currency }}
                  <span>
                    <template v-if="v.discounts && v.discounts.length > 0 && (v.service_price >= (v.service_detail ? v.service_detail.price : 0))">
                      <div
                        v-for="(d, i) in v.discounts"
                        :key="'sd'+i"
                        class="text-success"
                        style="font-size:12px;"
                      >
                        <template v-if="d.discount_type === 'percent'">
                          {{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i> |
                          {{ (v.service_price - (v.service_price * d.value / 100)) | currency }}
                        </template>
                        <template v-else-if="d.discount_type === 'nominal'">
                          <i class="fa fa-money mr-1"></i> {{ d.value | currency }} |
                          {{ (v.service_price - d.value) | currency }}
                        </template>
                        <template v-else>{{ d.value }}</template>
                        <template v-if="d.terms_cond">
                          <div class="text-muted" style="font-size:11px;">
                            <b>Terms:</b> {{ d.terms_cond }}
                          </div>
                        </template>
                      </div>
                    </template>
                  </span>
                </td>
              </tr>
            </template>
            <tr v-else>
              <td colspan="2" align="center">No Data Available</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="service-footer">
        <div class="service-footer-right">
          <div class="service-total">Total Service : <strong>{{ models.total_service | currency }}</strong></div>
          <div v-if="helpers.hasAnyServiceDiscount">
            <div v-for="(opt, idx) in helpers.serviceDiscountOptions" :key="'sdo'+idx" class="text-success" style="font-size:12px;">
              - w/ disc : {{ opt | currency }}
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ========== 6. CUSTOMER ORDER PART (kalau ada) ========== -->
    <div class="area-box" v-if="customerDeposits.length > 0">
      <h6 class="area-title">Customer Order Part</h6>
      <div class="table-responsive">
        <table class="table b-table table-striped customer-part-table">
          <thead>
            <tr>
              <th width="40%">Part</th>
              <th width="15%">Qty</th>
              <th width="15%">Price</th>
              <th width="30%">Available Stock</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="item in customerDeposits.flatMap(d => d.items)" :key="'cop'+item.id">
              <td>
                <div class="fw-700">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
                <div class="est2-sub">{{ item.part_detail ? item.part_detail.part_name : '-' }}</div>
              </td>
              <td>{{ item.qty }}</td>
              <td>{{ item.price | currency }}</td>
              <td>
                <span
                  :class="{
                    'badge badge-success': item.available_stock === 'ready stock',
                    'badge badge-warning': item.available_stock === 'limited stock',
                    'badge badge-danger': item.available_stock === 'out of stock'
                  }"
                >{{ item.available_stock }}</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ========== 7. PARTS INFORMATION ========== -->
    <div class="area-box">
      <h6 class="area-title">Parts Information</h6>
      <div class="table-responsive">
        <table class="table b-table table-striped parts-table">
          <thead>
            <tr>
              <th width="45%">Part</th>
              <th class="text-right" width="15%">Qty</th>
              <th class="text-right" width="20%">Price</th>
              <th class="text-right" width="20%">Total</th>
            </tr>
          </thead>
          <tbody>
            <template v-if="models.parts.length > 0">
              <tr v-for="(v,k) in models.parts" :key="'prt'+k">
                <td>
                  <template v-if="v.part_detail">
                    <p class="m-0 fw-700">{{ v.part_detail.barcode }}</p>
                    <p class="m-0">{{ v.part_detail.part_name }}</p>
                  </template>
                </td>
                <td align="right">{{ v.qty }}</td>
                <td align="right">{{ v.price | currency }}</td>
                <td align="right">{{ (v.qty * v.price) | currency }}</td>
              </tr>
            </template>
            <tr v-else>
              <td colspan="4" align="center">No Data Available</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="parts-footer">
        <div class="parts-footer-right">
          Total Parts : <strong>{{ models.total_part | currency }}</strong>
        </div>
      </div>
    </div>

    <!-- ========== 8. ESTIMATION (Est. Time + Est. Cost) ========== -->
    <div class="area-box">
      <h6 class="area-title">Estimation</h6>
      <div class="est2t-est-row">
        <span class="est2t-est-label">
          <img class="est2t-est-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
          Est. Time
        </span>
        <b>{{ Number(models.estimation_time || 0).toFixed(3) }} Hour</b>
      </div>
      <div class="est2t-est-row">
        <span class="est2t-est-label">
          <img class="est2t-est-icon" src="/img/icon/money.png" alt="Est. Cost" title="Est. Cost" />
          Est. Cost
        </span>
        <b>{{ models.estimation_cost | currency }}</b>
      </div>
    </div>

    <!-- ========== 9. CALCULATION ========== -->
    <div class="area-box">
      <h6 class="area-title">Calculation</h6>
      <div class="est2t-calc-row">
        <span>Total Service</span>
        <div class="est2t-calc-val">
          <b>{{ models.total_service | currency }}</b>
          <!-- keterangan diskon : SAMA PERSIS dengan di service-footer -->
          <div v-if="helpers.hasAnyServiceDiscount" class="est2t-calc-disc">
            <div v-for="(opt, idx) in helpers.serviceDiscountOptions" :key="'tsdo'+idx" class="text-success">
              - w/ disc : {{ opt | currency }}
            </div>
          </div>
        </div>
      </div>
      <div class="est2t-calc-row">
        <span>Total Parts</span>
        <b>{{ models.total_part | currency }}</b>
      </div>
      <div class="est2t-calc-grand">
        <span>Grand Total</span>
        <b>{{ models.grand_total | currency }}</b>
      </div>
      <div v-if="helpers.hasAnyServiceDiscount" class="est2t-disc">
        <div v-for="(opt, idx) in helpers.grandTotalDiscountOptions" :key="'gd'+idx" class="text-success">
          - w/ disc : {{ opt | currency }}
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ViewEstimationTablet',
  props: {
    models: { type: Object, required: true },
    customerDeposits: { type: Array, default: () => [] },
    helpers: { type: Object, required: true },
    actions: { type: Object, required: true },
  },
}
</script>

<style scoped>
/* =============================================================
   KHUSUS TABLET (541 - 1032px) — halaman view estimation
   (patokan max-width sama dengan dashboard.vue)

   Section & isi SAMA dengan desktop (icon/img dipertahankan),
   hanya POSITIONING diatur ulang :
     baris 1 = info-1 | info-2 | info-3   (15% : 15% : 70%)
     baris 2 = wo-vehicle-pic (60%) | info-4 (40%) — tinggi sama
     baris 3 = info-5 (100%)
     baris 4+ = Issue / Service / Customer Order Part / Parts / Calculation
   ============================================================= */

/* =============================================================
   VARIABEL — kalau mau adjust, ubah cukup di sini saja
   ============================================================= */
.est2-tablet {
  --est2t-row1-info1: 15%;        /* lebar info-1 (type)          */
  --est2t-row1-info2: 15%;        /* lebar info-2 (estimator)     */
  --est2t-row1-info3: 70%;        /* lebar info-3 (no + tanggal)  */
  --est2t-row1-height: 100px;      /* <<< TINGGI baris 1 (info-1/2/3)
                                     auto  = ikut isi konten (perilaku sekarang)
                                     ganti jadi angka, mis. 160px,
                                     maka ketiga area tingginya pas 160px */
  --est2t-row2-pic: 60%;          /* lebar wo-vehicle-pic         */
  --est2t-row2-engine: 40%;       /* lebar info-4 (engine)        */
  --est2t-row2-height: 280px;     /* tinggi minimum baris 2       */
  --est2t-engine-grid-left: 46%;  /* <<< BARU : posisi mulai teks engine dari kiri box
                                     (desktop 55%; tablet ikut tepi gambar ±46%) */
  --est2t-pic-caption-w: 52%;     /* <<< BARU : lebar caption mobil
                                     (desktop 60%; jangan di atas 55% agar tidak
                                      menabrak plat & odometer) */
  --est2t-cust-height: 240px;     /* tinggi box Customer (baris 3)*/
}

.est2-responsive {
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.est2-responsive > .area-box {
  height: auto;
  padding: 12px 14px;
}

/* =============================================================
   BARIS 1 : info-1 | info-2 | info-3
   Catatan: media query global _wo-layout.scss (max-width:992) mengubah
   ketiganya jadi width:100% untuk layar <=992 -> di sini selalu
   dikembalikan ke persen seperti desktop (berlaku utk seluruh rentang
   tablet 541-1032, termasuk 993-1032 yang tidak kena media global).
   ============================================================= */
.est2t-row1 {
  display: flex;
  flex-direction: row;
  align-items: stretch;                          /* ketiga area tingginya sama */
  gap: 2px;
  width: 100%;
  height: var(--est2t-row1-height, auto);        /* <<< tinggi baris 1 diatur dari variabel */
  box-sizing: border-box;
}
.est2-tablet .est2t-row1 .info-1 {
  width: var(--est2t-row1-info1, 15%);
  padding: 0 6px 0 0;
}
.est2-tablet .est2t-row1 .info-2 {
  width: var(--est2t-row1-info2, 15%);
  padding: 0 6px;
}
.est2-tablet .est2t-row1 .info-3 {
  width: var(--est2t-row1-info3, 70%);
  padding: 0 0 0 6px;
}

/* =============================================================
   BARIS 1 : isi info-3 (kiri + kanan) versi TABLET
   Konten dirapatkan supaya TIDAK KELUAR dari area-box
   saat tinggi baris 1 dipaksa lewat --est2t-row1-height
   ============================================================= */

/* --- BOX info-3 : padding lebih kecil + pengaman tidak meluber --- */
.est2t-row1 .info-3 .area-box {
  padding: 8px 12px;        /* desktop : 12px 14px */
  overflow: hidden;         /* pengaman : isi tidak keluar box (boleh dihapus kalau ganggu) */
}

/* --- KOLOM KIRI : No + Date of Receive Car --- */
.est2t-row1 .info-3 .info-3-left {
  gap: 4px;                 /* desktop : 8px */
}
.est2t-row1 .info-3 .info-3-no {
  font-size: 20px;          /* desktop : 25px */
}
.est2t-row1 .info-3 .info-3-date-title {
  font-size: 9px;
  margin: 0;
}
.est2t-row1 .info-3 .info-3-date-val {
  font-size: 13px;          /* desktop : 14px */
}

/* --- KOLOM KANAN : judul halaman + tanggal (ini yang meluber) --- */
.est2t-row1 .info-3 .info-3-right {
  padding: 0;               /* desktop : 12px 12px 0 */
  gap: 2px;                 /* desktop : 4px */
}
.est2t-row1 .info-3 .area-title-info-3 {
  font-size: 15px;          /* desktop : 18px */
  line-height: 1.2;
}
.est2t-row1 .info-3 .group-item .input-title {
  font-size: 10px;          /* desktop : 11px */
  line-height: 1.1;
  margin: 0;
}
.est2t-row1 .info-3 .group-item > p:not(.input-title) {
  font-size: 13px;
  line-height: 1.2;
  margin: 0;                /* <<< HAPUS margin-bottom 16px bawaan <p> -> ini penyebab utama keluar box */
}
.est2t-row1 .info-3 .separator {
  padding: 0 8px;           /* desktop : 0 15px */
}

/* =============================================================
   BARIS 2 : wo-vehicle-pic | info-4  (tinggi sama)
   -------------------------------------------------------------
   Penyesuaian TABLET (bawaan desktop dirapikan):
   [1] background engine : center/cover -> contain + left center
       (di box sempit tablet, cover memotong gambar & teks engine
        jadi terpotong kena overflow: hidden)
   [2] grid teks engine  : left 55% -> 46% (ikut tepi gambar)
   [3] font/icon info-4  : dikecilkan + ellipsis
   [4] caption / plat / odometer : dirampingkan supaya tidak tabrakan
   [5] <= 767px : pic & engine di-stack vertikal
   ============================================================= */
.est2t-row2 {
  display: flex;
  flex-direction: row;
  align-items: stretch;              /* <<< tinggi kedua kolom sama */
  gap: 12px;
  width: 100%;
  min-height: var(--est2t-row2-height, 280px);
  box-sizing: border-box;
}
.est2-tablet .est2t-row2 .wo-vehicle-pic {
  width: var(--est2t-row2-pic, 60%);
  min-width: 0;
  padding: 0;
}
.est2-tablet .est2t-row2 .info-4 {
  width: var(--est2t-row2-engine, 40%);
  min-width: 0;
  padding: 0;
}

/* --- [1] + [2] BOX ENGINE : background & posisi teks --- */
.est2t-row2 .area-box.area-box-info-4 {
  background-size: contain;          /* desktop : cover  -> gambar utuh, tidak kepotong */
  background-position: left center;  /* desktop : center -> engine nempel di kiri */
  background-repeat: no-repeat;
}
.est2t-row2 .wo-info4-grid {
  left: var(--est2t-engine-grid-left, 46%);  /* desktop : 55% */
  gap: 5px;                          /* desktop : 6px */
  padding: 8px 14px;                 /* desktop : 12px 16px */
  grid-template-columns: minmax(0, 1fr); /* track 1fr bisa menyusut (cegah luber) */
}

/* --- [3] ISI ENGINE : icon & nilai disesuaikan tablet --- */
.est2t-row2 .info4-item {
  gap: 8px;                          /* desktop : 10px */
  min-width: 0;
}
.est2t-row2 .info4-icon { font-size: 24px; }               /* desktop : 32px */
.est2t-row2 .info4-icon img { width: 22px; height: 22px; } /* desktop : 28px */
.est2t-row2 .info4-info { min-width: 0; }                  /* syarat supaya ellipsis jalan */
.est2t-row2 .info4-title { font-size: 9px; }               /* desktop : 10px */
.est2t-row2 .info4-value {
  font-size: 14px;                   /* desktop : 18px */
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;           /* nilai panjang dipotong rapi, bukan hilang */
}

/* --- [4] GAMBAR + CAPTION mobil --- */
.est2t-row2 .wo-pic-wrapper { overflow: hidden; }  /* pengaman : isi tidak keluar box */
.est2t-row2 .wo-pic-img { max-height: 100%; }      /* ikut tinggi box (object-fit contain -> rasio aman) */
.est2t-row2 .wo-pic-caption {
  width: var(--est2t-pic-caption-w, 52%);  /* desktop : 60% — biar tidak ketimpa plat & odometer */
  padding: 8px 10px;                       /* desktop : 12px 14px */
}
.est2t-row2 .wo-pc-brand { font-size: 22px; }        /* desktop : 32px */
.est2t-row2 .wo-pc-type  { font-size: 12px; }        /* desktop : 14px */
.est2t-row2 .wo-pc-model { font-size: 11px; }        /* desktop : 13px */
.est2t-row2 .wo-pc-label { font-size: 11px; }        /* desktop : 14px */
.est2t-row2 .wo-pc-val   { font-size: 13px; }        /* desktop : 16px */
.est2t-row2 .wo-pc-ic-img { width: 22px; height: 22px; }        /* desktop : 28px */
.est2t-row2 .wo-pc-ic-img-small { width: 14px; height: 14px; }  /* desktop : 18px */

/* --- [4] PLAT NOMOR : min-width 183px desktop -> ikut isi --- */
.est2t-row2 .wo-pic-plate {
  top: 10px;
  right: 10px;
  min-width: 150px;                      /* desktop : 183px */
  min-height: 0;                     /* desktop : 70px  */
  padding: 5px 12px;                 /* desktop : 6px 16px */
}
.est2t-row2 .wo-plate-nopol { font-size: 17px; letter-spacing: 1.5px; } /* desktop : 20px / 2px */
.est2t-row2 .wo-plate-stnk  { font-size: 12px; }          /* desktop : 14px */

/* --- [4] ODOMETER + tombol history --- */
.est2t-row2 .wo-pic-odo {
  bottom: 10px;
  right: 10px;
  gap: 8px;                          /* desktop : 12px */
}
.est2t-row2 .wo-odo-img { width: 24px; height: 24px; }   /* desktop : 28px */
.est2t-row2 .wo-odo-label { font-size: 11px; }           /* desktop : 14px */
.est2t-row2 .wo-odo-val   { font-size: 14px; }           /* desktop : 16px */
.est2t-row2 .wo-odo-history { padding: 4px; }

/* --- [5] 541-767px : dua kolom di-stack ke bawah ---
   Di bawah 768px kolom engine (40%) terlalu sempit utk 5 item,
   jadi gambar & engine digabung vertikal (isi tetap sama persis). */
@media (max-width: 767px) {
  .est2t-row2 {
    flex-direction: column;
    min-height: 0;
  }
  .est2-tablet .est2t-row2 .wo-vehicle-pic,
  .est2-tablet .est2t-row2 .info-4 {
    width: 100%;
  }
  .est2t-row2 .wo-vehicle-pic { min-height: 260px; }
  .est2t-row2 .info-4 { min-height: 230px; }  /* isi box position:absolute -> butuh tinggi tetap */
}

/* =============================================================
   BARIS 3 : info-5 (customer)
   Tinggi HARUS ditentukan, karena isi box (foto + teks + overlay)
   posisinya absolute -> kalau tinggi auto, box-nya jadi 0.
   ============================================================= */
.est2-tablet .info-5 {
  width: 100%;
  padding: 0;
  height: var(--est2t-cust-height, 240px);
}

/* ---- teks kecil abu-abu (pengganti .wo-muted-small khusus .view-wo-2) ---- */
.est2-sub { font-size: 11px; color: #888; line-height: 1.35; }

/* ---- INSTRUCTION (newline dari Enter dipertahankan) ---- */
.est2-instr {
  margin-top: 10px;
  border-top: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
  padding-top: 8px;
}
.est2-instr-text {
  white-space: pre-wrap;
  word-break: break-word;
  overflow-wrap: break-word;
  font-size: 14px;
  line-height: 1.5;
}

/* ---- ikon Est. Time (aslinya hanya dibuat untuk .view-wo-2) ---- */
.service-footer-left .wo-est-time-icon {
  width: 16px;
  height: 16px;
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
}

/* ---- FOOTER : Total Service & Total Parts menempel KANAN ----
   Global _wo-layout.scss memakai justify-content: space-between;
   dengan hanya 1 anak, hasilnya menempel KIRI -> dipaksa ke kanan di sini
   (desktop punya aturan serupa: .parts-footer-right { margin-left: auto }) */
.est2-tablet .service-footer,
.est2-tablet .parts-footer {
  justify-content: flex-end;
}

/* ---- BOX ESTIMATION (Est. Time + Est. Cost) ---- */
.est2t-est-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  font-size: 14px;
  padding: 6px 0;
  border-bottom: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
}
.est2t-est-row:last-child { border-bottom: none; }
.est2t-est-label {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  color: #888;
  font-weight: 600;
}
.est2t-est-icon {
  width: 16px;
  height: 16px;
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
}

/* ---- CALCULATION (baris terakhir, tidak berubah) ---- */
.est2t-calc-row {
  display: flex;
  justify-content: space-between;
  gap: 10px;
  font-size: 14px;
  padding: 6px 0;
  border-bottom: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
}
.est2t-calc-row span { color: #888; font-weight: 600; }

/* nilai Total Service : sejajar kanan, opsi "- w/ disc" di bawahnya
   (identik dengan keterangan diskon di service-footer) */
.est2t-calc-val {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  min-width: 0;
}
.est2t-calc-disc {
  margin-top: 2px;
  font-size: 12px;
  font-weight: 400;
  text-align: right;
}

.est2t-calc-grand {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-top: 8px;
  padding-top: 8px;
  font-size: 18px;
  font-weight: 700;
  border-top: 3px solid var(--uki-border-table, rgba(185, 77, 31, 0.35));
}
.est2t-disc { margin-top: 4px; text-align: right; font-size: 12px; }

</style>