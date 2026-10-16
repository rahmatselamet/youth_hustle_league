<template>
  <div class="view-wo-2 form-mode">
    <!-- ============================================================
         FORM PARTMAN : semua data READ-ONLY
         Kecuali PARTS INFORMATION (edit qty / price / tambah / hapus part)
    ============================================================ -->
    <template v-if="vehicleSelected">
      <!-- ============================================================
           STATUS ROW (sama seperti components/work_order/view2.vue)
      ============================================================ -->
      <div class="status-row area-box">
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
           WO ROW UP (baris atas utama) — READ-ONLY
      ============================================================ -->
      <div class="wo-row-up">
        <vehicle-pic :models="models" @open-history="actions.openVehicleHistoryModal" />
        <div class="wo-info">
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
                <div class="info-3-row">
                  <div class="info-3-left">
                    <div v-if="models.no" class="badge badge-primary info-3-no">{{ models.no }}</div>
                  </div>
                  <div class="info-3-right">
                    <div class="area-title-info-3">{{ $route.meta.label }}</div>
                  </div>
                </div>
                <div class="info-3-row">
                  <div class="info-3-left">
                    <div class="info-3-date">
                      <p class="info-3-date-title">Date of Receive Car</p>
                      <p class="info-3-date-val">{{ models.submission_date | formatDate }}</p>
                    </div>
                  </div>
                  <div class="info-3-right">
                    <div class="input-group align-items-center info-3-dates" style="justify-content: flex-end; text-align: right;">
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
                </div>
              </div>
            </div>
          </div>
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
                      <p class="wo-info5-line"><i class="fa fa-user text-muted"></i> PIC : {{ models.pic_name }} | {{ models.pic_phone }}</p>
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
      ============================================================ -->
      <div class="wo-row-mid" v-if="(helpers.mechanicGroups && helpers.mechanicGroups.length > 0) || (models.requests && models.requests.length > 0)">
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
           WO ROW DOWN : ISSUE (22%) | RIGHT 78% (service+part+calc)
      ============================================================ -->
      <div class="wo-row-down">
        <div class="row-down-col row-down-issue">
          <div class="area-box">
            <h6 class="area-title">Issue Information</h6>
            <div class="issue-scroll">
              <table class="table b-table table-striped issue-table">
                <thead>
                  <tr>
                    <th width="65%">Issue</th>
                    <th width="35%">Status</th>
                  </tr>
                </thead>
                <tbody>
                  <template v-if="(models.complaints || []).length > 0">
                    <tr v-for="(v,k) in models.complaints" :key="k">
                      <td>{{ v.complaint }}</td>
                      <td>
                        <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-info')">
                          {{ v.status }}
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
            <div class="issue-instruction">
              <h6 class="area-title">Instruction</h6>
              <div class="issue-instr-text">{{ models.instruction || "-" }}</div>
            </div>
          </div>
        </div>

        <div class="row-down-right">
          <div class="row-down-right-top">
            <div class="row-down-col row-down-service">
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
                    <span class="wo-st-label-time" title="Hour of Departure">
                      <i class="fa fa-clock-o"></i> start : {{ models.stooring_detail.hour_of_departure }}</span>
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
                  <div class="wo-st-cost parts-footer-left" style="font-size: 16px">
                    <img class="wo-used-icon" src="/img/icon/money.png" alt="Stooring Est." title="Stooring Est." />
                    <span>Stooring Est.</span>
                    <strong style="font-size: 16px">{{ models.stooring_detail.estimation_cost | currency }}</strong>
                  </div>
                </div>
              </div>

              <div class="area-box warranty-info-box" v-if="['Warranty', 'Warranty Claim'].includes(models.type)">
                <h6 class="area-title" style="padding-bottom: 0;">Warranty Information</h6>
                <div class="wo-wr-top">
                  <div class="wo-wr-approval">
                    <span class="wo-wr-approval-label">Approval Process</span>
                    <span class="wo-wr-approval-value">{{ helpers.warrantyProgress }}%</span>
                  </div>
                  <div class="wo-wr-bar">
                    <div class="wo-wr-bar-fill" :style="{ width: helpers.warrantyProgress + '%', background: helpers.warrantyBarGradient }"></div>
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
                      <p class="wo-wr-title">Main Operation</p>
                      <p class="wo-wr-value">{{ models.main_operation || '-' }}</p>
                    </div>
                  </div>
                  <div class="wo-wr-item justify-content-end">
                    <div class="wo-wr-icon"><img src="/img/icon/box.png" alt="OFP" /></div>
                    <div class="wo-wr-info">
                      <p class="wo-wr-title">OFP</p>
                      <p class="wo-wr-value">{{ models.ofp || '-' }}</p>
                    </div>
                  </div>
                </div>
              </div>

              <div class="area-box service-info-box">
                <h6 class="area-title">Service Information</h6>
                <div class="service-scroll">
                  <table class="table b-table table-striped service-table">
                    <thead>
                      <tr>
                        <th width="55%">Service</th>
                        <th width="30%">Price</th>
                        <th class="text-center" width="15%">Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="models.services.length > 0">
                        <template v-for="(v,k) in models.services">
                          <tr :key="k">
                            <td>
                              <template v-if="v.service">
                                <p class="m-0 fw-700">{{ v.service.code || v.service.service_name }}</p>
                                <p class="m-0 fw-500">{{ v.service.service_name }}</p>
                                <div class="wo-muted-small" v-if="v.service.other_name">{{ v.service.other_name }}</div>
                                <i class="fa fa-clock-o mr-1"></i> <b>{{ v.service.service_time }} Hours</b>
                                <div class="wo-muted-small" v-if="v.service.other_information">{{ v.service.other_information }}</div>
                                <div class="wo-muted-small" v-if="v.note"><b>Note :</b> {{ v.note }}</div>
                                <span class="text-muted mt-2" v-if="v.reason && v.reason.trim() !== ''">
                                  <b><br>Reason price under database :</b><br>{{ v.reason }}
                                </span>
                              </template>
                            </td>
                            <td>{{ v.service_price | currency }}</td>
                            <td align="center">
                              <span :class="'badge ' + (v.is_done ? 'badge-success' : 'badge-info')">
                                {{ v.is_done ? 'Done' : 'Open' }}
                              </span>
                            </td>
                          </tr>
                          <tr :key="'note' + k" class="wo-advice-row">
                            <td colspan="3" class="no-border py-0">
                              <img class="wo-advice-icon" src="/img/icon/sticky_notes.png" alt="Note to Customer" title="Note to Customer" /> : {{ v.advice || "-" }}
                            </td>
                          </tr>
                        </template>
                      </template>
                      <tr v-else>
                        <td colspan="3" align="center">No Data Available</td>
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
                  </div>
                </div>
              </div>
            </div>

            <div class="row-down-col row-down-parts">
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
                          <span :class="{ 'badge badge-success': item.available_stock === 'ready stock', 'badge badge-info': item.available_stock === 'limited stock', 'badge badge-danger': item.available_stock === 'out of stock' }">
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
                        <th class="text-left" width="40%">Part</th>
                        <th class="text-right" width="10%">Qty</th>
                        <th class="text-right" width="19%">Price</th>
                        <th class="text-right" width="15%">Total</th>
                        <th class="text-center" width="10%"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="models.parts.length > 0">
                        <tr v-for="(v,k) in models.parts" :key="k">
                          <td>
                            <div class="form-group-border">
                              <template v-if="v.partman_status === 2">
                                <div class="my-1">
                                  <p class="m-0 fw-700">{{ v.part ? v.part.barcode : '-' }}</p>
                                  <p class="m-0">{{ v.part ? v.part.part_name : '-' }}</p>
                                </div>
                              </template>
                              <div v-else-if="!v.part.id" class="text-center">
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
                          <td align="right">
                            <template v-if="v.partman_status === 2">{{ v.qty }}</template>
                            <input v-else type="number" min="0" step="any" class="form-control text-right" v-model="v.qty" />
                          </td>
                          <td align="right">
                            <template v-if="v.partman_status === 2">
                              <template v-if="v.part">{{ v.part.price | currency }}</template>
                            </template>
                            <money v-else v-model="v.price" class="form-control"></money>
                          </td>
                          <td align="right">
                            <template v-if="v.partman_status === 2">
                              <template v-if="v.part">{{ (v.qty * v.part.price) | currency }}</template>
                            </template>
                            <template v-else>{{ (v.qty * v.price) | currency }}</template>
                          </td>
                          <td align="center">
                            <div class="wo-row-actions">
                              <a class="btn btn-success btn-sm" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="actions.addParts"><i class="fa fa-plus"></i></a>
                              <a v-if="v.partman_status !== 2" class="btn btn-danger btn-sm" href="javascript:void(0)" @click="models.parts.splice(k, 1)"><i class="fa fa-trash"></i></a>
                            </div>
                          </td>
                        </tr>
                      </template>
                      <tr v-else>
                        <td colspan="6" align="center">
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
            </div>
          </div>

          <div class="row-down-calc glass">
            <div class="calc-left">
              <div class="calc-left-item">
                <img class="calc-left-icon" src="/img/icon/finish_flag.png" alt="Estimation Complete" title="Estimation Complete" />
                <span class="calc-left-label text-muted">Est. Complete</span>
                <strong class="calc-left-value text-muted">{{ models.estimation_note || '-' }}</strong>
              </div>
              <div class="calc-left-item">
                <img class="calc-left-icon" src="/img/icon/money.png" alt="Est. Cost" title="Est. Cost" />
                <span class="calc-left-label text-muted">Est. Cost</span>
                <strong class="calc-left-value text-muted">{{ models.estimation_cost | currency }}</strong>
              </div>
            </div>
            <div class="calc-inner">
              <div class="calc-block">
                <span class="calc-row-label">Grand Total</span>
                <span class="calc-row-value">{{ models.grand_total | currency }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- /wo-row-down -->
    </template>
  </div>
</template>

<script>
import VehiclePic from '@/components/vehicle_pic.vue';

export default {
  name: 'FormPartmanDesktop',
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
  data() {
    return {
      showStatusDetail: false,
    };
  },
};
</script>

<style scoped>
/* =============================================================
   KHUSUS PARTMAN2-DESKTOP — pindahan dari <style scoped> partman2.vue
   TIDAK ada yang diubah.
   ============================================================= */
.form-mode .form-control { font-size: 13px; }
@media (min-width: 993px) {
  .form-mode .wo-info-row-up { height: 30%; }
  .form-mode .wo-info-row-down { height: 70%; }
}
.issue-instruction .issue-instr-text {
  min-height: 80px;
  font-size: 13px;
}
.view-wo-2 .row-down-service .stooring-info-box {
  flex: 0 0 auto;
  overflow: visible;
  gap: 6px;
}
.view-wo-2 .row-down-service .warranty-info-box {
  flex: 0 0 auto;
  overflow: visible;
}
.parts-table .form-control { font-size: 14px; padding: 2px 6px; height: 24px; }
.parts-table .part-thumb {
  max-width: 56px;
  max-height: 42px;
  object-fit: cover;
  border-radius: 4px;
}
.wo-row-mid .wo-mid-box { min-height: 120px; }

/* ---------- VEHICLE PIC : disamakan dengan view2-desktop ----------
   Kenapa selector ".form-mode .vehicle-pic"?
   vehicle_pic.vue mendeklarasikan semua variable --veh-* di elemen
   .vehicle-pic -> override HARUS menyasar elemen yang sama.
   Di scoped file ini jadi ".form-mode .vehicle-pic[data-v-xxx]" = 0-3-0
   -> MENANG atas style component ".vehicle-pic[data-v-yyy]" = 0-2-0.
   Nilai di bawah = SAMA PERSIS dengan components/work_order/view2-desktop.vue
   (template partman2-desktop juga read-only tanpa slot, sama seperti view2).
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

  /* ---- VIN + TOMBOL HISTORY ---- */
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
</style>
