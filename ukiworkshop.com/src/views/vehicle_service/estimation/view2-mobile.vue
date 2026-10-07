<template>
  <div class="view-estimation-2 est2-responsive est2-mobile">
    <!-- ========== 1. KENDARAAN ========== -->
    <div class="area-box">
      <div class="est2m-pic">
        <img
          v-if="models.vehicle_detail.model_detail && models.vehicle_detail.model_detail.image"
          :src="models.vehicle_detail.model_detail.image"
          alt="Vehicle Picture"
        />
        <div v-else class="wo-pic-noimage">
          <i class="fa fa-car"></i>
          <p>Vehicle Picture</p>
        </div>
      </div>

      <div class="est2m-badges">
        <span class="badge badge-primary">{{ models.no || '-' }}</span>
        <span class="badge badge-brown">{{ helpers.typeAbbr }}</span>
        <span class="est2m-estimator"><i class="fa fa-user mr-1"></i>{{ models.created_by ? models.created_by.name : '-' }}</span>
      </div>

      <p class="est2m-brand" v-if="models.vehicle_detail.brand_detail">{{ models.vehicle_detail.brand_detail.name }}</p>
      <p class="est2m-model" v-if="models.vehicle_detail.model_detail">
        {{ models.vehicle_detail.model_detail.model }} | {{ models.vehicle_detail.year_production }}
      </p>

      <div class="est2m-tags">
        <div class="est2m-tag">
          <span>Plate</span>
          <b>{{ models.vehicle_detail.vehicle_number || '-' }}</b>
        </div>
        <div class="est2m-tag">
          <span>VIN</span>
          <b>{{ models.vehicle_detail.chassis_number || '-' }}</b>
        </div>
        <div class="est2m-tag">
          <span>Odometer</span>
          <b>{{ models.odometer_in | currency }}</b>
        </div>
        <div class="est2m-tag">
          <span>Receive</span>
          <b>{{ models.submission_date | formatDate }}</b>
        </div>
        <div class="est2m-tag">
          <span>Color</span>
          <b>{{ models.vehicle_detail.color_detail ? models.vehicle_detail.color_detail.name : '-' }}</b>
        </div>
        <div class="est2m-tag">
          <span>Vehicle Type</span>
          <b>{{ models.vehicle_detail.type_detail ? models.vehicle_detail.type_detail.name : '-' }}</b>
        </div>
        <div class="est2m-tag">
          <span>STNK Date</span>
          <b>{{ models.vehicle_detail.stnk_date | formatDate }}</b>
        </div>
      </div>

      <button type="button" class="wo-odo-history est2m-history" @click="actions.openVehicleHistoryModal()" title="Vehicle History">
        <img class="wo-odo-img" src="/img/icon/history.png" alt="History" />
        <span>Vehicle History</span>
      </button>
    </div>

    <!-- ========== 2. TANGGAL ========== -->
    <div class="area-box">
      <div class="est2m-daterow">
        <span>Estimation Date</span>
        <b>{{ models.date | formatDate }}</b>
      </div>
      <div class="est2m-daterow">
        <span>Expire Date</span>
        <b>{{ models.expired_at | formatDate }}</b>
      </div>
      <div class="est2m-daterow">
        <span>Date of Receive Car</span>
        <b>{{ models.submission_date | formatDate }}</b>
      </div>
    </div>

    <!-- ========== 3. ENGINE ========== -->
    <div class="area-box" v-if="models.vehicle_detail.model_detail">
      <h6 class="area-title">Engine Information</h6>
      <div class="est2m-specgrid">
        <div class="est2m-spec">
          <span>Engine Name</span>
          <b>{{ models.vehicle_detail.model_detail.engine_name }}</b>
        </div>
        <div class="est2m-spec">
          <span>Engine Number</span>
          <b>{{ models.vehicle_detail.engine_number }}</b>
        </div>
        <div class="est2m-spec">
          <span>Volume</span>
          <b>{{ models.vehicle_detail.model_detail.cc }} CC</b>
        </div>
        <div class="est2m-spec">
          <span>Cylinder</span>
          <b>{{ models.vehicle_detail.model_detail.cylinder }}</b>
        </div>
        <div class="est2m-spec">
          <span>Transmission</span>
          <b>{{ models.vehicle_detail.transmission }}</b>
        </div>
      </div>
    </div>

    <!-- ========== 4. CUSTOMER ========== -->
    <div class="area-box" v-if="models.customer_detail">
      <h6 class="area-title">Customer</h6>
      <p class="est2m-cust-name">{{ models.customer_detail.name }}</p>
      <div class="est2m-daterow">
        <span>Phone</span>
        <b>{{ models.customer_detail.phone }}</b>
      </div>
      <div class="est2m-daterow">
        <span>PIC</span>
        <b>{{ models.pic_name }} | {{ models.pic_phone }}</b>
      </div>
      <p class="est2m-addr">
        <i class="fa fa-map-marker text-danger mr-1"></i>
        {{ models.customer_detail.address }}
        <template v-if="models.customer_detail.city && models.customer_detail.province">
          - {{ models.customer_detail.city.name }} / {{ models.customer_detail.province.name }}
        </template>
      </p>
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
   Gaya card list mengikuti pola delivery_schedule/mobile.vue
   ============================================================= */
