<template>
  <div class="view-wo-2 form-mode">
    <!-- ============================================================
         STEP 1 : SEARCH VEHICLE (ADD mode - vehicle belum dipilih)
    ============================================================ -->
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

    <!-- ============================================================
         STEP 2 : FULL FORM (edit, atau add setelah vehicle dipilih)
    ============================================================ -->
    <template v-else>
      <input type="hidden" v-validate="'required'" v-model="models.vehicle_id" data-vv-name="Vehicle" />
      <div v-if="errors.has('Vehicle')">
        <p class="text-danger text-center">{{ errors.first('Vehicle') }}</p>
      </div>

      <!-- TOOLBAR : pilih tipe WO (hanya saat menambah WO baru) -->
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

      <!-- ============================================================
           STATUS ROW (HANYA saat mode EDIT)
      ============================================================ -->
      <div class="status-row area-box" v-if="isEdit">
        <div class="wo-status-row1">
          <!-- KIRI : spinner + status -->
          <div class="wo-status-head">
            <span class="wo-status-indicator">
              <img v-if="helpers.statusIcon" class="wo-status-icon" :src="helpers.statusIcon" :alt="models.status_display" :title="models.status_display" />
              <span v-else class="wo-status-spinner"></span>
            </span>
            <div class="wo-status-head-text">
              <p class="wo-status-title">Status</p>
              <p class="wo-status-value">{{ models.status_display }}</p>
            </div>
          </div>

          <!-- PROGRESS BAR (+ persen di tengah atas bar) -->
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

          <!-- FOTO SA & FOREMAN -->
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

          <!-- PAYMENT + CHEVRON -->
          <div class="wo-status-pay-group">
            <div class="wo-status-payment">
              <img class="wo-status-pay-icon" src="/img/icon/bill.png" alt="Payment" />
              <div class="wo-status-pay-info">
                <p class="wo-status-pay-title">Payment</p>
                <p class="wo-status-pay-value">{{ models.status_payment_display || '-' }}</p>
              </div>
            </div>
            <button type="button" class="wo-status-chevron" :class="{ 'is-open': showStatusDetail }"
              :title="showStatusDetail ? 'Hide detail' : 'Show detail'"
              @click="showStatusDetail = !showStatusDetail">
              <i class="fa" :class="showStatusDetail ? 'fa-chevron-down' : 'fa-chevron-left'"></i>
            </button>
          </div>
        </div>
        <p class="wo-status-cancel" v-if="models.status === 'cancel'">{{ models.cancel_reason || '-' }}</p>

        <div class="wo-status-note" v-if="models.note">
          <img class="wo-status-note-icon" src="/img/icon/post_it.png" alt="Note to Customer" />
          <div class="wo-status-note-body">
            <span class="wo-status-note-value">{{ models.note }}</span>
          </div>
        </div>
        <!-- BADGE RETURN : di bawah wo-status-note -->
        <div v-if="models.wo_return_number" class="badge badge-warning wo-status-return">
          Return : {{ models.wo_return_number }}
        </div>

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
      <!-- /status-row -->

      <!-- ============================================================
           WO ROW UP (baris atas utama) — width: 100%
      ============================================================ -->
      <div class="wo-row-up">
        <!-- Kolom 1 : WO VEHICLE PIC (component bersama) -->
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

        <!-- Kolom 2 : WO INFO -->
        <div class="wo-info">
          <!-- Baris ATAS : 3 kolom -->
          <div class="wo-info-row-up">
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
                  <span class="type-full-info2"><i class="fa fa-user"></i>Estimator</span>
                  <span class="type-abbr-info2">{{ helpers.estimatorName }}</span>
                </div>
              </div>
            </div>
            <div class="info-3">
              <div class="area-box info-3-rows">
                <!-- BARIS ATAS : No (kiri) | judul halaman (kanan) -->
                <div class="info-3-row">
                  <div class="info-3-left">
                    <div v-if="models.no" class="badge badge-primary info-3-no">{{ models.no }}</div>
                    <div v-else>-</div>
                  </div>
                  <div class="info-3-right">
                    <div class="area-title-info-3">{{ $route.meta.label }}</div>
                  </div>
                </div>
                <!-- BARIS BAWAH : Date of Receive Car | WO Date + Expire Date -->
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

          <!-- Baris BAWAH : 2 kolom -->
          <div class="wo-info-row-down">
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
          </div>
        </div>
      </div>
      <!-- /wo-row-up -->

      <!-- ============================================================
           WO ROW MID : MECHANICS (kiri) | FOREMAN'S REQUEST (kanan)
           Read-only untuk form SA.
      ============================================================ -->
      <div class="wo-row-mid" v-if="(helpers.mechanicGroups && helpers.mechanicGroups.length > 0) || (models.requests && models.requests.length > 0)">
        <!-- KOLOM KIRI : MECHANICS (read-only) -->
        <div class="wo-mid-col wo-mid-left" v-if="helpers.mechanicGroups && helpers.mechanicGroups.length > 0">
          <div class="area-box wo-mid-box">
            <div class="wo-mid-head">
              <h6 class="area-title">Mechanics</h6>
            </div>
            <div class="wo-mid-scroll">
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
                              <p class="wo-mec-svc-name" v-if="v.work_order_service.service_detail">
                                {{ v.work_order_service.service_detail.service_name }}
                              </p>
                              <div class="wo-muted-small" v-if="v.work_order_service.note">
                                {{ v.work_order_service.note }}
                              </div>
                              <div class="wo-muted-small" v-if="v.work_order_service.service_detail && v.work_order_service.service_detail.other_name">
                                {{ v.work_order_service.service_detail.other_name }}
                              </div>
                            </div>
                            <div class="wo-mec-svc-meta">
                              <span :class="'badge ' + helpers.mechanicBadgeClass(v.status)">
                                {{ v.status_display }}
                              </span>
                            </div>
                          </div>
                          <div class="wo-mec-track-wrap">
                            <div class="wo-mec-time-row" v-if="v.time_display">
                              <span class="wo-mec-time">{{ v.time_display }}</span>
                            </div>
                            <div class="wo-mec-track">
                              <img class="wo-mec-pin" src="/img/icon/gears.png" alt="Start" :title="helpers.pinStartTitle(v)" />
                              <div class="wo-mec-bar">
                                <div class="wo-mec-bar-fill"></div>
                              </div>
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
        </div>

        <!-- KOLOM KANAN : FOREMAN'S REQUEST -->
        <div class="wo-mid-col" :class="(helpers.mechanicGroups && helpers.mechanicGroups.length > 0) ? 'wo-mid-right' : ''" :style="(!(helpers.mechanicGroups && helpers.mechanicGroups.length > 0)) ? 'flex: 1 1 100%;' : ''">
          <div class="area-box wo-mid-box">
            <div class="wo-mid-head">
              <h6 class="area-title">Foreman's Request</h6>
            </div>
            <div class="wo-mid-scroll">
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
                  <tr v-for="(v,k) in models.requests" :key="k">
                    <td>{{ v.type }}</td>
                    <td>{{ v.request }}</td>
                    <td>
                      <a v-if="v.image" :href="v.image" target="_blank">
                        <img class="wo-mid-img" :src="v.image" alt="Request" />
                      </a>
                      <span v-else>-</span>
                    </td>
                    <td>
                      <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : ((v.status === 'reject' || v.status === 'cancel') ? 'badge-danger' : 'badge-info'))">
                        {{ v.status }}
                      </span>
                    </td>
                    <td></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- /wo-row-mid -->

      <!-- ============================================================
           WO ROW DOWN : ISSUE | RIGHT (service+part+calc)
      ============================================================ -->
      <div class="wo-row-down">
        <!-- KOLOM 1 : ISSUE INFORMATION -->
        <div class="row-down-col row-down-issue">
          <div class="area-box">
            <div class="issue-header">
              <h6 class="area-title">Issue Information</h6>
              <button type="button" v-if="models.vehicle_detail.model_id" class="wo-odo-history wo-issue-open" @click="actions.openEstimationModal" title="Open Estimation">
                <img class="wo-odo-img" src="/img/icon/open_folder.png" alt="Open Estimation" />
              </button>
            </div>
            <div class="issue-scroll">
              <table class="table b-table table-striped issue-table">
                <thead>
                  <tr>
                    <th width="70%">Issue</th>
                    <th class="text-center" width="30%"></th>
                  </tr>
                </thead>
                <tbody>
                  <template v-if="models.complaints.length > 0">
                    <tr v-for="(v,k) in models.complaints" :key="k">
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
            <div class="issue-instruction">
              <h6 class="area-title">Instruction</h6>
              <textarea rows="4" class="form-control" style="font-size: 16px;" v-model="models.instruction"></textarea>
            </div>
          </div>
        </div>

        <!-- SISI KANAN -->
        <div class="row-down-right">
          <div class="row-down-right-top">
            <!-- KOLOM 2 : SERVICE INFORMATION -->
            <div class="row-down-col row-down-service">
              <!-- STOORING INFORMATION (khusus tipe Stooring) -->
              <div class="area-box stooring-info-box" v-if="models.type === 'Stooring'">
                <h6 class="area-title">Stooring Information</h6>

                <div class="wo-st-top">
                  <div class="wo-st-distance">
                    <input type="number" step="any" min="0" class="form-control wo-st-distance-input"
                      v-model="models.stooring_detail.distance" placeholder="Distance (Km)" title="Distance (Km)" />
                  </div>

                  <div class="wo-st-track">
                    <span class="wo-st-node"></span>
                    <div class="wo-st-bar">
                      <div class="wo-st-bar-fill"></div>
                    </div>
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

                <!-- TOGGLE : chevron buka/tutup blok Google Maps -->
                <div class="wo-st-maps-toggle text-muted">
                  Show Maps Detail
                  <button type="button"
                    class="wo-st-maps-chevron ml-2"
                    :class="{ 'is-open': showStooringMaps }"
                    :title="showStooringMaps ? 'Hide Google Maps' : 'Show Google Maps'"
                    @click="actions.toggleStooringMaps">
                    <i class="fa" :class="showStooringMaps ? 'fa-chevron-down' : 'fa-chevron-up'"></i>
                  </button>
                </div>

                <!-- GOOGLE MAPS URL + GET COORDINATES + LAT/LONG -->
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

              <!-- WARRANTY INFORMATION (khusus tipe Warranty) -->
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
                    <div class="wo-wr-icon">
                      <img src="/img/icon/spanner.png" alt="Main Operation" />
                    </div>
                    <div class="wo-wr-info">
                      <p class="wo-wr-title">Main Operation <span class="text-danger">*</span></p>
                      <input type="text" class="form-control" v-model="models.main_operation" v-validate="'required'" data-vv-name="Main Operation" placeholder="Main Operation" />
                      <div v-if="errors.has('Main Operation')" class="text-danger">{{ errors.first('Main Operation') }}</div>
                    </div>
                  </div>
                  <div class="wo-wr-item">
                    <div class="wo-wr-icon">
                      <img src="/img/icon/box.png" alt="OFP" />
                    </div>
                    <div class="wo-wr-info">
                      <p class="wo-wr-title">OFP <span class="text-danger">*</span></p>
                      <input type="text" class="form-control" v-model="models.ofp" v-validate="'required'" data-vv-name="OFP" placeholder="OFP" />
                      <div v-if="errors.has('OFP')" class="text-danger">{{ errors.first('OFP') }}</div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- SERVICE INFORMATION -->
              <div class="area-box service-info-box">
                <h6 class="area-title">Service Information</h6>
                <div class="service-scroll">
                  <table class="table b-table table-striped service-table">
                    <thead>
                      <tr>
                        <th width="45%">Service</th>
                        <th width="30%">Price</th>
                        <th class="text-center" width="15%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="models.services.length > 0">
                        <template v-for="(v,k) in models.services">
                          <tr :key="k">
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
                                  <!-- OUTCOME (khusus division OPL / 201) -->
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

                                  <!-- REASON (harga di bawah harga database, kecuali OPL) -->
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
                                <div v-for="(d, i) in v.discounts" :key="i" class="text-success" style="font-size:12px;">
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
                              <div class="wo-row-actions">
                                <a class="btn btn-success btn-sm" v-if="(k+1) == models.services.length" href="javascript:void(0)" @click="actions.addServices"><i class="fa fa-plus"></i></a>
                                <a class="btn btn-danger btn-sm" href="javascript:void(0)" @click="models.services.splice(k, 1)"><i class="fa fa-trash"></i></a>
                              </div>
                            </td>
                          </tr>
                        </template>
                      </template>
                      <tr v-else>
                        <td :colspan="models.type === 'Stooring' ? 5 : 4" align="center">
                          <a href="javascript:void(0);" @click="actions.addServices" class="btn btn-success btn-sm"><i class="fa fa-plus mr-2"></i>Service</a>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <!-- FOOTER TIDAK KENA SCROLL -->
                <div class="service-footer">
                  <div class="service-footer-left text-muted">
                    <img class="wo-est-time-icon" src="/img/icon/hourglass.png" alt="Est. Time" title="Est. Time" />
                    <span>Est. Time</span>
                    <strong>{{ models.estimation_time }} Hour</strong>
                  </div>
                  <div class="service-footer-right">
                    <div class="service-total">Total Service : <strong>{{ masters.total_service | currency }}</strong></div>
                    <div v-if="helpers.hasAnyServiceDiscountInfo">
                      <div v-for="(total, idx) in helpers.totalServiceWithDiscounts" :key="'total-disc-'+idx" class="text-success" style="font-size:12px;">
                        - w/ disc : {{ total | currency }}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- KOLOM 3 : PARTS INFORMATION -->
            <div class="row-down-col row-down-parts">
              <!-- CUSTOMER ORDER PART -->
              <div class="area-box customer-order-part-box" v-if="customerDeposits.length > 0">
                <h6 class="area-title">Customer Order Part</h6>
                <div class="customer-part-scroll">
                  <table class="table b-table table-striped customer-part-table">
                    <thead>
                      <tr>
                        <th width="40%">Part</th>
                        <th width="15%">Qty</th>
                        <th width="15%">Price</th>
                        <th width="20%">Available Stock</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="item in customerDeposits.flatMap(d => d.items)" :key="item.id">
                        <td>
                          <div class="fw-700">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
                          <div class="size12 text-gray-500">{{ item.part_detail ? item.part_detail.part_name : '-' }}</div>
                        </td>
                        <td>{{ item.qty }}</td>
                        <td>{{ item.price | currency }}</td>
                        <td>
                          <span
                            :class="{
                              'badge badge-success': item.available_stock === 'ready stock',
                              'badge badge-info': item.available_stock === 'limited stock',
                              'badge badge-danger': item.available_stock === 'out of stock'
                            }"
                          >
                            {{ item.available_stock }}
                          </span>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <div class="area-box parts-info-box">
                <h6 class="area-title">Parts Information</h6>
                <div class="parts-scroll">
                  <table class="table b-table table-striped parts-table">
                    <thead>
                      <tr>
                        <th class="text-left" width="49%">Part</th>
                        <th class="text-right" width="10%">Qty</th>
                        <th class="text-right" width="13%">Price</th>
                        <th class="text-right" width="13%">Total</th>
                        <th class="text-center" width="15%"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="models.parts.length > 0">
                        <tr v-for="(v,k) in models.parts" :key="k">
                          <td>
                            <div class="form-group-border">
                              <div v-if="!v.part.id" class="text-center">
                                <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown"
                                  @click="actions.openPartModal(k, false)">
                                  <i class="fa fa-search mr-2" />Search Part
                                </a>
                              </div>
                              <div v-else class="my-1 cursor-pointer" @click="actions.openPartModal(k, true)">
                                <p class="m-0 fw-700">{{v.part.barcode}}</p>
                                <p class="m-0">{{v.part.part_name}}</p>
                              </div>
                            </div>
                          </td>
                          <td align="right"><input type="number" min="0" step="any" class="form-control text-right" v-model="v.qty" /></td>
                          <td align="right"><money v-model="v.price" class="form-control"></money></td>
                          <td align="right">{{ (v.qty * v.price) | currency }}</td>
                          <td align="center">
                            <div class="wo-row-actions">
                              <a class="btn btn-success btn-sm" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="actions.addParts"><i class="fa fa-plus"></i></a>
                              <a class="btn btn-danger btn-sm" href="javascript:void(0)" @click="models.parts.splice(k, 1)"><i class="fa fa-trash"></i></a>
                            </div>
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
                <!-- FOOTER TIDAK KENA SCROLL -->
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
            </div>
          </div>
          <!-- /row-down-right-top -->

          <!-- CALCULATION -->
          <div class="row-down-calc glass">
            <div class="calc-left">
              <div class="calc-left-item">
                <img class="calc-left-icon" src="/img/icon/finish_flag.png" alt="Estimation Complete" title="Estimation Complete" />
                <span class="calc-left-label text-muted">Est. Complete</span>
                <input type="time" step="60" class="form-control wo-time-input" v-model="models.estimation_note" />
              </div>
              <div class="calc-left-item">
                <img class="calc-left-icon" src="/img/icon/money.png" alt="Est. Cost" title="Est. Cost" />
                <span class="calc-left-label text-muted">Est. Cost</span>
                <money v-model="models.estimation_cost" class="form-control wo-calc-cost-input"></money>
              </div>
            </div>
            <div class="calc-inner">
              <div class="calc-block">
                <span class="calc-row-label">Grand Total</span>
                <span class="calc-row-value">{{ models.grand_total | currency }}</span>
              </div>
              <div v-if="helpers.hasAnyServiceDiscountInfo" class="calc-disc">
                <div v-for="(total, idx) in helpers.totalGrandWithDiscounts" :key="'grand-disc-'+idx" class="text-success" style="font-size:12px;">
                  - w/ disc : {{ total | currency }}
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- /row-down-right -->
      </div>
      <!-- /wo-row-down -->
    </template>
    <!-- /STEP 2 -->
  </div>
