<template>
  <div class="view-wo-2 wo-r-wrap view-sa-mobile form-mode">
    <!-- STEP 1 : SEARCH VEHICLE -->
    <div v-if="!isEdit && !vehicleSelected" class="wo-vehicle-picker">
      <div class="area-box area-box-search-vehicle">
        <div class="search-vehicle-content">
          <p>Search to start {{ $route.meta.label }}</p>
          <button type="button" class="btn btn-light btn-lg" @click="actions.searchVehicle">
            <img class="search-vehicle-icon mr-2" src="/img/icon/search.png" alt="Search Vehicle" />
            Search Vehicle
          </button>
        </div>
      </div>
    </div>

    <template v-else>
      <input type="hidden" v-validate="'required'" v-model="models.vehicle_id" data-vv-name="Vehicle" />
      <div v-if="errors.has('Vehicle')">
        <p class="text-danger text-center">{{ errors.first('Vehicle') }}</p>
      </div>

      <!-- TOOLBAR tipe WO (add mode) -->
      <div class="wo-type-bar" v-if="!isEdit">
        <div class="wo-type-seg" role="group" aria-label="Work Order Type">
          <button type="button" :aria-pressed="models.type === 'General Service'"
            :class="['wo-type-seg-btn', models.type === 'General Service' ? 'is-active' : '']"
            @click="models.type='General Service'">General Service</button>
          <button type="button" :aria-pressed="models.type === 'Stooring'"
            :class="['wo-type-seg-btn', models.type === 'Stooring' ? 'is-active' : '']"
            @click="models.type='Stooring'">Stooring</button>
          <button type="button" :aria-pressed="models.type === 'Warranty'"
            :class="['wo-type-seg-btn', models.type === 'Warranty' ? 'is-active' : '']"
            @click="models.type='Warranty'">Warranty</button>
        </div>
      </div>

      <!-- 1. STATUS ROW HP (hanya edit) -->
      <div class="status-row area-box" v-if="isEdit">
        <div class="wom-status-row-top">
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

        <div class="wo-status-progress">
          <div class="wo-status-percent-row">
            <span class="wo-status-percent">{{ helpers.woProgressPercent }} %</span>
          </div>
          <div class="wo-status-track">
            <div class="wo-status-point">
              <span class="wo-status-dot wo-status-dot-start"></span>
            </div>
            <div class="wo-status-bar">
              <div class="wo-status-bar-fill" :style="{ width: helpers.woProgressPercent + '%' }"></div>
              <span class="wo-status-mark wo-status-mark-1" title="Checking By Foreman"></span>
              <span class="wo-status-mark wo-status-mark-2" title="Checking By SA"></span>
            </div>
            <div class="wo-status-point">
              <span class="wo-status-dot wo-status-dot-end" :class="{ 'is-done': helpers.woProgressLevel >= 8 }"></span>
            </div>
          </div>
        </div>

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
          <button type="button" class="wo-status-chevron" :class="{ 'is-open': showStatusDetail }"
            :title="showStatusDetail ? 'Hide detail' : 'Show detail'"
            @click="showStatusDetail = !showStatusDetail">
            <i class="fa" :class="showStatusDetail ? 'fa-chevron-down' : 'fa-chevron-left'"></i>
          </button>
        </div>

        <div class="wom-status-row2" v-if="models.note">
          <div class="wo-status-note">
            <img class="wo-status-note-icon" src="/img/icon/post_it.png" alt="Note to Customer" />
            <div class="wo-status-note-body">
              <span class="wo-status-note-value">{{ models.note }}</span>
            </div>
          </div>
        </div>

        <div v-if="models.wo_return_number" class="wom-return">
          <span class="badge badge-warning">Return : {{ models.wo_return_number }}</span>
        </div>
        <p class="wo-status-cancel" v-if="models.status === 'cancel'">{{ models.cancel_reason || '-' }}</p>

        <div class="wo-status-detail" v-if="showStatusDetail">
          <div class="wo-status-detail-item">
            <span class="wo-status-detail-label">Checklist</span>
            <span class="wo-status-detail-value" :class="models.status_unit_checklist === 'done' ? 'text-success' : ''">{{ models.status_unit_checklist_display || '-' }}</span>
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

      <!-- 2. ROW1 : dates atas + No + label + receive car -->
      <div class="wom-row1">
        <div class="wom-topbar">
          <div class="wom-dates-top input-group align-items-center" style="justify-content: flex-end; text-align: right;">
            <div class="group-item">
              <p class="input-title">WO Date</p>
              <input type="date" class="form-control wom-date-input" v-model="models.date" @change="actions.setExpiredAt" v-validate="'required'" data-vv-name="WO Date" />
              <div v-if="errors.has('WO Date')" class="wo-date-error"><span class="text-danger">{{ errors.first('WO Date') }}</span></div>
            </div>
            <div class="separator text-muted">/</div>
            <div class="group-item">
              <p class="input-title">Expire Date</p>
              <input type="date" class="form-control wom-date-input" v-model="models.expired_at" v-validate="'required'" data-vv-name="Expired Date" />
              <div v-if="errors.has('Expired Date')" class="wo-date-error"><span class="text-danger">{{ errors.first('Expired Date') }}</span></div>
            </div>
          </div>
        </div>
        <div class="area-box">
          <span class="badge badge-primary wom-no-badge">{{ models.no || '-' }}</span>
          <div class="wom-row1-foot">
            <div class="wom-row1-label">{{ $route.meta.label }}</div>
            <div class="wom-row1-recv">
              <p class="wom-row1-recv-title">Date of Receive Car</p>
              <input type="date" class="form-control wom-date-input" v-model="models.submission_date" v-validate="'required'" data-vv-name="Date of Receive Car" />
              <div v-if="errors.has('Date of Receive Car')" class="wo-date-error"><span class="text-danger">{{ errors.first('Date of Receive Car') }}</span></div>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. ROW2 : type | estimator -->
      <div class="wom-row2">
        <div class="info-1">
          <span class="wom-type-val">{{ helpers.typeAbbr }}<br><template v-if="helpers.typeAbbr !== models.type">{{ models.type }}</template></span>
        </div>
        <div class="info-2">
          <div class="wom-est">
            <span class="wom-est-title">Estimator</span>
            <span class="wom-est-name">{{ helpers.estimatorName }}</span>
          </div>
        </div>
      </div>

      <!-- 4. VEHICLE PIC -->
      <vehicle-pic :models="models" @open-history="actions.openVehicleHistoryModal">
        <template v-slot:odo>
          <div class="wo-odo-block">
            <img class="wo-odo-img" src="/img/icon/odo.png" alt="Odometer" />
            <div class="wo-odo-info">
              <money class="form-control wom-odo-input" v-model="models.odometer_in"></money>
              <input type="hidden" v-model="models.odometer_in" v-validate="'required'" data-vv-name="Current Odometer" />
              <div v-if="errors.has('Current Odometer')" class="wo-odo-error"><span class="text-danger">{{ errors.first('Current Odometer') }}</span></div>
            </div>
          </div>
        </template>
        <template v-slot:actions>
          <button type="button" class="wo-odo-history wo-pic-change" @click="actions.searchVehicle" title="Change Vehicle">
            <img class="wo-odo-img" src="/img/icon/change.png" alt="Change Vehicle" />
          </button>
        </template>
      </vehicle-pic>

      <!-- 5. ENGINE -->
      <div class="info-4">
        <div class="area-box area-box-info-4">
          <div class="wo-info4-grid" v-if="models.vehicle_detail && models.vehicle_detail.model_detail">
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/engine.png" alt="Engine" /></div>
              <div class="info4-info"><p class="info4-title">Engine Name</p><p class="info4-value">{{ models.vehicle_detail.model_detail.engine_name }}</p></div>
            </div>
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/eight.png" alt="Engine Number" /></div>
              <div class="info4-info"><p class="info4-title">Engine Number</p><p class="info4-value">{{ models.vehicle_detail.engine_number }}</p></div>
            </div>
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/cc.png" alt="Volume" /></div>
              <div class="info4-info"><p class="info4-title">Volume</p><p class="info4-value">{{ models.vehicle_detail.model_detail.cc }} CC</p></div>
            </div>
            <div class="info4-item">
              <div class="info4-icon"><img src="/img/icon/piston.png" alt="Cylinder" /></div>
              <div class="info4-info"><p class="info4-title">Cylinder</p><p class="info4-value">{{ models.vehicle_detail.model_detail.cylinder }} Cylinder</p></div>
            </div>
            <div class="info4-item">
              <div class="info4-icon">
                <img v-if="(models.vehicle_detail.transmission || '').toUpperCase() === 'MT'" src="/img/icon/mt.png" alt="MT" />
                <img v-else src="/img/icon/at.png" alt="AT" />
              </div>
              <div class="info4-info"><p class="info4-title">Transmission</p><p class="info4-value">{{ models.vehicle_detail.transmission }}</p></div>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. CUSTOMER -->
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
                <div class="wo-info5-pic">
                  <div class="wo-info5-pic-item">
                    <span class="wo-info5-pic-label">PIC Name</span>
                    <input type="text" class="form-control" v-model="models.pic_name" placeholder="PIC Name" />
                  </div>
                  <div class="wo-info5-pic-item">
                    <span class="wo-info5-pic-label">PIC Phone</span>
                    <input type="text" class="form-control" v-model="models.pic_phone" placeholder="PIC Phone" />
                  </div>
                </div>
              </div>
            </div>
            <div class="wo-info5-address">
              <i class="fa fa-map-marker text-danger"></i>
              <span>{{ models.customer_detail.address }}<br />
                <template v-if="models.customer_detail.city && models.customer_detail.province">{{ models.customer_detail.city.name }} - {{ models.customer_detail.province.name }}</template>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- 7. ISSUE -->
      <div class="area-box">
        <div class="wo-mid-head">
          <h6 class="area-title">Issue Information</h6>
          <button type="button" v-if="models.vehicle_detail.model_id" class="wo-odo-history wo-issue-open" @click="actions.openEstimationModal" title="Open Estimation">
            <img class="wo-odo-img" src="/img/icon/open_folder.png" alt="Open Estimation" />
          </button>
        </div>
        <template v-if="models.complaints.length > 0">
          <div class="wo-r-card" v-for="(v,k) in models.complaints" :key="'iss'+k">
            <div class="wo-r-card-head">
              <input type="text" class="form-control" required v-model="v.complaint" />
              <button class="btn btn-danger btn-sm" @click="models.complaints.splice(k, 1)"><i class="fa fa-trash"></i></button>
            </div>
            <div class="wo-r-card-foot" style="justify-content: flex-end;" v-if="(k+1) == models.complaints.length">
              <a href="javascript:void(0)" class="btn btn-success btn-sm" @click="actions.addComplaint"><i class="fa fa-plus"></i></a>
            </div>
          </div>
        </template>
        <div v-else class="wo-r-empty">
          <a href="javascript:void(0);" @click="actions.addComplaint" class="btn btn-success btn-sm"><i class="fa fa-plus mr-2"></i>Issue</a>
        </div>
        <div class="wo-r-instr">
          <h6 class="area-title">Instruction</h6>
          <textarea rows="4" class="form-control" v-model="models.instruction"></textarea>
        </div>
      </div>

      <!-- 8. MECHANICS (read-only, identik view2-mobile) -->
