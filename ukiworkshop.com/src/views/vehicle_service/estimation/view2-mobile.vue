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

    <!-- ---------- BARIS 1 : info-3 (layout khusus HP) — SATU BOX ----------
         DALAM BOX :
           baris 1 = badge No estimation (90% lebar box, center)
           baris 2 = label halaman (kiri) | Date of Receive Car + tgl (kanan) -->
    <div class="est2m-row1">
      <!-- TOPBAR : label halaman di kiri, tanggal di kanan -->
      <div class="est2m-topbar">
        <div class="est2m-dates-top input-group align-items-center" style="justify-content: flex-end; text-align: right;">
          <div class="group-item">
            <p class="input-title">Est. Date</p>
            <p>{{ models.date | formatDate }}</p>
          </div>
          <div class="separator text-muted">
            /
          </div>
          <div class="group-item">
            <p class="input-title">Exp. Date</p>
            <p>{{ models.expired_at | formatDate }}</p>
          </div>
        </div>
      </div>
      <!-- BOX : badge No (90% center) | label + Date of Receive Car -->
      <div class="area-box">

        <!-- BADGE No : lebar 90% box, posisi center -->
        <span class="badge badge-primary est2m-no-badge">{{ models.no }}</span>

        <!-- BARIS BAWAH : label halaman (kiri) | Date of Receive Car (kanan) -->
        <div class="est2m-row1-foot">
          <div class="est2m-row1-label">{{ $route.meta.label }}</div>
          <div class="est2m-row1-recv">
            <p class="est2m-row1-recv-title">Date of Receive Car</p>
            <p class="est2m-row1-recv-val">{{ models.submission_date | formatDate }}</p>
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
          {{ helpers.typeAbbr }}<br><template v-if="helpers.typeAbbr !== models.type">{{ models.type }}</template>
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

    <!-- ---------- BARIS 3 : wo-vehicle-pic (layout khusus HP)
         urutan : gambar polos -> plat -> odometer -> garis jalan (animasi)
                  -> brand/warna -> model|tahun -> VIN -> tombol History ---------- -->
    <div class="wo-vehicle-pic">
      <div class="area-box area-vehicle-pic">
        <div class="wo-pic-flow">

          <!-- 1. GAMBAR : polos — TANPA background / border / box-shadow -->
          <div class="wo-pic-imgbox">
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
          </div>

          <!-- 2. PLAT NOMOR + STNK (center, di bawah gambar) -->
          <div class="wo-pic-plate">
            <p class="wo-plate-nopol">{{ models.vehicle_detail.vehicle_number }}</p>
            <span class="wo-plate-line"></span>
            <p class="wo-plate-stnk">{{ models.vehicle_detail.stnk_date | formatDate }}</p>
          </div>

          <!-- 3. ODOMETER : icon + nilai (mis. 205.201) -->
          <div class="wo-pic-odo">
            <img class="wo-odo-img" src="/img/icon/odo.png" alt="Odometer" />
            <span class="wo-odo-val">{{ models.odometer_in | currency }}</span>
          </div>

          <!-- 4. GARIS JALAN : deretan JAJAR GENGGANG rounded,
               lampu brand menyala BERURUT kiri -> kanan lalu berulang.
               Jumlah segmen : ubah angka 10 pada v-for DAN pembagi 10 di :style
               (dua-duanya harus sama).
               Speed : variabel --est2m-road-speed di <style> -->
          <div class="wo-road">
            <span class="wo-road-dot"></span>
            <span class="wo-road-track">
              <span
                v-for="n in 10"
                :key="'woRoadSeg' + n"
                class="wo-road-seg"
                :style="{ animationDelay: 'calc(var(--est2m-road-speed, 2.6s) * ' + ((n - 1) / 10) + ')' }"
              ></span>
            </span>
            <span class="wo-road-dot"></span>
          </div>

          <!-- 5. BRAND + TYPE (kiri) .......... icon warna + WARNA (kanan) -->
          <div class="wo-pic-spec">
            <div class="wo-pc-line1">
              <span class="wo-pc-name">
                <span class="wo-pc-brand" v-if="models.vehicle_detail.brand_detail">{{ models.vehicle_detail.brand_detail.name }}</span>
                <span class="wo-pc-type" v-if="models.vehicle_detail.type_detail">{{ models.vehicle_detail.type_detail.name }}</span>
              </span>
              <span class="wo-pc-color" v-if="models.vehicle_detail.model_detail">
                <img class="wo-pc-ic-img-small" src="/img/icon/color_wheel.png" alt="Color" />
                {{ models.vehicle_detail.color_detail ? models.vehicle_detail.color_detail.name : 'N/A' }}
              </span>
            </div>
            <!-- MODEL | TAHUN -->
            <p class="wo-pc-model" v-if="models.vehicle_detail.model_detail">
              {{ models.vehicle_detail.model_detail.model }} | {{ models.vehicle_detail.year_production }}
            </p>
          </div>

          <!-- 6. VIN : icon membentang 2 baris + tombol History di KANAN -->
          <div class="wo-pic-vin">
            <img class="wo-pc-ic-img" src="/img/icon/chassis.png" alt="VIN" />
            <div class="wo-vin-info">
              <span class="wo-pc-label">VIN</span>
              <span class="wo-pc-val">{{ models.vehicle_detail.chassis_number }}</span>
            </div>
            <!-- TOMBOL HISTORY : sebelah KANAN blok VIN (fungsi tetap) -->
            <div class="wo-pic-actions">
              <button type="button" class="wo-odo-history" @click="actions.openVehicleHistoryModal()" title="Vehicle History">
                <img class="wo-odo-img" src="/img/icon/history.png" alt="History" />
              </button>
            </div>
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
            <!-- DISKON : pindah ke KANAN ATAS (posisi price sebelumnya) -->
            <div
              class="est2m-disc-col"
              v-if="v.discounts && v.discounts.length > 0 && (v.service_price >= (v.service_detail ? v.service_detail.price : 0))"
            >
              <div
                v-for="(d, i) in v.discounts"
                :key="'sd'+i"
                class="text-success est2m-disc"
              >
                <template v-if="d.discount_type === 'percent'">
                  {{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i>
                  : {{ (v.service_price - (v.service_price * d.value / 100)) | currency }}
                </template>
                <template v-else-if="d.discount_type === 'nominal'">
                  {{ d.value | currency }}
                  : {{ (v.service_price - d.value) | currency }}
                </template>
                <template v-else>- w/ disc : {{ d.value }}</template>
                <template v-if="d.terms_cond">
                  <div class="text-muted" style="font-size:8px;">
                    {{ d.terms_cond }}
                  </div>
                </template>
              </div>
            </div>
          </div>
          <!-- PRICE : pindah ke BAWAH, rata kanan (posisi disc sebelumnya) -->
          <div class="est2m-price est2m-price-under">{{ v.service_price | currency }}</div>
        </div>
      </template>
      <div v-else class="est2m-empty">No Data Available</div>

      <!-- FOOTER : hanya Total + disc (Est. Time pindah ke box ESTIMATION) -->
      <div class="service-footer">
        <div class="service-footer-right">
          <div class="service-total">Total : <strong>{{ models.total_service | currency }}</strong></div>
          <div v-if="helpers.hasAnyServiceDiscount">
            <div v-for="(opt, idx) in helpers.serviceDiscountOptions" :key="'sdo'+idx" class="text-success" style="font-size:12px;">
              - w/ disc : {{ opt | currency }}
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ========== 7. CUSTOMER ORDER PART (card list, kalau ada) ========== -->
    <div class="area-box signature" v-if="customerDeposits.length > 0">
      <h6 class="area-title">Customer Order Part</h6>
      <div class="est2m-card" v-for="item in customerDeposits.flatMap(d => d.items)" :key="'cop'+item.id">
        <div class="est2m-card-head">
          <div class="est2m-card-title">
            <b>{{ item.part_detail ? item.part_detail.part_name : '-' }}</b>
            <div class="est2-sub">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
          </div>
          <!-- TUKAR : badge available stock naik ke KANAN head -->
          <span
            class="est2m-stock"
            :class="{
              'badge badge-success': item.available_stock === 'ready stock',
              'badge badge-warning': item.available_stock === 'limited stock',
              'badge badge-danger': item.available_stock === 'out of stock'
            }"
          >{{ item.available_stock }}</span>
        </div>
        <div class="est2m-card-foot">
          <span>Qty : <b>{{ item.qty }}</b></span>
          <!-- TUKAR : price turun ke KANAN foot (style = TOTAL Parts: 14px tebal) -->
          <div class="est2m-price est2m-price-under">{{ item.price | currency }}</div>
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
            <!-- UNIT naik ke KANAN head (12px #666, TANPA label "Price :") -->
            <div class="est2m-card-foot">
              <b>{{ v.price | currency }}</b>
            </div>
          </div>
           <!-- QTY (kiri) + TOTAL (kanan) dalam 1 baris -->
          <div class="est2m-card-foot">
            <span>Qty : <b>{{ v.qty }}</b></span>
            <div class="est2m-price est2m-price-under">{{ (v.qty * v.price) | currency }}</div>
          </div>
        </div>
      </template>
      <div v-else class="est2m-empty">No Data Available</div>

      <div class="parts-footer">
        <div class="parts-footer-right">
          Total : <strong>{{ models.total_part | currency }}</strong>
        </div>
      </div>
    </div>

    <!-- ========== 8. ESTIMATION (Est. Time + Est. Cost, seperti tablet) ========== -->
    <div class="area-box">
      <h6 class="area-title">Estimation</h6>
      <div class="est2m-est-row">
        <span class="est2m-est-label">
          <img class="est2m-est-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
          Est. Time
        </span>
        <b>{{ Number(models.estimation_time || 0).toFixed(3) }} Hour</b>
      </div>
      <div class="est2m-est-row">
        <span class="est2m-est-label">
          <img class="est2m-est-icon" src="/img/icon/money.png" alt="Est. Cost" title="Est. Cost" />
          Est. Cost
        </span>
        <b>{{ models.estimation_cost | currency }}</b>
      </div>
    </div>

    <!-- ========== 9. CALCULATION (Est. Cost pindah ke box ESTIMATION) ========== -->
    <div class="area-box">
      <h6 class="area-title">Calculation</h6>
      <div class="est2m-daterow">
        <span>Total Service</span>
        <div class="est2m-calc-val">
          <b>{{ models.total_service | currency }}</b>
          <!-- keterangan diskon muncul di Total Service (seperti tablet) -->
          <div v-if="helpers.hasAnyServiceDiscount" class="est2m-calc-disc">
            <div v-for="(opt, idx) in helpers.serviceDiscountOptions" :key="'tsdo'+idx" class="text-success">
              - w/ disc : {{ opt | currency }}
            </div>
          </div>
        </div>
      </div>
      <div class="est2m-daterow">
        <span>Total Parts</span>
        <b>{{ models.total_part | currency }}</b>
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
  --est2m-row2-info1: 40%;        /* lebar info-1 (type) di baris 2   */
  --est2m-row2-info2: 60%;        /* lebar info-2 (estimator)          */
  --est2m-no-size: 16px;          /* ukuran teks badge No (pita 90%)   */
  --est2m-engine-height: 220px;   /* tinggi box engine (isi absolute)  */
  --est2m-engine-left: 50%;       /* posisi mulai teks engine dari kiri
                                     (desktop 55%; HP lebih lega di 50%) */
  --est2m-cust-height: 180px;     /* tinggi box customer (isi absolute)*/
  /* --- IMAGE MENONJOL DI ATAS BOX (baris 3) --- */
  --est2m-img-h: 160px;            /* tinggi image — adjust di sini */
  --est2m-img-out: 0.6;            /* fraksi image DI ATAS tepi box :
                                      0.6 = 60% di atas, 40% masuk box.
                                      HARUS angka desimal, jangan 60% */

  /* --- GARIS JALAN : jajar genjang berurut --- */
  --est2m-road-speed: 1.5s;       /* durasi 1 putaran lampu berurut
                                     (makin KECIL = makin cepat) */
  --est2m-road-thick: 10px;       /* tinggi tiap jajar genjang */
  --est2m-road-tilt: -40deg;      /* kemiringan (makin negatif = makin miring) */
  --est2m-road-radius: 4px;       /* border radius tiap sudut */
  --est2m-road-gap: 6px;          /* jarak antar jajar genjang */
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
   BARIS 1 : info-3 versi HP — SATU BOX
   -------------------------------------------------------------
     DALAM BOX :
       baris 1 = badge No estimation (90% lebar box, center)
       baris 2 = label halaman (kiri)
                 | Date of Receive Car + tanggal (kanan)
   ============================================================= */
.est2m-row1 {
  display: flex;
  flex-direction: column;
  gap: 6px;                       /* jarak topbar <-> box */
  width: 100%;
  box-sizing: border-box;
}

/* --- TOPBAR : label kiri | tanggal kanan (di ATAS box) --- */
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
  width: auto;
  max-width: 100%;
}

/* --- Est. Date | / | Exp. Date (rata kanan) ---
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
  align-items: stretch;
  gap: 10px;                      /* jarak badge <-> baris bawah */
  padding: 12px;
  overflow: hidden;               /* pengaman : isi tidak keluar box */
}