</template>

<script>
import VehiclePic from '@/components/vehicle_pic.vue';

export default {
  name: 'FormSaDesktop',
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
    return {
      showStatusDetail: false, // buka/tutup detail status-row (mode edit)
    };
  },
};
</script>

<style scoped>
/* =============================================================
   KHUSUS SA2-DESKTOP.VUE — form Work Order (mode tambah / ubah)
   Style = SALINAN dari <style scoped> sa2.vue (TIDAK ada yang diubah)
   ============================================================= */

/* ---------- STEP 1 : layar search vehicle ---------- */
.wo-vehicle-picker {
  width: 100%;
  min-height: 460px;
  box-sizing: border-box;
  display: flex;
  justify-content: center;
  align-items: center;
}
.area-box-search-vehicle {
  width: 100%;
  min-height: 460px;
  border-radius: 16px;
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  box-sizing: border-box;
  padding: 40px;
}
.search-vehicle-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 18px;
  text-align: center;
  box-sizing: border-box;
}
.search-vehicle-content .search-vehicle-icon {
  width: 52px;
  height: 52px;
  object-fit: contain;
  vertical-align: middle;
  display: inline-block;
}
.search-vehicle-content p { font-size: 14px; color: #777; margin: 0; }
.search-vehicle-content .btn-lg { font-size: 14px; padding: 10px 22px; }

/* ---------- TOOLBAR pemilih tipe WO ---------- */
.wo-type-bar { display: flex; margin-bottom: 12px; }
.wo-type-seg {
  display: inline-flex;
  flex-wrap: wrap;
  padding: 4px;
  gap: 4px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.1);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
}
.wo-type-seg-btn {
  border: none;
  background: transparent;
  color: var(--uki-text-body, rgba(185, 77, 31, 0.8));
  font-size: 13px;
  font-weight: 600;
  padding: 6px 18px;
  border-radius: 999px;
  cursor: pointer;
  transition: background .2s, color .2s, box-shadow .2s;
}
.wo-type-seg-btn:hover { background: rgba(185, 77, 31, 0.10); }
.wo-type-seg-btn.is-active {
  color: #ffffff;
  background: var(--uki-brand-glass, #b94d1f);
  box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.15);
}

