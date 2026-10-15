<template>
  <div class="view-wo-2 wo-r-wrap form-mode view-partman-tablet">
    <template v-if="vehicleSelected">
      <!-- 1. STATUS ROW TABLET -->
      <div class="status-row area-box">
        <div class="wo-status-row-top mb-2">
          <div class="wo-status-head">
            <span class="wo-status-indicator">
              <img v-if="helpers.statusIcon" class="wo-status-icon" :src="helpers.statusIcon" :alt="models.status_display" :title="models.status_display" />
              <span v-else class="wo-status-spinner"></span>
            </span>
            <span class="wo-status-value">{{ models.status_display }}</span>
          </div>
          <div class="wo-status-payment">
            <span class="wo-status-pay-value">{{ models.status_payment_display || '-' }}</span>
            <img class="wo-status-pay-icon" src="/img/icon/bill.png" alt="Payment" />
          </div>
        </div>
        <div class="wo-status-row1" :class="{ 'has-chevron': !models.note }">
          <div class="wo-status-col-left">
            <div class="wo-status-users">
              <div class="wo-status-user">
                <div class="wo-status-avatar">
                  <img v-if="models.created_by && models.created_by.photo" :src="models.created_by.photo" :alt="models.created_by.name" />
                  <img v-else src="/img/avatars/male.jpeg" alt="Service Advisor" />
                </div>
                <p class="wo-status-user-role">Service Advisor</p>
                <p class="wo-status-user-name">{{ (models.created_by && models.created_by.name) ? models.created_by.name : '-' }}</p>
              </div>
              <div class="wo-status-user">
                <div class="wo-status-avatar">
                  <img v-if="models.karu_detail && models.karu_detail.photo" :src="models.karu_detail.photo" :alt="models.karu_detail.name" />
                  <img v-else src="/img/avatars/male.jpeg" alt="Foreman" />
                </div>
                <p class="wo-status-user-role">Foreman</p>
                <p class="wo-status-user-name">{{ (models.karu_detail && models.karu_detail.name) ? models.karu_detail.name : '-' }}</p>
              </div>
            </div>
          </div>
          <div class="wo-status-col-right">
            <div class="wo-status-progress">
              <div class="wo-status-percent-row"><span class="wo-status-percent">{{ helpers.woProgressPercent }} %</span></div>
              <div class="wo-status-track">
                <div class="wo-status-point"><span class="wo-status-dot wo-status-dot-start"></span><span class="wo-status-point-label">Pending</span></div>
                <div class="wo-status-bar">
                  <div class="wo-status-bar-fill" :style="{ width: helpers.woProgressPercent + '%' }"></div>
                  <span class="wo-status-mark wo-status-mark-1" title="Checking By Foreman"></span>
                  <span class="wo-status-mark wo-status-mark-2" title="Checking By SA"></span>
                </div>
                <div class="wo-status-point"><span class="wo-status-dot wo-status-dot-end" :class="{ 'is-done': helpers.woProgressLevel >= 8 }"></span><span class="wo-status-point-label">Close</span></div>
              </div>
            </div>
          </div>
          <button v-if="!models.note" type="button" class="wo-status-chevron" :class="{ 'is-open': showStatusDetail }" @click="showStatusDetail = !showStatusDetail"><i class="fa" :class="showStatusDetail ? 'fa-chevron-down' : 'fa-chevron-left'"></i></button>
        </div>
        <div class="wo-status-row2" v-if="models.note">
          <div class="wo-status-note">
            <img class="wo-status-note-icon" src="/img/icon/post_it.png" alt="Note to Customer" />
            <div class="wo-status-note-body"><span class="wo-status-note-value">{{ models.note }}</span></div>
          </div>
          <button type="button" class="wo-status-chevron" :class="{ 'is-open': showStatusDetail }" @click="showStatusDetail = !showStatusDetail"><i class="fa" :class="showStatusDetail ? 'fa-chevron-down' : 'fa-chevron-left'"></i></button>
        </div>
        <div v-if="models.wo_return_number" class="badge badge-warning wo-status-return">Return : {{ models.wo_return_number }}</div>
        <p class="wo-status-cancel" v-if="models.status === 'cancel'">{{ models.cancel_reason || '-' }}</p>
        <div class="wo-status-detail" v-if="showStatusDetail">
          <div class="wo-status-detail-item"><span class="wo-status-detail-label">Checklist</span><span class="wo-status-detail-value" :class="models.status_unit_checklist === 'done' ? 'text-success' : ''">{{ models.status_unit_checklist_display || '-' }}</span></div>
          <div class="wo-status-detail-item"><span class="wo-status-detail-label">Part</span><span class="wo-status-detail-value">{{ models.partman_status_display || '-' }}</span></div>
          <div class="wo-status-detail-item"><span class="wo-status-detail-label">Complaint</span><span class="wo-status-detail-value">{{ models.status_complaints_display || '-' }}</span></div>
          <div class="wo-status-detail-item"><span class="wo-status-detail-label">Mechanic</span><span class="wo-status-detail-value">{{ models.mechanic_status_display || '-' }}</span></div>
        </div>
      </div>

      <!-- 2. BARIS INFO -->
      <div class="wot-row1">
        <div class="info-1"><div class="area-box area-box-type"><div class="type-badge"><span class="type-abbr-info1">{{ helpers.typeAbbr }}</span><span class="type-full-info1">{{ models.type }}</span></div></div></div>
        <div class="info-2"><div class="area-box area-box-type"><div class="type-badge"><span class="type-full-info2"><i class="fa fa-user"></i> Estimator</span><span class="type-abbr-info2">{{ helpers.estimatorName }}</span></div></div></div>
        <div class="info-3">
          <div class="area-box info-3-rows">
            <div class="info-3-row">
              <div class="info-3-left"><div v-if="models.no" class="badge badge-primary info-3-no">{{ models.no }}</div><div v-else>-</div></div>
              <div class="info-3-right"><div class="area-title-info-3">{{ $route.meta.label }}</div></div>
            </div>
            <div class="info-3-row">
              <div class="info-3-left"><div class="info-3-date"><p class="info-3-date-title">Date of Receive Car</p><p class="info-3-date-val">{{ models.submission_date | formatDate }}</p></div></div>
              <div class="info-3-right">
                <div class="input-group align-items-center info-3-dates" style="justify-content: flex-end; text-align: right;">
                  <div class="group-item"><p class="input-title">WO Date</p><p>{{ models.date | formatDate }}</p></div>
                  <div class="separator text-muted">/</div>
                  <div class="group-item"><p class="input-title">Expire Date</p><p>{{ models.expired_at | formatDate }}</p></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. VEHICLE PIC | ENGINE -->
      <div class="wot-row2">
        <vehicle-pic :models="models" @open-history="actions.openVehicleHistoryModal" />
        <div class="info-4">
          <div class="area-box area-box-info-4">
            <div class="wo-info4-grid" v-if="models.vehicle_detail && models.vehicle_detail.model_detail">
              <div class="info4-item"><div class="info4-icon"><img src="/img/icon/engine.png" alt="Engine" /></div><div class="info4-info"><p class="info4-title">Engine Name</p><p class="info4-value">{{ models.vehicle_detail.model_detail.engine_name }}</p></div></div>
              <div class="info4-item"><div class="info4-icon"><img src="/img/icon/eight.png" alt="Engine Number" /></div><div class="info4-info"><p class="info4-title">Engine Number</p><p class="info4-value">{{ models.vehicle_detail.engine_number }}</p></div></div>
              <div class="info4-item"><div class="info4-icon"><img src="/img/icon/cc.png" alt="Volume" /></div><div class="info4-info"><p class="info4-title">Volume</p><p class="info4-value">{{ models.vehicle_detail.model_detail.cc }} CC</p></div></div>
              <div class="info4-item"><div class="info4-icon"><img src="/img/icon/piston.png" alt="Cylinder" /></div><div class="info4-info"><p class="info4-title">Cylinder</p><p class="info4-value">{{ models.vehicle_detail.model_detail.cylinder }} Cylinder</p></div></div>
              <div class="info4-item"><div class="info4-icon"><img v-if="(models.vehicle_detail.transmission || '').toUpperCase() === 'MT'" src="/img/icon/mt.png" alt="MT" /><img v-else src="/img/icon/at.png" alt="AT" /></div><div class="info4-info"><p class="info4-title">Transmission</p><p class="info4-value">{{ models.vehicle_detail.transmission }}</p></div></div>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. CUSTOMER -->
      <div class="info-5">
        <div class="area-box area-box-info-5" :style="{ backgroundImage: 'url(' + helpers.cloudBackground + ')' }">
          <div class="wo-info5-weather"><img :src="helpers.weatherIcon" alt="Weather" /></div>
          <div class="wo-info5-overlay"></div>
          <div class="wo-info5-content" v-if="models.customer_detail">
            <div class="wo-info5-customer">
              <div class="wo-info5-avatar"><img src="/img/user.png" alt="Customer" /></div>
              <div class="wo-info5-nama">
                <p class="wo-info5-name">{{ models.customer_detail.name }}</p>
                <p class="wo-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ models.customer_detail.phone }}</p>
                <p class="wo-info5-line"><i class="fa fa-user text-muted"></i> PIC : {{ models.pic_name }} | {{ models.pic_phone }}</p>
              </div>
            </div>
            <div class="wo-info5-address"><i class="fa fa-map-marker text-danger"></i><span>{{ models.customer_detail.address }}<br /><template v-if="models.customer_detail.city && models.customer_detail.province">{{ models.customer_detail.city.name }} - {{ models.customer_detail.province.name }}</template></span></div>
          </div>
        </div>
      </div>

      <!-- 5. ISSUE -->
      <div class="area-box">
        <h6 class="area-title">Issue Information</h6>
        <div class="table-responsive">
          <table class="table b-table table-striped issue-table">
            <thead><tr><th width="65%">Issue</th><th width="35%">Status</th></tr></thead>
            <tbody>
              <template v-if="(models.complaints || []).length > 0">
                <tr v-for="(v,k) in models.complaints" :key="'iss'+k"><td>{{ v.complaint }}</td><td><span :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-info')">{{ v.status }}</span></td></tr>
              </template>
              <tr v-else><td colspan="2" align="center">No Data Available</td></tr>
            </tbody>
          </table>
        </div>
        <div class="wo-r-instr"><h6 class="area-title">Instruction</h6><div class="wo-r-instr-text">{{ models.instruction || '-' }}</div></div>
      </div>

      <!-- 6. MECHANICS -->
      <div class="area-box" v-if="helpers.mechanicGroups && helpers.mechanicGroups.length > 0">
        <h6 class="area-title">Mechanics</h6>
        <div class="table-responsive">
          <table class="table b-table table-striped wo-mid-table wo-mec-table">
            <thead><tr><th class="text-center" width="20%">Mechanic</th><th width="80%">Service</th></tr></thead>
            <tbody>
              <tr v-for="(g, gi) in helpers.mechanicGroups" :key="'mec'+gi" class="enable">
                <td class="wo-mec-td-profile"><div class="wo-mec-profile"><div class="wo-mec-avatar"><img v-if="g.mechanic && g.mechanic.photo" :src="g.mechanic.photo" :alt="g.mechanic.name" /><img v-else src="/img/avatars/male.jpeg" alt="Mechanic" /></div><div class="wo-mec-profile-info"><p class="wo-mec-name">{{ g.mechanic ? g.mechanic.name : '-' }}</p><p class="wo-mec-nik">{{ g.mechanic ? g.mechanic.nik : '-' }}</p></div></div></td>
                <td class="wo-mec-td-service">
                  <div class="wo-mec-services">
                    <div class="wo-mec-service" :class="'is-' + (v.status || '')" v-for="(v, si) in g.items" :key="'svc'+gi+'-'+si">
                      <div class="wo-mec-svc-top"><div class="wo-mec-svc-info"><p class="wo-mec-svc-name" v-if="v.work_order_service.service_detail">{{ v.work_order_service.service_detail.service_name }}</p><div class="wo-muted-small" v-if="v.work_order_service.note">{{ v.work_order_service.note }}</div><div class="wo-muted-small" v-if="v.work_order_service.service_detail && v.work_order_service.service_detail.other_name">{{ v.work_order_service.service_detail.other_name }}</div></div><div class="wo-mec-svc-meta"><span :class="'badge ' + helpers.mechanicBadgeClass(v.status)">{{ v.status_display }}</span></div></div>
                      <div class="wo-mec-track-wrap"><div class="wo-mec-time-row" v-if="v.time_display"><span class="wo-mec-time">{{ v.time_display }}</span></div><div class="wo-mec-track"><img class="wo-mec-pin" src="/img/icon/gears.png" alt="Start" :title="helpers.pinStartTitle(v)" /><div class="wo-mec-bar"><div class="wo-mec-bar-fill"></div></div><img class="wo-mec-pin" src="/img/icon/vehicle_check.png" alt="Finish" :title="helpers.pinFinishTitle(v)" /></div><div class="wo-mec-stall-row"><div class="wo-mec-foot-left"></div><div class="wo-mec-stall"><img class="wo-mec-stall-icon" src="/img/icon/lift.png" alt="Stall" /><span class="wo-mec-stall-name">{{ (v.stall && v.stall.name) ? v.stall.name : '-' }}</span></div><div class="wo-mec-foot-right"></div></div></div>
                    </div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- 7. REQUEST -->
      <div class="area-box" v-if="models.requests && models.requests.length > 0">
        <div class="wo-mid-head"><h6 class="area-title">Foreman's Request</h6></div>
        <div class="table-responsive">
          <table class="table b-table table-striped wo-mid-table">
            <thead><tr><th width="13%">Type</th><th width="45%">Request</th><th width="20%">Image</th><th width="14%">Status</th><th></th></tr></thead>
            <tbody><tr v-for="(v,k) in models.requests" :key="'req'+k"><td>{{ v.type }}</td><td>{{ v.request }}</td><td><a v-if="v.image" :href="v.image" target="_blank"><img class="wo-mid-img" :src="v.image" alt="Request" /></a><span v-else>-</span></td><td><span :class="'badge ' + (v.status === 'done' ? 'badge-success' : ((v.status === 'reject' || v.status === 'cancel') ? 'badge-danger' : 'badge-info'))">{{ v.status }}</span></td><td></td></tr></tbody>
          </table>
        </div>
      </div>

      <!-- 8. STOORING READ-ONLY -->
      <div class="area-box stooring-info-box" v-if="models.type === 'Stooring' && models.stooring_detail">
        <h6 class="area-title">Stooring Information</h6>
        <div class="wo-st-top"><div class="wo-st-distance">{{ models.stooring_detail.distance }} Km</div><div class="wo-st-track"><span class="wo-st-node"></span><div class="wo-st-bar"><div class="wo-st-bar-fill"></div></div><i class="fa fa-map-marker text-danger wo-st-pin" :class="{ 'is-empty': !(models.stooring_detail && models.stooring_detail.maps) }" @click="actions.openStooringMaps"></i></div><div class="wo-st-labels"><span class="wo-st-label-time"><i class="fa fa-clock-o"></i> start : {{ models.stooring_detail.hour_of_departure }}</span><span class="wo-st-label-loc">{{ models.stooring_detail.location }}</span></div></div>
        <div class="wo-st-bottom"><div class="wo-st-item text-muted"><div class="wo-st-icon"><img v-if="helpers.stooringVisitIcon" :src="helpers.stooringVisitIcon" alt="Visit By" /><i v-else class="fa fa-truck"></i></div><div class="wo-st-info"><p class="wo-st-title">Visit By</p><p class="wo-st-value">{{ models.stooring_detail.visit_by }}</p></div></div><div class="wo-st-cost parts-footer-left" style="font-size: 16px"><img class="wo-used-icon" src="/img/icon/money.png" alt="Stooring Est." /><span>Stooring Est.</span><strong style="font-size: 16px">{{ models.stooring_detail.estimation_cost | currency }}</strong></div></div>
      </div>

      <!-- 9. WARRANTY READ-ONLY -->
      <div class="area-box warranty-info-box" v-if="['Warranty', 'Warranty Claim'].includes(models.type)">
        <h6 class="area-title" style="padding-bottom: 0;">Warranty Information</h6>
        <div class="wo-wr-top"><div class="wo-wr-approval"><span class="wo-wr-approval-label">Approval Process</span><span class="wo-wr-approval-value">{{ helpers.warrantyProgress }}%</span></div><div class="wo-wr-bar"><div class="wo-wr-bar-fill" :style="{ width: helpers.warrantyProgress + '%', background: helpers.warrantyBarGradient }"></div></div><div class="wo-wr-dots"><div class="wo-wr-dot-col" v-for="(step, i) in helpers.warrantySteps" :key="'dt'+i"><span class="wo-wr-dot" :class="{ 'is-done': step.done }" :title="step.label"><i class="fa fa-check"></i></span></div></div><div class="wo-wr-labels"><div class="wo-wr-label-col" v-for="(step, i) in helpers.warrantySteps" :key="'lb'+i"><span class="wo-wr-label-text" :class="{ 'is-done': step.done }">{{ step.label }}</span><a v-if="step.done" :href="step.file" target="_blank" class="wo-wr-file-link"><img class="wo-wr-file-icon" src="/img/icon/file.png" alt="File" /></a></div></div></div>
        <div class="wo-wr-bottom"><div class="wo-wr-item"><div class="wo-wr-icon"><img src="/img/icon/spanner.png" alt="Main Operation" /></div><div class="wo-wr-info"><p class="wo-wr-title">Main Operation</p><p class="wo-wr-value">{{ models.main_operation || '-' }}</p></div></div><div class="wo-wr-item justify-content-end"><div class="wo-wr-icon"><img src="/img/icon/box.png" alt="OFP" /></div><div class="wo-wr-info"><p class="wo-wr-title">OFP</p><p class="wo-wr-value">{{ models.ofp || '-' }}</p></div></div></div>
      </div>

      <!-- 10. SERVICE READ-ONLY -->
      <div class="area-box">
        <h6 class="area-title">Service Information</h6>
        <div class="table-responsive">
          <table class="table b-table table-striped service-table">
            <thead><tr><th width="55%">Service</th><th width="30%">Price</th><th class="text-center" width="15%">Status</th></tr></thead>
            <tbody>
              <template v-if="models.services.length > 0">
                <template v-for="(v,k) in models.services">
                  <tr :key="'svc'+k"><td><template v-if="v.service"><p class="m-0 fw-700">{{ v.service.code || v.service.service_name }}</p><p class="m-0 fw-500">{{ v.service.service_name }}</p><div class="wo-muted-small" v-if="v.service.other_name">{{ v.service.other_name }}</div><i class="fa fa-clock-o mr-1"></i> <b>{{ v.service.service_time }} Hours</b><div class="wo-muted-small" v-if="v.service.other_information">{{ v.service.other_information }}</div></template></td><td>{{ v.service_price | currency }}</td><td align="center"><span :class="'badge ' + (v.is_done ? 'badge-success' : 'badge-info')">{{ v.is_done ? 'Done' : 'Open' }}</span></td></tr>
                  <tr :key="'note'+k" class="wo-advice-row"><td colspan="3" class="no-border py-0"><img class="wo-advice-icon" src="/img/icon/sticky_notes.png" alt="Note" /> : {{ v.advice || '-' }}</td></tr>
                </template>
              </template>
              <tr v-else><td colspan="3" align="center">No Data Available</td></tr>
            </tbody>
          </table>
        </div>
        <div class="service-footer"><div class="service-footer-left text-muted"><img class="wo-est-time-icon" src="/img/icon/hourglass.png" alt="Est. Time" /><span>Est. Time</span><strong>{{ models.estimation_time }} Hour</strong></div><div class="service-footer-right"><div class="service-total">Total Service : <strong>{{ masters.total_service | currency }}</strong></div></div></div>
      </div>

      <!-- 11. COP -->
      <div class="area-box" v-if="customerDeposits.length > 0">
        <h6 class="area-title">Customer Order Part</h6>
        <div class="table-responsive">
          <table class="table b-table table-striped customer-part-table">
            <thead><tr><th width="40%">Part</th><th width="15%">Qty</th><th width="15%">Price</th><th width="30%">Available Stock</th></tr></thead>
            <tbody><tr v-for="item in customerDeposits.flatMap(d => d.items)" :key="'cop'+item.id"><td><div class="fw-700">{{ item.part_detail ? item.part_detail.code : '-' }}</div><div class="wo-r-sub">{{ item.part_detail ? item.part_detail.part_name : '-' }}</div></td><td>{{ item.qty }}</td><td>{{ item.price | currency }}</td><td><span :class="{ 'badge badge-success': item.available_stock === 'ready stock', 'badge badge-info': item.available_stock === 'limited stock', 'badge badge-danger': item.available_stock === 'out of stock' }">{{ item.available_stock }}</span></td></tr></tbody>
          </table>
        </div>
      </div>

      <!-- 12. PARTS EDITABLE -->
      <div class="area-box">
        <h6 class="area-title">Parts Information</h6>
        <div class="table-responsive">
          <table class="table b-table table-striped parts-table">
            <thead><tr><th width="43%">Part</th><th class="text-right" width="12%">Qty</th><th class="text-right" width="15%">Price</th><th class="text-right" width="15%">Total</th><th class="text-center" width="10%"></th></tr></thead>
            <tbody>
              <template v-if="models.parts.length > 0">
                <tr v-for="(v,k) in models.parts" :key="'prt'+k">
                  <td><div class="form-group-border"><template v-if="v.partman_status === 2"><div class="my-1"><p class="m-0 fw-700">{{ v.part ? v.part.barcode : '-' }}</p><p class="m-0">{{ v.part ? v.part.part_name : '-' }}</p></div></template><div v-else-if="!v.part.id" class="text-center"><a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="actions.openPartModal(k, false)"><i class="fa fa-search mr-2" />Search Part</a></div><div v-else class="my-1 cursor-pointer" @click="actions.openPartModal(k, true)"><p class="m-0 fw-700">{{ v.part.barcode }}</p><p class="m-0">{{ v.part.part_name }}</p></div></div></td>
                  <td><template v-if="v.partman_status === 2">{{ v.qty }}</template><input v-else type="number" min="0" step="any" class="form-control text-right" v-model="v.qty" /></td>
                  <td align="right"><template v-if="v.partman_status === 2"><template v-if="v.part">{{ v.part.price | currency }}</template></template><money v-else v-model="v.price" class="form-control"></money></td>
                  <td align="right"><template v-if="v.partman_status === 2"><template v-if="v.part">{{ (v.qty * v.part.price) | currency }}</template></template><template v-else>{{ (v.qty * v.price) | currency }}</template></td>
                  <td align="center"><a class="btn btn-danger btn-sm my-1" v-if="v.partman_status !== 2" href="javascript:void(0)" @click="models.parts.splice(k, 1)"><i class="fa fa-trash"></i></a><a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="actions.addParts"><i class="fa fa-plus"></i></a></td>
                </tr>
              </template>
              <tr v-else><td colspan="5" align="center"><a href="javascript:void(0);" @click="actions.addParts" class="btn btn-success btn-sm"><i class="fa fa-plus mr-2"></i>Part</a></td></tr>
            </tbody>
          </table>
        </div>
        <div class="parts-footer"><div class="wo-used-part"><img class="wo-used-icon" src="/img/icon/folder.png" alt="Used Part" /><span class="wo-used-label text-muted">Used Part :</span><a v-if="models.files" :href="models.files" target="_blank" class="wo-used-link"><i class="fa fa-external-link mr-1"></i>Open File</a><span v-else class="wo-used-empty text-muted">No file Uploaded</span></div><div class="parts-footer-right">Total Parts : <strong>{{ masters.total_part | currency }}</strong></div></div>
      </div>

      <!-- 13. ESTIMATION -->
      <div class="area-box"><h6 class="area-title">Estimation</h6><div class="wo-r-est-row"><span class="wo-r-est-label"><img class="wo-r-est-icon" src="/img/icon/finish_flag.png" alt="Est. Complete" />Est. Complete</span><b>{{ models.estimation_note || '-' }}</b></div><div class="wo-r-est-row"><span class="wo-r-est-label"><img class="wo-r-est-icon" src="/img/icon/money.png" alt="Est. Cost" />Est. Cost</span><b>{{ models.estimation_cost | currency }}</b></div></div>

      <!-- 14. CALCULATION -->
      <div class="area-box"><h6 class="area-title">Calculation</h6><div class="wo-r-calc-row"><span>Total Service</span><b>{{ masters.total_service | currency }}</b></div><div class="wo-r-calc-row"><span>Total Parts</span><b>{{ masters.total_part | currency }}</b></div><div class="wo-r-grand"><span>Grand Total</span><b>{{ models.grand_total | currency }}</b></div></div>
    </template>
  </div>