/* --- BADGE No : lebar 90% box, center, gaya pita memanjang --- */
.est2m-no-badge {
  align-self: center;             /* center horizontal di dalam box */
  width: 90%;                     /* <<< 90% dari lebar box */
  box-sizing: border-box;
  padding: 6px 12px;              /* override .badge bawaan (6px 16px) */
  text-align: center;
  font-size: var(--est2m-no-size, 16px);
  font-weight: 700;
  letter-spacing: 1px;
  line-height: 1.3;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;        /* No kepanjangan -> dipotong rapi */
  border-radius: 8px;
  /* gradient brand supaya matching tema HP (kalau mau biru badge-primary
     bawaan, hapus 2 baris background & box-shadow di bawah) */
  /* background: linear-gradient(135deg, var(--uki-brand-solid, #bb3e08), var(--uki-brand-deep, #b94d1f));
  color: #ffffff;
  box-shadow: 0 2px 6px rgba(185, 77, 31, 0.30); */
}

/* --- BARIS BAWAH : label halaman (kiri) | Date of Receive Car (kanan) --- */
.est2m-row1-foot {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: flex-end;          /* baseline bawah sejajar */
  gap: 10px;
  min-width: 0;
}
.est2m-row1-label {
  flex: 1 1 auto;
  min-width: 0;
  font-size: 15px;
  font-weight: 600;
  line-height: 1.3;
  overflow-wrap: break-word;      /* label panjang -> turun baris rapi */
}
.est2m-row1-recv {
  flex: 0 1 auto;
  min-width: 0;
  text-align: right;
}
.est2m-row1-recv-title {
  margin: 0;
  font-size: 9px;
  font-weight: 500;
  line-height: 1.2;
}
.est2m-row1-recv-val {
  margin: 0;
  font-size: 12px;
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
  width: 38px;
  height: 38px;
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

/* =============================================================
   BARIS 3 : wo-vehicle-pic — IMAGE MENONJOL DI ATAS BOX (khusus HP)
   -------------------------------------------------------------
   layering : 60% tinggi image berada DI ATAS tepi box (menonjol ke
              baris atas), 40% sisanya MASUK ke dalam box.
              Rasio diatur dari variabel --est2m-img-out (0.6).
   isi box  : plat -> odometer -> garis jalan animasi -> brand/warna
              -> model|tahun -> VIN -> tombol History
   image    : polos — TANPA background / border / box-shadow
   ============================================================= */
.est2-mobile .wo-vehicle-pic {
  width: 100%;
  min-width: 0;
  padding: 0;
  height: auto;                    /* isi box mengikuti isi (auto) */

  /* RUANG di atas box : mendorong box turun sebesar bagian image yang
     menonjol (60% tinggi image) supaya TIDAK menimpa baris info-1/2 */
  margin-top: calc(var(--est2m-img-h, 170px) * var(--est2m-img-out, 0.6));
}

/* kontainer isi : tumpuk vertikal */
.wo-pic-flow {
  position: relative;              /* <<< anchor untuk image absolute */
  display: flex;
  flex-direction: column;
  align-items: stretch;
  gap: 10px;                       /* jarak antar blok isi */
  /* padding atas = bagian image yang MASUK ke dalam box (40% tinggi image)
     + jarak 10px ke konten pertama (plat nomor) */
  padding: calc(var(--est2m-img-h, 170px) * (1 - var(--est2m-img-out, 0.6)) + 10px) 12px 12px;
  box-sizing: border-box;
}

/* --- 1. GAMBAR : layer ATAS — menonjol 60% di atas tepi box, 40% masuk box.
     polos : TANPA background / border / box-shadow --- */
.wo-pic-imgbox {
  position: absolute;
  left: 0;
  right: 0;                        /* lebar penuh -> image center dgn flex */
  /* 60% tinggi image berada DI ATAS tepi box (top negatif) */
  top: calc(var(--est2m-img-h, 170px) * var(--est2m-img-out, 0.6) * -1);
  height: var(--est2m-img-h, 170px);   /* <<< adjust tinggi image di sini */
  display: flex;
  justify-content: center;
  align-items: center;
  min-width: 0;
  z-index: 3;                      /* layer atas (di atas background box) */
}
.wo-pic-imgbox .wo-pic-img {
  height: 100%;
  width: auto;
  max-width: 88%;
  object-fit: contain;
  background: none;                /* <<< sesuai permintaan : polos */
  border: none;
  box-shadow: none;
}
.wo-pic-imgbox .wo-pic-noimage .fa { font-size: 22px; }   /* desktop : 28px */
.wo-pic-imgbox .wo-pic-noimage p { margin: 4px 0 0 0; font-size: 12px; }

/* --- 2. PLAT NOMOR + STNK : center, di bawah gambar --- */
.est2-mobile .wo-pic-plate {
  position: static;                /* desktop : absolute pojok kanan atas */
  top: auto;
  right: auto;
  align-self: center;              /* center horizontal */
  min-width: 90%;                    /* desktop : 183px */
  min-height: 0;                   /* desktop : 70px  */
  padding: 4px 14px;               /* desktop : 6px 16px */
  margin-top: 2px;
}
.est2-mobile .wo-plate-nopol { font-size: 16px; letter-spacing: 3px; } /* desktop : 20px / 2px */
.est2-mobile .wo-plate-line  { margin: 3px 0; }
.est2-mobile .wo-plate-stnk  { font-size: 11px; letter-spacing: 2px; }         /* desktop : 14px */

/* --- 3. ODOMETER : icon + nilai (center, tanpa label) --- */
.est2-mobile .wo-pic-odo {
  position: static;                /* desktop : absolute pojok kanan bawah */
  bottom: auto;
  right: auto;
  justify-content: center;         /* icon + nilai di tengah */
  align-items: center;
  gap: 6px;
}
.est2-mobile .wo-pic-odo .wo-odo-img { width: 22px; height: 22px; }  /* desktop : 28px */
.est2-mobile .wo-pic-odo .wo-odo-val {
  font-size: 16px;
  font-weight: 700;
}

/* --- 4. GARIS JALAN : deretan JAJAR GENGGANG rounded (o / / / o)
     segmen  = kotak miring (skewX) + border-radius -> jajar genjang membulat,
               lebar sama, berurut penuh sampai akhir
     animasi = lampu brand menyala BERURUT dari kiri -> kanan lalu berulang
               (hanya opacity -> GPU composited, ringan)
     delay   = per segmen dikirim dari template (inline) lewat
               "animation-delay: inherit" di ::after
     speed   = --est2m-road-speed (1 putaran penuh) --- */
.wo-road {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 8px;
  width: 100%;
  padding: 4px;
  box-sizing: border-box;
}
.wo-road-dot {                     /* titik ujung : o ....... o */
  width: 10px;
  height: 10px;
  box-sizing: border-box;
  border-radius: 50%;
  border: 2px solid rgba(185, 77, 31, 0.55);
  background: #ffffff;
  flex: 0 0 auto;
}

/* track : baris flex berisi N jajar genjang (tanpa rail/tanpa overflow
   supaya sudut miring segmen ujung tidak terpotong) */
.wo-road-track {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: var(--est2m-road-gap, 6px);
  flex: 1 1 auto;
  min-width: 0;
  height: var(--est2m-road-thick, 14px);
}

/* 1 SEGMENT : kotak dimiringkan + sudut membulat = jajar genjang */
.wo-road-seg {
  position: relative;
  flex: 1 1 0;                     /* semua segmen sama lebar -> penuh s.d. akhir */
  min-width: 0;
  height: 100%;
  border-radius: var(--est2m-road-radius, 5px);
  transform: skewX(var(--est2m-road-tilt, -20deg));
  background: rgba(185, 77, 31, 0.14);      /* kondisi idle (redup) */
}

/* lapisan CAHAYA brand di atas segmen — yang dianimasikan hanya opacity */
.wo-road-seg::after {
  content: "";
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  border-radius: inherit;          /* sudut mengikuti segmen (ikut miring) */
  background: linear-gradient(
    90deg,
    var(--uki-brand-deep, #b94d1f) 0%,
    var(--uki-brand-solid, #bb3e08) 100%
  );
  opacity: 0;
  animation-name: est2m-seg-chase;
  animation-duration: var(--est2m-road-speed, 2.6s);
  animation-timing-function: linear;
  animation-iteration-count: infinite;
  animation-delay: inherit;        /* <<< jeda per segmen datang dari inline
                                      style elemen induk (STEP 2) */
}
/* lampu : nyala cepat -> hold -> padam -> menunggu giliran siklus berikutnya.
   Karena delay tiap segmen berurut, lampu berjalan kiri -> kanan -> ulang */
@keyframes est2m-seg-chase {
  0%   { opacity: 0; }
  3%   { opacity: 1; }
  15%  { opacity: 1; }
  21%  { opacity: 1; }
  100% { opacity: 0; }
}

/* --- 5. BRAND + TYPE .......... icon warna + WARNA / MODEL | TAHUN --- */
.wo-pic-spec {
  display: flex;
  flex-direction: column;
  gap: 2px;
  min-width: 0;
}
.wo-pc-line1 {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: baseline;
  gap: 8px;
  min-width: 0;
}
.wo-pc-name {
  display: flex;
  flex-direction: column;         /* <<< TYPE turun DI BAWAH brand (bukan sebaris) */
  align-items: flex-start;
  gap: 1px;
  min-width: 0;
  flex: 1 1 auto;                 /* kolom kiri mengisi sisa ruang -> type wrap
                                     di sini dan TIDAK menimpa color di kanan */
}
.wo-pic-spec .wo-pc-brand {
  margin: 0;
  font-size: 17px;                 /* desktop : 32px */
  font-weight: 700;
  line-height: 1.2;
}
.wo-pic-spec .wo-pc-type {
  margin: 0;
  font-size: 14px;                 /* desktop : 14px */
  font-weight: 600;
  overflow-wrap: break-word;
}
.wo-pc-color {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  flex: 0 0 auto;
  font-size: 11px;
  font-weight: 600;
  white-space: nowrap;
}
.wo-pic-spec .wo-pc-ic-img-small { width: 13px; height: 13px; }  /* desktop : 18px */
.wo-pic-spec .wo-pc-model {
  margin: 0;
  font-size: 12px;                 /* desktop : 13px */
  font-weight: 600;
  color: #666;
}

/* --- 6. VIN : icon membentang MENCAKUP 2 baris (label + nilai)
     [icon]  VIN
             MHKA4DB3JGJ068993
     tinggi icon = tinggi label + nilai (align-items stretch,
     object-fit contain supaya gambar tidak gepeng) --- */
.wo-pic-vin {
  display: flex;
  flex-direction: row;
  align-items: stretch;            /* <<< icon ikut membentang 2 baris */
  gap: 8px;
  min-width: 0;
}
.wo-pic-vin .wo-pc-ic-img {
  width: var(--est2m-vin-icon, 22px);   /* lebar icon — tinggi ikut 2 baris */
  height: auto;
  align-self: stretch;             /* icon naik-turun mengikuti tinggi teks */
  object-fit: contain;             /* gambar tetap proporsional (tidak gepeng) */
  flex: 0 0 auto;
}
.wo-vin-info {
  display: flex;
  flex-direction: column;
  gap: 2px;
  min-width: 0;
}
.wo-pic-vin .wo-pc-label {
  font-size: 11px;                 /* desktop : 14px */
  font-weight: 500;
  color: #888;
  line-height: 1.2;
}
.wo-pic-vin .wo-pc-val {
  font-size: 12px;                 /* desktop : 16px */
  font-weight: 700;
  line-height: 1.2;
  white-space: normal;
  overflow-wrap: break-word;
  word-break: break-all;           /* VIN panjang -> aman walau sempit */
}

/* --- 7. TOMBOL HISTORY : di sebelah KANAN blok VIN (anak dari .wo-pic-vin)
     margin-left : auto = dorong tombol ke tepi kanan baris VIN.
     Kalau mau tombol MENEMPEL persis di sebelah teks VIN
     (bukan di tepi kanan), hapus baris margin-left. --- */
.wo-pic-actions {
  display: flex;
  align-items: center;
  margin-left: auto;              /* dorong ke tepi kanan baris VIN */
  align-self: center;             /* center vertikal terhadap 2 baris VIN */
  flex: 0 0 auto;                 /* tombol tidak ikut menyusut */
}
.est2-mobile .wo-pic-actions .wo-odo-history { padding: 5px 8px; }
.est2-mobile .wo-pic-actions .wo-odo-img { width: 20px; height: 20px; }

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
  font-size: 12px;                   /* desktop : 18px */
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
  font-size: 13px;                  /* desktop : 18px */
  margin: 0 0 2px 0;
}
.est2-mobile .wo-info5-line {
  font-size: 11px;                  /* desktop : 14px */
  margin: 1px 0;
}
.est2-mobile .wo-info5-line .fa { width: 14px; margin-right: 4px; } /* desktop : 16px / 6px */
.est2-mobile .wo-info5-address {
  font-size: 10px;                  /* desktop : 12px */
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
  font-size: 12px;
  overflow-wrap: break-word;
  word-break: break-word;
}
.est2m-price {
  font-size: 14px;
  font-weight: 700;
  white-space: nowrap;
  flex: 0 0 auto;
}
/* --- SERVICE card : posisi DISKON & PRICE ditukar ---
     disc  = kolom KANAN di dalam card-head (rata kanan)
     price = baris terpisah di BAWAH head (rata kanan) */
.est2m-disc-col {
  flex: 0 1 auto;
  min-width: 0;
  text-align: right;
}
.est2m-card-head .est2m-disc {
  margin-top: 0;                 /* disc pertama tidak tambah jarak */
}
.est2m-card-head .est2m-disc + .est2m-disc {
  margin-top: 4px;               /* opsi disc ke-2, dst. */
}
.est2m-price-under {
  display: block;
  margin-top: 4px;
  text-align: right;
  color: var(--uki-text-body, #666);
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
/* --- PARTS card : UNIT di kanan atas head (12px #666, tanpa label),
     QTY tetap di bawah kiri (tempat asal) --- */
.est2m-card-head .est2m-card-foot {
  display: block;                /* isi 1 nilai -> tidak perlu flex row */
  flex: 0 0 auto;
  min-width: 0;
  margin-top: 0;                 /* global foot : 6px */
  text-align: right;
  white-space: nowrap;           /* "Rp 205.201" tidak pecah baris */
}
/* TOTAL di dalam baris QTY : tempel kanan, margin bawaan dibuang */
.est2m-card-foot .est2m-price-under {
  margin-top: 0;                 /* aslinya 4px untuk block terpisah */
}
/* --- COP card : badge available stock di KANAN head (lebar dikurangi) --- */
.est2m-card-head .est2m-stock {
  flex: 0 0 auto;                /* tidak ikut menyusut */
  min-width: 0;
  max-width: 45%;                /* <<< batasi lebar badge */
  font-size: 10px;               /* badge bawaan : lebih besar */
  padding: 3px 8px;              /* badge bawaan : lebih lega */
  white-space: nowrap;           /* "out of stock" tidak pecah baris */
  overflow: hidden;
  text-overflow: ellipsis;       /* kepanjangan -> dipotong rapi */
}

/* --- PARTS footer : Total Parts menempel KANAN ---
     (global space-between + 1 anak = jatuh ke kiri, jadi dipaksa ke kanan) */
.est2-mobile .parts-footer {
  justify-content: flex-end;
}
.est2m-empty {
  text-align: center;
  font-size: 13px;
  color: #888;
  padding: 12px 0;
}

/* ---- teks kecil abu ---- */
.est2-sub { font-size: 9px; color: #888; line-height: 1.35; }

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

/* --- service-footer HP : Total + "- w/ disc" dipaksa ke KANAN ---
     (footer sekarang hanya berisi kanan; column stretch membuat
     anak ikut melebar penuh, jadi isinya dikunci kanan satu per satu) */
.est2-mobile .service-footer-right {
  display: flex;
  flex-direction: column;
  align-items: flex-end;           /* semua isi -> kanan */
  min-width: 0;
  margin-left: auto;               /* blok kanan nempel tepi kanan */
}
.est2-mobile .service-footer-right .service-total,
.est2-mobile .service-footer-right .text-success {
  margin-left: auto;               /* Total & "- w/ disc" -> kanan */
  text-align: right;
}

/* ---- 8. ESTIMATION (Est. Time + Est. Cost, seperti tablet) ---- */
.est2m-est-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  font-size: 14px;
  padding: 6px 0;
  border-bottom: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
}
.est2m-est-row:last-child { border-bottom: none; }
.est2m-est-label {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  color: #888;
  font-weight: 600;
}
.est2m-est-icon {
  width: 16px;
  height: 16px;
  object-fit: contain;
  display: block;
  flex: 0 0 auto;
}

/* nilai Total Service : nilai + "- w/ disc" di bawahnya (seperti tablet) */
.est2m-calc-val {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  min-width: 0;
}
.est2m-calc-disc {
  margin-top: 2px;
  font-size: 12px;
  font-weight: 400;
  text-align: right;
}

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
.est2m-disc { margin-top: 4px; text-align: right; font-size: 10px; }
</style>