/* ---------- Instruction (form) ---------- */
.issue-instruction textarea {
  min-height: 120px;
  height: 92%;
  font-size: 13px;
}

/* ---------- header Issue Information ---------- */
.issue-header {
  display: flex;
  flex-direction: row;
  justify-content: space-between;
  align-items: center;
  gap: 8px;
}
.issue-header .area-title {
  margin: 0;
  padding-bottom: 0;
}
.wo-issue-open { flex: 0 0 auto; }

/* ---------- form-mode : tinggi baris & sizing input ---------- */
.form-mode .form-control { font-size: 13px; }
.form-mode .info-3-left { width: 42%; }
.form-mode .info-3-right { width: 58%; }
.form-mode .wo-info5-overlay { height: 85%; }
.form-mode .wo-info5-content { gap: 8px; bottom: 10px; }
.form-mode .wo-info5-avatar img { width: 75px; height: 75px; }
.form-mode .wo-info5-name { font-size: 18px; }
.form-mode .wo-info5-line { font-size: 14px; }
.form-mode .wo-info5-line .fa { font-size: 16px; }

@media (min-width: 993px) {
  .form-mode .wo-info-row-up { height: 30%; }
  .form-mode .wo-info-row-down { height: 70%; }
}

/* ---------- input : vehicle pic / tanggal / est cost / est complete ---------- */
.wo-odo-input { font-size: 12px; padding: 1px 4px; height: 22px; width: 108px; }
.wo-odo-error { font-size: 9px; line-height: 1.1; }
.wo-date-input { font-size: 11px; padding: 1px 4px; height: 22px; width: 110px; }
.wo-date-error { font-size: 9px; line-height: 1.1; }
.wo-calc-cost-input { width: 110px; font-size: 12px; height: 24px; padding: 1px 6px; }
.wo-time-input { width: 110px; font-size: 12px; height: 24px; padding: 1px 6px; }
.wo-st-time-input { width: 100%; height: 26px; padding: 1px 6px; font-size: 14px; font-weight: 600; }

