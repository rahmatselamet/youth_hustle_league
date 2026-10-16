<template>
  <div class="view-wo-2 wo-r-wrap view-partman-mobile form-mode">
    <template v-if="vehicleSelected">
      <!-- 1. STATUS ROW HP -->
      <div class="status-row area-box">
        <div class="wom-status-row-top">
          <div class="wo-status-head"><span class="wo-status-indicator"><img v-if="helpers.statusIcon" class="wo-status-icon" :src="helpers.statusIcon" /><span v-else class="wo-status-spinner"></span></span><span class="wo-status-value">{{ models.status_display }}</span></div>
          <div class="wo-status-payment"><span class="wo-status-pay-value">{{ models.status_payment_display || '-' }}</span><img class="wo-status-pay-icon" src="/img/icon/bill.png" alt="Payment" /></div>
        </div>
        <div class="wo-status-progress"><div class="wo-status-percent-row"><span class="wo-status-percent">{{ helpers.woProgressPercent }} %</span></div><div class="wo-status-track"><div class="wo-status-point"><span class="wo-status-dot wo-status-dot-start"></span></div><div class="wo-status-bar"><div class="wo-status-bar-fill" :style="{ width: helpers.woProgressPercent + '%' }"></div><span class="wo-status-mark wo-status-mark-1"></span><span class="wo-status-mark wo-status-mark-2"></span></div><div class="wo-status-point"><span class="wo-status-dot wo-status-dot-end" :class="{ 'is-done': helpers.woProgressLevel >= 8 }"></span></div></div></div>
        <div class="wo-status-users">
          <div class="wo-status-user"><div class="wo-status-avatar"><img v-if="models.created_by && models.created_by.photo" :src="models.created_by.photo" /><img v-else src="/img/avatars/male.jpeg" /></div><p class="wo-status-user-role">Service Advisor</p><p class="wo-status-user-name">{{ (models.created_by && models.created_by.name) ? models.created_by.name : '-' }}</p></div>
          <div class="wo-status-user"><div class="wo-status-avatar"><img v-if="models.karu_detail && models.karu_detail.photo" :src="models.karu_detail.photo" /><img v-else src="/img/avatars/male.jpeg" /></div><p class="wo-status-user-role">Foreman</p><p class="wo-status-user-name">{{ (models.karu_detail && models.karu_detail.name) ? models.karu_detail.name : '-' }}</p></div>
          <button type="button" class="wo-status-chevron" :class="{ 'is-open': showStatusDetail }" @click="showStatusDetail = !showStatusDetail"><i class="fa" :class="showStatusDetail ? 'fa-chevron-down' : 'fa-chevron-left'"></i></button>
        </div>
        <div class="wom-status-row2" v-if="models.note"><div class="wo-status-note"><img class="wo-status-note-icon" src="/img/icon/post_it.png" /><div class="wo-status-note-body"><span class="wo-status-note-value">{{ models.note }}</span></div></div></div>
        <div v-if="models.wo_return_number" class="wom-return"><span class="badge badge-warning">Return : {{ models.wo_return_number }}</span></div>
        <p class="wo-status-cancel" v-if="models.status === 'cancel'">{{ models.cancel_reason || '-' }}</p>
        <div class="wo-status-detail" v-if="showStatusDetail">
          <div class="wo-status-detail-item"><span class="wo-status-detail-label">Checklist</span><span class="wo-status-detail-value" :class="models.status_unit_checklist === 'done' ? 'text-success' : ''">{{ models.status_unit_checklist_display || '-' }}</span></div>
          <div class="wo-status-detail-item"><span class="wo-status-detail-label">Part</span><span class="wo-status-detail-value">{{ models.partman_status_display || '-' }}</span></div>
          <div class="wo-status-detail-item"><span class="wo-status-detail-label">Complaint</span><span class="wo-status-detail-value">{{ models.status_complaints_display || '-' }}</span></div>
          <div class="wo-status-detail-item"><span class="wo-status-detail-label">Mechanic</span><span class="wo-status-detail-value">{{ models.mechanic_status_display || '-' }}</span></div>
        </div>
      </div>

      <!-- 2. ROW1 -->
      <div class="wom-row1">
        <div class="wom-topbar"><div class="wom-dates-top input-group align-items-center" style="justify-content: flex-end; text-align: right;"><div class="group-item"><p class="input-title">WO Date</p><p>{{ models.date | formatDate }}</p></div><div class="separator text-muted">/</div><div class="group-item"><p class="input-title">Expire Date</p><p>{{ models.expired_at | formatDate }}</p></div></div></div>
        <div class="area-box"><span class="badge badge-primary wom-no-badge">{{ models.no || '-' }}</span><div class="wom-row1-foot"><div class="wom-row1-label">{{ $route.meta.label }}</div><div class="wom-row1-recv"><p class="wom-row1-recv-title">Date of Receive Car</p><p class="wom-row1-recv-val">{{ models.submission_date | formatDate }}</p></div></div></div>
      </div>

      <!-- 3. ROW2 -->
      <div class="wom-row2"><div class="info-1"><span class="wom-type-val">{{ helpers.typeAbbr }}<br><template v-if="helpers.typeAbbr !== models.type">{{ models.type }}</template></span></div><div class="info-2"><div class="wom-est"><span class="wom-est-title">Estimator</span><span class="wom-est-name">{{ helpers.estimatorName }}</span></div></div></div>

      <!-- 4. VEHICLE PIC -->
      <vehicle-pic :models="models" @open-history="actions.openVehicleHistoryModal" />

      <!-- 5. ENGINE -->
      <div class="info-4"><div class="area-box area-box-info-4"><div class="wo-info4-grid" v-if="models.vehicle_detail && models.vehicle_detail.model_detail"><div class="info4-item"><div class="info4-icon"><img src="/img/icon/engine.png" /></div><div class="info4-info"><p class="info4-title">Engine Name</p><p class="info4-value">{{ models.vehicle_detail.model_detail.engine_name }}</p></div></div><div class="info4-item"><div class="info4-icon"><img src="/img/icon/eight.png" /></div><div class="info4-info"><p class="info4-title">Engine Number</p><p class="info4-value">{{ models.vehicle_detail.engine_number }}</p></div></div><div class="info4-item"><div class="info4-icon"><img src="/img/icon/cc.png" /></div><div class="info4-info"><p class="info4-title">Volume</p><p class="info4-value">{{ models.vehicle_detail.model_detail.cc }} CC</p></div></div><div class="info4-item"><div class="info4-icon"><img src="/img/icon/piston.png" /></div><div class="info4-info"><p class="info4-title">Cylinder</p><p class="info4-value">{{ models.vehicle_detail.model_detail.cylinder }} Cylinder</p></div></div><div class="info4-item"><div class="info4-icon"><img v-if="(models.vehicle_detail.transmission || '').toUpperCase() === 'MT'" src="/img/icon/mt.png" /><img v-else src="/img/icon/at.png" /></div><div class="info4-info"><p class="info4-title">Transmission</p><p class="info4-value">{{ models.vehicle_detail.transmission }}</p></div></div></div></div></div>

      <!-- 6. CUSTOMER -->
      <div class="info-5"><div class="area-box area-box-info-5" :style="{ backgroundImage: 'url(' + helpers.cloudBackground + ')' }"><div class="wo-info5-weather"><img :src="helpers.weatherIcon" /></div><div class="wo-info5-overlay"></div><div class="wo-info5-content" v-if="models.customer_detail"><div class="wo-info5-customer"><div class="wo-info5-avatar"><img src="/img/user.png" /></div><div class="wo-info5-nama"><p class="wo-info5-name">{{ models.customer_detail.name }}</p><p class="wo-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ models.customer_detail.phone }}</p><p class="wo-info5-line"><i class="fa fa-user text-muted"></i> PIC : {{ models.pic_name }} | {{ models.pic_phone }}</p></div></div><div class="wo-info5-address"><i class="fa fa-map-marker text-danger"></i><span>{{ models.customer_detail.address }}<br /><template v-if="models.customer_detail.city && models.customer_detail.province">{{ models.customer_detail.city.name }} - {{ models.customer_detail.province.name }}</template></span></div></div></div></div>

      <!-- 7. ISSUE -->
      <div class="area-box"><h6 class="area-title">Issue Information</h6><template v-if="(models.complaints || []).length > 0"><div class="wo-r-card" v-for="(v,k) in models.complaints" :key="'iss'+k"><div class="wo-r-card-head"><b class="wo-r-card-title">{{ v.complaint }}</b><span :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-info')">{{ v.status }}</span></div></div></template><div v-else class="wo-r-empty">No Data Available</div><div class="wo-r-instr"><h6 class="area-title">Instruction</h6><div class="wo-r-instr-text">{{ models.instruction || '-' }}</div></div></div>

      <!-- 8. MECHANICS icon version -->
      <div class="area-box"><h6 class="area-title">Mechanics</h6><div class="wom-mec-card" v-for="(g, gi) in helpers.mechanicGroups" :key="'mec'+gi"><div class="wom-mec-head"><div class="wom-mec-avatar"><img v-if="g.mechanic && g.mechanic.photo" :src="g.mechanic.photo" /><img v-else src="/img/avatars/male.jpeg" /></div><div class="wom-mec-id"><p class="wom-mec-name">{{ g.mechanic ? g.mechanic.name : '-' }}</p><p class="wom-mec-nik">{{ g.mechanic ? g.mechanic.nik : '-' }}</p></div></div><div class="wo-mec-services"><div class="wo-mec-service" :class="'is-' + (v.status || '')" v-for="(v, si) in g.items" :key="'svc'+gi+'-'+si"><div class="wo-mec-svc-top"><div class="wo-mec-svc-info"><p class="wo-mec-svc-name" v-if="v.work_order_service.service_detail">{{ v.work_order_service.service_detail.service_name }}</p><div class="wo-r-sub" v-if="v.work_order_service.note">{{ v.work_order_service.note }}</div><div class="wo-r-sub" style="font-size: 8px;" v-if="v.work_order_service.service_detail && v.work_order_service.service_detail.other_name">{{ v.work_order_service.service_detail.other_name }}</div></div><div class="wo-mec-svc-meta"><img v-if="mechanicStatusIcon(v.status)" class="wo-mec-status-icon" :class="{ 'is-spin': mechanicStatusSpin(v.status) }" :src="mechanicStatusIcon(v.status)" :alt="v.status_display" :title="v.status_display" /></div></div><div class="wo-mec-track-wrap"><div class="wo-mec-time-row" v-if="v.time_display"><span class="wo-mec-time">{{ v.time_display }}</span></div><div class="wo-mec-track"><img class="wo-mec-pin" src="/img/icon/gears.png" :title="helpers.pinStartTitle(v)" /><div class="wo-mec-bar"><div class="wo-mec-bar-fill"></div></div><img class="wo-mec-pin" src="/img/icon/vehicle_check.png" :title="helpers.pinFinishTitle(v)" /></div><div class="wo-mec-stall-row"><div class="wo-mec-foot-left"></div><div class="wo-mec-stall"><span class="wo-mec-stall-name">{{ (v.stall && v.stall.name) ? v.stall.name : '-' }}</span></div><div class="wo-mec-foot-right"></div></div></div></div></div></div><div v-if="!helpers.mechanicGroups || helpers.mechanicGroups.length === 0" class="wo-r-empty">No Data Available</div></div>

      <!-- 9. REQUEST -->
      <div class="area-box" v-if="models.requests && models.requests.length > 0"><div class="wo-mid-head"><h6 class="area-title">Foreman's Request</h6></div><div class="wom-req-card" v-for="(v,k) in models.requests" :key="'req'+k"><div class="wom-req-head"><span class="wom-req-type">{{ v.type }}</span><span :class="'badge ' + (v.status === 'done' ? 'badge-success' : ((v.status === 'reject' || v.status === 'cancel') ? 'badge-danger' : 'badge-info'))" style="font-size: 10px;">{{ v.status }}</span></div><p class="wom-req-text">{{ v.request }}</p><div class="wom-req-img" v-if="v.image"><a :href="v.image" target="_blank"><img class="wo-mid-img" :src="v.image" /></a></div></div></div>

      <!-- 10. STOORING (identik view2-mobile) -->
      <div class="area-box stooring-info-box" v-if="models.type === 'Stooring' && models.stooring_detail">
        <h6 class="area-title">Stooring Information</h6>
        <div class="wo-st-top">
          <div class="wo-st-distance">{{ models.stooring_detail.distance }} Km</div>
          <div class="wo-st-track">
            <span class="wo-st-node"></span>
            <div class="wo-st-bar"><div class="wo-st-bar-fill"></div></div>
            <i class="fa fa-map-marker text-danger wo-st-pin"
              :class="{ 'is-empty': !(models.stooring_detail && models.stooring_detail.maps) }"
              :title="(models.stooring_detail && models.stooring_detail.maps) ? 'Open Location' : 'No maps link'"
              @click="actions.openStooringMaps"></i>
          </div>
          <div class="wo-st-labels">
            <span class="wo-st-label-time" title="Hour of Departure"><i class="fa fa-clock-o"></i> {{ models.stooring_detail.hour_of_departure }}</span>
            <span class="wo-st-label-loc" title="Location">{{ models.stooring_detail.location }}</span>
          </div>
        </div>
        <div class="wo-st-bottom">
          <div class="wo-st-item text-muted">
            <div class="wo-st-icon">
              <img v-if="helpers.stooringVisitIcon" :src="helpers.stooringVisitIcon" alt="Visit By" />
              <i v-else class="fa fa-truck"></i>
            </div>
            <div class="wo-st-info">
              <p class="wo-st-title">Visit By</p>
              <p class="wo-st-value">{{ models.stooring_detail.visit_by }}</p>
            </div>
          </div>
          <div class="wo-st-cost parts-footer-left" style="font-size: 12px">
            <img class="wo-used-icon" src="/img/icon/money.png" alt="Stooring Est." title="Stooring Est." />
            <span>Est.</span>
            <strong style="font-size: 16px">{{ models.stooring_detail.estimation_cost | currency }}</strong>
          </div>
        </div>
      </div>

      <!-- 11. WARRANTY -->
      <div class="area-box warranty-info-box" v-if="['Warranty', 'Warranty Claim'].includes(models.type)"><h6 class="area-title" style="padding-bottom: 0;">Warranty Information</h6><div class="wo-wr-top"><div class="wo-wr-approval"><span class="wo-wr-approval-label">Approval Process</span><span class="wo-wr-approval-value">{{ helpers.warrantyProgress }}%</span></div><div class="wo-wr-bar"><div class="wo-wr-bar-fill" :style="{ width: helpers.warrantyProgress + '%', background: helpers.warrantyBarGradient }"></div></div><div class="wo-wr-dots"><div class="wo-wr-dot-col" v-for="(step, i) in helpers.warrantySteps" :key="'dt'+i"><span class="wo-wr-dot" :class="{ 'is-done': step.done }" :title="step.label"><i class="fa fa-check"></i></span></div></div><div class="wo-wr-labels"><div class="wo-wr-label-col mb-2" v-for="(step, i) in helpers.warrantySteps" :key="'lb'+i"><span class="wo-wr-label-text" :class="{ 'is-done': step.done }" style="font-size: 8px; min-height:auto;">{{ step.label }}</span><a v-if="step.done" :href="step.file" target="_blank" class="wo-wr-file-link"><img class="wo-wr-file-icon" src="/img/icon/file.png" /></a></div></div></div><div class="wo-wr-bottom"><div class="wo-wr-item"><div class="wo-wr-icon"><img src="/img/icon/spanner.png" /></div><div class="wo-wr-info"><p class="wo-wr-title">M. Operation</p><p class="wo-wr-value" style="font-size: 12px">{{ models.main_operation || '-' }}</p></div></div><div class="wo-wr-item justify-content-end"><div class="wo-wr-icon"><img src="/img/icon/box.png" /></div><div class="wo-wr-info"><p class="wo-wr-title">OFP</p><p class="wo-wr-value" style="font-size: 12px">{{ models.ofp || '-' }}</p></div></div></div></div>

      <!-- 12. SERVICE -->
      <div class="area-box"><h6 class="area-title">Service Information</h6><template v-if="(models.services || []).length > 0"><div class="wo-r-card" v-for="(v,k) in models.services" :key="'svc'+k"><div class="wo-r-card-head"><div class="wo-r-card-title"><template v-if="v.service"><b>{{ v.service.code || v.service.service_name }}</b><div>{{ v.service.service_name }}</div><div class="wo-r-sub">{{ v.service.other_name }}</div><div><i class="fa fa-clock-o mr-1"></i><b>{{ v.service.service_time }} Hours</b></div><div class="wo-r-sub" v-if="v.service.other_information">{{ v.service.other_information }}</div></template></div><span :class="'badge ' + (v.is_done ? 'badge-success' : 'badge-info')" style="font-size: 10px;">{{ v.is_done ? 'Done' : 'Open' }}</span></div><div class="wo-r-price wo-r-price-under">{{ v.service_price | currency }}</div><div class="wo-r-sub" v-if="v.advice"><img class="wo-advice-icon" src="/img/icon/sticky_notes.png" /> : {{ v.advice }}</div></div></template><div v-else class="wo-r-empty">No Data Available</div><div class="service-footer"><div class="service-footer-left text-muted"><img class="wo-est-time-icon" src="/img/icon/hourglass.png" /><span>Time</span><strong>{{ models.estimation_time }} Hour</strong></div><div class="service-footer-right"><div class="service-total">Total : <strong>{{ masters.total_service | currency }}</strong></div></div></div></div>

      <!-- 13. COP -->
      <div class="area-box" v-if="customerDeposits.length > 0"><h6 class="area-title">Customer Order Part</h6><div class="wo-r-card" v-for="item in customerDeposits.flatMap(d => d.items)" :key="'cop'+item.id"><div class="wo-r-card-head"><div class="wo-r-card-title"><b>{{ item.part_detail ? item.part_detail.part_name : '-' }}</b><div class="wo-r-sub">{{ item.part_detail ? item.part_detail.code : '-' }}</div></div><span class="wo-r-stock" :class="{ 'badge badge-success': item.available_stock === 'ready stock', 'badge badge-info': item.available_stock === 'limited stock', 'badge badge-danger': item.available_stock === 'out of stock' }">{{ item.available_stock }}</span></div><div class="wo-r-card-foot"><span>Qty : <b>{{ item.qty }}</b></span><div class="wo-r-price wo-r-price-under">{{ item.price | currency }}</div></div></div></div>

      <!-- 14. PARTS EDITABLE -->
      <div class="area-box"><h6 class="area-title">Parts Information</h6><template v-if="models.parts.length > 0"><div class="wo-r-card" v-for="(v,k) in models.parts" :key="'prt'+k"><div class="wo-r-card-head"><div class="wo-r-card-title"><div v-if="v.partman_status === 2"><b>{{ v.part ? v.part.barcode : '-' }}</b><div>{{ v.part ? v.part.part_name : '-' }}</div></div><div v-else-if="!v.part.id" class="text-center"><a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="actions.openPartModal(k, false)"><i class="fa fa-search mr-2" />Search Part</a></div><div v-else class="cursor-pointer" @click="actions.openPartModal(k, true)"><b>{{ v.part.barcode }}</b><div>{{ v.part.part_name }}</div></div></div><button v-if="v.partman_status !== 2" class="btn btn-danger btn-sm" @click="models.parts.splice(k, 1)"><i class="fa fa-trash"></i></button></div><div class="wo-r-card-foot"><span>Qty</span><template v-if="v.partman_status === 2"><b>{{ v.qty }}</b></template><input v-else type="number" min="0" step="any" class="form-control wom-qty-input" v-model="v.qty" /></div><div class="wo-r-card-foot"><span>Price</span><template v-if="v.partman_status === 2"><b>{{ v.part ? (v.part.price | currency) : '-' }}</b></template><money v-else v-model="v.price" class="form-control wom-money-input"></money></div><div class="wo-r-card-foot"><span>Total</span><b v-if="v.partman_status === 2">{{ v.part ? ((v.qty * v.part.price) | currency) : '-' }}</b><b v-else>{{ (v.qty * v.price) | currency }}</b></div><div class="wo-r-card-foot" style="justify-content: flex-end;" v-if="(k+1) == models.parts.length"><a href="javascript:void(0)" class="btn btn-success btn-sm" @click="actions.addParts"><i class="fa fa-plus"></i></a></div></div></template><div v-else class="wo-r-empty"><a href="javascript:void(0);" @click="actions.addParts" class="btn btn-success btn-sm"><i class="fa fa-plus mr-2"></i>Part</a></div><div class="parts-footer"><div class="wo-used-part"><img class="wo-used-icon" src="/img/icon/folder.png" /><a v-if="models.files" :href="models.files" target="_blank" class="wo-used-link"><i class="fa fa-external-link mr-1"></i>Open File</a><span v-else class="wo-used-empty text-muted">No file Uploaded</span></div><div class="parts-footer-right">Total : <strong>{{ masters.total_part | currency }}</strong></div></div></div>

      <!-- 15. ESTIMATION -->
      <div class="area-box"><h6 class="area-title">Estimation</h6><div class="wo-r-est-row"><span class="wo-r-est-label"><img class="wo-r-est-icon" src="/img/icon/finish_flag.png" />Est. Complete</span><b>{{ models.estimation_note || '-' }}</b></div><div class="wo-r-est-row"><span class="wo-r-est-label"><img class="wo-r-est-icon" src="/img/icon/money.png" />Est. Cost</span><b>{{ models.estimation_cost | currency }}</b></div></div>

      <!-- 16. CALCULATION -->
      <div class="area-box"><h6 class="area-title">Calculation</h6><div class="wo-r-calc-row"><span>Total Service</span><b>{{ masters.total_service | currency }}</b></div><div class="wo-r-calc-row"><span>Total Parts</span><b>{{ masters.total_part | currency }}</b></div><div class="wo-r-grand"><span>Grand Total</span><b>{{ models.grand_total | currency }}</b></div></div>
    </template>
  </div>
