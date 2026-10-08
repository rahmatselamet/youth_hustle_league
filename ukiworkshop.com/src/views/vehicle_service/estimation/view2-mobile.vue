<template>
  <div class="view-estimation-2 est2-responsive est2-mobile">
    <!-- ============================================================
         BAGIAN ATAS : section & isi SAMA dengan tablet/desktop
         (info-3, info-1, info-2, wo-vehicle-pic, info-4, info-5 —
          icon & gambar identik, hanya PELETAKAN diatur ulang utk HP) :
           baris 1 = info-3
           baris 2 = info-1 | info-2
           baris 3 = wo-vehicle-pic
           baris 4 = info-4 (engine)
           baris 5 = info-5 (customer)
    ============================================================ -->

    <!-- ---------- BARIS 1 : info-3 (layout khusus HP) ----------
         ATAS BOX (di luar) = label halaman (kiri) | Est Date / Exp. Date (kanan)
         DALAM BOX          = badge No (kiri) | Date of Receive Car (kanan)
    -->
    <div class="est2m-row1">
      <!-- TOPBAR : label halaman di kiri, tanggal di kanan -->
      <div class="est2m-topbar">
        <div class="est2m-topbar-label">{{ $route.meta.label }}</div>
        <div class="est2m-dates-top input-group align-items-center" style="justify-content: flex-end; text-align: right;">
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

      <!-- BOX : badge No (kiri, menggantikan posisi label lama) | Date of Receive Car (kanan) -->
      <div class="area-box">
        <div class="est2m-no-foot">
          <span class="badge badge-primary info-3-no">{{ models.no }}</span>
          <div class="est2m-no-foot-right">
            <p class="est2m-no-foot-title">Date of Receive Car</p>
            <p class="est2m-no-foot-val">{{ models.submission_date | formatDate }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- ---------- BARIS 2 : info-1 (type) | info-2 (estimator) ----------
         Tanpa background / border / box-shadow — hanya teks + foto lingkaran
         info-1 : GR - General Service            (value 11px)
         info-2 : foto lingkaran | Estimator      (title 9px)
                              | nama estimator    (value 11px)
    -->
    <div class="est2m-row2">
      <div class="info-1">
        <span class="est2m-type-val">
          {{ helpers.typeAbbr }}<template v-if="helpers.typeAbbr !== models.type"> - {{ models.type }}</template>
        </span>
      </div>
      <div class="info-2">
        <img
          v-if="models.created_by && models.created_by.photo"
          class="est2m-avatar"
          :src="models.created_by.photo"
          :alt="models.created_by.name"
        />
        <img v-else class="est2m-avatar" src="/img/avatars/male.jpeg" alt="Estimator" />
        <div class="est2m-est">
          <span class="est2m-est-title">Estimator</span>
          <span class="est2m-est-name">{{ models.created_by ? models.created_by.name : '-' }}</span>
        </div>
      </div>
    </div>

    <!-- ---------- BARIS 3 : wo-vehicle-pic (foto + caption + plat + odo) ---------- -->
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
          <!-- CAPTION : brand / type / model / warna + VIN (sama desktop) -->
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
          <!-- ODOMETER + HISTORY (sama desktop, fungsi Vehicle History tetap) -->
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

    <!-- ---------- BARIS 4 : info-4 (5 item engine + icon, sama desktop) ---------- -->
    <div class="info-4">
      <div class="area-box area-box-info-4">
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

    <!-- ---------- BARIS 5 : info-5 (customer + icon cuaca, sama desktop) ---------- -->
    <div class="info-5">
      <div
        class="area-box area-box-info-5"
        :style="{ backgroundImage: 'url(' + helpers.cloudBackground + ')' }"
      >
        <div class="wo-info5-weather">
          <img :src="helpers.weatherIcon" alt="Weather" />
        </div>
        <div class="wo-info5-overlay"></div>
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

    <!-- ========== 5. ISSUE (card list) ========== -->
    <div class="area-box">
      <h6 class="area-title">Issue Information</h6>
      <template v-if="models.complaints.length > 0">
        <div class="est2m-card" v-for="(v,k) in models.complaints" :key="'iss'+k">
          <div class="est2m-card-head">
            <b class="est2m-card-title">{{ v.complaint }}</b>
            <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-info')">{{ v.status }}</span>
          </div>
        </div>
      </template>
      <div v-else class="est2m-empty">No Data Available</div>

      <div class="est2-instr">
        <h6 class="area-title">Instruction</h6>
        <div class="est2-instr-text">{{ models.instruction || "-" }}</div>
      </div>
    </div>

    <!-- ========== 6. SERVICE (card list) ========== -->
    <div class="area-box">
      <h6 class="area-title">Service Information</h6>
      <template v-if="models.services.length > 0">
        <div class="est2m-card" v-for="(v,k) in models.services" :key="'svc'+k">
          <div class="est2m-card-head">
            <div class="est2m-card-title">
              <b>{{ v.service_detail ? v.service_detail.service_name : '-' }}</b>
              <div class="est2-sub" v-if="v.service_detail">
                {{ v.service_detail.code }} &middot; {{ v.service_detail.other_name }}<br>
                <i class="fa fa-clock-o mr-1"></i><b>{{ v.service_detail.service_time }} Hours</b>
                <template v-if="v.service_detail.other_information">
                  <br>{{ v.service_detail.other_information }}
                </template>
              </div>
            </div>
            <div class="est2m-price">{{ v.service_price | currency }}</div>
          </div>
          <template v-if="v.discounts && v.discounts.length > 0 && (v.service_price >= (v.service_detail ? v.service_detail.price : 0))">
            <div
              v-for="(d, i) in v.discounts"
              :key="'sd'+i"
              class="text-success est2m-disc"
            >
              <template v-if="d.discount_type === 'percent'">
                - w/ disc {{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i>
                : {{ (v.service_price - (v.service_price * d.value / 100)) | currency }}
              </template>
              <template v-else-if="d.discount_type === 'nominal'">
                - w/ disc {{ d.value | currency }}
                : {{ (v.service_price - d.value) | currency }}
              </template>
              <template v-else>- w/ disc : {{ d.value }}</template>
              <template v-if="d.terms_cond">
                <div class="text-muted" style="font-size:11px;">
                  <b>Terms:</b> {{ d.terms_cond }}
                </div>
              </template>
            </div>
          </template>
        </div>
      </template>
      <div v-else class="est2m-empty">No Data Available</div>

      <div class="service-footer">
        <div class="service-footer-left text-muted">
          <img class="wo-est-time-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
          <span>Est. Time</span>
          <strong>{{ Number(models.estimation_time || 0).toFixed(3) }} Hour</strong>
        </div>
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

    <!-- ========== 7. CUSTOMER ORDER PART (card list, kalau ada) ========== -->
    <div class="area-box" v-if="customerDeposits.length > 0">
      <h6 class="area-title">Customer Order Part</h6>
      <div class="est2m-card" v-for="item in customerDeposits.flatMap(d => d.items)" :key="'cop'+item.id">
        <div class="est2m-card-head">
          <div class="est2m-card-title">
            <b>{{ item.part_detail ? item.part_detail.part_name : '-' }}</b>
            <div class="est2-sub">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
          </div>
          <div class="est2m-price">{{ item.price | currency }}</div>
        </div>
        <div class="est2m-card-foot">
          <span>Qty : <b>{{ item.qty }}</b></span>
          <span
            :class="{
              'badge badge-success': item.available_stock === 'ready stock',
              'badge badge-warning': item.available_stock === 'limited stock',
              'badge badge-danger': item.available_stock === 'out of stock'
            }"
          >{{ item.available_stock }}</span>
        </div>
      </div>
    </div>

    <!-- ========== 8. PARTS (card list) ========== -->
    <div class="area-box">
      <h6 class="area-title">Parts Information</h6>
      <template v-if="models.parts.length > 0">
        <div class="est2m-card" v-for="(v,k) in models.parts" :key="'prt'+k">
          <div class="est2m-card-head">
            <div class="est2m-card-title">
              <b>{{ v.part_detail ? v.part_detail.part_name : '-' }}</b>
              <div class="est2-sub">{{ v.part_detail ? v.part_detail.barcode : '-' }}</div>
            </div>
            <div class="est2m-price">{{ (v.qty * v.price) | currency }}</div>
          </div>
          <div class="est2m-card-foot">
            <span>Qty : <b>{{ v.qty }}</b></span>
            <span>Price : <b>{{ v.price | currency }}</b></span>
          </div>
        </div>
      </template>
      <div v-else class="est2m-empty">No Data Available</div>

      <div class="parts-footer">
        <div class="parts-footer-right">
          Total Parts : <strong>{{ models.total_part | currency }}</strong>
        </div>
      </div>
    </div>

    <!-- ========== 9. CALCULATION ========== -->
    <div class="area-box">
      <h6 class="area-title">Calculation</h6>
      <div class="est2m-daterow">
        <span>Total Service</span>
        <b>{{ models.total_service | currency }}</b>
      </div>
      <div class="est2m-daterow">
        <span>Total Parts</span>
        <b>{{ models.total_part | currency }}</b>
      </div>
      <div class="est2m-daterow">
        <span>Est. Cost</span>
        <b>{{ models.estimation_cost | currency }}</b>
      </div>
      <div class="est2m-grand">
        <span>Grand Total</span>
        <b>{{ models.grand_total | currency }}</b>
      </div>
      <div v-if="helpers.hasAnyServiceDiscount" class="est2m-disc">
        <div v-for="(opt, idx) in helpers.grandTotalDiscountOptions" :key="'gd'+idx" class="text-success">
          - w/ disc : {{ opt | currency }}
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ViewEstimationMobile',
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
   KHUSUS HP (<= 540px) — halaman view estimation
   Gaya card list mengikuti pola delivery_schedule/mobile.vue.
   Ukuran teks/icon disesuaikan untuk HP (bukan copy desktop),
   info-1 & info-2 : teks polos tanpa box (lihat blok BARIS 2).
   ============================================================= */

/* =============================================================
   VARIABEL — kalau mau adjust, ubah cukup di sini saja
   ============================================================= */
.est2-mobile {
  --est2m-row2-info1: 50%;        /* lebar info-1 (type) di baris 2   */
  --est2m-row2-info2: 50%;        /* lebar info-2 (estimator)          */
  --est2m-no-size: 14px;          /* ukuran badge No estimation        */
  --est2m-veh-height: 240px;      /* tinggi box foto kendaraan         */
  --est2m-pic-caption-w: 56%;     /* lebar caption mobil (desktop 60%) */
  --est2m-engine-height: 220px;   /* tinggi box engine (isi absolute)  */
  --est2m-engine-left: 50%;       /* posisi mulai teks engine dari kiri
                                     (desktop 55%; HP lebih lega di 50%) */
  --est2m-cust-height: 200px;     /* tinggi box customer (isi absolute)*/
}

.est2-responsive {
  display: flex;
  flex-direction: column;
  gap: 10px;                      /* desktop / tablet : 12px */
}
.est2-responsive > .area-box {
  height: auto;
  padding: 12px;                  /* desktop : 12px 14px */
}

/* ---- judul section (Issue / Service / Parts / Calculation)
      desktop : 18px -> HP : 15px ---- */
.est2-mobile .area-title {
  font-size: 15px;
  margin: 0 0 6px 0;
  padding-bottom: 4px;
}

/* =============================================================
   BARIS 1 : info-3 versi HP
   -------------------------------------------------------------
     ATAS BOX (di luar) = label halaman (kiri)
                          | Estimation Date / Expire Date (kanan)
     DALAM BOX          = badge No (kiri, gantikan posisi label)
                          | Date of Receive Car (kanan)
   ============================================================= */
.est2m-row1 {
  display: flex;
  flex-direction: column;
  gap: 6px;                       /* jarak antara topbar & box */
  width: 100%;
  box-sizing: border-box;
}

/* --- TOPBAR : label kiri | tanggal kanan (di luar box) --- */
.est2m-topbar {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: flex-start;        /* label sejajar baris atas blok tanggal */
  gap: 8px;
  width: 100%;
  box-sizing: border-box;
}
.est2m-topbar-label {
  flex: 0 1 auto;
  min-width: 0;
  font-size: 16px;                /* proporsional dgn tanggal (11px) */
  font-weight: 600;
  line-height: 1.3;
  overflow-wrap: break-word;
}

/* --- tanggal : isi sisa lebar topbar, konten tetap rata kanan --- */
.est2m-topbar .est2m-dates-top {
  flex: 1 1 auto;
  width: auto;                    /* sebelumnya 100% -> di topbar pakai sisa ruang */
  max-width: 100%;
}

/* --- ATAS BOX : Estimation Date | / | Expire Date (rata kanan) ---
   class input-group + inline style ada di template (sama persis
   dgn tablet/desktop) -> align-items center membuat "/" sejajar
   di tengah pasangan title+nilai */
.est2m-dates-top {
  width: 100%;
  max-width: 100%;
  box-sizing: border-box;
  row-gap: 2px;                   /* kalau wrap, jarak antar baris rapat */
}
.est2m-dates-top .group-item {
  flex: 0 0 auto;
  min-width: 0;
}
.est2m-dates-top .group-item .input-title {
  margin: 0;
  font-size: 9px;                 /* desktop : 11px */
  font-weight: 600;
  line-height: 1.1;
}
.est2m-dates-top .group-item > p:not(.input-title) {
  margin: 0;
  font-size: 11px;                /* desktop : 13px */
  font-weight: 700;
  line-height: 1.2;
  white-space: nowrap;
}
.est2m-dates-top .separator {
  padding: 0 6px;                 /* desktop : 0 15px */
  font-size: 11px;
}

/* --- BOX : column, rapi & tidak meluber --- */
.est2m-row1 .area-box {
  flex-direction: column;
  justify-content: flex-start;
  gap: 8px;
  padding: 10px 12px;
  overflow: hidden;               /* pengaman : isi tidak keluar box */
}

/* --- badge No : mengisi tempat label lama (kiri di dalam box),
     ukuran disesuaikan supaya proporsional dgn tanggal kanan --- */
.est2m-no-foot .info-3-no {
  display: inline-block;
  flex: 0 0 auto;
  font-size: var(--est2m-no-size, 14px);  /* atur di variable --est2m-no-size */
  padding: 4px 10px;                       /* override .badge bawaan (6px 16px) */
  white-space: nowrap;
}

/* --- Baris dalam box : badge No (kiri) | Date of Receive Car (kanan) --- */
.est2m-no-foot {
  display: flex;
  justify-content: space-between;
  align-items: flex-end;          /* badge sejajar baris nilai tanggal kanan */
  gap: 10px;
  min-width: 0;
}
.est2m-no-foot-right {
  text-align: right;
  min-width: 0;
  flex: 0 1 auto;
}
.est2m-no-foot-title {
  margin: 0;
  font-size: 9px;
  font-weight: 500;
  color: #888;
  line-height: 1.2;
}
.est2m-no-foot-val {
  margin: 0;
  font-size: 11px;
  font-weight: 700;
  line-height: 1.3;
  white-space: nowrap;
}

/* ---------- /* =============================================================
   BARIS 2 : info-1 (type) | info-2 (estimator)
   -------------------------------------------------------------
   TANPA background / border / box-shadow (class area-box sudah
   dilepas dari template) — hanya teks + foto lingkaran :
     info-1 : "GR - General Service"            value 11px
     info-2 : foto lingkaran | "Estimator"      title 9px
                             | nama estimator   value 11px
   ============================================================= */
.est2m-row2 {
  display: flex;
  flex-direction: row;
  align-items: center;            /* teks kiri sejajar tengah dgn foto kanan */
  gap: 10px;
  width: 100%;
  padding: 2px 0;                 /* jarak tipis ke baris atas & bawah */
  box-sizing: border-box;
}
.est2-mobile .est2m-row2 .info-1 {
  width: var(--est2m-row2-info1, 50%);
  min-width: 0;
  padding: 0;                     /* media global memberi padding 0 0 12px 0 */
}
.est2-mobile .est2m-row2 .info-2 {
  width: var(--est2m-row2-info2, 50%);
  min-width: 0;
  padding: 0;
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: flex-end;
  gap: 8px;
}

/* --- info-1 : "GR - General Service" (tanpa box) --- */
.est2m-type-val {
  font-size: 13px;                /* value : sama dgn nama estimator */
  font-weight: 600;
  line-height: 1.3;
  overflow-wrap: break-word;
}

/* --- info-2 : foto lingkaran + label & nama estimator --- */
.est2m-avatar {
  width: 30px;
  height: 30px;
  border-radius: 50%;             /* lingkaran */
  object-fit: cover;
  display: block;
  flex: 0 0 auto;
}
.est2m-est {
  display: flex;
  flex-direction: column;
  min-width: 0;
}
.est2m-est-title {
  font-size: 9px;                 /* label "Estimator" */
  font-weight: 500;
  color: #888;
  line-height: 1.2;
}
.est2m-est-name {
  font-size: 11px;                /* value : nama estimator */
  font-weight: 700;
  line-height: 1.3;
  overflow-wrap: break-word;
}

/* ---------- BARIS 3 : wo-vehicle-pic (full width + tinggi pasti)
     tinggi HARUS ditentukan karena caption / plat / odo posisinya absolute ---------- */
.est2-mobile .wo-vehicle-pic {
  width: 100%;
  min-width: 0;
  padding: 0;
  height: var(--est2m-veh-height, 240px);
}
.est2-mobile .wo-pic-wrapper { overflow: hidden; }   /* pengaman : isi tidak keluar box */
.est2-mobile .wo-pic-img {
  max-height: calc(var(--est2m-veh-height, 240px) - 20px);
}
.est2-mobile .wo-pic-noimage .fa { font-size: 22px; }  /* desktop : 28px */
.est2-mobile .wo-pic-noimage p { font-size: 12px; }

/* --- CAPTION : brand / type / model / VIN (desktop -> HP) --- */
.est2-mobile .wo-pic-caption {
  width: var(--est2m-pic-caption-w, 56%);  /* desktop : 60% */
  padding: 8px 10px;                       /* desktop : 12px 14px */
}
.est2-mobile .wo-pc-brand { font-size: 20px; }        /* desktop : 32px */
.est2-mobile .wo-pc-type  { font-size: 11px; }        /* desktop : 14px */
.est2-mobile .wo-pc-model { font-size: 10px; }        /* desktop : 13px */
.est2-mobile .wo-pc-row   { gap: 6px; }               /* desktop : 10px */
.est2-mobile .wo-pc-label { font-size: 10px; }        /* desktop : 14px */
.est2-mobile .wo-pc-val   { font-size: 12px; }        /* desktop : 16px */
.est2-mobile .wo-pc-ic-img { width: 20px; height: 20px; }        /* desktop : 28px */
.est2-mobile .wo-pc-ic-img-small { width: 12px; height: 12px; }  /* desktop : 18px */

/* --- PLAT NOMOR : min-width 183px desktop -> ikut isi --- */
.est2-mobile .wo-pic-plate {
  top: 8px;
  right: 8px;                     /* desktop : 14px */
  min-width: 0;                   /* desktop : 183px — ini bikin kebesaran di HP */
  min-height: 0;                  /* desktop : 70px  */
  padding: 4px 10px;              /* desktop : 6px 16px */
}
.est2-mobile .wo-plate-nopol { font-size: 15px; letter-spacing: 1.5px; } /* desktop : 20px / 2px */
.est2-mobile .wo-plate-line  { margin: 3px 0; }
.est2-mobile .wo-plate-stnk  { font-size: 11px; }      /* desktop : 14px */

/* --- ODOMETER + tombol history --- */
.est2-mobile .wo-pic-odo {
  bottom: 8px;
  right: 8px;                     /* desktop : 12px / 14px */
  gap: 6px;                       /* desktop : 12px */
}
.est2-mobile .wo-odo-block { gap: 6px; }               /* desktop : 8px */
.est2-mobile .wo-odo-img { width: 22px; height: 22px; } /* desktop : 28px */
.est2-mobile .wo-odo-label { font-size: 10px; }         /* desktop : 14px */
.est2-mobile .wo-odo-val   { font-size: 13px; }         /* desktop : 16px */
.est2-mobile .wo-odo-history { padding: 4px; }          /* desktop : 6px */

/* ---------- BARIS 4 : info-4 (engine, isi absolute -> tinggi pasti) ---------- */
.est2-mobile .info-4 {
  width: 100%;
  min-width: 0;
  padding: 0;
  height: var(--est2m-engine-height, 220px);
}
/* gambar engine nempel di kiri -> crop hanya mengenai sisi kanan (area teks) */
.est2-mobile .area-box.area-box-info-4 {
  background-position: left center;   /* desktop : center */
}
.est2-mobile .wo-info4-grid {
  left: var(--est2m-engine-left, 50%);   /* desktop : 55% */
  gap: 5px;                          /* desktop : 6px */
  padding: 8px 12px;                 /* desktop : 12px 16px */
  grid-template-columns: minmax(0, 1fr); /* track bisa menyusut (cegah luber) */
}
.est2-mobile .info4-item {
  gap: 8px;                          /* desktop : 10px */
  min-width: 0;
}
.est2-mobile .info4-icon { font-size: 24px; }               /* desktop : 32px */
.est2-mobile .info4-icon img { width: 22px; height: 22px; } /* desktop : 28px */
.est2-mobile .info4-info { min-width: 0; }                  /* syarat supaya ellipsis jalan */
.est2-mobile .info4-title { font-size: 9px; }               /* desktop : 10px */
.est2-mobile .info4-value {
  font-size: 14px;                   /* desktop : 18px */
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;           /* nilai panjang dipotong rapi, bukan hilang */
}

/* ---------- BARIS 5 : info-5 (customer, isi absolute -> tinggi pasti) ---------- */
.est2-mobile .info-5 {
  width: 100%;
  min-width: 0;
  padding: 0;
  height: var(--est2m-cust-height, 200px);
}
.est2-mobile .wo-info5-weather { top: 8px; right: 8px; }   /* desktop : 12px */
.est2-mobile .wo-info5-weather img { width: 34px; height: 34px; } /* desktop : 45px */
.est2-mobile .wo-info5-content {
  left: 12px;                       /* desktop : 14px */
  right: 12px;
  bottom: 12px;                     /* desktop : 16px */
  gap: 8px;                         /* desktop : 12px */
}
.est2-mobile .wo-info5-customer { gap: 8px; }              /* desktop : 12px */
.est2-mobile .wo-info5-avatar img { width: 58px; height: 58px; } /* desktop : 75px */
.est2-mobile .wo-info5-name {
  font-size: 16px;                  /* desktop : 18px */
  margin: 0 0 2px 0;
}
.est2-mobile .wo-info5-line {
  font-size: 13px;                  /* desktop : 14px */
  margin: 1px 0;
}
.est2-mobile .wo-info5-line .fa { width: 14px; margin-right: 4px; } /* desktop : 16px / 6px */
.est2-mobile .wo-info5-address {
  font-size: 11px;                  /* desktop : 12px */
  gap: 6px;                         /* desktop : 8px */
  margin-left: 0;                   /* desktop : 12px */
  margin-bottom: 2px;               /* desktop : 8px */
}

/* ---- card list (issue / service / parts / customer order part) ---- */
.est2m-card {
  background: rgba(255, 255, 255, 0.45);
  border: 1px solid rgba(255, 255, 255, 0.45);
  border-radius: 12px;
  padding: 10px 12px;
  margin-bottom: 8px;
  box-shadow: 0 4px 10px rgba(31, 38, 135, 0.06);
}
.est2m-card:last-of-type { margin-bottom: 0; }
.est2m-card-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 10px;
}
.est2m-card-title {
  min-width: 0;
  font-size: 14px;
  overflow-wrap: break-word;
  word-break: break-word;
}
.est2m-price {
  font-size: 14px;
  font-weight: 700;
  white-space: nowrap;
  flex: 0 0 auto;
}
.est2m-card-foot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-top: 6px;
  font-size: 12px;
  color: #666;
}
.est2m-empty {
  text-align: center;
  font-size: 13px;
  color: #888;
  padding: 12px 0;
}

