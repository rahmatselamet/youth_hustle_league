<template>
  <div class="view-wo-2 wo-r-wrap view-wo-mobile">

    <!-- ============================================================
         1. STATUS ROW (HP)
           baris 1 = wo-status-row-top (status | payment)  — spt tablet
           baris 2 = wo-status-progress
           baris 3 = wo-status-users
           baris 4 = wo-status-row2 (note | rating | chevron) — spt tablet
    ============================================================ -->
    <div class="status-row area-box">

      <!-- BARIS 1 : STATUS (kiri) | PAYMENT (kanan) -->
      <div class="wom-status-row-top">
        <div class="wo-status-head">
          <span class="wo-status-indicator">
            <img v-if="statusIcon" class="wo-status-icon" :src="statusIcon" :alt="models.status_display" :title="models.status_display" />
            <span v-else class="wo-status-spinner"></span>
          </span>
          <span class="wo-status-value">{{ models.status_display }}</span>
        </div>
        <div class="wo-status-payment">
          <span class="wo-status-pay-value">{{ models.status_payment_display || '-' }}</span>
          <img class="wo-status-pay-icon" src="/img/icon/bill.png" alt="Payment" />
        </div>
      </div>

      <!-- BARIS 2 : PROGRESS -->
      <div class="wo-status-progress">
        <div class="wo-status-percent-row">
          <span class="wo-status-percent">{{ woProgressPercent }} %</span>
        </div>
        <div class="wo-status-track">
          <div class="wo-status-point">
            <span class="wo-status-dot wo-status-dot-start"></span>
            <!-- <span class="wo-status-point-label">Pending</span> -->
          </div>
          <div class="wo-status-bar">
            <div class="wo-status-bar-fill" :style="{ width: woProgressPercent + '%' }"></div>
            <span class="wo-status-mark wo-status-mark-1" title="Checking By Foreman"></span>
            <span class="wo-status-mark wo-status-mark-2" title="Checking By SA"></span>
          </div>
          <div class="wo-status-point">
            <span class="wo-status-dot wo-status-dot-end" :class="{ 'is-done': woProgressLevel >= 8 }"></span>
            <!-- <span class="wo-status-point-label">Close</span> -->
          </div>
        </div>
      </div>

      <!-- BARIS 3 : USERS (SA & Foreman, kiri) + CHEVRON (kanan) -->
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

        <!-- chevron : sekarang di dalam wo-status-users, nempel KANAN -->
        <button type="button" class="wo-status-chevron" :class="{ 'is-open': showStatusDetail }" :title="showStatusDetail ? 'Hide detail' : 'Show detail'" @click="showStatusDetail = !showStatusDetail">
          <i class="fa" :class="showStatusDetail ? 'fa-chevron-down' : 'fa-chevron-left'"></i>
        </button>
      </div>

      <!-- BARIS 4 : NOTE | RATING -->
      <div class="wom-status-row2" v-if="models.note">
        <div class="wo-status-note">
          <img class="wo-status-note-icon" src="/img/icon/post_it.png" alt="Note to Customer" />
          <div class="wo-status-note-body">
            <span class="wo-status-note-value">{{ models.note }}</span>
          </div>
        </div>
        <div v-if="models.rating > 0" class="wo-rating">
          <star-rating v-model="models.rating" :increment="0.5" :read-only="true" :show-rating="false" :star-size="16"></star-rating>
        </div>
      </div>

      <!-- alasan cancel -->
      <p class="wo-status-cancel" v-if="models.status === 'cancel'">{{ models.cancel_reason || '-' }}</p>

      <!-- area detail -->
      <div class="wo-status-detail" v-if="showStatusDetail">
        <div class="wo-status-detail-item">
          <span class="wo-status-detail-label">Checklist</span>
          <a href="javascript:void(0);" class="wo-status-detail-value is-link" :class="models.status_unit_checklist === 'done' ? 'text-success' : ''" title="Open Unit Checklist" @click="$emit('openUnitChecklist')">
            <i class="fa fa-file-o"></i>{{ models.status_unit_checklist_display || '-' }}
          </a>
        </div>
        <div class="wo-status-detail-item">
          <span class="wo-status-detail-label">Part</span>
          <span class="wo-status-detail-value">{{ models.partman_status_display || '-' }}</span>
        </div>
        <div class="wo-status-detail-item">
          <span class="wo-status-detail-label">Complaint</span>
          <span class="wo-status-detail-value">{{ models.status_complaints_display || '-' }}</span>
        </div>
        <div class="wo-status-detail-item">
          <span class="wo-status-detail-label">Mechanic</span>
          <span class="wo-status-detail-value">{{ models.mechanic_status_display || '-' }}</span>
        </div>
      </div>
    </div>
    <!-- /status-row -->

    <!-- ============================================================
         2. BARIS INFO 1 : No + label + Date of Receive Car
    ============================================================ -->
    <div class="wom-row1">
      <div class="wom-topbar">
        <div class="wom-dates-top input-group align-items-center" style="justify-content: flex-end; text-align: right;">
          <div class="group-item">
            <p class="input-title">WO Date</p>
            <p>{{ models.date | formatDate }}</p>
          </div>
          <div class="separator text-muted">/</div>
          <div class="group-item">
            <p class="input-title">Expire Date</p>
            <p>{{ models.expired_at | formatDate }}</p>
          </div>
        </div>
      </div>
      <div class="area-box">
        <span class="badge badge-primary wom-no-badge">{{ models.no }}</span>
        <div v-if="models.wo_return_number" class="wom-return">
          <span class="badge badge-warning">Return : {{ models.wo_return_number }}</span>
        </div>
        <div class="wom-row1-foot">
          <div class="wom-row1-label">{{ $route.meta.label }}</div>
          <div class="wom-row1-recv">
            <p class="wom-row1-recv-title">Date of Receive Car</p>
            <p class="wom-row1-recv-val">{{ models.submission_date | formatDate }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         3. BARIS INFO 2 : type (kiri) | estimator (kanan)
    ============================================================ -->
    <div class="wom-row2">
      <div class="info-1">
        <span class="wom-type-val">
          {{ typeAbbr }}<br><template v-if="typeAbbr !== models.type">{{ models.type }}</template>
        </span>
      </div>
      <div class="info-2">
        <div class="wom-est">
          <span class="wom-est-title">Estimator</span>
          <span class="wom-est-name">{{ estimatorName }}</span>
        </div>
      </div>
    </div>

    <!-- ============================================================
         4. VEHICLE PIC (component bersama)
    ============================================================ -->
    <vehicle-pic :models="models" @open-history="openVehicleHistoryModal" />

    <!-- ============================================================
         5. ENGINE (info-4)
    ============================================================ -->
    <div class="info-4">
      <div class="area-box area-box-info-4">
        <div class="wo-info4-grid" v-if="models.vehicle_detail && models.vehicle_detail.model_detail">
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
              <p class="info4-value">{{ models.vehicle_detail.model_detail.cylinder }} Cylinder</p>
            </div>
          </div>
          <div class="info4-item">
            <div class="info4-icon">
              <img v-if="(models.vehicle_detail.transmission || '').toUpperCase() === 'MT'" src="/img/icon/mt.png" alt="MT" />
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

    <!-- ============================================================
         6. CUSTOMER (info-5)
    ============================================================ -->
    <div class="info-5">
      <div class="area-box area-box-info-5" :style="{ backgroundImage: 'url(' + cloudBackground + ')' }">
        <div class="wo-info5-weather"><img :src="weatherIcon" alt="Weather" /></div>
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

    <!-- ============================================================
         7. ISSUE INFORMATION (+ Instruction)
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Issue Information</h6>
      <template v-if="(models.complaints || []).length > 0">
        <div class="wo-r-card" v-for="(v,k) in models.complaints" :key="'iss'+k">
          <div class="wo-r-card-head">
            <b class="wo-r-card-title">{{ v.complaint }}</b>
            <button v-if="canCheckComplaint(v)" type="button" class="btn btn-success btn-sm" title="Complete" @click="$emit('completeCheckingComplaint', v.id)">
              <i class="fa fa-check"></i>
            </button>
            <span v-else :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-info')">{{ v.status }}</span>
          </div>
        </div>
      </template>
      <div v-else class="wo-r-empty">No Data Available</div>
      <div class="wo-r-instr">
        <h6 class="area-title">Instruction</h6>
        <div class="wo-r-instr-text">{{ models.instruction || "-" }}</div>
      </div>
    </div>

    <!-- ============================================================
         8. MECHANICS (card list)
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Mechanics</h6>
      <div
        class="wom-mec-card"
        v-for="(g, gi) in mechanicGroups"
        :key="'mec' + gi"
        :class="role === 'mechanic' ? (user_id == g.mechanic_id ? 'enable' : 'disable') : 'enable'"
      >
        <div class="wom-mec-head">
          <div class="wom-mec-avatar">
            <img v-if="g.mechanic && g.mechanic.photo" :src="g.mechanic.photo" :alt="g.mechanic.name" />
            <img v-else src="/img/avatars/male.jpeg" alt="Mechanic" />
          </div>
          <div class="wom-mec-id">
            <p class="wom-mec-name">{{ g.mechanic ? g.mechanic.name : '-' }}</p>
            <p class="wom-mec-nik">{{ g.mechanic ? g.mechanic.nik : '-' }}</p>
          </div>
        </div>

        <div class="wo-mec-services">
          <div class="wo-mec-service" :class="'is-' + (v.status || '')" v-for="(v, si) in g.items" :key="'svc' + gi + '-' + si">
            <div class="wo-mec-svc-top">
              <div class="wo-mec-svc-info">
                <p class="wo-mec-svc-name" v-if="v.work_order_service.service_detail">{{ v.work_order_service.service_detail.service_name }}</p>
                <div class="wo-r-sub" v-if="v.work_order_service.note">{{ v.work_order_service.note }}</div>
                <div class="wo-r-sub" style="font-size: 8px;" v-if="v.work_order_service.service_detail && v.work_order_service.service_detail.other_name">{{ v.work_order_service.service_detail.other_name }}</div>
              </div>
              <div class="wo-mec-svc-meta">
                <!-- HP : status pakai ICON (badge teks tetap utk desktop/tablet) -->
                <img
                  v-if="mechanicStatusIcon(v.status)"
                  class="wo-mec-status-icon"
                  :class="{ 'is-spin': mechanicStatusSpin(v.status) }"
                  :src="mechanicStatusIcon(v.status)"
                  :alt="v.status_display"
                  :title="v.status_display"
                />
              </div>
            </div>

            <div class="wo-mec-track-wrap">
              <div class="wo-mec-time-row" v-if="v.time_display"><span class="wo-mec-time">{{ v.time_display }}</span></div>
              <div class="wo-mec-track">
                <img class="wo-mec-pin" src="/img/icon/gears.png" alt="Start" :title="pinStartTitle(v)" />
                <div class="wo-mec-bar"><div class="wo-mec-bar-fill"></div></div>
                <img class="wo-mec-pin" src="/img/icon/vehicle_check.png" alt="Finish" :title="pinFinishTitle(v)" />
              </div>
              <div class="wo-mec-stall-row">
                <div class="wo-mec-foot-left">
                  <template v-if="models.status !== 'cancel' && role === 'mechanic' && user_id == v.mechanic_id">
                    <button v-if="v.status === 'waiting_queue' || v.status === 'pause_progress'" type="button" class="btn btn-success btn-sm" title="Start" @click="$emit('startProgress', v.id)"><i class="fa fa-play"></i></button>
                    <button v-if="v.status === 'on_progress'" type="button" class="btn btn-warning btn-sm" title="Pause" @click="$emit('pauseProgress', v.id)"><i class="fa fa-pause"></i></button>
                  </template>
                </div>
                <div class="wo-mec-stall">
                  <!-- <img class="wo-mec-stall-icon" src="/img/icon/lift.png" alt="Stall" /> -->
                  <span class="wo-mec-stall-name">{{ (v.stall && v.stall.name) ? v.stall.name : '-' }}</span>
                </div>
                <div class="wo-mec-foot-right">
                  <template v-if="models.status !== 'cancel' && role === 'mechanic' && user_id == v.mechanic_id">
                    <button v-if="v.status === 'on_progress' || v.status === 'pause_progress'" type="button" class="btn btn-danger btn-sm" title="Finish" @click="$emit('finishProgress', v.id)"><i class="fa fa-stop"></i></button>
                  </template>
                </div>
              </div>
            </div>

            <div class="wo-mec-actions" v-if="models.status !== 'cancel' && role === 'foreman'">
              <button
                v-if="role === 'foreman' && models.status === 'checking_karu' && ((models.wo_return_number && (models.complaints || []).length === 0) || models.status_complaints === 'done') && v.status === 'finish'"
                type="button" class="btn btn-success btn-sm" title="Complete" @click="$emit('openModalActionProgress', v.id)"><i class="fa fa-check"></i>
              </button>
              <button v-if="role === 'foreman' && models.status === 'on_progress' && models.wo_return_number" type="button" class="btn btn-warning btn-sm" title="Reopen Mechanic" @click="$emit('reOpenMechanic', v.id)"><i class="fa fa-undo"></i></button>
            </div>
          </div>
        </div>
      </div>
      <div v-if="mechanicGroups.length === 0" class="wo-r-empty">No Data Available</div>
    </div>

    <!-- ============================================================
         9. FOREMAN'S REQUEST (card list)
    ============================================================ -->
    <div class="area-box">
      <div class="wo-mid-head">
        <h6 class="area-title">Foreman's Request</h6>
        <button v-if="canAddRequest" type="button" class="btn btn-success btn-sm" @click="$emit('addRequest')">
          <i class="fa fa-plus mr-2"></i>Request
        </button>
      </div>
      <template v-if="(models.requests || []).length > 0">
        <div class="wom-req-card" v-for="(v,k) in models.requests" :key="'req'+k">
          <div class="wom-req-head">
            <span class="wom-req-type">{{ v.type }}</span>
            <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : ((v.status === 'reject' || v.status === 'cancel') ? 'badge-danger' : 'badge-info'))" style="font-size: 10px;">{{ v.status }}</span>
          </div>
          <p class="wom-req-text">{{ v.request }}</p>
          <div class="wom-req-img" v-if="v.image">
            <a :href="v.image" target="_blank"><img class="wo-mid-img" :src="v.image" alt="Request" /></a>
          </div>
          <div class="wo-mid-actions">
            <template v-if="role === 'service_advisor' && models.status !== 'cancel' && models.status !== 'close'">
              <button v-if="v.status === 'open'" type="button" class="btn btn-danger btn-sm" title="Reject" @click="onRejectRequest(v)"><i class="fa fa-times"></i></button>
              <b-form-checkbox :checked="v.status === 'done'" switch :value="true" :unchecked-value="false" @change="onToggleRequestStatus(v)">
                <span v-if="v.status === 'done'"><i class="fa fa-check text-success"></i></span>
                <span v-else-if="v.status === 'reject'"><i class="fa fa-times text-danger"></i></span>
              </b-form-checkbox>
            </template>
            <template v-if="role === 'foreman' && v.status === 'open' && models.status !== 'cancel'">
              <button type="button" class="btn btn-primary btn-sm" title="Edit" @click="$emit('editRequest', v)"><i class="fa fa-pencil"></i></button>
              <button type="button" class="btn btn-danger btn-sm" title="Delete" @click="$emit('deleteRequest', v.id)"><i class="fa fa-trash"></i></button>
            </template>
          </div>
        </div>
      </template>
      <div v-else class="wo-r-empty">No Data Available</div>
    </div>

    <!-- ============================================================
         11. STOORING INFORMATION (identik tablet)
    ============================================================ -->
    <div class="area-box stooring-info-box" v-if="models.type === 'Stooring' && models.stooring_detail">
      <h6 class="area-title">Stooring Information</h6>
      <div class="wo-st-top">
        <div class="wo-st-distance">{{ models.stooring_detail.distance }} Km</div>
        <div class="wo-st-track">
          <span class="wo-st-node"></span>
          <div class="wo-st-bar"><div class="wo-st-bar-fill"></div></div>
          <i class="fa fa-map-marker text-danger wo-st-pin" :class="{ 'is-empty': !(models.stooring_detail && models.stooring_detail.maps) }" :title="(models.stooring_detail && models.stooring_detail.maps) ? 'Open Location' : 'No maps link'" @click="openStooringMaps"></i>
        </div>
        <div class="wo-st-labels">
          <span class="wo-st-label-time" title="Hour of Departure"><i class="fa fa-clock-o"></i> {{ models.stooring_detail.hour_of_departure }}</span>
          <span class="wo-st-label-loc" title="Location">{{ models.stooring_detail.location }}</span>
        </div>
      </div>
      <div class="wo-st-bottom">
        <div class="wo-st-item text-muted">
          <div class="wo-st-icon">
            <img v-if="stooringVisitIcon" :src="stooringVisitIcon" alt="Visit By" />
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

    <!-- ============================================================
         12. WARRANTY INFORMATION (identik tablet)
    ============================================================ -->
    <div class="area-box warranty-info-box" v-if="['Warranty', 'Warranty Claim'].includes(models.type)">
      <h6 class="area-title" style="padding-bottom: 0;">Warranty Information</h6>
      <div class="wo-wr-top">
        <div class="wo-wr-approval">
          <span class="wo-wr-approval-label">Approval Process</span>
          <span class="wo-wr-approval-value">{{ warrantyProgress }}%</span>
        </div>
        <div class="wo-wr-bar">
          <div class="wo-wr-bar-fill" :style="{ width: warrantyProgress + '%', background: warrantyBarGradient }"></div>
        </div>
        <div class="wo-wr-dots">
          <div class="wo-wr-dot-col" v-for="(step, i) in warrantySteps" :key="'dt' + i">
            <span class="wo-wr-dot" :class="{ 'is-done': step.done }" :title="step.label"><i class="fa fa-check"></i></span>
          </div>
        </div>
        <div class="wo-wr-labels">
          <div class="wo-wr-label-col mb-2" v-for="(step, i) in warrantySteps" :key="'lb' + i">
            <span class="wo-wr-label-text" :class="{ 'is-done': step.done }" style="font-size: 8px; min-height:auto;">{{ step.label }}</span>
            <a v-if="step.done" :href="step.file" target="_blank" class="wo-wr-file-link" :title="'Open ' + step.label">
              <img class="wo-wr-file-icon" src="/img/icon/file.png" alt="File" />
            </a>
          </div>
        </div>
      </div>
      <div class="wo-wr-bottom">
        <div class="wo-wr-item">
          <div class="wo-wr-icon"><img src="/img/icon/spanner.png" alt="Main Operation" /></div>
          <div class="wo-wr-info">
            <p class="wo-wr-title">M. Operation</p>
            <p class="wo-wr-value" style="font-size: 12px">{{ models.main_operation || '-' }}</p>
          </div>
        </div>
        <div class="wo-wr-item justify-content-end">
          <div class="wo-wr-icon"><img src="/img/icon/box.png" alt="OFP" /></div>
          <div class="wo-wr-info">
            <p class="wo-wr-title">OFP</p>
            <p class="wo-wr-value" style="font-size: 12px">{{ models.ofp || '-' }}</p>
          </div>
        </div>
        <label v-if="role === 'admin'" class="wo-wr-upload" :title="models.dpc ? 'Replace DPC File' : 'Upload DPC File'">
          <img class="wo-wr-upload-icon" src="/img/icon/clip.png" alt="Upload DPC" />
          <span class="wo-wr-upload-text">DPC</span>
          <input type="file" class="wo-wr-upload-input" v-on:change="uploadDpc" />
        </label>
      </div>
    </div>

    <!-- ============================================================
         10. SERVICE INFORMATION (card list)
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Service Information</h6>
      <template v-if="(models.services || []).length > 0">
        <div class="wo-r-card" v-for="(v,k) in models.services" :key="'svc'+k">

          <!-- HEAD : info service (kiri) | BADGE STATUS (kanan, posisi disc-col lama) -->
          <div class="wo-r-card-head">
            <div class="wo-r-card-title">
              <template v-if="v.service_detail">
                <b>{{ v.service_detail.code }}</b>
                <div>{{ v.service_detail.service_name }}</div>
                <div class="wo-r-sub">{{ v.service_detail.other_name }}</div>
                <div><i class="fa fa-clock-o mr-1"></i><b>{{ v.service_detail.service_time }} Hours</b></div>
                <div class="wo-r-sub" v-if="v.outcome_number">Outcome No: <b>{{ v.outcome_number }}</b></div>
                <div class="wo-r-sub" v-if="v.service_detail.other_information">{{ v.service_detail.other_information }}</div>
                <span class="text-muted" v-if="v.reason && v.reason.trim() !== ''"><b>Reason :</b> {{ v.reason }}</span>
              </template>
            </div>
            <!-- BADGE STATUS : pindahan dari wo-r-card-foot -->
            <span v-if="models.status === 'cancel'" class="badge badge-danger">cancel</span>
            <span v-else :class="'badge ' + (v.is_done ? 'badge-success' : 'badge-info')" style="font-size: 10px;">{{ v.is_done ? 'Done' : 'Open' }}</span>
          </div>

          <!-- PRICE : rata kanan (posisi tidak berubah) -->
          <div class="wo-r-price wo-r-price-under mt-0">{{ v.service_price | currency }}</div>

          <!-- PRICE UNDER DATABASE : tetap di bawah price, sekarang RATA KANAN -->
          <div v-if="v.service_detail && Number(v.service_price) < Number(v.service_detail.price)"
               class="wo-r-sub wo-r-under-db text-danger">
               database ({{ v.service_detail.price | currency }})
          </div>

          <!-- DISC : pindahan dari card-head, sekarang RATA KANAN di bawah price -->
          <div class="wo-r-disc-col"
               v-if="v.discounts && v.discounts.length > 0 && (v.service_price >= (v.service_detail ? v.service_detail.price : 0))">
            <div v-for="(d, i) in v.discounts" :key="'sd'+i" class="text-success wo-r-disc">
              <template v-if="d.discount_type === 'percent'">
                {{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i> : {{ (v.service_price - (v.service_price * d.value / 100)) | currency }}
              </template>
              <template v-else-if="d.discount_type === 'nominal'">
                {{ d.value | currency }} : {{ (v.service_price - d.value) | currency }}
              </template>
              <template v-else>- w/ disc : {{ d.value }}</template>
              <template v-if="d.terms_cond"><div class="text-muted" style="font-size:8px;">{{ d.terms_cond }}</div></template>
            </div>
          </div>

          <!-- FOOT : On Loc (kiri, khusus Stooring) | tombol aksi (kanan) -->
          <div class="wo-r-card-foot"
               v-if="(models.type === 'Stooring' && v.service_detail)
                      || (models.status !== 'cancel' && ['foreman', 'service_advisor'].includes(role))">
            <!-- KIRI : On Loc -->
            <div v-if="models.type === 'Stooring' && v.service_detail" class="wo-onloc">
              <span class="wo-onloc-label">On Loc</span>
              <b-form-checkbox v-model="v.on_loc" switch :disabled="!canEditOnLoc"></b-form-checkbox>
            </div>
            <!-- KANAN : tombol aksi -->
            <div v-if="models.status !== 'cancel' && ['foreman', 'service_advisor'].includes(role)" class="wo-row-actions">
              <button v-if="role === 'foreman' && models.status === 'on_progress' && models.status_unit_checklist === 'done' && !v.is_finish" type="button" class="btn btn-success btn-sm" title="Assign Mechanics" @click="$emit('openFormAssignMechanics', v)"><i class="fa fa-users"></i></button>
              <button v-if="role === 'service_advisor' && models.status !== 'pending' && models.status !== 'close' && !models.wo_return_number" type="button" class="btn btn-danger btn-sm" title="Cancel" @click="$emit('deleteService', v.id)"><i class="fa fa-trash"></i></button>
            </div>
          </div>

          <div class="wo-r-sub" v-if="v.advice">
            <img class="wo-advice-icon" src="/img/icon/sticky_notes.png" alt="Note to Customer" title="Note to Customer" /> : {{ v.advice }}
          </div>
        </div>
      </template>
      <div v-else class="wo-r-empty">No Data Available</div>
      <div class="service-footer">
        <div class="service-footer-left text-muted">
          <img class="wo-est-time-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
          <span>Time</span>
          <strong>{{ Number(models.estimation_time || 0).toFixed(3) }} Hour</strong>
        </div>
        <div class="service-footer-right">
          <div class="service-total">Total : <strong>{{ models.total_service | currency }}</strong></div>
          <div v-if="hasAnyServiceDiscount">
            <div v-for="(opt, idx) in serviceDiscountOptions" :key="'sdo'+idx" class="text-success" style="font-size:12px;">- w/ disc : {{ opt | currency }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         13. CUSTOMER ORDER PART (card list)
    ============================================================ -->
    <div class="area-box" v-if="customerDeposits.length > 0">
      <h6 class="area-title">Customer Order Part</h6>
      <div class="wo-r-card" v-for="item in customerDeposits.flatMap(d => d.items)" :key="'cop'+item.id">
        <div class="wo-r-card-head">
          <div class="wo-r-card-title">
            <b>{{ item.part_detail ? item.part_detail.part_name : '-' }}</b>
            <div class="wo-r-sub">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
          </div>
          <span class="wo-r-stock" :class="{ 'badge badge-success': item.available_stock === 'ready stock', 'badge badge-info': item.available_stock === 'limited stock', 'badge badge-danger': item.available_stock === 'out of stock' }">{{ item.available_stock }}</span>
        </div>
        <div class="wo-r-card-foot">
          <span>Qty : <b>{{ item.qty }}</b></span>
          <div class="wo-r-price wo-r-price-under">{{ item.price | currency }}</div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         14. PARTS INFORMATION (card list + Used Part)
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Parts Information</h6>
      <template v-if="(models.parts || []).length > 0">
        <div class="wo-r-card" v-for="(v,k) in models.parts" :key="'prt'+k">
          <div class="wo-r-card-head">
            <div class="wo-part-cell">
              <img v-if="v.part_detail && v.part_detail.photo" class="part-thumb" :src="v.part_detail.photo" alt="Part" />
              <div class="wo-part-info">
                <b>{{ v.part_detail ? v.part_detail.barcode : '-' }}</b>
                <div style="font-size: 12px;">{{ v.part_detail ? v.part_detail.part_name : '-' }}</div>
                <div class="wo-r-sub" v-if="v.pickup_by"><b>Pickup By</b>: {{ v.pickup_by.name }}</div>
              </div>
            </div>
          </div>
          <div class="wo-r-card-foot">
            <span>Price : <b>{{ v.price | currency }}</b></span>
            <div class="wo-r-price wo-r-price-under">{{ (v.qty * v.price) | currency }}</div>
          </div>
          <div class="wo-r-card-foot">
            <span>Qty : <b>{{ v.qty }}</b></span>
            <div class="wo-approve-cell">
              <button v-if="role === 'service_advisor' && models.status !== 'pending' && models.status !== 'close' && models.status !== 'cancel' && !models.wo_return_number" type="button" class="btn btn-danger btn-sm" title="Cancel" @click="$emit('deletePart', v.id)"><i class="fa fa-trash"></i></button>
              <b-form-checkbox v-if="role === 'service_advisor' && models.status !== 'pending' && models.status !== 'close' && models.status !== 'cancel' && !models.wo_return_number" :checked="v.cust_approve" switch @change="toggleCustApprove(v)">{{ v.cust_approve ? 'Approved' : 'Hold' }}</b-form-checkbox>
              <span v-else :class="v.cust_approve ? 'badge badge-success' : 'badge badge-muted'">{{ v.cust_approve ? 'Approved' : 'Hold' }}</span>
            </div>
          </div>
        </div>
      </template>
      <div v-else class="wo-r-empty">No Data Available</div>
      <div class="parts-footer">
        <div class="wo-used-part">
          <img class="wo-used-icon" src="/img/icon/folder.png" alt="Used Part Image" title="Used Part Image" />
          <!-- <span class="wo-used-label text-muted">Used Part :</span> -->
          <input v-if="role === 'foreman' && models.status === 'checking_karu'" type="file" class="wo-used-input" accept="image/png, image/gif, image/jpeg, image/jpg" v-on:change="uploadSecondPart" />
          <a v-if="models.files" :href="models.files" target="_blank" class="wo-used-link"><i class="fa fa-external-link mr-1"></i>Open File</a>
          <span v-else-if="!(role === 'foreman' && models.status === 'checking_karu')" class="wo-used-empty text-muted">No file Uploaded</span>
        </div>
        <div class="parts-footer-right">Total : <strong>{{ models.total_part | currency }}</strong></div>
      </div>
    </div>

    <!-- ============================================================
         15. ESTIMATION : Est. Complete + Est. Cost (Est. Time -> service footer)
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Estimation</h6>
      <div class="wo-r-est-row">
        <span class="wo-r-est-label">
          <img class="wo-r-est-icon" src="/img/icon/finish_flag.png" alt="Est. Complete" title="Est. Complete" />Est. Complete
        </span>
        <b>{{ models.estimation_note || '-' }}</b>
      </div>
      <div class="wo-r-est-row">
        <span class="wo-r-est-label">
          <img class="wo-r-est-icon" src="/img/icon/money.png" alt="Est. Cost" title="Est. Cost" />Est. Cost
        </span>
        <b>{{ models.estimation_cost | currency }}</b>
      </div>
    </div>

    <!-- ============================================================
         16. CALCULATION
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Calculation</h6>
      <div class="wo-r-calc-row">
        <span>Total Service</span>
        <div class="wo-r-calc-val">
          <b>{{ models.total_service | currency }}</b>
          <div v-if="hasAnyServiceDiscount" class="wo-r-calc-disc">
            <div v-for="(opt, idx) in serviceDiscountOptions" :key="'tsdo'+idx" class="text-success">- w/ disc : {{ opt | currency }}</div>
          </div>
        </div>
      </div>
      <div class="wo-r-calc-row">
        <span>Total Parts</span>
        <b>{{ models.total_part | currency }}</b>
      </div>
      <div class="wo-r-grand">
        <span>Grand Total</span>
        <b>{{ models.grand_total | currency }}</b>
      </div>
      <div v-if="hasAnyServiceDiscount" class="wo-r-disc">
        <div v-for="(opt, idx) in grandTotalDiscountOptions" :key="'gd'+idx" class="text-success">- w/ disc : {{ opt | currency }}</div>
      </div>
    </div>

    <!-- ============================================================
         17. FAB SPEED-DIAL (HP) — component bersama fab_speed_dial.vue
           Item mengikuti role (computed fabItems di bawah).
           Back : default $router.go(-1) sama seperti estimation,
                  kecuali partman -> kembali ke list work-order.
    ============================================================ -->
    <fab-speed-dial :items="fabItems" :back-action="backAction" />

  </div>
</template>

<script>
import woView2 from './view2-mixin.js';
import FabSpeedDial from '@/components/fab_speed_dial.vue';

/* Logika bersama (props / data / watch / computed / methods) ada di view2-mixin.js.
   FAB (backAction + fabItems) KHUSUS mobile -> ditulis di file ini. */
export default {
  name: 'ViewWoMobile',
  mixins: [woView2],
  components: {
    FabSpeedDial,
  },
  computed: {
    /* =============================================================
       BACK — perilaku SAMA dengan estimation :
         null        -> component pakai default $router.go(-1)
         partman     -> tetap push ke list work-order (spt footer lama)
    ============================================================= */
    backAction() {
      if (this.role === 'partman') {
        return () => this.$router.push({ name: 'work-order' });
      }
      return null;
    },

    /* =============================================================
       FAB ITEMS — daftar tombol per role
         - Urutan array = BAWAH -> ATAS (item pertama terdekat tombol utama)
         - Kondisi tampil = SALINAN persis dari v-if tombol footer di
           views/vehicle_service/work_order/view/*.vue
         - Aksi milik container role dikirim lewat $emit
           (container tinggal menambah listener -> STEP 2)
         - Navigasi (Edit / Purchase) langsung $router, spt estimation
    ============================================================= */
    fabItems() {
      const _ = this;
      const m = _.models || {};
      const perm = _.$store.state.permission || {};
      const status = m.status;
      const items = [];

      switch (_.role) {

        /* ---------------- ADMIN : Print saja ---------------- */
        case 'admin': {
          if (status !== 'cancel') {
            items.push({
              icon: 'fa fa-print text-tinfo',
              title: 'Print',
              children: [
                { label: 'Work Order (PDF)',   click: () => _.$emit('printWorkOrder') },
                { label: 'Work Order (Image)', click: () => _.$emit('printWorkOrderImage') },
              ],
            });
          }
          break;
        }

        /* ---------------- FOREMAN : Checklist saja ---------------- */
        case 'foreman': {
          if (['on_progress', 'checking_karu', 'checking_sa'].includes(status)
              && m.status_unit_checklist !== 'done') {
            items.push({
              icon: 'fa fa-file-text text-success',
              title: 'Checklist',
              click: () => _.$emit('openUnitChecklist'),
            });
          }
          break;
        }

        /* ---------------- MECHANIC : tanpa aksi (Back saja) ---------------- */
        case 'mechanic': {
          break;
        }

        /* ---------------- PARTMAN : Approve / Edit / Purchase ---------------- */
        case 'partman': {
          if (m.partman_status === 'open') {
            items.push({
              icon: 'fa fa-truck text-tinfo',
              title: 'Purchase Parts',
              click: () => _.$router.push('/purchase-order/add?wo_id=' + m.id),
            });
            items.push({
              icon: 'fa fa-pencil',
              title: 'Edit Parts',
              class: 'is-primary',
              click: () => _.$router.push('/' + _.$route.meta.permission.link + '/edit/' + m.id),
            });
            items.push({
              icon: 'fa fa-check text-success',
              title: 'Approve Parts',
              click: () => _.$emit('openApproveModal'),
            });
          }
          break;
        }

        /* ---------------- SERVICE ADVISOR ---------------- */
        case 'service_advisor': {
          if (status === 'pending') {
            items.push({
              icon: 'fa fa-trash',
              title: 'Delete',
              class: 'is-danger',
              click: () => _.$emit('deleteWo'),
            });
          }
          if (['on_progress', 'checking_karu', 'checking_sa'].includes(status)
              && m.status_payment === 'waiting_facture') {
            items.push({
              icon: 'fa fa-ban',
              title: 'Cancel',
              class: 'is-danger',
              click: () => _.$emit('openCancelModal'),
            });
          }
          if (['pending', 'on_progress', 'checking_karu', 'checking_sa'].includes(status)
              && !m.wo_return_number) {
            items.push({
              icon: 'fa fa-pencil',
              title: 'Edit',
              class: 'is-primary',
              click: () => _.$router.push('/' + _.$route.meta.permission.link + '/edit/' + m.id),
            });
          }
          if (status === 'pending') {
            items.push({
              icon: 'fa fa-paper-plane text-success',
              title: 'Foreman',
              click: () => _.$emit('sendToForeman'),
            });
          }
          if (status === 'checking_sa' || (status === 'on_progress' && m.wo_return_number)) {
            items.push({
              icon: 'fa fa-flag-checkered text-success',
              title: 'Close Work Order',
              click: () => _.$emit('openCloseWoModal'),
            });
          }
          if (status === 'close' && m.status_payment === 'waiting_facture' && perm.reopen) {
            items.push({
              icon: 'fa fa-reply text-danger',
              title: 'Reopen Work Order',
              click: () => _.$emit('reOpenWo'),
            });
          }
          if (status === 'close' && m.status_payment !== 'waiting_facture' && perm.return) {
            items.push({
              icon: 'fa fa-rotate-left text-warning',
              title: 'Vehicle Return',
              click: () => _.$emit('returnWo'),
            });
          }
          if (status !== 'cancel') {
            items.push({
              icon: 'fa fa-print text-tinfo',
              title: 'Print',
              children: [
                { label: 'Work Order (PDF)',   click: () => _.$emit('printWorkOrder') },
                { label: 'Work Order (Image)', click: () => _.$emit('printWorkOrderImage') },
              ],
            });
          }
          break;
        }

        /* ---------------- WORKSHOP HEAD (kabeng) ---------------- */
        case 'kabeng': {
          if (status === 'close' && m.status_payment === 'waiting_facture' && perm.reopen) {
            items.push({
              icon: 'fa fa-reply text-danger',
              title: 'Reopen Work Order',
              click: () => _.$emit('reOpenWo'),
            });
          }
          if (status === 'close' && m.status_payment !== 'waiting_facture' && perm.return) {
            items.push({
              icon: 'fa fa-rotate-left text-warning',
              title: 'Vehicle Return',
              click: () => _.$emit('returnWo'),
            });
          }
          if (status !== 'cancel') {
            items.push({
              icon: 'fa fa-print text-tinfo',
              title: 'Print',
              children: [
                { label: 'Work Order (PDF)',   click: () => _.$emit('printWorkOrder') },
                { label: 'Work Order (Image)', click: () => _.$emit('printWorkOrderImage') },
              ],
            });
          }
          break;
        }
      }

      return items;
    },
  },
  methods: {
    /* =============================================================
       STATUS MEKANIK (HP) : icon pengganti badge teks
         waiting_queue  -> loading.png     (berputar)
         on_progress    -> gear.png        (berputar)
         pause_progress -> pause.png
         finish         -> gear_finish.png
         done           -> check_1.png
         cancel         -> times.png
       (badge teks tetap dipakai desktop/tablet via mechanicBadgeClass)
    ============================================================= */
    mechanicStatusIcon(status) {
      switch (status) {
        case 'waiting_queue':  return '/img/icon/loading.png';
        case 'on_progress':    return '/img/icon/gear1.png';
        case 'pause_progress': return '/img/icon/pause.png';
        case 'finish':         return '/img/icon/gear_finish.png';
        case 'done':           return '/img/icon/check_1.png';
        case 'cancel':         return '/img/icon/times.png';
        default:               return '';   // status tak dikenal -> icon tidak tampil
      }
    },
    // status yang icon-nya dianimasikan berputar
    mechanicStatusSpin(status) {
      return status === 'waiting_queue' || status === 'on_progress';
    },
  },
}
</script>

<style scoped>
/* =============================================================
   KHUSUS HP (<= 540px) — halaman view WORK ORDER
   Root : .view-wo-2 + .wo-r-wrap + .view-wo-mobile
   Section khas WO (status/mechanics/request/stooring/warranty/parts)
   memakai class global wo-* APA ADANYA — hanya ukuran di-override.
   Card list memakai class global wo-r-* (spt estimation mobile).
   ============================================================= */

/* ---------- VARIABEL HALAMAN ---------- */
.view-wo-mobile {
  /* wo-r-* global (HP) */
  --wo-r-gap: 10px;
  --wo-r-pad: 12px;
  --wo-r-sub-size: 9px;
  --wo-r-grand-size: 16px;
  --wo-r-grand-border: 2px;
  --wo-r-disc-size: 10px;

  /* baris info */
  --wom-row2-info1: 45%;
  --wom-row2-info2: 55%;
  --wom-engine-height: 210px;
  --wom-engine-left: 48%;
  --wom-cust-height: 200px;

  /* status baris 1 */
  --wom-top-gap: 12px;
  --wom-status-indicator-size: 26px;
  --wom-status-value-size: 10px;
  --wom-status-head-gap: 6px;
  --wom-status-pay-icon-size: 26px;
  --wom-status-pay-value-size: 10px;
  --wom-status-pay-gap: 6px;

  /* note */
  --wo-status-note-max-height: 48px;
}

/* =============================================================
   PROGRESS (wo-status-progress) : SEMUA KOMPONEN BISA DI-ADJUST
   -------------------------------------------------------------
   PENTING: variabel --wo-status-* juga dideklarasikan LANGSUNG di
   elemen .status-row oleh _wo-layout.scss. Karena itu override di
   sini WAJIB ditulis ".view-wo-mobile .status-row" (bukan
   ".view-wo-mobile" saja) supaya TIDAK kalah warisan/inheritance.
   Ubah cukup nilai di bawah ini saja untuk adjust tampilan HP.
   ============================================================= */
.view-wo-mobile .status-row {
  /* --- container progress --- */
  --wo-status-progress-gap: 0px;        /* jarak baris persen <-> baris track */

  /* --- tulisan persen --- */
  --wo-status-percent-size: 18px;       /* ukuran "75 %" */
  --wo-status-percent-weight: 700;      /* tebal tulisan persen */

  /* --- track (Pending - bar - Close) --- */
  --wo-status-track-gap: 0px;           /* jarak track ke tepi kiri/kanan box */
  --wo-status-dot-gap: 10px;             /* jarak titik Pending/Close ke bar */

  /* --- titik Pending / Close + label --- */
  --wo-status-dot-size: 8px;           /* diameter titik */
  --wo-status-point-gap: 2px;           /* jarak titik ke tulisan label */
  --wo-status-point-label-size: 8px;   /* ukuran tulisan Pending / Close */
  --wo-status-point-label-weight: 600;  /* tebal tulisan Pending / Close */
  --wo-status-dot-start-bg: linear-gradient(135deg, #006400 0%, #1e9c1e 100%);
  --wo-status-dot-start-ring: rgba(50, 205, 50, 0.2);   /* cincin glow titik Pending */
  --wo-status-dot-end-bg: #e0e0e0;                      /* titik Close : belum close */
  --wo-status-dot-end-ring: rgba(224, 224, 224, 0.4);
  --wo-status-dot-end-done-bg: linear-gradient(135deg, #28b328 0%, #a8ff78 100%);  /* sudah close */
  --wo-status-dot-end-done-ring: rgba(50, 205, 50, 0.2);

  /* --- bar --- */
  --wo-status-bar-min-width: 90px;      /* lebar minimum bar */
  --wo-status-bar-height: 8px;         /* tebal bar */
  --wo-status-bar-radius: 6px;          /* sudut bar (999px = pill bulat penuh) */
  --wo-status-bar-bg: rgba(185, 77, 31, 0.15);   /* warna latar bar (bagian yang belum terisi) */
  --wo-status-bar-fill: linear-gradient(90deg, #006400 0%, #32cd32 50%, #a8ff78 100%);  /* isi bar */

  /* --- garis vertical penanda (Checking By Foreman / SA) --- */
  --wo-status-mark-1: 75%;              /* posisi garis Checking By Foreman */
  --wo-status-mark-2: 87.5%;            /* posisi garis Checking By SA */
  --wo-status-mark-over: 6px;           /* berapa px garis menjulur di atas/bawah bar */
  --wo-status-mark-width: 3px;          /* tebal garis */
  --wo-status-mark-bg: rgba(96, 96, 96, 0.5);   /* warna garis */
  --wo-status-mark-ring: rgba(0, 0, 0, 0.12);   /* outline tipis garis */

  /* --- USERS : avatar KIRI, role & name KANAN (stacked) --- */
  --wo-status-avatar-size: 32px;         /* diameter foto */
  --wo-status-user-width: 120px;         /* lebar tiap blok user (avatar + teks) */
  --wo-status-users-gap: 2px;            /* jarak antar blok user & ke chevron */
  --wo-status-user-avatar-gap: 8px;      /* jarak avatar <-> teks (kolom) */
  --wo-status-user-gap: 0px;             /* jarak role <-> nama (baris) */
  --wo-status-user-role-size: 8px;       /* ukuran tulisan role */
  --wo-status-user-role-weight: 500;     /* tebal role */
  --wo-status-user-role-color: #888;     /* warna role */
  --wo-status-user-name-size: 10px;      /* ukuran nama */
  --wo-status-user-name-weight: 700;     /* tebal nama */
  --wo-status-avatar-border: 2px solid #ffffff;  /* garis tepi foto */

  /* --- CHEVRON (sudah pindah ke dalam wo-status-users, sebelah KANAN) --- */
  --wo-status-chevron-size: 26px;        /* lebar & tinggi tombol */
  --wo-status-chevron-radius: 8px;       /* sudut tombol */
  --wo-status-chevron-bg: rgba(255, 255, 255, 0.55);  /* latar tombol */
  --wo-status-chevron-color: #666666;    /* warna icon panah */
  --wo-status-chevron-font: 12px;        /* ukuran icon panah */

  /* --- DETAIL (Checklist / Part / Complaint / Mechanic) --- */
  --wo-status-detail-gap: 8px;           /* jarak antar item detail */
  --wo-status-detail-pad-top: 8px;       /* jarak garis pemisah ke isi */
  --wo-status-detail-item-gap: 6px;      /* jarak label ke nilai */
  --wo-status-detail-label-size: 10px;   /* ukuran label */
  --wo-status-detail-label-weight: 500;
  --wo-status-detail-label-color: #888;
  --wo-status-detail-value-size: 11px;   /* ukuran nilai status */
  --wo-status-detail-value-weight: 700;
}

/* ---------- VehiclePic ---------- */
.view-wo-mobile .wo-vehicle-pic { width: 100%; min-width: 0; padding: 0; height: auto; }
.view-wo-mobile .vehicle-pic { --veh-img-h: 160px; --veh-card-h: 320px; }

/* =============================================================
   STATUS ROW (HP)
   ============================================================= */
/* BARIS 1 : status | payment */
.view-wo-mobile .wom-status-row-top {
  display: flex; flex-direction: row; align-items: center;
  justify-content: space-between; gap: var(--wom-top-gap, 12px);
  width: 100%; box-sizing: border-box;
}
.view-wo-mobile .wom-status-row-top .wo-status-head {
  flex: 0 0 auto; flex-direction: row; align-items: center;
  justify-content: flex-start; gap: var(--wom-status-head-gap, 8px); min-width: 0;
}
.view-wo-mobile .wom-status-row-top .wo-status-indicator {
  width: var(--wom-status-indicator-size, 30px); height: var(--wom-status-indicator-size, 30px);
}
.view-wo-mobile .wom-status-row-top .wo-status-value {
  font-size: var(--wom-status-value-size, 16px); text-align: left; white-space: nowrap;
}
.view-wo-mobile .wom-status-row-top .wo-status-payment {
  flex: 0 0 auto; flex-direction: row; align-items: center; justify-content: flex-end;
  gap: var(--wom-status-pay-gap, 8px); margin-bottom: 0; padding: 0;
}
.view-wo-mobile .wom-status-row-top .wo-status-pay-icon {
  width: var(--wom-status-pay-icon-size, 30px); height: var(--wom-status-pay-icon-size, 30px);
}
.view-wo-mobile .wom-status-row-top .wo-status-pay-value {
  font-size: var(--wom-status-pay-value-size, 16px); text-align: right; white-space: nowrap;
}

/* BARIS 2 : progress (full width) */
.view-wo-mobile .status-row .wo-status-progress { flex: 1 1 100%; width: 100%; }

/* BARIS 3 : users (kiri) + chevron (kanan) */
.view-wo-mobile .status-row .wo-status-users {
  flex: 1 1 100%; flex-wrap: nowrap; justify-content: flex-start;
  align-items: flex-start; width: 100%;
  gap: var(--wo-status-users-gap, 10px);
}
/* chevron : nempel tepi KANAN + center vertikal terhadap blok user */
.view-wo-mobile .status-row .wo-status-users .wo-status-chevron {
  margin-left: auto;
  align-self: center;
}

/* =============================================================
   BLOK USER (HP) : avatar di KIRI, role & name di KANAN (stacked)
   -------------------------------------------------------------
   Memakai GRID supaya TIDAK perlu ubah template.
   Avatar dibuat span 2 baris + align-self: center -> posisinya
   tepat di tengah antara baris role (atas) dan name (bawah).

   Layout grid :
      [avatar] [role ]
      [avatar] [name ]
   ============================================================= */
.view-wo-mobile .status-row .wo-status-user {
  display: grid;                                   /* menimpa display: flex global */
  grid-template-columns: auto minmax(0, 1fr);      /* kolom 1 = avatar, kolom 2 = teks */
  grid-template-areas:
    "avatar role"
    "avatar name";
  align-items: center;         /* role & name center di barisnya; avatar center thd keduanya */
  justify-items: start;        /* teks rata kiri */
  column-gap: var(--wo-status-user-avatar-gap, 8px);   /* avatar <-> teks */
  row-gap: var(--wo-status-user-gap, 2px);             /* role <-> name (menimpa gap global) */
  width: var(--wo-status-user-width, 120px);
  text-align: left;            /* menimpa text-align: center global */
}
/* avatar : span 2 baris (via grid-area) + center vertikal */
.view-wo-mobile .status-row .wo-status-avatar {
  grid-area: avatar;
  align-self: center;
}
/* role : baris 1 kolom kanan */
.view-wo-mobile .status-row .wo-status-user-role {
  grid-area: role;
}
/* name : baris 2 kolom kanan */
.view-wo-mobile .status-row .wo-status-user-name {
  grid-area: name;
}

/* BARIS 4 : note | rating | chevron */
.view-wo-mobile .wom-status-row2 {
  display: flex; flex-direction: row; flex-wrap: wrap; align-items: center;
  gap: 12px; width: 100%; box-sizing: border-box;
}
.view-wo-mobile .wom-status-row2 .wo-status-note { flex: 1 1 auto; width: auto; min-width: 0; }
.view-wo-mobile .wom-status-row2 .wo-rating { flex: 0 0 auto; margin-top: 0; line-height: 1; }

/* area detail rata kanan */
.view-wo-mobile .status-row .wo-status-detail { justify-content: flex-end; }

/* =============================================================
   BARIS INFO 1
   ============================================================= */
.view-wo-mobile .wom-row1 { display: flex; flex-direction: column; gap: 6px; width: 100%; box-sizing: border-box; }
.view-wo-mobile .wom-topbar { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; width: 100%; }
.view-wo-mobile .wom-dates-top { width: 100%; max-width: 100%; box-sizing: border-box; row-gap: 2px; }
.view-wo-mobile .wom-dates-top .group-item { flex: 0 0 auto; min-width: 0; }
.view-wo-mobile .wom-dates-top .group-item .input-title { margin: 0; font-size: 9px; font-weight: 600; line-height: 1.1; }
.view-wo-mobile .wom-dates-top .group-item > p:not(.input-title) { margin: 0; font-size: 11px; line-height: 1.2; white-space: nowrap; }
.view-wo-mobile .wom-dates-top .separator { padding: 0 6px; font-size: 11px; }
.view-wo-mobile .wom-row1 .area-box {
  flex-direction: column; justify-content: flex-start; align-items: stretch;
  gap: 10px; padding: 12px; overflow: hidden;
}
.view-wo-mobile .wom-no-badge {
  align-self: center; width: 90%; box-sizing: border-box; padding: 6px 12px;
  text-align: center; font-size: 16px; font-weight: 700; letter-spacing: 1px;
  line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; border-radius: 8px;
}
.view-wo-mobile .wom-return { align-self: center; }
.view-wo-mobile .wom-return .badge { font-size: 11px; }
.view-wo-mobile .wom-row1-foot { display: flex; justify-content: space-between; align-items: flex-end; gap: 10px; min-width: 0; }
.view-wo-mobile .wom-row1-label { flex: 1 1 auto; min-width: 0; font-size: 15px; font-weight: 600; line-height: 1.3; overflow-wrap: break-word; }
.view-wo-mobile .wom-row1-recv { flex: 0 1 auto; min-width: 0; text-align: right; }
.view-wo-mobile .wom-row1-recv-title { margin: 0; font-size: 9px; font-weight: 500; line-height: 1.2; }
.view-wo-mobile .wom-row1-recv-val { margin: 0; font-size: 12px; font-weight: 700; line-height: 1.3; white-space: nowrap; }

/* BARIS INFO 2 : type | estimator */
.view-wo-mobile .wom-row2 { display: flex; flex-direction: row; align-items: center; gap: 10px; width: 100%; padding: 2px 0; box-sizing: border-box; }
.view-wo-mobile .wom-row2 .info-1 { width: var(--wom-row2-info1, 45%); min-width: 0; padding: 0; }
.view-wo-mobile .wom-row2 .info-2 { width: var(--wom-row2-info2, 55%); min-width: 0; padding: 0; display: flex; flex-direction: row; align-items: center; justify-content: flex-end; gap: 8px; }
.view-wo-mobile .wom-type-val { font-size: 13px; font-weight: 600; line-height: 1.3; overflow-wrap: break-word; }
.view-wo-mobile .wom-est { display: flex; flex-direction: column; min-width: 0; }
.view-wo-mobile .wom-est-title { font-size: 9px; font-weight: 500; color: #888; line-height: 1.2; }
.view-wo-mobile .wom-est-name { font-size: 11px; font-weight: 700; line-height: 1.3; overflow-wrap: break-word; }

/* ENGINE + CUSTOMER */
.view-wo-mobile .info-4 { width: 100%; min-width: 0; padding: 0; height: var(--wom-engine-height, 210px); }
.view-wo-mobile .area-box.area-box-info-4 { background-position: left center; }
.view-wo-mobile .wo-info4-grid { left: var(--wom-engine-left, 48%); gap: 5px; padding: 8px 12px; grid-template-columns: minmax(0, 1fr); }
.view-wo-mobile .info4-item { gap: 8px; min-width: 0; }
.view-wo-mobile .info4-icon { font-size: 24px; }
.view-wo-mobile .info4-icon img { width: 22px; height: 22px; }
.view-wo-mobile .info4-info { min-width: 0; }
.view-wo-mobile .info4-title { font-size: 9px; }
.view-wo-mobile .info4-value { font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.view-wo-mobile .info-5 { width: 100%; padding: 0; height: var(--wom-cust-height, 200px); }
.view-wo-mobile .wo-info5-weather { top: 8px; right: 8px; }
.view-wo-mobile .wo-info5-weather img { width: 34px; height: 34px; }
.view-wo-mobile .wo-info5-content { left: 12px; right: 12px; bottom: 12px; gap: 8px; }
.view-wo-mobile .wo-info5-customer { gap: 8px; }
.view-wo-mobile .wo-info5-avatar img { width: 58px; height: 58px; }
.view-wo-mobile .wo-info5-name { font-size: 13px; margin: 0 0 2px 0; }
.view-wo-mobile .wo-info5-line { font-size: 11px; margin: 1px 0; }
.view-wo-mobile .wo-info5-line .fa { width: 14px; margin-right: 4px; }
.view-wo-mobile .wo-info5-address { font-size: 10px; gap: 6px; margin-left: 0; margin-bottom: 2px; }

/* MECHANICS card */
.view-wo-mobile .wom-mec-card { background: rgba(255,255,255,0.45); border: 1px solid rgba(255,255,255,0.45); border-radius: 12px; padding: 10px 12px; margin-bottom: 8px; box-shadow: 0 4px 10px rgba(31,38,135,0.06); }
.view-wo-mobile .wom-mec-card:last-of-type { margin-bottom: 0; }
.view-wo-mobile .wom-mec-card.disable { opacity: 0.6; }
.view-wo-mobile .wom-mec-head { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
.view-wo-mobile .wom-mec-avatar { width: 42px; height: 42px; flex: 0 0 auto; }
.view-wo-mobile .wom-mec-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 2px solid #fff; }
.view-wo-mobile .wom-mec-id { min-width: 0; }
.view-wo-mobile .wom-mec-name { margin: 0; font-size: 14px; font-weight: 700; overflow-wrap: break-word; }
.view-wo-mobile .wom-mec-nik { margin: 0; font-size: 11px; color: #888; }

/* =============================================================
   MECHANICS : daftar service per mekanik (HP)
   -------------------------------------------------------------
   Semua komponen di dalam .wo-mec-services bisa di-adjust lewat
   variabel di blok INI saja.

   (a) --wo-mec-*  : nama variabel yang SUDAH dipakai _wo-layout.scss
       -> cukup dideklarasikan, rule global langsung membacanya.
   (b) --wom-mec-* : knob tambahan khusus HP, dipakai rule di bawah.
   ============================================================= */
.view-wo-mobile .wom-mec-card {
  /* ---- (a) variabel yang sudah dipakai global ---- */
  --wo-mec-services-max-height: 260px;  /* daftar service : none = tanpa scroll */
  --wo-mec-svc-gap: 0px;               /* jarak nama service <-> note/other_name */
  --wo-mec-svc-name-line-height: 1.3;  /* line-height nama service */
  --wo-mec-track-gap: 8px;             /* jarak track dari tepi kiri/kanan kartu */
  --wo-mec-pin-size: 20px;             /* icon gears.png / vehicle_check.png */
  --wo-mec-bar-height: 6px;            /* tebal bar progress */
  --wo-mec-foot-pad: 0px;              /* geser tombol kiri/kanan */
  --wo-mec-stall-max-width: 50%;       /* lebar maks block stall (beri ruang utk tombol) */

  /* ---- (b) knob tambahan khusus HP ---- */
  --wom-mec-svc-gap: 8px;              /* jarak antar kartu service */
  --wom-mec-svc-pad: 8px 10px;         /* padding dalam kartu service */
  --wom-mec-svc-radius: 10px;          /* sudut kartu service */
  --wom-mec-svc-top-gap: 8px;          /* jarak info service <-> badge status */
  --wom-mec-svc-name-size: 12px;       /* ukuran nama service */
  --wom-mec-badge-size: 8px;          /* ukuran badge status */
  --wom-mec-status-icon: 22px;         /* <<< ukuran icon status mekanik */
  --wom-mec-status-spin: 5s;         /* <<< kecepatan berputar (makin kecil = makin cepat) */
  --wom-mec-time-size: 12px;           /* ukuran time_display */
  --wom-mec-rows-gap: 2px;             /* jarak time <-> bar <-> baris stall */
  --wom-mec-track-inner-gap: 6px;      /* jarak pin <-> bar */
  --wom-mec-foot-gap: 6px;             /* jarak slot kiri <-> stall <-> slot kanan */
  --wom-mec-stall-gap: 2px;            /* jarak icon <-> nama stall */
  --wom-mec-stall-icon: 22px;          /* ukuran icon lift.png */
  --wom-mec-stall-name-size: 10px;     /* ukuran nama stall */
  --wom-mec-actions-gap: 4px;          /* jarak tombol aksi foreman */
}

/* --- container daftar service --- */
.view-wo-mobile .wo-mec-services {
  gap: var(--wom-mec-svc-gap, 8px);
  border-radius: var(--wom-mec-svc-radius, 10px);
  box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06));
}

/* --- kartu 1 service --- */
.view-wo-mobile .wo-mec-service {
  padding: var(--wom-mec-svc-pad, 8px 10px);
  border-radius: var(--wom-mec-svc-radius, 10px);
}
.view-wo-mobile .wo-mec-svc-top {
  gap: var(--wom-mec-svc-top-gap, 8px);
}
.view-wo-mobile .wo-mec-svc-name {
  font-size: var(--wom-mec-svc-name-size, 13px);
}
.view-wo-mobile .wo-mec-svc-meta .badge {
  font-size: var(--wom-mec-badge-size, 10px);
  padding: 2px 6px;
}

/* --- STATUS MEKANIK : icon pengganti badge (HP) --- */
.view-wo-mobile .wo-mec-status-icon {
  width: var(--wom-mec-status-icon, 22px);      /* <<< KNOB ukuran */
  height: var(--wom-mec-status-icon, 22px);
  object-fit: contain;                          /* gambar tidak gepeng */
  display: block;
  flex: 0 0 auto;
}
/* animasi berputar : waiting_queue (loading) & on_progress (gear) */
.view-wo-mobile .wo-mec-status-icon.is-spin {
  animation: wom-mec-spin var(--wom-mec-status-spin, 1.4s) linear infinite;
}
@keyframes wom-mec-spin {
  from { transform: rotate(0deg); }
  to   { transform: rotate(360deg); }
}

/* --- time + track --- */
.view-wo-mobile .wo-mec-time {
  font-size: var(--wom-mec-time-size, 12px);
}
.view-wo-mobile .wo-mec-track-wrap {
  row-gap: var(--wom-mec-rows-gap, 4px);
}
.view-wo-mobile .wo-mec-track {
  gap: var(--wom-mec-track-inner-gap, 6px);
}

/* --- baris bawah : tombol kiri | stall | tombol kanan --- */
.view-wo-mobile .wo-mec-stall-row {
  gap: var(--wom-mec-foot-gap, 6px);
}

/* ===== STALL : NAMA DI BAWAH ICON ===== */
.view-wo-mobile .wo-mec-stall {
  flex-direction: column;
  align-items: center;
  gap: var(--wom-mec-stall-gap, 2px);
}
.view-wo-mobile .wo-mec-stall-icon {
  width: var(--wom-mec-stall-icon, 22px);
  height: var(--wom-mec-stall-icon, 22px);
}
.view-wo-mobile .wo-mec-stall-name {
  font-size: var(--wom-mec-stall-name-size, 10px);
  white-space: normal;                 /* nama boleh turun baris di bawah icon */
  text-align: center;
  overflow-wrap: break-word;
}

/* --- tombol aksi foreman --- */
.view-wo-mobile .wo-mec-actions {
  gap: var(--wom-mec-actions-gap, 4px);
}

/* REQUEST card */
.view-wo-mobile .wom-req-card { background: rgba(255,255,255,0.45); border: 1px solid rgba(255,255,255,0.45); border-radius: 12px; padding: 10px 12px; margin-bottom: 8px; box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06)); }
.view-wo-mobile .wom-req-card:last-of-type { margin-bottom: 0; }
.view-wo-mobile .wom-req-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 6px; border-bottom: 1px dashed var(--uki-brand); padding-bottom: 10px; }
.view-wo-mobile .wom-req-type { font-size: 18px; font-weight: 700; }
.view-wo-mobile .wom-req-text { margin: 0 0 6px 0; font-size: 13px; white-space: pre-line; word-break: break-word; }
.view-wo-mobile .wom-req-card .wo-mid-actions { justify-content: flex-end; }

/* STOORING / WARRANTY full width + variabel (nilai spt tablet) */
.view-wo-mobile .stooring-info-box, .view-wo-mobile .warranty-info-box { flex: 0 0 auto; min-height: 0; }
.view-wo-mobile .stooring-info-box { --wo-st-track-gap: 2px; }
.view-wo-mobile .warranty-info-box { --wo-wr-track-gap: 2px; --wo-wr-dot-size: 16px; --wo-wr-label-min-height: 26px; }

/* SERVICE INFORMATION */
.view-wo-mobile .wo-r-card { box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06));}
/* SERVICE INFORMATION — revisi posisi :
   - badge status -> card-head (kanan atas)
   - price under database -> rata kanan di bawah price
   - disc -> rata kanan di bawah price
   - foot -> tinggal tombol aksi, tetap rata kanan */
.view-wo-mobile .wo-r-under-db {
  margin-top: 2px;
  text-align: right;
}
.view-wo-mobile .wo-r-card-foot .wo-row-actions {
  margin-left: auto;             /* foot tinggal 1 anak -> aksi tetap nempel kanan */
}
/* On Loc pindah ke foot : netralkan margin-top bawaan global .wo-onloc */
.view-wo-mobile .wo-r-card-foot .wo-onloc {
  margin-top: 0;
}

/* FOOTER service HP : Est. Time (kiri) | Total Service + disc (kanan) */
.view-wo-mobile .service-footer {
  justify-content: space-between;
  flex-wrap: wrap;      /* opsional : kalau layar sangat sempit, blok kiri & kanan boleh turun baris */
  row-gap: 4px;
}
.view-wo-mobile .service-footer-right { display: flex; flex-direction: column; align-items: flex-end; min-width: 0; margin-left: auto; }
.view-wo-mobile .service-footer-right .service-total, .view-wo-mobile .service-footer-right .text-success { margin-left: auto; text-align: right; }
.view-wo-mobile .parts-footer { justify-content: flex-end; }
.view-wo-mobile .parts-footer-right { margin-left: auto; }

/* =============================================================
   FAB (HP) — KNOB per halaman : ubah nilai di bawah ini saja.
   Variable di-inherit turun ke component fab_speed_dial
   (semua sudah memakai fallback -> boleh tidak diisi semua).
     --fab-radius    : jarak kelopak dari tombol utama
                       (NAIKKAN kalau jumlah item makin banyak)
     --fab-size      : ukuran tombol utama & tombol Back
     --fab-item-size : ukuran tiap tombol aksi (kelopak)
============================================================= */
.view-wo-mobile {
  --fab-size: 42px;
  --fab-radius: 90px;
  --fab-item-size: 42px;
}
</style>