</template>
<script>
import VehiclePic from '@/components/vehicle_pic.vue';
export default {
  name: 'FormPartmanTablet',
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
};
</script>
<style scoped>
.view-partman-tablet { --wot-row1-info1: 15%; --wot-row1-info2: 15%; --wot-row1-info3: 70%; --wot-row2-pic: 55%; --wot-row2-engine: 45%; --wot-row2-height: 280px; --wot-engine-grid-left: 48%; --wot-cust-height: 240px; --wo-r-gap: 12px; --wo-r-pad: 12px 14px; --wo-r-grand-size: 18px; --wo-r-grand-border: 3px; --wo-r-disc-size: 12px; }
.view-partman-tablet .vehicle-pic { --veh-img-h: 160px; --veh-img-out: 0.6; --veh-img-maxw: 88%; --veh-flow-gap: 5px; --veh-flow-pad-under: 0px; --veh-flow-pad-x: 15px; --veh-flow-pad-bottom: 12px; --veh-card-h: 280px; --veh-plate-min-w: 45%; --veh-nopol-size: 14px; --veh-stnk-size: 9px; --veh-odo-icon: 22px; --veh-odo-size: 16px; --veh-brand-size: 17px; --veh-hist-icon: 20px; }
.view-partman-tablet .status-row { --wot-status-left-w: 30%; --wot-status-right-w: 70%; --wot-status-col-gap: 0px; --wot-top-gap: 12px; --wot-status-indicator-size: 32px; --wot-status-value-size: 18px; --wot-status-head-gap: 8px; --wot-status-pay-icon-size: 32px; --wot-status-pay-value-size: 18px; --wot-status-pay-gap: 8px; --wo-status-gap: 8px; --wo-status-avatar-size: 38px; --wo-status-user-width: 100px; --wo-status-percent-size: 24px; --wo-status-bar-height: 12px; --wo-status-bar-min-width: 120px; --wo-status-track-gap: 12px; --wo-status-dot-size: 14px; --wo-status-dot-gap: 10px; --wo-status-note-max-height: 48px; }
.view-partman-tablet .wo-status-row-top { display: flex; flex-direction: row; align-items: center; justify-content: space-between; gap: 12px; width: 100%; box-sizing: border-box; }
.view-partman-tablet .wo-status-row-top .wo-status-head { flex: 0 0 auto; flex-direction: row; align-items: center; gap: 8px; }
.view-partman-tablet .wo-status-row-top .wo-status-indicator { width: 32px; height: 32px; }
.view-partman-tablet .wo-status-row-top .wo-status-value { font-size: 18px; white-space: nowrap; }
.view-partman-tablet .wo-status-row-top .wo-status-payment { flex: 0 0 auto; flex-direction: row; align-items: center; gap: 8px; margin: 0; padding: 0; }
.view-partman-tablet .wo-status-row-top .wo-status-pay-icon { width: 32px; height: 32px; }
.view-partman-tablet .wo-status-row-top .wo-status-pay-value { font-size: 18px; white-space: nowrap; }
.view-partman-tablet .wo-status-row1 { display: flex; flex-direction: row; align-items: stretch; flex-wrap: nowrap; width: 100%; box-sizing: border-box; }
.view-partman-tablet .wo-status-row1 .wo-status-col-left { flex: 0 0 30%; display: flex; flex-direction: column; justify-content: center; }
.view-partman-tablet .wo-status-row1 .wo-status-col-right { flex: 0 0 70%; display: flex; align-items: center; }
.view-partman-tablet .wo-status-row1 .wo-status-users { flex: 0 0 auto; width: 100%; gap: 10px; }
.view-partman-tablet .wo-status-row1 .wo-status-col-right .wo-status-progress { flex: 1 1 auto; width: 100%; }
.view-partman-tablet .wo-status-row1 .wo-status-chevron { flex: 0 0 auto; align-self: center; margin-left: auto; }
.view-partman-tablet .wo-status-row1.has-chevron .wo-status-col-right { flex: 1 1 0; }
.view-partman-tablet .wo-status-row2 { display: flex; flex-direction: row; align-items: center; gap: 12px; width: 100%; box-sizing: border-box; }
.view-partman-tablet .wo-status-row2 .wo-status-note { flex: 1 1 auto; min-width: 0; }
.view-partman-tablet .wo-status-row2 .wo-status-chevron { flex: 0 0 auto; margin-left: auto; }
.view-partman-tablet .status-row .wo-status-detail { justify-content: flex-end; }
.wot-row1 { display: flex; flex-direction: row; align-items: stretch; gap: 2px; width: 100%; box-sizing: border-box; }
.view-partman-tablet .wot-row1 .info-1 { width: 15%; padding: 0 6px 0 0; }
.view-partman-tablet .wot-row1 .info-2 { width: 15%; padding: 0 6px; }
.view-partman-tablet .wot-row1 .info-3 { width: 70%; padding: 0 0 0 6px; }
.view-partman-tablet .wot-row1 .info-3 .area-box { padding: 8px 12px; overflow: hidden; }
.view-partman-tablet .wot-row1 .info-3 .info-3-no { font-size: 20px; }
.view-partman-tablet .wot-row1 .info-3 .info-3-date-title { font-size: 9px; margin: 0; }
.view-partman-tablet .wot-row1 .info-3 .info-3-date-val { font-size: 13px; }
.view-partman-tablet .wot-row1 .info-3 .area-title-info-3 { font-size: 15px; }
.view-partman-tablet .wot-row1 .info-3 .group-item .input-title { font-size: 10px; margin: 0; }
.view-partman-tablet .wot-row1 .info-3 .group-item > p:not(.input-title) { font-size: 13px; margin: 0; }
.wot-row2 { display: flex; flex-direction: row; align-items: stretch; gap: 12px; width: 100%; min-height: 280px; box-sizing: border-box; }
.view-partman-tablet .wot-row2 .wo-vehicle-pic { width: 55%; min-width: 0; padding: 0; }
.view-partman-tablet .wot-row2 .info-4 { width: 45%; min-width: 0; padding: 0; }
.view-partman-tablet .wot-row2 .area-box.area-box-info-4 { background-size: contain; background-position: left center; background-repeat: no-repeat; }
.view-partman-tablet .wot-row2 .wo-info4-grid { left: 48%; gap: 5px; padding: 8px 14px; grid-template-columns: minmax(0, 1fr); }
.view-partman-tablet .wot-row2 .info4-icon img { width: 22px; height: 22px; }
.view-partman-tablet .wot-row2 .info4-title { font-size: 9px; }
.view-partman-tablet .wot-row2 .info4-value { font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
@media (max-width: 767px) { .wot-row2 { flex-direction: column; min-height: 0; } .view-partman-tablet .wot-row2 .wo-vehicle-pic, .view-partman-tablet .wot-row2 .info-4 { width: 100%; } }
.view-partman-tablet .info-5 { width: 100%; padding: 0; height: 240px; }
.form-mode .form-control { font-size: 13px; }
.service-table .form-control, .parts-table .form-control { font-size: 13px; padding: 2px 6px; height: 24px; }
.wo-r-instr-text { white-space: pre-wrap; word-break: break-word; font-size: 13px; line-height: 1.5; min-height: 80px; }
.view-partman-tablet .stooring-info-box, .view-partman-tablet .warranty-info-box { flex: 0 0 auto; min-height: 0; }
.view-partman-tablet .service-footer, .view-partman-tablet .parts-footer { justify-content: space-between; }
.view-partman-tablet .parts-footer-right { margin-left: auto; }
</style>