<div class="area-box">
  <h6 class="area-title">Mechanics</h6>
  <div class="wom-mec-card" v-for="(g, gi) in helpers.mechanicGroups" :key="'mec'+gi">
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
      <div class="wo-mec-service" :class="'is-' + (v.status || '')" v-for="(v, si) in g.items" :key="'svc'+gi+'-'+si">
        <div class="wo-mec-svc-top">
          <div class="wo-mec-svc-info">
            <p class="wo-mec-svc-name" v-if="v.work_order_service.service_detail">{{ v.work_order_service.service_detail.service_name }}</p>
            <div class="wo-r-sub" v-if="v.work_order_service.note">{{ v.work_order_service.note }}</div>
            <div class="wo-r-sub" style="font-size: 8px;" v-if="v.work_order_service.service_detail && v.work_order_service.service_detail.other_name">{{ v.work_order_service.service_detail.other_name }}</div>
          </div>
          <div class="wo-mec-svc-meta">
            <img v-if="mechanicStatusIcon(v.status)" class="wo-mec-status-icon" :class="{ 'is-spin': mechanicStatusSpin(v.status) }" :src="mechanicStatusIcon(v.status)" :alt="v.status_display" :title="v.status_display" />
          </div>
        </div>
        <div class="wo-mec-track-wrap">
          <div class="wo-mec-time-row" v-if="v.time_display"><span class="wo-mec-time">{{ v.time_display }}</span></div>
          <div class="wo-mec-track">
            <img class="wo-mec-pin" src="/img/icon/gears.png" alt="Start" :title="helpers.pinStartTitle(v)" />
            <div class="wo-mec-bar"><div class="wo-mec-bar-fill"></div></div>
            <img class="wo-mec-pin" src="/img/icon/vehicle_check.png" alt="Finish" :title="helpers.pinFinishTitle(v)" />
          </div>
          <div class="wo-mec-stall-row">
            <div class="wo-mec-foot-left"></div>
            <div class="wo-mec-stall">
              <span class="wo-mec-stall-name">{{ (v.stall && v.stall.name) ? v.stall.name : '-' }}</span>
            </div>
            <div class="wo-mec-foot-right"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div v-if="!helpers.mechanicGroups || helpers.mechanicGroups.length === 0" class="wo-r-empty">No Data Available</div>