/* ---- teks kecil abu ---- */
.est2-sub { font-size: 11px; color: #888; line-height: 1.35; }

/* ---- INSTRUCTION ---- */
.est2-instr {
  margin-top: 10px;
  border-top: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
  padding-top: 8px;
}
.est2-instr-text {
  white-space: pre-wrap;            /* newline dari Enter dipertahankan */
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

/* ---- footer service/parts : wrap di layar sempit + ukuran HP ---- */
.service-footer,
.parts-footer {
  flex-wrap: wrap;
  row-gap: 6px;
}
.est2-mobile .service-footer-left { font-size: 11px; gap: 5px; }  /* global : 10px */
.est2-mobile .service-footer-left strong { font-size: 11px; }     /* global : 10px */
.service-total { font-size: 14px; }                               /* global : 16px */
.est2-mobile .parts-footer-right { font-size: 14px; }             /* global : 16px */

/* ---- 9. CALCULATION ---- */
.est2m-daterow {                    /* <<< BARU : sebelumnya belum ada style-nya */
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  font-size: 14px;
  padding: 6px 0;
  border-bottom: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
}
.est2m-daterow span {
  color: #888;
  font-weight: 600;
}
.est2m-grand {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-top: 8px;
  padding-top: 8px;
  border-top: 2px solid var(--uki-border-table, rgba(185, 77, 31, 0.35));
  font-size: 16px;                  /* desktop : 18px */
  font-weight: 700;
}
.est2m-disc { margin-top: 4px; text-align: right; font-size: 12px; }
</style>