.est2-responsive {
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.est2-responsive > .area-box {
  height: auto;
  padding: 14px;
}

/* ---- 1. KENDARAAN ---- */
.est2m-pic {
  text-align: center;
  margin-bottom: 8px;
}
.est2m-pic img {
  width: 100%;
  max-height: 170px;
  object-fit: contain;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.6);
  display: block;
}
.est2m-badges {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
  margin-bottom: 6px;
}
.est2m-estimator { font-size: 12px; font-weight: 600; color: #888; }
.est2m-brand { margin: 0; font-size: 26px; font-weight: 700; line-height: 1.1; }
.est2m-model { margin: 0 0 10px 0; font-size: 14px; font-weight: 600; }
.est2m-tags {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px;
  margin-bottom: 10px;
}
.est2m-tag {
  background: rgba(255, 255, 255, 0.55);
  border: 1px solid rgba(255, 255, 255, 0.45);
  border-radius: 10px;
  padding: 8px 10px;
  min-width: 0;
}
.est2m-tag span {
  display: block;
  font-size: 10px;
  color: #888;
  font-weight: 600;
  margin-bottom: 2px;
}
.est2m-tag b {
  font-size: 13px;
  display: block;
  overflow-wrap: break-word;
  word-break: break-word;
}
.est2m-history {
  width: 100%;
  min-height: 44px;                 /* target sentuh nyaman */
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 600;
}

/* ---- baris label : nilai (dipakai tanggal / customer / calculation) ---- */
.est2m-daterow {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  padding: 8px 0;
  border-bottom: 1px dashed var(--uki-border-table, rgba(185, 77, 31, 0.2));
  font-size: 13px;
}
.est2m-daterow:last-child { border-bottom: none; }
.est2m-daterow span { color: #888; font-weight: 600; }
.est2m-daterow b { text-align: right; }

/* ---- 3. ENGINE ---- */
.est2m-specgrid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 8px;
}
.est2m-spec {
  background: rgba(255, 255, 255, 0.55);
  border: 1px solid rgba(255, 255, 255, 0.45);
  border-radius: 10px;
  padding: 8px 10px;
  min-width: 0;
}
.est2m-spec span {
  display: block;
  font-size: 10px;
  color: #888;
  font-weight: 600;
  margin-bottom: 2px;
}
.est2m-spec b {
  font-size: 13px;
  display: block;
  overflow-wrap: break-word;
  word-break: break-word;
}

/* ---- 4. CUSTOMER ---- */
.est2m-cust-name { font-size: 17px; font-weight: 700; margin: 0 0 4px 0; }
.est2m-addr { font-size: 12px; line-height: 1.5; margin: 8px 0 0 0; }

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
.est2m-disc { font-size: 12px; margin-top: 4px; }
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

/* ---- footer service/parts : wrap di layar sempit ---- */
.service-footer,
.parts-footer {
  flex-wrap: wrap;
  row-gap: 6px;
}
.service-total { font-size: 14px; }

/* ---- 9. CALCULATION ---- */
.est2m-grand {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 10px;
  margin-top: 8px;
  padding-top: 8px;
  border-top: 2px solid var(--uki-border-table, rgba(185, 77, 31, 0.35));
  font-size: 17px;
  font-weight: 700;
}
.est2m-disc { text-align: right; }
</style>