</template>
<script>
import VehiclePic from '@/components/vehicle_pic.vue';
export default {
  name: 'FormPartmanMobile',
  components: { VehiclePic },
  props: {
    models: { type: Object, required: true },
    masters: { type: Object, required: true },
    customerDeposits: { type: Array, default: () => [] },
    helpers: { type: Object, required: true },
    actions: { type: Object, required: true },
    errors: { type: Object, required: true },
    vehicleSelected: { type: Boolean, default: false },
  },
  data() { return { showStatusDetail: false }; },
  methods: {
    mechanicStatusIcon(status) {
      switch (status) {
        case 'waiting_queue': return '/img/icon/loading.png';
        case 'on_progress': return '/img/icon/gear1.png';
        case 'pause_progress': return '/img/icon/pause.png';
        case 'finish': return '/img/icon/gear_finish.png';
        case 'done': return '/img/icon/check_1.png';
        case 'cancel': return '/img/icon/times.png';
        default: return '';
      }
    },
    mechanicStatusSpin(status) { return status === 'waiting_queue' || status === 'on_progress'; },
  },
};
</script>
<style scoped>
.view-partman-mobile { --wo-r-gap: 10px; --wo-r-pad: 12px; --wo-r-sub-size: 9px; --wo-r-grand-size: 16px; --wo-r-grand-border: 2px; --wo-r-disc-size: 10px; --wom-row2-info1: 45%; --wom-row2-info2: 55%; --wom-engine-height: 210px; --wom-engine-left: 48%; --wom-cust-height: 200px; --wom-top-gap: 12px; --wom-status-indicator-size: 26px; --wom-status-value-size: 10px; --wom-status-head-gap: 6px; --wom-status-pay-icon-size: 26px; --wom-status-pay-value-size: 10px; --wom-status-pay-gap: 6px; --wo-status-note-max-height: 48px; }
.view-partman-mobile .status-row { --wo-status-progress-gap: 0px; --wo-status-percent-size: 18px; --wo-status-percent-weight: 700; --wo-status-track-gap: 0px; --wo-status-dot-gap: 10px; --wo-status-dot-size: 8px; --wo-status-bar-min-width: 90px; --wo-status-bar-height: 8px; --wo-status-bar-radius: 6px; --wo-status-avatar-size: 32px; --wo-status-user-width: 120px; --wo-status-user-name-size: 10px; --wo-status-mark-over: 6px; --wo-status-mark-width: 3px; }
.view-partman-mobile .vehicle-pic { --veh-img-h: 150px; --veh-card-h: 320px; }
.view-partman-mobile .wo-vehicle-pic { width: 100%; min-width: 0; padding: 0; height: auto; }
.view-partman-mobile .wom-status-row-top { display: flex; flex-direction: row; align-items: center; justify-content: space-between; gap: 12px; width: 100%; box-sizing: border-box; }
.view-partman-mobile .wom-status-row-top .wo-status-head { flex: 0 0 auto; flex-direction: row; align-items: center; gap: 8px; }
.view-partman-mobile .wom-status-row-top .wo-status-indicator { width: 26px; height: 26px; }
.view-partman-mobile .wom-status-row-top .wo-status-value { font-size: 10px; white-space: nowrap; }
.view-partman-mobile .wom-status-row-top .wo-status-payment { flex: 0 0 auto; flex-direction: row; align-items: center; gap: 6px; margin: 0; padding: 0; }
.view-partman-mobile .wom-status-row-top .wo-status-pay-icon { width: 26px; height: 26px; }
.view-partman-mobile .wom-status-row-top .wo-status-pay-value { font-size: 10px; white-space: nowrap; }
.view-partman-mobile .status-row .wo-status-progress { flex: 1 1 100%; width: 100%; }
.view-partman-mobile .status-row .wo-status-users { flex: 1 1 100%; flex-wrap: nowrap; width: 100%; }
.view-partman-mobile .status-row .wo-status-users .wo-status-chevron { margin-left: auto; align-self: center; }
.view-partman-mobile .status-row .wo-status-user { display: grid; grid-template-columns: auto minmax(0, 1fr); grid-template-areas: "avatar role" "avatar name"; column-gap: 8px; width: 120px; text-align: left; }
.view-partman-mobile .status-row .wo-status-avatar { grid-area: avatar; align-self: center; }
.view-partman-mobile .status-row .wo-status-user-role { grid-area: role; }
.view-partman-mobile .status-row .wo-status-user-name { grid-area: name; }
.view-partman-mobile .wom-status-row2 { display: flex; gap: 12px; width: 100%; }
.view-partman-mobile .wom-status-row2 .wo-status-note { flex: 1 1 auto; min-width: 0; }
.view-partman-mobile .status-row .wo-status-detail { justify-content: flex-end; }
.view-partman-mobile .wom-row1 { display: flex; flex-direction: column; gap: 6px; width: 100%; }
.view-partman-mobile .wom-topbar { display: flex; width: 100%; }
.view-partman-mobile .wom-dates-top { width: 100%; }
.view-partman-mobile .wom-dates-top .group-item .input-title { margin: 0; font-size: 9px; font-weight: 600; }
.view-partman-mobile .wom-dates-top .group-item > p:not(.input-title) { margin: 0; font-size: 11px; white-space: nowrap; }
.view-partman-mobile .wom-row1 .area-box { flex-direction: column; gap: 10px; padding: 12px; overflow: hidden; }
.view-partman-mobile .wom-no-badge { align-self: center; width: 90%; padding: 6px 12px; text-align: center; font-size: 16px; font-weight: 700; border-radius: 8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.view-partman-mobile .wom-return { align-self: center; }
.view-partman-mobile .wom-row1-foot { display: flex; justify-content: space-between; align-items: flex-end; gap: 10px; }
.view-partman-mobile .wom-row1-label { flex: 1 1 auto; font-size: 15px; font-weight: 600; }
.view-partman-mobile .wom-row1-recv { text-align: right; }
.view-partman-mobile .wom-row1-recv-title { margin: 0; font-size: 9px; }
.view-partman-mobile .wom-row1-recv-val { margin: 0; font-size: 12px; font-weight: 700; white-space: nowrap; }
.view-partman-mobile .wom-row2 { display: flex; flex-direction: row; gap: 10px; width: 100%; padding: 2px 0; }
.view-partman-mobile .wom-row2 .info-1 { width: 45%; padding: 0; }
.view-partman-mobile .wom-row2 .info-2 { width: 55%; padding: 0; display: flex; justify-content: flex-end; }
.view-partman-mobile .wom-type-val { font-size: 13px; font-weight: 600; }
.view-partman-mobile .wom-est { display: flex; flex-direction: column; }
.view-partman-mobile .wom-est-title { font-size: 9px; color: #888; }
.view-partman-mobile .wom-est-name { font-size: 11px; font-weight: 700; }
.view-partman-mobile .info-4 { width: 100%; padding: 0; height: 210px; }
.view-partman-mobile .area-box.area-box-info-4 { background-position: left center; }
.view-partman-mobile .wo-info4-grid { left: 48%; gap: 5px; padding: 8px 12px; grid-template-columns: minmax(0, 1fr); }
.view-partman-mobile .info4-icon img { width: 22px; height: 22px; }
.view-partman-mobile .info4-title { font-size: 9px; }
.view-partman-mobile .info4-value { font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.view-partman-mobile .info-5 { width: 100%; padding: 0; height: 200px; }
.view-partman-mobile .wo-info5-weather { top: 8px; right: 8px; }
.view-partman-mobile .wo-info5-weather img { width: 34px; height: 34px; }
.view-partman-mobile .wo-info5-content { left: 12px; right: 12px; bottom: 12px; gap: 8px; }
.view-partman-mobile .wo-info5-customer { gap: 8px; }
.view-partman-mobile .wo-info5-avatar img { width: 50px; height: 50px; }
.view-partman-mobile .wo-info5-name { font-size: 13px; margin: 0 0 2px 0; }
.view-partman-mobile .wo-info5-line { font-size: 11px; margin: 1px 0; }
.view-partman-mobile .wo-info5-line .fa { width: 14px; margin-right: 4px; }
.view-partman-mobile .wo-info5-address { font-size: 10px; gap: 6px; margin-left: 0; margin-bottom: 2px; }
.wo-r-instr-text { white-space: pre-wrap; word-break: break-word; font-size: 13px; min-height: 80px; }
.wo-r-card .form-control { font-size: 12px; }
.wom-money-input { font-size: 12px; padding: 2px 6px; height: 24px; width: 120px; }
.wom-qty-input { font-size: 12px; padding: 2px 6px; height: 24px; width: 80px; }
.wo-mid-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 8px; }
.wo-mid-head .area-title { margin: 0; padding-bottom: 0; }
.view-partman-mobile .wom-mec-card { background: rgba(255,255,255,0.45); border: 1px solid rgba(255,255,255,0.45); border-radius: 12px; padding: 10px 12px; margin-bottom: 8px; }
.view-partman-mobile .wom-mec-head { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
.view-partman-mobile .wom-mec-avatar { width: 42px; height: 42px; flex: 0 0 auto; }
.view-partman-mobile .wom-mec-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 2px solid #fff; }
.view-partman-mobile .wom-mec-name { margin: 0; font-size: 14px; font-weight: 700; }
.view-partman-mobile .wom-mec-nik { margin: 0; font-size: 11px; color: #888; }
.view-partman-mobile .wom-mec-card { --wo-mec-services-max-height: 260px; --wo-mec-track-gap: 8px; --wo-mec-pin-size: 20px; --wo-mec-bar-height: 6px; --wom-mec-svc-gap: 8px; --wom-mec-svc-pad: 8px 10px; --wom-mec-svc-radius: 10px; --wom-mec-status-icon: 22px; --wom-mec-status-spin: 5s; --wom-mec-time-size: 12px; }
.view-partman-mobile .wo-mec-services { gap: 8px; border-radius: 10px; box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06)); }
.view-partman-mobile .wo-mec-service { padding: 8px 10px; border-radius: 10px; }
.view-partman-mobile .wo-mec-svc-name { font-size: 12px; }
.view-partman-mobile .wo-mec-status-icon { width: 22px; height: 22px; object-fit: contain; display: block; }
.view-partman-mobile .wo-mec-status-icon.is-spin { animation: wom-mec-spin 5s linear infinite; }
@keyframes wom-mec-spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
.view-partman-mobile .wo-mec-time { font-size: 12px; }
.view-partman-mobile .wo-mec-stall { flex-direction: column; align-items: center; }
.view-partman-mobile .wo-mec-stall-name { font-size: 10px; text-align: center; }
.view-partman-mobile .wom-req-card { background: rgba(255,255,255,0.45); border: 1px solid rgba(255,255,255,0.45); border-radius: 12px; padding: 10px 12px; margin-bottom: 8px; box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06)); }
.view-partman-mobile .wom-req-head { display: flex; justify-content: space-between; gap: 8px; border-bottom: 1px dashed var(--uki-brand); padding-bottom: 10px; margin-bottom: 6px; }
.view-partman-mobile .wom-req-type { font-size: 18px; font-weight: 700; }
.view-partman-mobile .wom-req-text { font-size: 13px; white-space: pre-line; word-break: break-word; }
.view-partman-mobile .warranty-info-box { --wo-wr-track-gap: 2px; --wo-wr-dot-size: 16px; --wo-wr-label-min-height: 26px; }
.view-partman-mobile .stooring-info-box, .view-partman-mobile .warranty-info-box { flex: 0 0 auto; min-height: 0; }
.view-partman-mobile .stooring-info-box { --wo-st-track-gap: 2px; }
.view-partman-mobile .wo-r-card { box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06)); }
.view-partman-mobile .service-footer { justify-content: space-between; flex-wrap: wrap; }
.view-partman-mobile .service-footer-right { margin-left: auto; display: flex; flex-direction: column; align-items: flex-end; }
.view-partman-mobile .parts-footer { justify-content: flex-end; }
.view-partman-mobile .parts-footer-right { margin-left: auto; }
</style>