</div>

      <!-- 9. FOREMAN REQUEST (read-only, card) -->
      <div class="area-box" v-if="models.requests && models.requests.length > 0">
        <div class="wo-mid-head"><h6 class="area-title">Foreman's Request</h6></div>
        <div class="wom-req-card" v-for="(v,k) in models.requests" :key="'req'+k">
          <div class="wom-req-head">
            <span class="wom-req-type">{{ v.type }}</span>
            <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : ((v.status === 'reject' || v.status === 'cancel') ? 'badge-danger' : 'badge-info'))" style="font-size: 10px;">{{ v.status }}</span>
          </div>
          <p class="wom-req-text">{{ v.request }}</p>
          <div class="wom-req-img" v-if="v.image"><a :href="v.image" target="_blank"><img class="wo-mid-img" :src="v.image" alt="Request" /></a></div>
        </div>
      </div>

      <!-- 10. STOORING FORM -->
      <div class="area-box stooring-info-box" v-if="models.type === 'Stooring'">
        <h6 class="area-title">Stooring Information</h6>
        <div class="wo-st-top">
          <div class="wo-st-distance">
            <input type="number" step="any" min="0" class="form-control wo-st-distance-input" v-model="models.stooring_detail.distance" placeholder="Distance (Km)" title="Distance (Km)" />
          </div>
          <div class="wo-st-track">
            <span class="wo-st-node"></span>
            <div class="wo-st-bar"><div class="wo-st-bar-fill"></div></div>
            <i class="fa fa-map-marker text-danger wo-st-pin" :class="{ 'is-empty': !models.stooring_detail.maps }" :title="models.stooring_detail.maps ? 'Open Location' : 'No maps link'" @click="actions.openStooringMaps"></i>
          </div>
          <div class="wo-st-labels">
            <span class="wo-st-label-time" title="Hour of Departure"><input type="time" step="60" class="form-control wo-st-time-input" v-model="models.stooring_detail.hour_of_departure" /></span>
            <span class="wo-st-label-loc"><input type="text" class="form-control wo-st-loc-input" v-model="models.stooring_detail.location" placeholder="Location" /></span>
          </div>
        </div>
        <div class="wo-st-bottom">
          <div class="wo-st-item text-muted">
            <div class="wo-st-icon"><img v-if="helpers.stooringVisitIcon" :src="helpers.stooringVisitIcon" alt="Visit By" /><i v-else></i></div>
            <div class="wo-st-info">
              <p class="wo-st-title">Visit By <span class="text-danger">*</span></p>
              <select class="form-control wo-st-visit-select" v-model="models.stooring_detail.visit_by">
                <option value="">Select</option>
                <option value="motorcycle">Motorcycle</option>
                <option value="car">Car</option>
                <option value="towing">Towing</option>
              </select>
            </div>
          </div>
          <div class="wo-st-cost parts-footer-left" style="font-size: 12px">
            <img class="wo-used-icon" src="/img/icon/money.png" alt="Stooring Est." title="Stooring Est." />
            <span>Est.</span>
            <strong style="font-size: 14px">{{ models.stooring_detail.estimation_cost | currency }}</strong>
          </div>
        </div>
        <div class="wo-st-maps-toggle text-muted">
          Show Maps Detail
          <button type="button" class="wo-st-maps-chevron ml-2" :class="{ 'is-open': showStooringMaps }" :title="showStooringMaps ? 'Hide Google Maps' : 'Show Google Maps'" @click="actions.toggleStooringMaps">
            <i class="fa" :class="showStooringMaps ? 'fa-chevron-down' : 'fa-chevron-up'"></i>
          </button>
        </div>
        <div class="wo-st-maps" v-if="showStooringMaps">
          <span class="wo-st-form-label">Google Maps URL</span>
          <div class="input-group group-transparent">
            <input type="url" class="form-control" v-model="models.stooring_detail.maps" placeholder="https://www.google.com/maps/place/..." />
            <div class="input-group-append">
              <button class="input-group-text" type="button" @click="actions.openStooringMaps" title="Open Maps"><i class="fa fa-map-marker text-danger"></i></button>
            </div>
            <div class="input-group-append">
              <button class="input-group-text" type="button" :disabled="extractingCoordinates" @click="actions.extractStooringCoordinates" title="Get Cordinates"><i class="fa fa-crosshairs text-success"></i></button>
            </div>
          </div>
          <small class="text-muted">Copy link Google Maps, lalu klik Get Coordinates.</small>
          <div class="wo-st-latlng">
            <div class="wo-st-latlng-item"><span class="wo-st-form-label">Latitude</span><input type="number" step="any" class="form-control" v-model="models.stooring_detail.latitude" placeholder="-6.2000000" /></div>
            <div class="wo-st-latlng-item"><span class="wo-st-form-label">Longitude</span><input type="number" step="any" class="form-control" v-model="models.stooring_detail.longitude" placeholder="106.8166667" /></div>
          </div>
        </div>
      </div>

      <!-- 11. WARRANTY FORM -->
      <div class="area-box warranty-info-box" v-if="models.type === 'Warranty'">
        <h6 class="area-title" style="padding-bottom: 0;">Warranty Information</h6>
        <div class="wo-wr-top">
          <div class="wo-wr-approval"><span class="wo-wr-approval-label">Approval Process</span><span class="wo-wr-approval-value">{{ helpers.warrantyProgress }}%</span></div>
          <div class="wo-wr-bar"><div class="wo-wr-bar-fill" :style="{ width: helpers.warrantyProgress + '%', background: helpers.warrantyBarGradient }"></div></div>
          <div class="wo-wr-dots">
            <div class="wo-wr-dot-col" v-for="(step, i) in helpers.warrantySteps" :key="'dt'+i"><span class="wo-wr-dot" :class="{ 'is-done': step.done }" :title="step.label"><i class="fa fa-check"></i></span></div>
          </div>
          <div class="wo-wr-labels">
            <div class="wo-wr-label-col mb-2" v-for="(step, i) in helpers.warrantySteps" :key="'lb'+i">
              <span class="wo-wr-label-text" :class="{ 'is-done': step.done }" style="font-size: 8px; min-height:auto;">{{ step.label }}</span>
              <div class="wo-wr-label-actions">
                <a v-if="step.done" :href="step.file" target="_blank" class="wo-wr-file-link" :title="'Open ' + step.label"><img class="wo-wr-file-icon" src="/img/icon/file.png" alt="File" /></a>
                <label v-if="step.key !== 'dpc'" class="wo-wr-upload" :title="step.done ? ('Replace ' + step.label) : ('Upload ' + step.label)">
                  <img class="wo-wr-upload-icon" src="/img/icon/clip.png" alt="Upload" />
                  <input type="file" class="wo-wr-upload-input" v-on:change="actions.storeImage($event, step.key)" />
                </label>
              </div>
            </div>
          </div>
        </div>
        <div class="wo-wr-bottom">
          <div class="wo-wr-item">
            <div class="wo-wr-icon"><img src="/img/icon/spanner.png" alt="Main Operation" /></div>
            <div class="wo-wr-info">
              <p class="wo-wr-title">M. Operation <span class="text-danger">*</span></p>
              <input type="text" class="form-control" v-model="models.main_operation" v-validate="'required'" data-vv-name="Main Operation" placeholder="Main Operation" />
              <div v-if="errors.has('Main Operation')" class="text-danger">{{ errors.first('Main Operation') }}</div>
            </div>
          </div>
          <div class="wo-wr-item justify-content-end">
            <div class="wo-wr-icon"><img src="/img/icon/box.png" alt="OFP" /></div>
            <div class="wo-wr-info">
              <p class="wo-wr-title">OFP <span class="text-danger">*</span></p>
              <input type="text" class="form-control" v-model="models.ofp" v-validate="'required'" data-vv-name="OFP" placeholder="OFP" />
              <div v-if="errors.has('OFP')" class="text-danger">{{ errors.first('OFP') }}</div>
            </div>
          </div>
        </div>
      </div>

      <!-- 12. SERVICE -->
      <div class="area-box">
        <h6 class="area-title">Service Information</h6>
        <template v-if="models.services.length > 0">
          <div class="wo-r-card" v-for="(v,k) in models.services" :key="'svc'+k">
            <div class="wo-r-card-head">
              <div class="wo-r-card-title">
                <div v-if="!v.service.id" class="text-center">
                  <a href="javascript:void(0)" @click="actions.openServiceModal(k)"><i class="fa fa-search mr-2" />Search Service</a>
                </div>
                <div v-else class="cursor-pointer" @click="actions.openServiceModal(k)">
                  <b>{{ v.service.code }}</b>
                  <div>{{ v.service.service_name }}</div>
                  <div class="wo-r-sub">{{ v.service.other_name }}</div>
                  <div><i class="fa fa-clock-o mr-1"></i><b>{{ v.service.service_time }} Hours</b></div>
                  <div class="wo-r-sub" v-if="v.service.other_information">{{ v.service.other_information }}</div>
                  <template v-if="v.service.division_id == 201"><br />
                    <b-form-group label="Outcome" class="mb-1 mt-2" @click.native.stop>
                      <b-form-select :id="'outcome-select-'+k" :options="helpers.getAvailableOutcomeOptions(k)" v-model="v.selectedOutcome" @click.native.stop @change="actions.onOutcomeSelected(k, v.selectedOutcome)" />
                    </b-form-group>
                  </template>
                  <template v-if="v.service.division_id != 201 && (Number(v.service.price) < Number(v.service.default_price) || (v.reason && v.reason.trim() !== ''))"><br />
                    <b-form-group label="Reasons under database price :" class="mb-1 mt-2"
                      :state="(Number(v.service.price) < Number(v.service.default_price) || (v.reason && v.reason.trim() !== '')) ? (v.reason && v.reason.trim().length >= 15 ? true : null) : true"
                      invalid-feedback="must be at least 15 characters when price is under database price">
                      <input type="text" v-model="v.reason" class="form-control" :required="Number(v.service.price) < Number(v.service.default_price)" :minlength="15" :placeholder="`Default price: ${v.service.default_price}`" @click.stop />
                    </b-form-group>
                  </template>
                </div>
              </div>
              <button class="btn btn-danger btn-sm" @click="models.services.splice(k, 1)"><i class="fa fa-trash"></i></button>
            </div>
            <div class="wo-r-card-foot">
              <money v-model="v.service.price" class="form-control wom-money-input"></money>
              <a v-if="(k+1) == models.services.length" href="javascript:void(0)" class="btn btn-success btn-sm" @click="actions.addServices"><i class="fa fa-plus"></i></a>
            </div>
            <div class="wo-r-disc-col text-right" v-if="v.discounts && v.discounts.length > 0 && (!v.service.default_price || v.service.price >= v.service.default_price)">
              <div v-for="(d, i) in v.discounts" :key="'sd'+i" class="text-success wo-r-disc" style="text-align: left;">
                <template v-if="d.discount_type === 'percent'">{{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i> : {{ (v.service.price - (v.service.price * d.value / 100)) | currency }}</template>
                <template v-else-if="d.discount_type === 'nominal'">{{ d.value | currency }} : {{ (v.service.price - d.value) | currency }}</template>
                <template v-else>{{ d.value }}</template>
                <template v-if="d.terms_cond"><div class="text-muted" style="font-size:8px;">{{ d.terms_cond }}</div></template>
              </div>
            </div>
            <div v-if="v.service && v.service.default_price && Number(v.service.price) < Number(v.service.default_price)" class="wo-r-sub text-danger text-left">Database ({{ v.service.default_price | currency }})</div>
            <div class="wo-r-card-foot" v-if="models.type === 'Stooring'">
              <div class="wo-onloc"><span class="wo-onloc-label">On Loc</span><b-form-checkbox v-model="v.on_loc" switch @change="actions.handleOnLocToggle(v)"></b-form-checkbox></div>
            </div>
          </div>
        </template>
        <div v-else class="wo-r-empty">
          <a href="javascript:void(0);" @click="actions.addServices" class="btn btn-success btn-sm"><i class="fa fa-plus mr-2"></i>Service</a>
        </div>
        <div class="service-footer">
          <div class="service-footer-left text-muted">
            <img class="wo-est-time-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
            <span>Time</span><strong>{{ models.estimation_time }} Hour</strong>
          </div>
          <div class="service-footer-right">
            <div class="service-total">Total : <strong>{{ masters.total_service | currency }}</strong></div>
            <div v-if="helpers.hasAnyServiceDiscountInfo">
              <div v-for="(total, idx) in helpers.totalServiceWithDiscounts" :key="'tsdo'+idx" class="text-success" style="font-size:12px;">- w/ disc : {{ total | currency }}</div>
            </div>
          </div>
        </div>
      </div>

      <!-- 13. COP -->
      <div class="area-box" v-if="customerDeposits.length > 0">
        <h6 class="area-title">Customer Order Part</h6>
        <div class="wo-r-card" v-for="item in customerDeposits.flatMap(d => d.items)" :key="'cop'+item.id">
          <div class="wo-r-card-head">
            <div class="wo-r-card-title"><b>{{ item.part_detail ? item.part_detail.part_name : '-' }}</b><div class="wo-r-sub">{{ item.part_detail ? item.part_detail.code : '-' }}</div></div>
            <span class="wo-r-stock" :class="{ 'badge badge-success': item.available_stock === 'ready stock', 'badge badge-info': item.available_stock === 'limited stock', 'badge badge-danger': item.available_stock === 'out of stock' }">{{ item.available_stock }}</span>
          </div>
          <div class="wo-r-card-foot"><span>Qty : <b>{{ item.qty }}</b></span><div class="wo-r-price wo-r-price-under">{{ item.price | currency }}</div></div>
        </div>
      </div>

      <!-- 14. PARTS -->
      <div class="area-box">
        <h6 class="area-title">Parts Information</h6>
        <template v-if="models.parts.length > 0">
          <div class="wo-r-card" v-for="(v,k) in models.parts" :key="'prt'+k">
            <div class="wo-r-card-head">
              <div class="wo-r-card-title">
                <div v-if="!v.part.id" class="text-center">
                  <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="actions.openPartModal(k, false)"><i class="fa fa-search mr-2" />Search Part</a>
                </div>
                <div v-else class="cursor-pointer" @click="actions.openPartModal(k, true)"><b>{{ v.part.barcode }}</b><div>{{ v.part.part_name }}</div></div>
              </div>
              <button class="btn btn-danger btn-sm" @click="models.parts.splice(k, 1)"><i class="fa fa-trash"></i></button>
            </div>
            <div class="wo-r-card-foot"><span>Qty</span><input type="number" min="0" step="any" class="form-control wom-qty-input" v-model="v.qty" /></div>
            <div class="wo-r-card-foot"><span>Price</span><money v-model="v.price" class="form-control wom-money-input"></money></div>
            <div class="wo-r-card-foot"><span>Total</span><b>{{ (v.qty * v.price) | currency }}</b></div>
            <div class="wo-r-card-foot" style="justify-content: flex-end;" v-if="(k+1) == models.parts.length">
              <a href="javascript:void(0)" class="btn btn-success btn-sm" @click="actions.addParts"><i class="fa fa-plus"></i></a>
            </div>
          </div>
        </template>
        <div v-else class="wo-r-empty">
          <a href="javascript:void(0);" @click="actions.addParts" class="btn btn-success btn-sm"><i class="fa fa-plus mr-2"></i>Part</a>
        </div>
        <div class="parts-footer">
          <div class="wo-used-part">
            <img class="wo-used-icon" src="/img/icon/folder.png" alt="Used Part Image" title="Used Part Image" />
            <a v-if="models.files" :href="models.files" target="_blank" class="wo-used-link"><i class="fa fa-external-link mr-1"></i>Open File</a>
            <span v-else class="wo-used-empty text-muted">No file Uploaded</span>
          </div>
          <div class="parts-footer-right">Total : <strong>{{ masters.total_part | currency }}</strong></div>
        </div>
      </div>

      <!-- 15. ESTIMATION (input) -->
      <div class="area-box">
        <h6 class="area-title">Estimation</h6>
        <div class="wo-r-est-row">
          <span class="wo-r-est-label"><img class="wo-r-est-icon" src="/img/icon/finish_flag.png" alt="Est. Complete" title="Est. Complete" />Est. Complete</span>
          <input type="time" step="60" class="form-control wom-time-input" v-model="models.estimation_note" />
        </div>
        <div class="wo-r-est-row">
          <span class="wo-r-est-label"><img class="wo-r-est-icon" src="/img/icon/money.png" alt="Est. Cost" title="Est. Cost" />Est. Cost</span>
          <money v-model="models.estimation_cost" class="form-control wom-money-input"></money>
        </div>
      </div>

      <!-- 16. CALCULATION -->
      <div class="area-box">
        <h6 class="area-title">Calculation</h6>
        <div class="wo-r-calc-row">
          <span>Total Service</span>
          <div class="wo-r-calc-val">
            <b>{{ masters.total_service | currency }}</b>
            <div v-if="helpers.hasAnyServiceDiscountInfo" class="wo-r-calc-disc">
              <div v-for="(total, idx) in helpers.totalServiceWithDiscounts" :key="'tsdo'+idx" class="text-success">- w/ disc : {{ total | currency }}</div>
            </div>
          </div>
        </div>
        <div class="wo-r-calc-row"><span>Total Parts</span><b>{{ masters.total_part | currency }}</b></div>
        <div class="wo-r-grand"><span>Grand Total</span><b>{{ models.grand_total | currency }}</b></div>
        <div v-if="helpers.hasAnyServiceDiscountInfo" class="wo-r-disc">
          <div v-for="(total, idx) in helpers.totalGrandWithDiscounts" :key="'gd'+idx" class="text-success">- w/ disc : {{ total | currency }}</div>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import VehiclePic from '@/components/vehicle_pic.vue';

export default {
  name: 'FormSaMobile',
  components: { VehiclePic },
  props: {
    models: { type: Object, required: true },
    masters: { type: Object, required: true },
    customerDeposits: { type: Array, default: () => [] },
    helpers: { type: Object, required: true },
    actions: { type: Object, required: true },
    errors: { type: Object, required: true },
    isEdit: { type: Boolean, default: false },
    vehicleSelected: { type: Boolean, default: false },
    showStooringMaps: { type: Boolean, default: false },
    extractingCoordinates: { type: Boolean, default: false },
  },
  data() {
    return { showStatusDetail: false };
  },
  methods: {
  mechanicStatusIcon(status) {
    switch (status) {
      case 'waiting_queue':  return '/img/icon/loading.png';
      case 'on_progress':    return '/img/icon/gear1.png';
      case 'pause_progress': return '/img/icon/pause.png';
      case 'finish':         return '/img/icon/gear_finish.png';
      case 'done':           return '/img/icon/check_1.png';
      case 'cancel':         return '/img/icon/times.png';
      default:               return '';
    }
  },
  mechanicStatusSpin(status) {
    return status === 'waiting_queue' || status === 'on_progress';
  },
},
};
</script>

<style scoped>
.view-sa-mobile { --wo-r-gap: 10px; --wo-r-pad: 12px; --wo-r-sub-size: 9px; --wo-r-grand-size: 16px; --wo-r-grand-border: 2px; --wo-r-disc-size: 10px;
  --wom-row2-info1: 45%; --wom-row2-info2: 55%; --wom-engine-height: 210px; --wom-engine-left: 48%; --wom-cust-height: 200px;
  --wom-top-gap: 12px; --wom-status-indicator-size: 26px; --wom-status-value-size: 10px; --wom-status-head-gap: 6px;
  --wom-status-pay-icon-size: 26px; --wom-status-pay-value-size: 10px; --wom-status-pay-gap: 6px; --wo-status-note-max-height: 48px; }
.view-sa-mobile .status-row { --wo-status-user-name-size: 10px; --wo-status-progress-gap: 0px; --wo-status-percent-size: 18px; --wo-status-percent-weight: 700;
  --wo-status-track-gap: 0px; --wo-status-dot-gap: 10px; --wo-status-dot-size: 8px; --wo-status-point-gap: 2px;
  --wo-status-point-label-size: 8px; --wo-status-point-label-weight: 600; --wo-status-bar-min-width: 90px;
  --wo-status-bar-height: 8px; --wo-status-bar-radius: 6px; --wo-status-mark-1: 75%; --wo-status-mark-2: 87.5%; --wo-status-mark-over: 6px; --wo-status-mark-width: 3px;
  --wo-status-avatar-size: 32px; --wo-status-user-width: 120px; --wo-status-users-gap: 2px; }
.view-sa-mobile .vehicle-pic { --veh-img-h: 150px; --veh-card-h: 320px; }
.view-sa-mobile .wo-vehicle-pic { width: 100%; min-width: 0; padding: 0; height: auto; }
.view-sa-mobile .wom-status-row-top { display: flex; flex-direction: row; align-items: center; justify-content: space-between; gap: var(--wom-top-gap, 12px); width: 100%; box-sizing: border-box; }
.view-sa-mobile .wom-status-row-top .wo-status-head { flex: 0 0 auto; flex-direction: row; align-items: center; justify-content: flex-start; gap: var(--wom-status-head-gap, 8px); min-width: 0; }
.view-sa-mobile .wom-status-row-top .wo-status-indicator { width: var(--wom-status-indicator-size, 30px); height: var(--wom-status-indicator-size, 30px); }
.view-sa-mobile .wom-status-row-top .wo-status-value { font-size: var(--wom-status-value-size, 16px); text-align: left; white-space: nowrap; }
.view-sa-mobile .wom-status-row-top .wo-status-payment { flex: 0 0 auto; flex-direction: row; align-items: center; justify-content: flex-end; gap: var(--wom-status-pay-gap, 8px); margin-bottom: 0; padding: 0; }
.view-sa-mobile .wom-status-row-top .wo-status-pay-icon { width: var(--wom-status-pay-icon-size, 30px); height: var(--wom-status-pay-icon-size, 30px); }
.view-sa-mobile .wom-status-row-top .wo-status-pay-value { font-size: var(--wom-status-pay-value-size, 16px); text-align: right; white-space: nowrap; }
.view-sa-mobile .status-row .wo-status-progress { flex: 1 1 100%; width: 100%; }
.view-sa-mobile .status-row .wo-status-users { flex: 1 1 100%; flex-wrap: nowrap; justify-content: flex-start; align-items: flex-start; width: 100%; }
.view-sa-mobile .status-row .wo-status-users .wo-status-chevron { margin-left: auto; align-self: center; }
.view-sa-mobile .status-row .wo-status-user { display: grid; grid-template-columns: auto minmax(0, 1fr); grid-template-areas: "avatar role" "avatar name"; align-items: center; justify-items: start; column-gap: 8px; row-gap: 0px; width: var(--wo-status-user-width, 120px); text-align: left; }
.view-sa-mobile .status-row .wo-status-avatar { grid-area: avatar; align-self: center; }
.view-sa-mobile .status-row .wo-status-user-role { grid-area: role; }
.view-sa-mobile .status-row .wo-status-user-name { grid-area: name; }
.view-sa-mobile .wom-status-row2 { display: flex; flex-direction: row; flex-wrap: wrap; align-items: center; gap: 12px; width: 100%; box-sizing: border-box; }
.view-sa-mobile .wom-status-row2 .wo-status-note { flex: 1 1 auto; width: auto; min-width: 0; }
.view-sa-mobile .status-row .wo-status-detail { justify-content: flex-end; }
.view-sa-mobile .wom-row1 { display: flex; flex-direction: column; gap: 6px; width: 100%; box-sizing: border-box; }
.view-sa-mobile .wom-topbar { display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; width: 100%; }
.view-sa-mobile .wom-dates-top { width: 100%; max-width: 100%; box-sizing: border-box; row-gap: 2px; }
.view-sa-mobile .wom-dates-top .group-item { flex: 0 0 auto; min-width: 0; }
.view-sa-mobile .wom-dates-top .group-item .input-title { margin: 0; font-size: 9px; font-weight: 600; line-height: 1.1; }
.view-sa-mobile .wom-dates-top .separator { padding: 0 6px; font-size: 11px; }
.view-sa-mobile .wom-row1 .area-box { flex-direction: column; justify-content: flex-start; align-items: stretch; gap: 10px; padding: 12px; overflow: hidden; }
.view-sa-mobile .wom-no-badge { align-self: center; width: 90%; box-sizing: border-box; padding: 6px 12px; text-align: center; font-size: 16px; font-weight: 700; letter-spacing: 1px; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; border-radius: 8px; }
.view-sa-mobile .wom-return { align-self: center; }
.view-sa-mobile .wom-row1-foot { display: flex; justify-content: space-between; align-items: flex-end; gap: 10px; min-width: 0; }
.view-sa-mobile .wom-row1-label { flex: 1 1 auto; min-width: 0; font-size: 15px; font-weight: 600; line-height: 1.3; overflow-wrap: break-word; }
.view-sa-mobile .wom-row1-recv { flex: 0 1 auto; min-width: 0; text-align: right; }
.view-sa-mobile .wom-row1-recv-title { margin: 0; font-size: 9px; font-weight: 500; line-height: 1.2; }
.view-sa-mobile .wom-row2 { display: flex; flex-direction: row; align-items: center; gap: 10px; width: 100%; padding: 2px 0; box-sizing: border-box; }
.view-sa-mobile .wom-row2 .info-1 { width: var(--wom-row2-info1, 45%); min-width: 0; padding: 0; }
.view-sa-mobile .wom-row2 .info-2 { width: var(--wom-row2-info2, 55%); min-width: 0; padding: 0; display: flex; flex-direction: row; align-items: center; justify-content: flex-end; gap: 8px; }
.view-sa-mobile .wom-type-val { font-size: 13px; font-weight: 600; line-height: 1.3; overflow-wrap: break-word; }
.view-sa-mobile .wom-est { display: flex; flex-direction: column; min-width: 0; }
.view-sa-mobile .wom-est-title { font-size: 9px; font-weight: 500; color: #888; line-height: 1.2; }
.view-sa-mobile .wom-est-name { font-size: 11px; font-weight: 700; line-height: 1.3; overflow-wrap: break-word; }
.view-sa-mobile .info-4 { width: 100%; min-width: 0; padding: 0; height: var(--wom-engine-height, 210px); }
.view-sa-mobile .area-box.area-box-info-4 { background-position: left center; }
.view-sa-mobile .wo-info4-grid { left: var(--wom-engine-left, 48%); gap: 5px; padding: 8px 12px; grid-template-columns: minmax(0, 1fr); }
.view-sa-mobile .info4-item { gap: 8px; min-width: 0; }
.view-sa-mobile .info4-icon img { width: 22px; height: 22px; }
.view-sa-mobile .info4-title { font-size: 9px; }
.view-sa-mobile .info4-value { font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.view-sa-mobile .info-5 { width: 100%; min-width: 0; padding: 0; height: var(--wom-cust-height, 200px); }
.view-sa-mobile .wo-info5-weather { top: 8px; right: 8px; }
.view-sa-mobile .wo-info5-weather img { width: 34px; height: 34px; }
.view-sa-mobile .wo-info5-content { left: 12px; right: 12px; bottom: 12px; gap: 8px; }
.view-sa-mobile .wo-info5-customer { gap: 8px; }
.view-sa-mobile .wo-info5-avatar img { width: 50px; height: 50px; }
.view-sa-mobile .wo-info5-name { font-size: 13px; margin: 0 0 2px 0; }
.view-sa-mobile .wo-info5-line { font-size: 11px; margin: 1px 0; }
.view-sa-mobile .wo-info5-line .fa { width: 14px; margin-right: 4px; }
.view-sa-mobile .wo-info5-address { font-size: 10px; gap: 6px; margin-left: 0; margin-bottom: 2px; }
.wo-info5-pic { display: flex; flex-direction: row; align-items: center; gap: 8px; min-width: 0; flex-wrap: wrap; }
.wo-info5-pic-item { display: flex; flex-direction: column; min-width: 0; }
.wo-info5-pic-label { font-size: 8px; font-weight: 500; color: #555; margin: 0; }
.wo-info5-pic .form-control { font-size: 10px; padding: 1px 5px; height: 22px; width: 90px; }
.wom-odo-input { font-size: 11px; padding: 1px 4px; height: 22px; width: 95px; }
.wo-odo-error { font-size: 8px; line-height: 1.1; }
.wom-date-input { font-size: 10px; padding: 1px 4px; height: 22px; width: 110px; }
.wo-date-error { font-size: 8px; line-height: 1.1; }
.wom-money-input { font-size: 12px; padding: 2px 6px; height: 24px; width: 120px; }
.wom-qty-input { font-size: 12px; padding: 2px 6px; height: 24px; width: 80px; }
.wom-time-input { width: 110px; font-size: 12px; height: 24px; padding: 1px 6px; }
.wo-mid-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 8px; }
.wo-mid-head .area-title { margin: 0; padding-bottom: 0; }
.wo-issue-open { flex: 0 0 auto; }
.wo-r-instr textarea { width: 100%; font-size: 13px; min-height: 300px; }
.wo-r-card .form-control { font-size: 12px; }
.view-sa-mobile .wom-mec-card { background: rgba(255,255,255,0.45); border: 1px solid rgba(255,255,255,0.45); border-radius: 12px; padding: 10px 12px; margin-bottom: 8px; box-shadow: 0 4px 10px rgba(31,38,135,0.06); }
.view-sa-mobile .wom-mec-card:last-of-type { margin-bottom: 0; }
.view-sa-mobile .wom-mec-head { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
.view-sa-mobile .wom-mec-avatar { width: 42px; height: 42px; flex: 0 0 auto; }
.view-sa-mobile .wom-mec-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 2px solid #fff; }
.view-sa-mobile .wom-mec-id { min-width: 0; }
.view-sa-mobile .wom-mec-name { margin: 0; font-size: 14px; font-weight: 700; overflow-wrap: break-word; }
.view-sa-mobile .wom-mec-nik { margin: 0; font-size: 11px; color: #888; }
.view-sa-mobile .wom-mec-card {
  --wo-mec-services-max-height: 260px;
  --wo-mec-svc-gap: 0px;
  --wo-mec-svc-name-line-height: 1.3;
  --wo-mec-track-gap: 8px;
  --wo-mec-pin-size: 20px;
  --wo-mec-bar-height: 6px;
  --wo-mec-foot-pad: 0px;
  --wo-mec-stall-max-width: 50%;
  --wom-mec-svc-gap: 8px;
  --wom-mec-svc-pad: 8px 10px;
  --wom-mec-svc-radius: 10px;
  --wom-mec-svc-top-gap: 8px;
  --wom-mec-svc-name-size: 12px;
  --wom-mec-status-icon: 22px;
  --wom-mec-status-spin: 5s;
  --wom-mec-time-size: 12px;
  --wom-mec-rows-gap: 2px;
  --wom-mec-track-inner-gap: 6px;
  --wom-mec-foot-gap: 6px;
  --wom-mec-stall-gap: 2px;
  --wom-mec-stall-name-size: 10px;
}
.view-sa-mobile .wo-mec-services { gap: var(--wom-mec-svc-gap, 8px); border-radius: var(--wom-mec-svc-radius, 10px); box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06)); }
.view-sa-mobile .wo-mec-service { padding: var(--wom-mec-svc-pad, 8px 10px); border-radius: var(--wom-mec-svc-radius, 10px); }
.view-sa-mobile .wo-mec-svc-top { gap: var(--wom-mec-svc-top-gap, 8px); }
.view-sa-mobile .wo-mec-svc-name { font-size: var(--wom-mec-svc-name-size, 13px); }
.view-sa-mobile .wo-mec-status-icon { width: var(--wom-mec-status-icon, 22px); height: var(--wom-mec-status-icon, 22px); object-fit: contain; display: block; flex: 0 0 auto; }
.view-sa-mobile .wo-mec-status-icon.is-spin { animation: wom-mec-spin var(--wom-mec-status-spin, 1.4s) linear infinite; }
@keyframes wom-mec-spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
.view-sa-mobile .wo-mec-time { font-size: var(--wom-mec-time-size, 12px); }
.view-sa-mobile .wo-mec-track-wrap { row-gap: var(--wom-mec-rows-gap, 4px); }
.view-sa-mobile .wo-mec-track { gap: var(--wom-mec-track-inner-gap, 6px); }
.view-sa-mobile .wo-mec-stall-row { gap: var(--wom-mec-foot-gap, 6px); }
.view-sa-mobile .wo-mec-stall { flex-direction: column; align-items: center; gap: var(--wom-mec-stall-gap, 2px); }
.view-sa-mobile .wo-mec-stall-name { font-size: var(--wom-mec-stall-name-size, 10px); white-space: normal; text-align: center; overflow-wrap: break-word; }
.view-sa-mobile .wom-req-card { background: rgba(255,255,255,0.45); border: 1px solid rgba(255,255,255,0.45); border-radius: 12px; padding: 10px 12px; margin-bottom: 8px; box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06)); }
.view-sa-mobile .wom-req-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 6px; border-bottom: 1px dashed var(--uki-brand); padding-bottom: 10px; }
.view-sa-mobile .wom-req-type { font-size: 18px; font-weight: 700; }
.view-sa-mobile .wom-req-text { margin: 0 0 6px 0; font-size: 13px; white-space: pre-line; word-break: break-word; }
.view-sa-mobile .stooring-info-box, .view-sa-mobile .warranty-info-box { flex: 0 0 auto; min-height: 0; }
.view-sa-mobile .stooring-info-box {
  --wo-st-track-gap: 2px;
  --wo-st-distance-w: 150px;   /* <<< KNOB lebar input Distance (ubah sesuai kebutuhan) */
}
/* =============================================================
   DISTANCE (input tengah atas, Stooring versi HP)
   (pola sama dengan sa2-desktop.vue, lebar diatur lewat variabel
    --wo-st-distance-w di .view-sa-mobile .stooring-info-box)
   ============================================================= */
.view-wo-2 .wo-st-distance {
  display: flex;
  justify-content: center;              /* input tetap TENGAH seperti desktop */
}
.view-wo-2 .wo-st-distance-input {
  width: var(--wo-st-distance-w, 150px); /* <<< lebar ikut variabel di STEP 1 */
  max-width: 100%;                       /* jaga-jaga di layar sangat sempit */
  height: 26px;
  padding: 1px 8px;
  font-size: 14px;
  font-weight: 700;
  text-align: center;
}
.view-sa-mobile .warranty-info-box { --wo-wr-track-gap: 2px; --wo-wr-dot-size: 16px; --wo-wr-label-min-height: 26px; }
.view-sa-mobile .wo-r-card { box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06)); }
.view-sa-mobile .service-footer { justify-content: space-between; flex-wrap: wrap; row-gap: 4px; }
.view-sa-mobile .service-footer-right { display: flex; flex-direction: column; align-items: flex-end; min-width: 0; margin-left: auto; }
.view-sa-mobile .parts-footer { justify-content: flex-end; }
.view-sa-mobile .parts-footer-right { margin-left: auto; }
.wo-vehicle-picker { width: 100%; min-height: 380px; box-sizing: border-box; display: flex; justify-content: center; align-items: center; }
.area-box-search-vehicle { width: 100%; min-height: 380px; border-radius: 16px; box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10); display: flex; flex-direction: column; align-items: center; justify-content: center; box-sizing: border-box; padding: 30px 20px; }
.search-vehicle-content { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 16px; text-align: center; }
.search-vehicle-content .search-vehicle-icon { width: 44px; height: 44px; object-fit: contain; display: inline-block; }
.search-vehicle-content p { font-size: 13px; color: #777; margin: 0; }
.search-vehicle-content .btn-lg { font-size: 13px; padding: 10px 20px; }
.wo-type-bar { display: flex; margin-bottom: 12px; }
.wo-type-seg { display: inline-flex; flex-wrap: wrap; padding: 4px; gap: 4px; border-radius: 999px; background: rgba(255, 255, 255, 0.1); box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10); }
.wo-type-seg-btn { border: none; background: transparent; color: var(--uki-text-body, rgba(185, 77, 31, 0.8)); font-size: 12px; font-weight: 600; padding: 6px 14px; border-radius: 999px; cursor: pointer; }
.wo-type-seg-btn.is-active { color: #fff; background: var(--uki-brand-glass, #b94d1f); }
.wo-st-form-label { font-size: 12px; font-weight: 600; color: #666; }
.wo-pic-change { position: static; flex: 0 0 auto; }
/* =============================================================
   TOGGLE "Show Maps Detail" + CHEVRON Google Maps
   (SAMA PERSIS dengan <style scoped> sa2-desktop.vue)
   Dipasang di scoped file ini supaya gaya & posisi tombol chevron
   identik dengan desktop : teks + tombol rata KANAN.
   ============================================================= */
.view-wo-2 .wo-st-maps-toggle {
  display: flex;
  justify-content: flex-end;   /* teks + chevron didorong ke KANAN */
  align-items: center;
  margin-top: 4px;
  padding-top: 6px;
  border-top: 1px dashed rgba(185, 77, 31, 0.3);
  font-size: 12px;
}
.view-wo-2 .wo-st-maps-chevron {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 28px;
  height: 28px;
  padding: 0;
  margin: 0;
  flex: 0 0 auto;
  border: none;
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.55);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  color: #666666;
  font-size: 13px;
  cursor: pointer;
  transition: background 0.2s, box-shadow 0.2s, transform 0.2s, color 0.2s;
}
.view-wo-2 .wo-st-maps-chevron:hover {
  background: rgba(192, 192, 192, 0.55);
  transform: translateY(-2px);
}
.view-wo-2 .wo-st-maps-chevron.is-open {
  color: var(--uki-brand, rgba(185, 77, 31, 0.8));
}

/* OPSIONAL : blok isi Google Maps (URL + Get Coordinates + Lat/Long)
   supaya tata letaknya sama dengan desktop */
.view-wo-2 .wo-st-maps {
  margin-top: 2px;
  padding-top: 4px;
  display: flex;
  flex-direction: column;
  gap: 4px;
}
.view-wo-2 .wo-st-maps .form-control { height: 30px; font-size: 13px; }
.view-wo-2 .wo-st-latlng { display: flex; flex-direction: row; gap: 12px; }
.view-wo-2 .wo-st-latlng-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
  flex: 1 1 0;
  min-width: 0;
}
</style>