/* tombol ganti vehicle */
.wo-pic-change { position: static; flex: 0 0 auto; }

/* ---------- VEHICLE PIC : disamakan dengan view2-desktop ----------
   Kenapa selector ".form-mode .vehicle-pic"?
   vehicle_pic.vue mendeklarasikan semua variable --veh-* di elemen
   .vehicle-pic -> override HARUS menyasar elemen yang sama.
   Di scoped file ini jadi ".form-mode .vehicle-pic[data-v-xxx]" = 0-3-0
   -> MENANG atas style component ".vehicle-pic[data-v-yyy]" = 0-2-0.
   Nilai di bawah = SAMA PERSIS dengan components/work_order/view2-desktop.vue.
   Kuncinya: --veh-card-h: 300px mematok tinggi kartu supaya TIDAK ikut
   melar setinggi wo-row-up (400-600px) -> tidak ada jarak kosong di bawah VIN. */
.form-mode .vehicle-pic {
  /* ---- GAMBAR ---- */
  --veh-img-h: 200px;
  --veh-img-out: 0.54;
  --veh-img-maxw: 88%;
  --veh-noicon-size: 22px;
  --veh-noicon-font: 12px;

  /* ---- ISI KARTU ---- */
  --veh-flow-gap: 5px;
  --veh-flow-pad-under: 0px;
  --veh-flow-pad-x: 18px;
  --veh-flow-pad-bottom: 12px;

  /* ---- TINGGI KARTU (kunci utama anti-jarak-kosong) ---- */
  --veh-card-h: 300px;

  /* ---- PLAT NOMOR + STNK ---- */
  --veh-plate-min-w: 35%;
  --veh-plate-pad: 4px 14px;
  --veh-plate-mt: 2px;
  --veh-plate-bg: rgb(85, 85, 85);
  --veh-plate-radius: 6px;
  --veh-plate-shadow: 0 2px 10px 0 rgba(0, 0, 0, 0.35);
  --veh-plate-color: #ffffff;
  --veh-nopol-size: 22px;
  --veh-nopol-space: 3px;
  --veh-plate-line-h: 2px;
  --veh-plate-line-bg: #ffffff;
  --veh-plate-line-margin: 3px 0;
  --veh-stnk-size: 11px;
  --veh-stnk-space: 2px;

  /* ---- ODOMETER ---- */
  --veh-odo-gap: 6px;
  --veh-odo-icon: 20px;
  --veh-odo-size: 18px;

  /* ---- GARIS JALAN (animasi) ---- */
  --veh-road-speed: 1.5s;
  --veh-road-thick: 10px;
  --veh-road-tilt: -40deg;
  --veh-road-radius: 4px;
  --veh-road-gap: 6px;
  --veh-road-pad: 4px;
  --veh-road-end-gap: 8px;
  --veh-road-dot-size: 10px;
  --veh-road-dot-border: 2px;
  --veh-road-dot-color: var(--uki-focus, rgba(185, 77, 31, 0.55));
  --veh-road-dot-bg: #ffffff;
  --veh-road-idle: rgba(185, 77, 31, 0.14);
  --veh-road-lit: linear-gradient(90deg, var(--uki-brand-deep, #b94d1f) 0%, var(--uki-brand-solid, #bb3e08) 100%);

  /* ---- BRAND / TYPE / WARNA / MODEL ---- */
  --veh-spec-gap: 2px;
  --veh-line1-gap: 8px;
  --veh-name-gap: 6px;
  --veh-brand-size: 18px;
  --veh-type-size: 14px;
  --veh-color-size: 12px;
  --veh-color-icon: 14px;
  --veh-color-gap: 4px;
  --veh-model-size: 12px;
  --veh-model-color: #666666;

  /* ---- VIN + TOMBOL HISTORY / CHANGE VEHICLE ---- */
  --veh-vin-icon: 28px;
  --veh-vin-gap: 8px;
  --veh-vin-info-gap: 2px;
  --veh-vin-label-size: 12px;
  --veh-vin-label-color: #888888;
  --veh-vin-val-size: 18px;
  --veh-hist-pad: 5px 8px;
  --veh-hist-icon: 28px;
  --veh-hist-bg: rgba(255, 255, 255, 0.55);
  --veh-hist-radius: 8px;
  --veh-hist-hover-bg: rgba(192, 192, 192, 0.55);
}

/* PIC name / PIC phone di info-5 */
.wo-info5-pic { display: flex; flex-direction: row; align-items: center; gap: 10px; min-width: 0; flex-wrap: wrap; }
.wo-info5-pic-item { display: flex; flex-direction: column; min-width: 0; }
.wo-info5-pic-label { font-size: 12px; font-weight: 500; color: #555; margin: 0; }
.wo-info5-pic .form-control { font-size: 11px; padding: 1px 6px; height: 22px; width: 108px; }

/* tabel service / parts / issue versi form */
.service-table .form-control,
.parts-table .form-control,
.issue-table .form-control { font-size: 14px; padding: 2px 6px; height: 24px; }

/* ---------- STOORING INFORMATION (form) ---------- */
.wo-st-form-label { font-size: 11px; font-weight: 600; color: #666; }

.view-wo-2 .row-down-service .stooring-info-box {
  flex: 0 0 auto;
  overflow: visible;
  gap: 6px;
}
.view-wo-2 .stooring-info-box .wo-st-bottom { margin-top: 0; }
.view-wo-2 .stooring-info-box .wo-st-item { flex: 1 1 auto; }
.view-wo-2 .stooring-info-box .wo-st-info { flex: 1 1 auto; }

.view-wo-2 .wo-st-distance { display: flex; justify-content: center; }
.view-wo-2 .wo-st-distance-input {
  width: 170px; height: 26px; padding: 1px 8px;
  font-size: 14px; font-weight: 700; text-align: center;
}

.view-wo-2 .wo-st-labels { align-items: center; }
.view-wo-2 .wo-st-time-input { width: 120px; height: 26px; padding: 1px 6px; font-size: 13px; font-weight: 600; }
.view-wo-2 .wo-st-loc-input { width: 100%; height: 26px; padding: 1px 8px; font-size: 13px; }

.view-wo-2 .wo-st-visit-select {
  height: 28px; padding: 1px 22px 1px 8px;
  font-size: 13px; font-weight: 600;
}

.view-wo-2 .wo-st-maps-toggle {
  display: flex;
  justify-content: flex-end;
  align-items: center;
  margin-top: 4px;
  padding-top: 6px;
  border-top: 1px dashed rgba(185, 77, 31, 0.3);
  font-size: 11px;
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

.view-wo-2 .wo-st-maps {
  margin-top: 2px; padding-top: 4px;
  display: flex; flex-direction: column; gap: 4px;
}
.view-wo-2 .wo-st-maps .form-control { height: 30px; font-size: 13px; }
.view-wo-2 .wo-st-latlng { display: flex; flex-direction: row; gap: 12px; }
.view-wo-2 .wo-st-latlng-item { display: flex; flex-direction: column; gap: 4px; flex: 1 1 0; min-width: 0; }

/* ---------- WARRANTY INFORMATION (form) ---------- */
.view-wo-2 .row-down-service .warranty-info-box {
  flex: 0 0 auto;
  overflow: visible;
}
.view-wo-2 .warranty-info-box .wo-wr-label-actions {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: center;
  gap: 4px;
  flex-wrap: wrap;
  margin-top: 2px;
}
.view-wo-2 .warranty-info-box .wo-wr-item { flex: 1 1 45%; }
.view-wo-2 .warranty-info-box .wo-wr-info { flex: 1 1 auto; min-width: 0; }
.view-wo-2 .warranty-info-box .wo-wr-info .form-control {
  height: 30px;
  font-size: 13px;
  padding: 2px 8px;
}
.view-wo-2 .warranty-info-box .wo-wr-info .text-danger { font-size: 11px; }

/* Foreman's Request : min-height box */
.wo-row-mid .wo-mid-box { min-height: 120px; }
</style>
