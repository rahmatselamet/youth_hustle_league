<template>
  <div class="view-wo-2 wo-r-wrap form-mode view-sa-tablet">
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

      <!-- 1. STATUS ROW TABLET (hanya edit mode) -->
      <div class="status-row area-box" v-if="isEdit">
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
              <div class="wo-status-percent-row">
                <span class="wo-status-percent">{{ helpers.woProgressPercent }} %</span>
              </div>
              <div class="wo-status-track">
                <div class="wo-status-point">
                  <span class="wo-status-dot wo-status-dot-start"></span>
                  <span class="wo-status-point-label">Pending</span>
                </div>
                <div class="wo-status-bar">
                  <div class="wo-status-bar-fill" :style="{ width: helpers.woProgressPercent + '%' }"></div>
                  <span class="wo-status-mark wo-status-mark-1" title="Checking By Foreman"></span>
                  <span class="wo-status-mark wo-status-mark-2" title="Checking By SA"></span>
                </div>
                <div class="wo-status-point">
                  <span class="wo-status-dot wo-status-dot-end" :class="{ 'is-done': helpers.woProgressLevel >= 8 }"></span>
                  <span class="wo-status-point-label">Close</span>
                </div>
              </div>
            </div>
          </div>
          <button v-if="!models.note" type="button" class="wo-status-chevron"
            :class="{ 'is-open': showStatusDetail }"
            :title="showStatusDetail ? 'Hide detail' : 'Show detail'"
            @click="showStatusDetail = !showStatusDetail">
            <i class="fa" :class="showStatusDetail ? 'fa-chevron-down' : 'fa-chevron-left'"></i>
          </button>
        </div>

        <div class="wo-status-row2" v-if="models.note">
          <div class="wo-status-note">
            <img class="wo-status-note-icon" src="/img/icon/post_it.png" alt="Note to Customer" />
            <div class="wo-status-note-body">
              <span class="wo-status-note-value">{{ models.note }}</span>
            </div>
          </div>
          <button type="button" class="wo-status-chevron"
            :class="{ 'is-open': showStatusDetail }"
            :title="showStatusDetail ? 'Hide detail' : 'Show detail'"
            @click="showStatusDetail = !showStatusDetail">
            <i class="fa" :class="showStatusDetail ? 'fa-chevron-down' : 'fa-chevron-left'"></i>
          </button>
        </div>

        <div v-if="models.wo_return_number" class="badge badge-warning wo-status-return">
          Return : {{ models.wo_return_number }}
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

      <!-- 2. BARIS INFO : info-1 | info-2 | info-3 -->
      <div class="wot-row1">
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
              <span class="type-abbr-info2">{{ helpers.estimatorName }}</span>
            </div>
          </div>
        </div>
        <div class="info-3">
          <div class="area-box info-3-rows">
            <div class="info-3-row">
              <div class="info-3-left">
                <div v-if="models.no" class="badge badge-primary info-3-no">{{ models.no }}</div>
                <div v-else>-</div>
              </div>
              <div class="info-3-right">
                <div class="area-title-info-3">{{ $route.meta.label }}</div>
              </div>
            </div>
            <div class="info-3-row">
              <div class="info-3-left">
                <div class="info-3-date">
                  <p class="info-3-date-title">Date of Receive Car</p>
                  <input type="date" class="form-control wo-date-input" v-model="models.submission_date" v-validate="'required'" data-vv-name="Date of Receive Car" />
                  <div v-if="errors.has('Date of Receive Car')" class="wo-date-error">
                    <span class="text-danger">{{ errors.first('Date of Receive Car') }}</span>
                  </div>
                </div>
              </div>
              <div class="info-3-right">
                <div class="input-group align-items-center info-3-dates" style="justify-content: flex-end; text-align: right;">
                  <div class="group-item">
                    <p class="input-title">WO Date</p>
                    <input type="date" class="form-control wo-date-input" v-model="models.date" @change="actions.setExpiredAt" v-validate="'required'" data-vv-name="WO Date" />
                    <div v-if="errors.has('WO Date')" class="wo-date-error">
                      <span class="text-danger">{{ errors.first('WO Date') }}</span>
                    </div>
                  </div>
                  <div class="separator text-muted">/</div>
                  <div class="group-item">
                    <p class="input-title">Expire Date</p>
                    <input type="date" class="form-control wo-date-input" v-model="models.expired_at" v-validate="'required'" data-vv-name="Expired Date" />
                    <div v-if="errors.has('Expired Date')" class="wo-date-error">
                      <span class="text-danger">{{ errors.first('Expired Date') }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. VEHICLE PIC | ENGINE -->
      <div class="wot-row2">
        <vehicle-pic :models="models" @open-history="actions.openVehicleHistoryModal">
          <template v-slot:odo>
            <div class="wo-odo-block">
              <img class="wo-odo-img" src="/img/icon/odo.png" alt="Odometer" />
              <div class="wo-odo-info">
                <money class="form-control wo-odo-input" v-model="models.odometer_in"></money>
                <input type="hidden" v-model="models.odometer_in" v-validate="'required'" data-vv-name="Current Odometer" />
                <div v-if="errors.has('Current Odometer')" class="wo-odo-error">
                  <span class="text-danger">{{ errors.first('Current Odometer') }}</span>
                </div>
              </div>
            </div>
          </template>
          <template v-slot:actions>
            <button type="button" class="wo-odo-history wo-pic-change" @click="actions.searchVehicle" title="Change Vehicle">
              <img class="wo-odo-img" src="/img/icon/change.png" alt="Change Vehicle" />
            </button>
          </template>
        </vehicle-pic>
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
      </div>

      <!-- 4. CUSTOMER full width -->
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
              <span>
                {{ models.customer_detail.address }}<br />
                <template v-if="models.customer_detail.city && models.customer_detail.province">
                  {{ models.customer_detail.city.name }} - {{ models.customer_detail.province.name }}
                </template>
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- 5. ISSUE INFORMATION -->
      <div class="area-box">
        <div class="issue-header">
          <h6 class="area-title">Issue Information</h6>
          <button type="button" v-if="models.vehicle_detail.model_id" class="wo-odo-history wo-issue-open" @click="actions.openEstimationModal" title="Open Estimation">
            <img class="wo-odo-img" src="/img/icon/open_folder.png" alt="Open Estimation" />
          </button>
        </div>
        <div class="table-responsive">
          <table class="table b-table table-striped issue-table">
            <thead>
              <tr>
                <th width="70%">Issue</th>
                <th class="text-center" width="30%"></th>
              </tr>
            </thead>
            <tbody>
              <template v-if="models.complaints.length > 0">
                <tr v-for="(v,k) in models.complaints" :key="'iss'+k">
                  <td><input type="text" class="form-control" required v-model="v.complaint" /></td>
                  <td align="center">
                    <a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.complaints.length" href="javascript:void(0)" @click="actions.addComplaint"><i class="fa fa-plus"></i></a>
                    <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.complaints.splice(k, 1)"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
              </template>
              <tr v-else>
                <td colspan="2" align="center">
                  <a href="javascript:void(0);" @click="actions.addComplaint" class="btn btn-success btn-sm"><i class="fa fa-plus mr-2"></i>Issue</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="wo-r-instr">
          <h6 class="area-title">Instruction</h6>
          <textarea rows="4" class="form-control" style="font-size: 16px;" v-model="models.instruction"></textarea>
        </div>
      </div>

      <!-- 6. MECHANICS (read-only) -->
      <div class="area-box" v-if="helpers.mechanicGroups && helpers.mechanicGroups.length > 0">
        <h6 class="area-title">Mechanics</h6>
        <div class="table-responsive">
          <table class="table b-table table-striped wo-mid-table wo-mec-table">
            <thead>
              <tr>
                <th class="text-center" width="20%">Mechanic</th>
                <th width="80%">Service</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(g, gi) in helpers.mechanicGroups" :key="'mec' + gi" class="enable">
                <td class="wo-mec-td-profile">
                  <div class="wo-mec-profile">
                    <div class="wo-mec-avatar">
                      <img v-if="g.mechanic && g.mechanic.photo" :src="g.mechanic.photo" :alt="g.mechanic.name" />
                      <img v-else src="/img/avatars/male.jpeg" alt="Mechanic" />
                    </div>
                    <div class="wo-mec-profile-info">
                      <p class="wo-mec-name">{{ g.mechanic ? g.mechanic.name : '-' }}</p>
                      <p class="wo-mec-nik">{{ g.mechanic ? g.mechanic.nik : '-' }}</p>
                    </div>
                  </div>
                </td>
                <td class="wo-mec-td-service">
                  <div class="wo-mec-services">
                    <div class="wo-mec-service" :class="'is-' + (v.status || '')" v-for="(v, si) in g.items" :key="'svc' + gi + '-' + si">
                      <div class="wo-mec-svc-top">
                        <div class="wo-mec-svc-info">
                          <p class="wo-mec-svc-name" v-if="v.work_order_service.service_detail">{{ v.work_order_service.service_detail.service_name }}</p>
                          <div class="wo-muted-small" v-if="v.work_order_service.note">{{ v.work_order_service.note }}</div>
                          <div class="wo-muted-small" v-if="v.work_order_service.service_detail && v.work_order_service.service_detail.other_name">{{ v.work_order_service.service_detail.other_name }}</div>
                        </div>
                        <div class="wo-mec-svc-meta">
                          <span :class="'badge ' + helpers.mechanicBadgeClass(v.status)">{{ v.status_display }}</span>
                        </div>
                      </div>
                      <div class="wo-mec-track-wrap">
                        <div class="wo-mec-time-row" v-if="v.time_display">
                          <span class="wo-mec-time">{{ v.time_display }}</span>
                        </div>
                        <div class="wo-mec-track">
                          <img class="wo-mec-pin" src="/img/icon/gears.png" alt="Start" :title="helpers.pinStartTitle(v)" />
                          <div class="wo-mec-bar"><div class="wo-mec-bar-fill"></div></div>
                          <img class="wo-mec-pin" src="/img/icon/vehicle_check.png" alt="Finish" :title="helpers.pinFinishTitle(v)" />
                        </div>
                        <div class="wo-mec-stall-row">
                          <div class="wo-mec-foot-left"></div>
                          <div class="wo-mec-stall">
                            <img class="wo-mec-stall-icon" src="/img/icon/lift.png" alt="Stall" />
                            <span class="wo-mec-stall-name">{{ (v.stall && v.stall.name) ? v.stall.name : '-' }}</span>
                          </div>
                          <div class="wo-mec-foot-right"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- 7. FOREMAN'S REQUEST (read-only) -->
      <div class="area-box" v-if="models.requests && models.requests.length > 0">
        <div class="wo-mid-head">
          <h6 class="area-title">Foreman's Request</h6>
        </div>
        <div class="table-responsive">
          <table class="table b-table table-striped wo-mid-table">
            <thead>
              <tr>
                <th width="13%">Type</th>
                <th width="45%">Request</th>
                <th width="20%">Image</th>
                <th width="14%">Status</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(v,k) in models.requests" :key="'req'+k">
                <td>{{ v.type }}</td>
                <td>{{ v.request }}</td>
                <td>
                  <a v-if="v.image" :href="v.image" target="_blank">
                    <img class="wo-mid-img" :src="v.image" alt="Request" />
                  </a>
                  <span v-else>-</span>
                </td>
                <td>
                  <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : ((v.status === 'reject' || v.status === 'cancel') ? 'badge-danger' : 'badge-info'))">{{ v.status }}</span>
                </td>
                <td></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    <!-- 9. STOORING INFORMATION -->
    <div class="area-box stooring-info-box" v-if="models.type === 'Stooring'">
      <h6 class="area-title">Stooring Information</h6>
      <div class="wo-st-top">
        <div class="wo-st-distance">
          <input type="number" step="any" min="0" class="form-control wo-st-distance-input"
            v-model="models.stooring_detail.distance" placeholder="Distance (Km)" title="Distance (Km)" />
        </div>
        <div class="wo-st-track">
          <span class="wo-st-node"></span>
          <div class="wo-st-bar"><div class="wo-st-bar-fill"></div></div>
          <i class="fa fa-map-marker text-danger wo-st-pin"
            :class="{ 'is-empty': !models.stooring_detail.maps }"
            :title="models.stooring_detail.maps ? 'Open Location' : 'No maps link'"
            @click="actions.openStooringMaps"></i>
        </div>
        <div class="wo-st-labels">
          <span class="wo-st-label-time" title="Hour of Departure">
            <input type="time" step="60" class="form-control wo-st-time-input"
              v-model="models.stooring_detail.hour_of_departure" />
          </span>
          <span class="wo-st-label-loc">
            <input type="text" class="form-control wo-st-loc-input"
              v-model="models.stooring_detail.location" placeholder="Location" />
          </span>
        </div>
      </div>
      <div class="wo-st-bottom">
        <div class="wo-st-item text-muted">
          <div class="wo-st-icon">
            <img v-if="helpers.stooringVisitIcon" :src="helpers.stooringVisitIcon" alt="Visit By" />
            <i v-else></i>
          </div>
          <div class="wo-st-info">
            <p class="wo-st-title">Visit By <span class="text-danger">*</span></p>
            <select class="form-control wo-st-visit-select" v-model="models.stooring_detail.visit_by" style="width: 70%;">
              <option value="">Select</option>
              <option value="motorcycle">Motorcycle</option>
              <option value="car">Car</option>
              <option value="towing">Towing</option>
            </select>
          </div>
        </div>
        <div class="wo-st-cost parts-footer-left" style="font-size: 16px">
          <img class="wo-used-icon" src="/img/icon/money.png" alt="Stooring Est." title="Stooring Est." />
          <span>Stooring Est.</span>
          <strong style="font-size: 16px">{{ models.stooring_detail.estimation_cost | currency }}</strong>
        </div>
      </div>
      <div class="wo-st-maps-toggle text-muted">
        Show Maps Detail
        <button type="button" class="wo-st-maps-chevron ml-2"
          :class="{ 'is-open': showStooringMaps }"
          :title="showStooringMaps ? 'Hide Google Maps' : 'Show Google Maps'"
          @click="actions.toggleStooringMaps">
          <i class="fa" :class="showStooringMaps ? 'fa-chevron-down' : 'fa-chevron-up'"></i>
        </button>
      </div>
      <div class="wo-st-maps" v-if="showStooringMaps">
        <span class="wo-st-form-label">Google Maps URL</span>
        <div class="input-group group-transparent">
          <input type="url" class="form-control" v-model="models.stooring_detail.maps"
            placeholder="https://www.google.com/maps/place/..." />
          <div class="input-group-append">
            <button class="input-group-text" type="button" @click="actions.openStooringMaps" title="Open Maps">
              <i class="fa fa-map-marker text-danger"></i>
            </button>
          </div>
          <div class="input-group-append">
            <button class="input-group-text" type="button" :disabled="extractingCoordinates" @click="actions.extractStooringCoordinates" title="Get Cordinates">
              <i class="fa fa-crosshairs text-success"></i>
            </button>
          </div>
        </div>
        <small class="text-muted">Copy the Google Maps link, then click "Get Coordinates".</small>
        <div class="wo-st-latlng">
          <div class="wo-st-latlng-item">
            <span class="wo-st-form-label">Latitude</span>
            <input type="number" step="any" class="form-control" v-model="models.stooring_detail.latitude" placeholder="-6.2000000" />
          </div>
          <div class="wo-st-latlng-item">
            <span class="wo-st-form-label">Longitude</span>
            <input type="number" step="any" class="form-control" v-model="models.stooring_detail.longitude" placeholder="106.8166667" />
          </div>
        </div>
      </div>
    </div>

    <!-- 10. WARRANTY INFORMATION -->
    <div class="area-box warranty-info-box" v-if="models.type === 'Warranty'">
      <h6 class="area-title" style="padding-bottom: 0;">Warranty Information</h6>
      <div class="wo-wr-top">
        <div class="wo-wr-approval">
          <span class="wo-wr-approval-label">Approval Process</span>
          <span class="wo-wr-approval-value">{{ helpers.warrantyProgress }}%</span>
        </div>
        <div class="wo-wr-bar">
          <div class="wo-wr-bar-fill"
            :style="{ width: helpers.warrantyProgress + '%', background: helpers.warrantyBarGradient }"></div>
        </div>
        <div class="wo-wr-dots">
          <div class="wo-wr-dot-col" v-for="(step, i) in helpers.warrantySteps" :key="'dt' + i">
            <span class="wo-wr-dot" :class="{ 'is-done': step.done }" :title="step.label">
              <i class="fa fa-check"></i>
            </span>
          </div>
        </div>
        <div class="wo-wr-labels">
          <div class="wo-wr-label-col" v-for="(step, i) in helpers.warrantySteps" :key="'lb' + i">
            <span class="wo-wr-label-text" :class="{ 'is-done': step.done }">{{ step.label }}</span>
            <div class="wo-wr-label-actions">
              <a v-if="step.done" :href="step.file" target="_blank" class="wo-wr-file-link" :title="'Open ' + step.label">
                <img class="wo-wr-file-icon" src="/img/icon/file.png" alt="File" />
              </a>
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
            <p class="wo-wr-title">Main Operation <span class="text-danger">*</span></p>
            <input type="text" class="form-control" v-model="models.main_operation" v-validate="'required'" data-vv-name="Main Operation" placeholder="Main Operation" />
            <div v-if="errors.has('Main Operation')" class="text-danger">{{ errors.first('Main Operation') }}</div>
          </div>
        </div>
        <div class="wo-wr-item">
          <div class="wo-wr-icon"><img src="/img/icon/box.png" alt="OFP" /></div>
          <div class="wo-wr-info">
            <p class="wo-wr-title">OFP <span class="text-danger">*</span></p>
            <input type="text" class="form-control" v-model="models.ofp" v-validate="'required'" data-vv-name="OFP" placeholder="OFP" />
            <div v-if="errors.has('OFP')" class="text-danger">{{ errors.first('OFP') }}</div>
          </div>
        </div>
      </div>
    </div>

    <!-- 11. SERVICE INFORMATION -->
    <div class="area-box">
      <h6 class="area-title">Service Information</h6>
      <div class="table-responsive">
        <table class="table b-table table-striped service-table">
          <thead>
            <tr>
              <th width="55%">Service</th>
              <th width="35%">Price</th>
              <th class="text-center" width="10%"></th>
            </tr>
          </thead>
          <tbody>
            <template v-if="models.services.length > 0">
              <tr v-for="(v,k) in models.services" :key="'svc'+k">
                <td>
                  <div class="form-group-border">
                    <div v-if="!v.service.id" class="text-center">
                      <a href="javascript:void(0)" @click="actions.openServiceModal(k)">
                        <i class="fa fa-search mr-2" />Search Service
                      </a>
                    </div>
                    <div v-else class="my-1 cursor-pointer" @click="actions.openServiceModal(k)">
                      <p class="m-0 fw-700">{{ v.service.code }}</p>
                      <p class="m-0 fw-500">{{ v.service.service_name }}</p>
                      <div class="wo-muted-small">{{ v.service.other_name }}</div>
                      <template v-if="v.service.id">
                        <i class="fa fa-clock-o mr-1"></i> <b>{{ v.service.service_time }} Hours</b><br />
                        {{ v.service.other_information }}
                      </template>
                      <template v-if="v.service.division_id == 201"><br />
                        <b-form-group label="Outcome" class="mb-1 mt-2" @click.native.stop>
                          <b-form-select
                            :id="'outcome-select-'+k"
                            :options="helpers.getAvailableOutcomeOptions(k)"
                            v-model="v.selectedOutcome"
                            @click.native.stop
                            @change="actions.onOutcomeSelected(k, v.selectedOutcome)" />
                        </b-form-group>
                      </template>
                      <template v-if="v.service.division_id != 201 && (Number(v.service.price) < Number(v.service.default_price) || (v.reason && v.reason.trim() !== ''))"><br />
                        <b-form-group
                          label="Reasons under database price :"
                          class="mb-1 mt-2"
                          :state="(Number(v.service.price) < Number(v.service.default_price) || (v.reason && v.reason.trim() !== '')) ? (v.reason && v.reason.trim().length >= 15 ? true : null) : true"
                          invalid-feedback="must be at least 15 characters when price is under database price">
                          <input type="text" v-model="v.reason" class="form-control"
                            :required="Number(v.service.price) < Number(v.service.default_price)"
                            :minlength="15"
                            :placeholder="`Default price: ${v.service.default_price}`"
                            @click.stop />
                        </b-form-group>
                      </template>
                    </div>
                  </div>
                </td>
                <td>
                  <money v-model="v.service.price" class="form-control"></money>
                  <template v-if="v.discounts && v.discounts.length > 0 && (!v.service.default_price || v.service.price >= v.service.default_price)">
                    <div v-for="(d, i) in v.discounts" :key="'sd'+i" class="text-success" style="font-size:12px;">
                      <template v-if="d.discount_type === 'percent'">
                        {{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i> | {{ (v.service.price - (v.service.price * d.value / 100)) | currency }}
                      </template>
                      <template v-else-if="d.discount_type === 'nominal'">
                        <i class="fa fa-money mr-1"></i> {{ d.value | currency }} | {{ (v.service.price - d.value) | currency }}
                      </template>
                      <template v-else>{{ d.value }}</template>
                      <template v-if="d.terms_cond">
                        <div class="text-muted" style="font-size:11px;"><b>Terms:</b> {{ d.terms_cond }}</div>
                      </template>
                    </div>
                  </template>
                  <div v-if="v.service && v.service.default_price && Number(v.service.price) < Number(v.service.default_price)" class="wo-muted-small text-danger">
                    Price under database ({{ v.service.default_price | currency }})
                  </div>
                  <div v-if="models.type === 'Stooring'" class="wo-onloc">
                    <span class="wo-onloc-label">On Loc</span>
                    <b-form-checkbox v-model="v.on_loc" switch @change="actions.handleOnLocToggle(v)"></b-form-checkbox>
                  </div>
                </td>
                <td align="center">
                  <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.services.splice(k, 1)"><i class="fa fa-trash"></i></a>
                  <a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.services.length" href="javascript:void(0)" @click="actions.addServices"><i class="fa fa-plus"></i></a>
                </td>
              </tr>
            </template>
            <tr v-else>
              <td colspan="3" align="center">
                <a href="javascript:void(0);" @click="actions.addServices" class="btn btn-success btn-sm"><i class="fa fa-plus mr-2"></i>Service</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="service-footer">
        <div class="service-footer-left text-muted">
          <img class="wo-est-time-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
          <span>Est. Time</span>
          <strong>{{ models.estimation_time }} Hour</strong>
        </div>
        <div class="service-footer-right">
          <div class="service-total">Total Service : <strong>{{ masters.total_service | currency }}</strong></div>
          <div v-if="helpers.hasAnyServiceDiscountInfo">
            <div v-for="(total, idx) in helpers.totalServiceWithDiscounts" :key="'tsdo'+idx" class="text-success" style="font-size:12px;">
              - w/ disc : {{ total | currency }}
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 12. CUSTOMER ORDER PART -->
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
                <div class="wo-r-sub">{{ item.part_detail ? item.part_detail.part_name : '-' }}</div>
              </td>
              <td>{{ item.qty }}</td>
              <td>{{ item.price | currency }}</td>
              <td>
                <span :class="{ 'badge badge-success': item.available_stock === 'ready stock', 'badge badge-info': item.available_stock === 'limited stock', 'badge badge-danger': item.available_stock === 'out of stock' }">
                  {{ item.available_stock }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- 13. PARTS INFORMATION -->
    <div class="area-box">
      <h6 class="area-title">Parts Information</h6>
      <div class="table-responsive">
        <table class="table b-table table-striped parts-table">
          <thead>
            <tr>
              <th width="43%">Part</th>
              <th class="text-right" width="12%">Qty</th>
              <th class="text-right" width="15%">Price</th>
              <th class="text-right" width="15%">Total</th>
              <th class="text-center" width="10%"></th>
            </tr>
          </thead>
          <tbody>
            <template v-if="models.parts.length > 0">
              <tr v-for="(v,k) in models.parts" :key="'prt'+k">
                <td>
                  <div class="form-group-border">
                    <div v-if="!v.part.id" class="text-center">
                      <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="actions.openPartModal(k, false)">
                        <i class="fa fa-search mr-2" />Search Part
                      </a>
                    </div>
                    <div v-else class="my-1 cursor-pointer" @click="actions.openPartModal(k, true)">
                      <p class="m-0 fw-700">{{ v.part.barcode }}</p>
                      <p class="m-0">{{ v.part.part_name }}</p>
                    </div>
                  </div>
                </td>
                <td><input type="number" min="0" step="any" class="form-control text-right" v-model="v.qty" /></td>
                <td align="right"><money v-model="v.price" class="form-control"></money></td>
                <td align="right">{{ (v.qty * v.price) | currency }}</td>
                <td align="center">
                  <a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.parts.splice(k, 1)"><i class="fa fa-trash"></i></a>
                  <a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="actions.addParts"><i class="fa fa-plus"></i></a>
                </td>
              </tr>
            </template>
            <tr v-else>
              <td colspan="5" align="center">
                <a href="javascript:void(0);" @click="actions.addParts" class="btn btn-success btn-sm"><i class="fa fa-plus mr-2"></i>Part</a>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="parts-footer">
        <div class="wo-used-part">
          <img class="wo-used-icon" src="/img/icon/folder.png" alt="Used Part Image" title="Used Part Image" />
          <span class="wo-used-label text-muted">Used Part :</span>
          <a v-if="models.files" :href="models.files" target="_blank" class="wo-used-link">
            <i class="fa fa-external-link mr-1"></i>Open File
          </a>
          <span v-else class="wo-used-empty text-muted">No file Uploaded</span>
        </div>
        <div class="parts-footer-right">
          Total Parts : <strong>{{ masters.total_part | currency }}</strong>
        </div>
      </div>
    </div>

    <!-- 14. ESTIMATION -->
    <div class="area-box">
      <h6 class="area-title">Estimation</h6>
      <div class="wo-r-est-row">
        <span class="wo-r-est-label">
          <img class="wo-r-est-icon" src="/img/icon/finish_flag.png" alt="Est. Complete" title="Est. Complete" />
          Est. Complete
        </span>
        <input type="time" step="60" class="form-control wo-time-input" v-model="models.estimation_note" />
      </div>
      <div class="wo-r-est-row">
        <span class="wo-r-est-label">
          <img class="wo-r-est-icon" src="/img/icon/money.png" alt="Est. Cost" title="Est. Cost" />
          Est. Cost
        </span>
        <money v-model="models.estimation_cost" class="form-control wo-calc-cost-input"></money>
      </div>
    </div>

    <!-- 15. CALCULATION -->
    <div class="area-box">
      <h6 class="area-title">Calculation</h6>
      <div class="wo-r-calc-row">
        <span>Total Service</span>
        <div class="wo-r-calc-val">
          <b>{{ masters.total_service | currency }}</b>
          <div v-if="helpers.hasAnyServiceDiscountInfo" class="wo-r-calc-disc">
            <div v-for="(total, idx) in helpers.totalServiceWithDiscounts" :key="'tsdo'+idx" class="text-success">
              - w/ disc : {{ total | currency }}
            </div>
          </div>
        </div>
      </div>
      <div class="wo-r-calc-row">
        <span>Total Parts</span>
        <b>{{ masters.total_part | currency }}</b>
      </div>
      <div class="wo-r-grand">
        <span>Grand Total</span>
        <b>{{ models.grand_total | currency }}</b>
      </div>
      <div v-if="helpers.hasAnyServiceDiscountInfo" class="wo-r-disc">
        <div v-for="(total, idx) in helpers.totalGrandWithDiscounts" :key="'gd'+idx" class="text-success">
          - w/ disc : {{ total | currency }}
        </div>
      </div>
    </div>
    </template>
  </div>
</template>

<script>
import VehiclePic from '@/components/vehicle_pic.vue';

export default {
  name: 'FormSaTablet',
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
};
</script>

<style scoped>
/* TABLET (541-1032px) — form SA. Base = view2-tablet + input ala form2-tablet estimation */
.view-sa-tablet {
  --wot-row1-info1: 15%; --wot-row1-info2: 15%; --wot-row1-info3: 70%;
  --wot-row2-pic: 55%; --wot-row2-engine: 45%;
  --wot-row2-height: 280px; --wot-engine-grid-left: 48%; --wot-cust-height: 240px;
  --wo-r-gap: 12px; --wo-r-pad: 12px 14px;
  --wo-r-grand-size: 18px; --wo-r-grand-border: 3px; --wo-r-disc-size: 12px;
}
.view-sa-tablet .vehicle-pic {
  --veh-img-h: 160px; --veh-img-out: 0.6; --veh-img-maxw: 88%;
  --veh-noicon-size: 22px; --veh-noicon-font: 12px;
  --veh-flow-gap: 5px; --veh-flow-pad-under: 0px;
  --veh-flow-pad-x: 15px; --veh-flow-pad-bottom: 12px;
  --veh-card-h: 280px;
  --veh-plate-min-w: 45%; --veh-plate-pad: 4px 14px; --veh-plate-mt: 2px;
  --veh-nopol-size: 14px; --veh-stnk-size: 9px;
  --veh-odo-icon: 22px; --veh-odo-size: 16px;
  --veh-brand-size: 17px; --veh-color-size: 13px; --veh-color-icon: 13px;
  --veh-vin-icon: 22px; --veh-vin-val-size: 14px; --veh-hist-icon: 20px;
}
/* STATUS ROW tablet */
.view-sa-tablet .status-row {
  --wot-status-left-w: 30%; --wot-status-right-w: 70%; --wot-status-col-gap: 0px;
  --wot-top-gap: 12px; --wot-status-indicator-size: 32px; --wot-status-value-size: 18px;
  --wot-status-head-gap: 8px; --wot-status-pay-icon-size: 32px;
  --wot-status-pay-value-size: 18px; --wot-status-pay-gap: 8px;
  --wo-status-gap: 8px; --wo-status-avatar-size: 38px; --wo-status-user-width: 100px;
  --wo-status-percent-size: 24px; --wo-status-bar-height: 12px;
  --wo-status-bar-min-width: 120px; --wo-status-track-gap: 12px;
  --wo-status-dot-size: 14px; --wo-status-dot-gap: 10px; --wo-status-note-max-height: 48px;
}
.view-sa-tablet .wo-status-row-top {
  display: flex; flex-direction: row; align-items: center;
  justify-content: space-between; gap: var(--wot-top-gap, 12px);
  width: 100%; box-sizing: border-box;
}
.view-sa-tablet .wo-status-row-top .wo-status-head {
  flex: 0 0 auto; flex-direction: row; align-items: center;
  justify-content: flex-start; gap: var(--wot-status-head-gap, 8px); min-width: 0;
}
.view-sa-tablet .wo-status-row-top .wo-status-indicator {
  width: var(--wot-status-indicator-size, 32px); height: var(--wot-status-indicator-size, 32px);
}
.view-sa-tablet .wo-status-row-top .wo-status-value {
  font-size: var(--wot-status-value-size, 15px); text-align: left; white-space: nowrap;
}
.view-sa-tablet .wo-status-row-top .wo-status-payment {
  flex: 0 0 auto; flex-direction: row; align-items: center; justify-content: flex-end;
  gap: var(--wot-status-pay-gap, 8px); margin-bottom: 0; padding: 0;
}
.view-sa-tablet .wo-status-row-top .wo-status-pay-icon {
  width: var(--wot-status-pay-icon-size, 28px); height: var(--wot-status-pay-icon-size, 28px);
}
.view-sa-tablet .wo-status-row-top .wo-status-pay-value {
  font-size: var(--wot-status-pay-value-size, 14px); text-align: right; white-space: nowrap;
}
.view-sa-tablet .wo-status-row1 {
  display: flex; flex-direction: row; align-items: stretch; flex-wrap: nowrap;
  gap: var(--wot-status-col-gap, 0px); width: 100%; box-sizing: border-box;
}
.view-sa-tablet .wo-status-row1 .wo-status-col-left {
  flex: 0 0 var(--wot-status-left-w, 30%); min-width: 0;
  display: flex; flex-direction: column; justify-content: center;
}
.view-sa-tablet .wo-status-row1 .wo-status-col-right {
  flex: 0 0 var(--wot-status-right-w, 70%); min-width: 0;
  display: flex; align-items: center;
}
.view-sa-tablet .wo-status-row1 .wo-status-users {
  flex: 0 0 auto; align-items: flex-start; justify-content: flex-start; width: 100%; gap: 10px;
}
.view-sa-tablet .wo-status-row1 .wo-status-user { width: var(--wo-status-user-width, 100px); }
.view-sa-tablet .wo-status-row1 .wo-status-col-right .wo-status-progress {
  flex: 1 1 auto; width: 100%; min-width: 0;
}
.view-sa-tablet .wo-status-row1 .wo-status-chevron { flex: 0 0 auto; align-self: center; margin-left: auto; }
.view-sa-tablet .wo-status-row1.has-chevron .wo-status-col-right { flex: 1 1 0; min-width: 0; }
.view-sa-tablet .wo-status-row2 {
  display: flex; flex-direction: row; flex-wrap: wrap; align-items: center;
  gap: 12px; width: 100%; box-sizing: border-box;
}
.view-sa-tablet .wo-status-row2 .wo-status-note { flex: 1 1 auto; width: auto; min-width: 0; }
.view-sa-tablet .wo-status-row2 .wo-status-chevron { flex: 0 0 auto; margin-left: auto; }
.view-sa-tablet .status-row .wo-status-detail { justify-content: flex-end; }
.view-sa-tablet .wo-status-return { font-size: 11px; }
/* BARIS INFO */
.wot-row1 { display: flex; flex-direction: row; align-items: stretch; gap: 2px; width: 100%; height: auto; box-sizing: border-box; }
.view-sa-tablet .wot-row1 .info-1 { width: var(--wot-row1-info1, 15%); padding: 0 6px 0 0; }
.view-sa-tablet .wot-row1 .info-2 { width: var(--wot-row1-info2, 15%); padding: 0 6px; }
.view-sa-tablet .wot-row1 .info-3 { width: var(--wot-row1-info3, 70%); padding: 0 0 0 6px; }
.view-sa-tablet .wot-row1 .info-3 .area-box { padding: 8px 12px; overflow: hidden; }
.view-sa-tablet .wot-row1 .info-3 .info-3-rows { gap: 4px; }
.view-sa-tablet .wot-row1 .info-3 .info-3-left { gap: 4px; width: 40%; }
.view-sa-tablet .wot-row1 .info-3 .info-3-no { font-size: 20px; }
.view-sa-tablet .wot-row1 .info-3 .info-3-date-title { font-size: 9px; margin: 0; }
.view-sa-tablet .wot-row1 .info-3 .area-title-info-3 { font-size: 20px; line-height: 1.2; }
.view-sa-tablet .wot-row1 .info-3 .group-item .input-title { font-size: 10px; line-height: 1.1; margin: 0; }
.view-sa-tablet .wot-row1 .info-3 .separator { padding: 0 8px; }
.wot-row2 { display: flex; flex-direction: row; align-items: stretch; gap: 12px; width: 100%; min-height: var(--wot-row2-height, 280px); box-sizing: border-box; }
.view-sa-tablet .wot-row2 .wo-vehicle-pic { width: var(--wot-row2-pic, 55%); min-width: 0; padding: 0; }
.view-sa-tablet .wot-row2 .info-4 { width: var(--wot-row2-engine, 45%); min-width: 0; padding: 0; }
.view-sa-tablet .wot-row2 .area-box.area-box-info-4 { background-size: contain; background-position: left center; background-repeat: no-repeat; }
.view-sa-tablet .wot-row2 .wo-info4-grid { left: var(--wot-engine-grid-left, 48%); gap: 5px; padding: 8px 14px; grid-template-columns: minmax(0, 1fr); }
.view-sa-tablet .wot-row2 .info4-icon img { width: 22px; height: 22px; }
.view-sa-tablet .wot-row2 .info4-title { font-size: 9px; }
.view-sa-tablet .wot-row2 .info4-value { font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
@media (max-width: 767px) {
  .wot-row2 { flex-direction: column; min-height: 0; }
  .view-sa-tablet .wot-row2 .wo-vehicle-pic, .view-sa-tablet .wot-row2 .info-4 { width: 100%; }
  .view-sa-tablet .wot-row2 .wo-vehicle-pic { min-height: 260px; }
  .view-sa-tablet .wot-row2 .info-4 { min-height: 230px; }
}
.view-sa-tablet .info-5 { width: 100%; padding: 0; height: var(--wot-cust-height, 240px); }
/* FORM inputs */
.issue-header { display: flex; flex-direction: row; justify-content: space-between; align-items: center; gap: 8px; }
.issue-header .area-title { margin: 0; padding-bottom: 0; }
.wo-issue-open { flex: 0 0 auto; }
.form-mode .form-control { font-size: 13px; }
.service-table .form-control, .parts-table .form-control, .issue-table .form-control { font-size: 13px; padding: 2px 6px; height: 24px; }
.wo-odo-input { font-size: 12px; padding: 1px 4px; height: 22px; width: 108px; }
.wo-odo-error { font-size: 9px; line-height: 1.1; }
.wo-date-input { font-size: 11px; padding: 1px 4px; height: 22px; width: 110px; }
.wo-date-error { font-size: 9px; line-height: 1.1; }
.wo-calc-cost-input { width: 110px; height: 24px; padding: 1px 6px; font-size: 12px; }
.wo-time-input { width: 110px; font-size: 12px; height: 24px; padding: 1px 6px; }
.wo-st-time-input { width: 110%; height: calc(2.5em + 0.75rem + 2px); padding: 1px 6px; font-size: 13px; font-weight: 600; }
.wo-pic-change { position: static; flex: 0 0 auto; }
.wo-info5-pic { display: flex; flex-direction: row; align-items: center; gap: 10px; min-width: 0; flex-wrap: wrap; }
.wo-info5-pic-item { display: flex; flex-direction: column; min-width: 0; }
.wo-info5-pic-label { font-size: 12px; font-weight: 500; color: #555; margin: 0; }
.wo-info5-pic .form-control { font-size: 11px; padding: 1px 6px; height: 22px; width: 108px; }
.wo-r-instr textarea { width: 100%; font-size: 13px; min-height: 300px; }
/* STOORING / WARRANTY full width */
.view-sa-tablet .stooring-info-box, .view-sa-tablet .warranty-info-box { flex: 0 0 auto; min-height: 0; }
.view-sa-tablet .stooring-info-box {
  --wo-st-track-gap: 14px;
  --wo-st-distance-w: 100px;   /* <<< KNOB lebar input Distance */
}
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
.view-sa-tablet .warranty-info-box { --wo-wr-track-gap: 12px; --wo-wr-dot-size: 28px; --wo-wr-label-min-height: 6px; }
.view-sa-tablet .service-footer, .view-sa-tablet .parts-footer { justify-content: space-between; }
.view-sa-tablet .parts-footer-right { margin-left: auto; }
/* SEARCH VEHICLE sama desktop */
.wo-vehicle-picker { width: 100%; min-height: 460px; box-sizing: border-box; display: flex; justify-content: center; align-items: center; }
.area-box-search-vehicle { width: 100%; min-height: 460px; border-radius: 16px; box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10); display: flex; flex-direction: column; align-items: center; justify-content: center; box-sizing: border-box; padding: 40px; }
.search-vehicle-content { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 18px; text-align: center; box-sizing: border-box; }
.search-vehicle-content .search-vehicle-icon { width: 52px; height: 52px; object-fit: contain; vertical-align: middle; display: inline-block; }
.search-vehicle-content p { font-size: 14px; color: #777; margin: 0; }
.search-vehicle-content .btn-lg { font-size: 14px; padding: 10px 22px; }
/* TOOLBAR tipe WO */
.wo-type-bar { display: flex; margin-bottom: 12px; }
.wo-type-seg { display: inline-flex; flex-wrap: wrap; padding: 4px; gap: 4px; border-radius: 999px; background: rgba(255, 255, 255, 0.1); box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10); }
.wo-type-seg-btn { border: none; background: transparent; color: var(--uki-text-body, rgba(185, 77, 31, 0.8)); font-size: 13px; font-weight: 600; padding: 6px 18px; border-radius: 999px; cursor: pointer; transition: background .2s, color .2s, box-shadow .2s; }
.wo-type-seg-btn:hover { background: rgba(185, 77, 31, 0.10); }
.wo-type-seg-btn.is-active { color: #ffffff; background: var(--uki-brand-glass, #b94d1f); box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.15); }
.wo-st-form-label { font-size: 14px; font-weight: 600; color: #666; }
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
  font-size: 14px;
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