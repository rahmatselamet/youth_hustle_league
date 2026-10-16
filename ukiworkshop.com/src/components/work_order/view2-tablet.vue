<template>
  <div class="view-wo-2 wo-r-wrap view-wo-tablet">

    <!-- ============================================================
         1. STATUS ROW (versi TABLET — 3 baris)
           baris atas = status (kiri) | payment (kanan)
           baris 1    = users (kiri) | progress (kanan)
           baris 2    = note | rating | chevron
    ============================================================ -->
    <div class="status-row area-box">

      <!-- ======= BARIS ATAS : STATUS (kiri) | PAYMENT (kanan) =======
           Icon + value (status) di kiri ....... value + Icon (payment) di kanan ======= -->
      <div class="wo-status-row-top mb-2">
        <!-- STATUS : kiri — icon lalu value (sebaris) -->
        <div class="wo-status-head">
          <span class="wo-status-indicator">
            <img
              v-if="statusIcon"
              class="wo-status-icon"
              :src="statusIcon"
              :alt="models.status_display"
              :title="models.status_display"
            />
            <span v-else class="wo-status-spinner"></span>
          </span>
          <span class="wo-status-value">{{ models.status_display }}</span>
        </div>

        <!-- PAYMENT : kanan — value lalu icon (sebaris) -->
        <div class="wo-status-payment">
          <span class="wo-status-pay-value">{{ models.status_payment_display || '-' }}</span>
          <img class="wo-status-pay-icon" src="/img/icon/bill.png" alt="Payment" />
        </div>
      </div>

      <!-- ======= BARIS 1 : USERS (kiri) | PROGRESS (kanan) =======
           Lebar kolom = --wot-status-left-w / --wot-status-right-w ======= -->
      <div class="wo-status-row1" :class="{ 'has-chevron': !models.note && !(models.rating > 0) }">
        <!-- ===== KOLOM KIRI : hanya users ===== -->
        <div class="wo-status-col-left">

          <!-- ATAS : foto SA & Foreman -->
          <div class="wo-status-users">
            <div class="wo-status-user">
              <div class="wo-status-avatar">
                <img
                  v-if="models.created_by && models.created_by.photo"
                  :src="models.created_by.photo"
                  :alt="models.created_by.name"
                />
                <img v-else src="/img/avatars/male.jpeg" alt="Service Advisor" />
              </div>
              <p class="wo-status-user-role">Service Advisor</p>
              <p class="wo-status-user-name">
                {{ (models.created_by && models.created_by.name) ? models.created_by.name : '-' }}
              </p>
            </div>
            <div class="wo-status-user">
              <div class="wo-status-avatar">
                <img
                  v-if="models.karu_detail && models.karu_detail.photo"
                  :src="models.karu_detail.photo"
                  :alt="models.karu_detail.name"
                />
                <img v-else src="/img/avatars/male.jpeg" alt="Foreman" />
              </div>
              <p class="wo-status-user-role">Foreman</p>
              <p class="wo-status-user-name">
                {{ (models.karu_detail && models.karu_detail.name) ? models.karu_detail.name : '-' }}
              </p>
            </div>
          </div>

        </div>

        <!-- ===== KOLOM KANAN : progress ===== -->
        <div class="wo-status-col-right">
          <div class="wo-status-progress">
            <div class="wo-status-percent-row">
              <span class="wo-status-percent">{{ woProgressPercent }} %</span>
            </div>
            <div class="wo-status-track">
              <div class="wo-status-point">
                <span class="wo-status-dot wo-status-dot-start"></span>
                <span class="wo-status-point-label">Pending</span>
              </div>
              <div class="wo-status-bar">
                <div class="wo-status-bar-fill" :style="{ width: woProgressPercent + '%' }"></div>
                <span class="wo-status-mark wo-status-mark-1" title="Checking By Foreman"></span>
                <span class="wo-status-mark wo-status-mark-2" title="Checking By SA"></span>
              </div>
              <div class="wo-status-point">
                <span
                  class="wo-status-dot wo-status-dot-end"
                  :class="{ 'is-done': woProgressLevel >= 8 }"
                ></span>
                <span class="wo-status-point-label">Close</span>
              </div>
            </div>
          </div>
        </div>
        <!-- CHEVRON : hanya muncul di sini kalau TIDAK ada note & TIDAK ada rating -->
        <button
          v-if="!models.note && !(models.rating > 0)"
          type="button"
          class="wo-status-chevron"
          :class="{ 'is-open': showStatusDetail }"
          :title="showStatusDetail ? 'Hide detail' : 'Show detail'"
          @click="showStatusDetail = !showStatusDetail"
        >
          <i class="fa" :class="showStatusDetail ? 'fa-chevron-down' : 'fa-chevron-left'"></i>
        </button>
      </div>

      <!-- ======= BARIS 2 : NOTE | RATING | CHEVRON ======= -->
       <div class="wo-status-row2" v-if="models.note || models.rating > 0">
        <div class="wo-status-note" v-if="models.note">
          <img class="wo-status-note-icon" src="/img/icon/post_it.png" alt="Note to Customer" />
          <div class="wo-status-note-body">
            <span class="wo-status-note-value">{{ models.note }}</span>
          </div>
        </div>
        <div v-if="models.rating > 0" class="wo-rating">
          <star-rating
            v-model="models.rating"
            :increment="0.5"
            :read-only="true"
            :show-rating="false"
            :star-size="16">
          </star-rating>
        </div>
        <button
          type="button"
          class="wo-status-chevron"
          :class="{ 'is-open': showStatusDetail }"
          :title="showStatusDetail ? 'Hide detail' : 'Show detail'"
          @click="showStatusDetail = !showStatusDetail"
        >
          <i class="fa" :class="showStatusDetail ? 'fa-chevron-down' : 'fa-chevron-left'"></i>
        </button>
      </div>
      <!-- BADGE RETURN (pindahan dari info-3) : di bawah wo-status-row2 -->
      <div v-if="models.wo_return_number" class="badge badge-warning wo-status-return">
        Return : {{ models.wo_return_number }}
      </div>

      <!-- alasan cancel (kondisional) -->
      <p class="wo-status-cancel" v-if="models.status === 'cancel'">
        {{ models.cancel_reason || '-' }}
      </p>

      <!-- area detail (muncul saat chevron diklik) -->
      <div class="wo-status-detail" v-if="showStatusDetail">
        <div class="wo-status-detail-item">
          <span class="wo-status-detail-label">Checklist</span>
          <a
            href="javascript:void(0);"
            class="wo-status-detail-value is-link"
            :class="models.status_unit_checklist === 'done' ? 'text-success' : ''"
            title="Open Unit Checklist"
            @click="$emit('openUnitChecklist')"
          >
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
         2. BARIS INFO : info-1 | info-2 | info-3 (ala estimation tablet)
    ============================================================ -->
    <div class="wot-row1">
      <div class="info-1">
        <div class="area-box area-box-type">
          <div class="type-badge">
            <span class="type-abbr-info1">{{ typeAbbr }}</span>
            <span class="type-full-info1">{{ models.type }}</span>
          </div>
        </div>
      </div>
      <div class="info-2">
        <div class="area-box area-box-type">
          <div class="type-badge">
            <span class="type-full-info2"><i class="fa fa-user"></i> Estimator</span>
            <span class="type-abbr-info2">{{ estimatorName }}</span>
          </div>
        </div>
      </div>
      <div class="info-3">
        <div class="area-box info-3-rows">
          <!-- BARIS ATAS : No (kiri) | judul halaman (kanan) -->
          <div class="info-3-row">
            <div class="info-3-left">
              <div class="badge badge-primary info-3-no">{{ models.no }}</div>
            </div>
            <div class="info-3-right">
              <div class="area-title-info-3">{{ $route.meta.label }}</div>
            </div>
          </div>
          <!-- BARIS BAWAH : Date of Receive Car (kiri) | WO Date + Expire Date (kanan) -->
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

    <!-- ============================================================
         3. VEHICLE PIC (60%) | ENGINE (40%)
    ============================================================ -->
    <div class="wot-row2">
      <vehicle-pic :models="models" @open-history="openVehicleHistoryModal" />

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
    </div>

    <!-- ============================================================
         4. CUSTOMER (info-5, full width)
    ============================================================ -->
    <div class="info-5">
      <div
        class="area-box area-box-info-5"
        :style="{ backgroundImage: 'url(' + cloudBackground + ')' }"
      >
        <div class="wo-info5-weather">
          <img :src="weatherIcon" alt="Weather" />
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

    <!-- ============================================================
         5. ISSUE INFORMATION (+ Instruction)
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Issue Information</h6>
      <div class="table-responsive">
        <table class="table b-table table-striped issue-table">
          <thead>
            <tr>
              <th width="65%">Issue</th>
              <th width="35%">Status</th>
            </tr>
          </thead>
          <tbody>
            <template v-if="(models.complaints || []).length > 0">
              <tr v-for="(v,k) in models.complaints" :key="'iss'+k">
                <td>{{ v.complaint }}</td>
                <td>
                  <button
                    v-if="canCheckComplaint(v)"
                    type="button"
                    class="btn btn-success btn-sm"
                    title="Complete"
                    @click="$emit('completeCheckingComplaint', v.id)"
                  >
                    <i class="fa fa-check"></i>
                  </button>
                  <span
                    v-else
                    :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-info')"
                  >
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
      <div class="wo-r-instr">
        <h6 class="area-title">Instruction</h6>
        <div class="wo-r-instr-text">{{ models.instruction || "-" }}</div>
      </div>
    </div>

    <!-- ============================================================
         6. MECHANICS (desain SAMA dengan desktop, full width)
    ============================================================ -->
    <div class="area-box">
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
            <tr
              v-for="(g, gi) in mechanicGroups"
              :key="'mec' + gi"
              :class="role === 'mechanic' ? (user_id == g.mechanic_id ? 'enable' : 'disable') : 'enable'"
            >
              <td class="wo-mec-td-profile">
                <div class="wo-mec-profile">
                  <div class="wo-mec-avatar">
                    <img
                      v-if="g.mechanic && g.mechanic.photo"
                      :src="g.mechanic.photo"
                      :alt="g.mechanic.name"
                    />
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
                  <div
                    class="wo-mec-service"
                    :class="'is-' + (v.status || '')"
                    v-for="(v, si) in g.items"
                    :key="'svc' + gi + '-' + si"
                  >
                    <div class="wo-mec-svc-top">
                      <div class="wo-mec-svc-info">
                        <p class="wo-mec-svc-name" v-if="v.work_order_service.service_detail">
                          {{ v.work_order_service.service_detail.service_name }}
                        </p>
                        <div class="wo-muted-small" v-if="v.work_order_service.note">
                          {{ v.work_order_service.note }}
                        </div>
                        <div
                          class="wo-muted-small"
                          v-if="v.work_order_service.service_detail && v.work_order_service.service_detail.other_name"
                        >
                          {{ v.work_order_service.service_detail.other_name }}
                        </div>
                      </div>
                      <div class="wo-mec-svc-meta">
                        <span :class="'badge ' + mechanicBadgeClass(v.status)">
                          {{ v.status_display }}
                        </span>
                      </div>
                    </div>

                    <div class="wo-mec-track-wrap">
                      <div class="wo-mec-time-row" v-if="v.time_display">
                        <span class="wo-mec-time">{{ v.time_display }}</span>
                      </div>
                      <div class="wo-mec-track">
                        <img class="wo-mec-pin" src="/img/icon/gears.png" alt="Start" :title="pinStartTitle(v)" />
                        <div class="wo-mec-bar">
                          <div class="wo-mec-bar-fill"></div>
                        </div>
                        <img class="wo-mec-pin" src="/img/icon/vehicle_check.png" alt="Finish" :title="pinFinishTitle(v)" />
                      </div>
                      <div class="wo-mec-stall-row">
                        <div class="wo-mec-foot-left">
                          <template v-if="models.status !== 'cancel' && role === 'mechanic' && user_id == v.mechanic_id">
                            <button
                              v-if="v.status === 'waiting_queue' || v.status === 'pause_progress'"
                              type="button"
                              class="btn btn-success btn-sm"
                              title="Start"
                              @click="$emit('startProgress', v.id)"
                            >
                              <i class="fa fa-play"></i>
                            </button>
                            <button
                              v-if="v.status === 'on_progress'"
                              type="button"
                              class="btn btn-warning btn-sm"
                              title="Pause"
                              @click="$emit('pauseProgress', v.id)"
                            >
                              <i class="fa fa-pause"></i>
                            </button>
                          </template>
                        </div>
                        <div class="wo-mec-stall">
                          <img class="wo-mec-stall-icon" src="/img/icon/lift.png" alt="Stall" />
                          <span class="wo-mec-stall-name">{{ (v.stall && v.stall.name) ? v.stall.name : '-' }}</span>
                        </div>
                        <div class="wo-mec-foot-right">
                          <template v-if="models.status !== 'cancel' && role === 'mechanic' && user_id == v.mechanic_id">
                            <button
                              v-if="v.status === 'on_progress' || v.status === 'pause_progress'"
                              type="button"
                              class="btn btn-danger btn-sm"
                              title="Finish"
                              @click="$emit('finishProgress', v.id)"
                            >
                              <i class="fa fa-stop"></i>
                            </button>
                          </template>
                        </div>
                      </div>
                    </div>

                    <div class="wo-mec-actions" v-if="models.status !== 'cancel' && role === 'foreman'">
                      <button
                        v-if="role === 'foreman'
                          && models.status === 'checking_karu'
                          && (
                            (models.wo_return_number && (models.complaints || []).length === 0)
                            || models.status_complaints === 'done'
                          )
                          && v.status === 'finish'"
                        type="button"
                        class="btn btn-success btn-sm"
                        title="Complete"
                        @click="$emit('openModalActionProgress', v.id)"
                      >
                        <i class="fa fa-check"></i>
                      </button>
                      <button
                        v-if="role === 'foreman' && models.status === 'on_progress' && models.wo_return_number"
                        type="button"
                        class="btn btn-warning btn-sm"
                        title="Reopen Mechanic"
                        @click="$emit('reOpenMechanic', v.id)"
                      >
                        <i class="fa fa-undo"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
            <tr v-if="mechanicGroups.length === 0">
              <td colspan="2" align="center">No Data Available</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ============================================================
         7. FOREMAN'S REQUEST (desain SAMA dengan desktop)
    ============================================================ -->
    <div class="area-box">
      <div class="wo-mid-head">
        <h6 class="area-title">Foreman's Request</h6>
        <button
          v-if="canAddRequest"
          type="button"
          class="btn btn-success btn-sm"
          @click="$emit('addRequest')"
        >
          <i class="fa fa-plus mr-2"></i>
          Request
        </button>
      </div>
      <div class="table-responsive">
        <table class="table b-table table-striped wo-mid-table">
          <thead>
            <tr>
              <th width="13%">Type</th>
              <th width="38%">Request</th>
              <th width="20%">Image</th>
              <th width="14%">Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <template v-if="(models.requests || []).length > 0">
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
                  <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : ((v.status === 'reject' || v.status === 'cancel') ? 'badge-danger' : 'badge-info'))">
                    {{ v.status }}
                  </span>
                </td>
                <td>
                  <div class="wo-mid-actions">
                    <template v-if="role === 'service_advisor' && models.status !== 'cancel' && models.status !== 'close'">
                      <button
                        v-if="v.status === 'open'"
                        type="button"
                        class="btn btn-danger btn-sm"
                        title="Reject"
                        @click="onRejectRequest(v)"
                      >
                        <i class="fa fa-times"></i>
                      </button>
                      <b-form-checkbox
                        :checked="v.status === 'done'"
                        switch
                        :value="true"
                        :unchecked-value="false"
                        @change="onToggleRequestStatus(v)"
                      >
                        <span v-if="v.status === 'done'"><i class="fa fa-check text-success"></i></span>
                        <span v-else-if="v.status === 'reject'"><i class="fa fa-times text-danger"></i></span>
                      </b-form-checkbox>
                    </template>
                    <template v-if="role === 'foreman' && v.status === 'open' && models.status !== 'cancel'">
                      <button type="button" class="btn btn-primary btn-sm" title="Edit" @click="$emit('editRequest', v)">
                        <i class="fa fa-pencil"></i>
                      </button>
                      <button type="button" class="btn btn-danger btn-sm" title="Delete" @click="$emit('deleteRequest', v.id)">
                        <i class="fa fa-trash"></i>
                      </button>
                    </template>
                  </div>
                </td>
              </tr>
            </template>
            <tr v-else>
              <td colspan="5" align="center">No Data Available</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ============================================================
         9. STOORING INFORMATION (khusus tipe Stooring — sama desktop)
    ============================================================ -->
    <div class="area-box stooring-info-box" v-if="models.type === 'Stooring' && models.stooring_detail">
      <h6 class="area-title">Stooring Information</h6>
      <div class="wo-st-top">
        <div class="wo-st-distance">{{ models.stooring_detail.distance }} Km</div>
        <div class="wo-st-track">
          <span class="wo-st-node"></span>
          <div class="wo-st-bar">
            <div class="wo-st-bar-fill"></div>
          </div>
          <i
            class="fa fa-map-marker text-danger wo-st-pin"
            :class="{ 'is-empty': !(models.stooring_detail && models.stooring_detail.maps) }"
            :title="(models.stooring_detail && models.stooring_detail.maps) ? 'Open Location' : 'No maps link'"
            @click="openStooringMaps"
          ></i>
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
            <img v-if="stooringVisitIcon" :src="stooringVisitIcon" alt="Visit By" />
            <i v-else class="fa fa-truck"></i>
          </div>
          <div class="wo-st-info">
            <p class="wo-st-title">Visit By</p>
            <p class="wo-st-value">{{ models.stooring_detail.visit_by }}</p>
          </div>
        </div>
        <div class="wo-st-cost parts-footer-left" style="font-size: 16px">
          <i class="fa fa-money"></i>
          <span>Stooring Est.</span>
          <strong style="font-size: 16px">{{ models.stooring_detail.estimation_cost | currency }}</strong>
        </div>
      </div>
    </div>

    <!-- ============================================================
         10. WARRANTY INFORMATION (khusus tipe Warranty — sama desktop)
    ============================================================ -->
    <div
      class="area-box warranty-info-box"
      v-if="['Warranty', 'Warranty Claim'].includes(models.type)"
    >
      <h6 class="area-title" style="padding-bottom: 0;">Warranty Information</h6>
      <div class="wo-wr-top">
        <div class="wo-wr-approval">
          <span class="wo-wr-approval-label">Approval Process</span>
          <span class="wo-wr-approval-value">{{ warrantyProgress }}%</span>
        </div>
        <div class="wo-wr-bar">
          <div
            class="wo-wr-bar-fill"
            :style="{ width: warrantyProgress + '%', background: warrantyBarGradient }"
          ></div>
        </div>
        <div class="wo-wr-dots">
          <div class="wo-wr-dot-col" v-for="(step, i) in warrantySteps" :key="'dt' + i">
            <span class="wo-wr-dot" :class="{ 'is-done': step.done }" :title="step.label">
              <i class="fa fa-check"></i>
            </span>
          </div>
        </div>
        <div class="wo-wr-labels">
          <div class="wo-wr-label-col" v-for="(step, i) in warrantySteps" :key="'lb' + i">
            <span class="wo-wr-label-text" :class="{ 'is-done': step.done }" style="font-size: 13px;">
              {{ step.label }}
            </span>
            <a
              v-if="step.done"
              :href="step.file"
              target="_blank"
              class="wo-wr-file-link"
              :title="'Open ' + step.label"
            >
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
        <label
          v-if="role === 'admin'"
          class="wo-wr-upload"
          :title="models.dpc ? 'Replace DPC File' : 'Upload DPC File'"
        >
          <img class="wo-wr-upload-icon" src="/img/icon/clip.png" alt="Upload DPC" />
          <span class="wo-wr-upload-text">DPC</span>
          <input type="file" class="wo-wr-upload-input" v-on:change="uploadDpc" />
        </label>
      </div>
    </div>

    <!-- ============================================================
         8. SERVICE INFORMATION (tabel WO lengkap, desain sama desktop)
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Service Information</h6>
      <div class="table-responsive">
        <table class="table b-table table-striped service-table">
          <thead>
            <tr>
              <th width="45%">Service</th>
              <th width="30%">Price</th>
              <th class="text-center" width="15%">Action</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <template v-if="(models.services || []).length > 0">
              <template v-for="(v,k) in models.services">
                <tr :key="'svc'+k">
                  <td>
                    <template v-if="v.service_detail">
                      <p class="m-0 fw-700">{{ v.service_detail.code }}</p>
                      <p class="m-0 fw-500">{{ v.service_detail.service_name }}</p>
                      <div class="wo-muted-small">{{ v.service_detail.other_name }}</div>
                      <i class="fa fa-clock-o mr-1"></i> <b>{{ v.service_detail.service_time }} Hours</b>
                      <div v-if="v.outcome_number" class="wo-muted-small">
                        Outcome No: <b>{{ v.outcome_number }}</b>
                      </div>
                      <div v-if="v.service_detail.other_information" class="wo-muted-small">
                        {{ v.service_detail.other_information }}
                      </div>
                      <span class="text-muted mt-2" v-if="v.reason && v.reason.trim() !== ''">
                        <b><br>Reason price under database :</b><br>{{ v.reason }}
                      </span>
                    </template>
                  </td>
                  <td>
                    {{ v.service_price | currency }}
                    <span>
                      <template v-if="v.discounts && v.discounts.length > 0 && (v.service_price >= (v.service_detail ? v.service_detail.price : 0))">
                        <div
                          v-for="(d, i) in v.discounts"
                          :key="'sd'+i"
                          class="text-success"
                          style="font-size:12px;"
                        >
                          <template v-if="d.discount_type === 'percent'">
                            {{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i> |
                            {{ (v.service_price - (v.service_price * d.value / 100)) | currency }}
                          </template>
                          <template v-else-if="d.discount_type === 'nominal'">
                            <i class="fa fa-money mr-1"></i> {{ d.value | currency }} |
                            {{ (v.service_price - d.value) | currency }}
                          </template>
                          <template v-else>{{ d.value }}</template>
                          <template v-if="d.terms_cond">
                            <div class="text-muted" style="font-size:11px;">
                              <b>Terms:</b> {{ d.terms_cond }}
                            </div>
                          </template>
                        </div>
                      </template>
                    </span>
                    <div
                      v-if="v.service_detail && Number(v.service_price) < Number(v.service_detail.price)"
                      class="wo-muted-small text-danger"
                    >
                      Price under database ({{ v.service_detail.price | currency }})
                    </div>
                    <div v-if="models.type === 'Stooring' && v.service_detail" class="wo-onloc">
                      <span class="wo-onloc-label">On Loc</span>
                      <b-form-checkbox v-model="v.on_loc" switch :disabled="!canEditOnLoc"></b-form-checkbox>
                    </div>
                  </td>
                  <td align="center">
                    <template v-if="models.status !== 'cancel'">
                      <span :class="'badge ' + (v.is_done ? 'badge-success' : 'badge-info')">
                        {{ v.is_done ? 'Done' : 'Open' }}
                      </span>
                    </template>
                    <span v-else class="badge badge-danger">cancel</span>
                  </td>
                  <td>
                    <div class="wo-row-actions" v-if="models.status !== 'cancel'">
                      <button
                        v-if="role === 'foreman' && models.status === 'on_progress' && models.status_unit_checklist === 'done' && !v.is_finish"
                        type="button"
                        class="btn btn-success btn-sm"
                        title="Assign Mechanics"
                        @click="$emit('openFormAssignMechanics', v)"
                      >
                        <i class="fa fa-users"></i>
                      </button>
                      <button
                        v-if="role === 'service_advisor' && models.status !== 'pending' && models.status !== 'close' && !models.wo_return_number"
                        type="button"
                        class="btn btn-danger btn-sm"
                        title="Cancel"
                        @click="$emit('deleteService', v.id)"
                      >
                        <i class="fa fa-trash"></i>
                      </button>
                    </div>
                  </td>
                </tr>
                <tr :key="'note' + k" class="wo-advice-row">
                  <td colspan="3" class="no-border py-0">
                    <img
                      class="wo-advice-icon"
                      src="/img/icon/sticky_notes.png"
                      alt="Note to Customer"
                      title="Note to Customer"
                    /> : {{ v.advice || "-" }}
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
      <!-- FOOTER : Est. Time (kiri) + Total Service & disc (kanan) -->
      <div class="service-footer">
        <div class="service-footer-left text-muted">
          <img
            class="wo-est-time-icon"
            src="/img/icon/hourglass.png"
            alt="Est. Time"
            title="Est. Time"
          />
          <span>Est. Time</span>
          <strong>{{ Number(models.estimation_time || 0).toFixed(3) }} Hour</strong>
        </div>
        <div class="service-footer-right">
          <div class="service-total">
            Total Service : <strong>{{ models.total_service | currency }}</strong>
          </div>
          <div v-if="hasAnyServiceDiscount">
            <div
              v-for="(opt, idx) in serviceDiscountOptions"
              :key="'sdo'+idx"
              class="text-success"
              style="font-size:12px;"
            >
              - w/ disc : {{ opt | currency }}
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ============================================================
         11. CUSTOMER ORDER PART (hanya kalau ada)
    ============================================================ -->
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
                <span
                  :class="{
                    'badge badge-success': item.available_stock === 'ready stock',
                    'badge badge-info': item.available_stock === 'limited stock',
                    'badge badge-danger': item.available_stock === 'out of stock'
                  }"
                >{{ item.available_stock }}</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ============================================================
         12. PARTS INFORMATION (tabel WO lengkap + Used Part)
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Parts Information</h6>
      <div class="table-responsive">
        <table class="table b-table table-striped parts-table">
          <thead>
            <tr>
              <th class="text-left" width="39%">Part</th>
              <th class="text-right" width="10%">Qty</th>
              <th class="text-right" width="13%">Price</th>
              <th class="text-right" width="13%">Total</th>
              <th class="text-center" width="25%">Cust. Approve</th>
            </tr>
          </thead>
          <tbody>
            <template v-if="(models.parts || []).length > 0">
              <tr v-for="(v,k) in models.parts" :key="'prt'+k">
                <td>
                  <div class="wo-part-cell">
                    <img
                      v-if="v.part_detail && v.part_detail.photo"
                      class="part-thumb mr-2"
                      :src="v.part_detail.photo"
                      alt="Part"
                    />
                    <div class="wo-part-info">
                      <p class="m-0 fw-700">{{ v.part_detail ? v.part_detail.barcode : '-' }}</p>
                      <p class="m-0">{{ v.part_detail ? v.part_detail.part_name : '-' }}</p>
                      <div v-if="v.pickup_by" class="wo-muted-small">
                        <b>Pickup By</b>: {{ v.pickup_by.name }}
                      </div>
                    </div>
                  </div>
                </td>
                <td align="right">{{ v.qty }}</td>
                <td align="right">{{ v.price | currency }}</td>
                <td align="right">{{ (v.qty * v.price) | currency }}</td>
                <td>
                  <div class="wo-approve-cell">
                    <button
                      v-if="role === 'service_advisor' && models.status !== 'pending' && models.status !== 'close' && models.status !== 'cancel' && !models.wo_return_number"
                      type="button"
                      class="btn btn-danger btn-sm"
                      title="Cancel"
                      @click="$emit('deletePart', v.id)"
                    >
                      <i class="fa fa-trash"></i>
                    </button>
                    <b-form-checkbox
                      v-if="role === 'service_advisor' && models.status !== 'pending' && models.status !== 'close' && models.status !== 'cancel' && !models.wo_return_number"
                      :checked="v.cust_approve"
                      switch
                      @change="toggleCustApprove(v)"
                    >
                      {{ v.cust_approve ? 'Approved' : 'Hold' }}
                    </b-form-checkbox>
                    <span v-else :class="v.cust_approve ? 'badge badge-success' : 'badge badge-muted'">
                      {{ v.cust_approve ? 'Approved' : 'Hold' }}
                    </span>
                  </div>
                </td>
              </tr>
            </template>
            <tr v-else>
              <td colspan="5" align="center">No Data Available</td>
            </tr>
          </tbody>
        </table>
      </div>
      <!-- FOOTER PARTS : Used Part (khas WO) + Total Parts -->
      <div class="parts-footer">
        <div class="wo-used-part">
          <img
            class="wo-used-icon"
            src="/img/icon/folder.png"
            alt="Used Part Image"
            title="Used Part Image"
          />
          <span class="wo-used-label text-muted">Used Part :</span>
          <input
            v-if="role === 'foreman' && models.status === 'checking_karu'"
            type="file"
            class="wo-used-input"
            accept="image/png, image/gif, image/jpeg, image/jpg"
            v-on:change="uploadSecondPart"
          />
          <a v-if="models.files" :href="models.files" target="_blank" class="wo-used-link">
            <i class="fa fa-external-link mr-1"></i>Open File
          </a>
          <span
            v-else-if="!(role === 'foreman' && models.status === 'checking_karu')"
            class="wo-used-empty text-muted"
          >No file Uploaded</span>
        </div>
        <div class="parts-footer-right">
          Total Parts : <strong>{{ models.total_part | currency }}</strong>
        </div>
      </div>
    </div>

    <!-- ============================================================
         13. ESTIMATION : Est. Complete + Est. Cost (Est. Time -> service footer)
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Estimation</h6>
      <div class="wo-r-est-row">
        <span class="wo-r-est-label">
          <img class="wo-r-est-icon" src="/img/icon/finish_flag.png" alt="Est. Complete" title="Est. Complete" />
          Est. Complete
        </span>
        <b>{{ models.estimation_note || '-' }}</b>
      </div>
      <div class="wo-r-est-row">
        <span class="wo-r-est-label">
          <img class="wo-r-est-icon" src="/img/icon/money.png" alt="Est. Cost" title="Est. Cost" />
          Est. Cost
        </span>
        <b>{{ models.estimation_cost | currency }}</b>
      </div>
    </div>

    <!-- ============================================================
         14. CALCULATION (ala estimation tablet)
    ============================================================ -->
    <div class="area-box">
      <h6 class="area-title">Calculation</h6>
      <div class="wo-r-calc-row">
        <span>Total Service</span>
        <div class="wo-r-calc-val">
          <b>{{ models.total_service | currency }}</b>
          <div v-if="hasAnyServiceDiscount" class="wo-r-calc-disc">
            <div v-for="(opt, idx) in serviceDiscountOptions" :key="'tsdo'+idx" class="text-success">
              - w/ disc : {{ opt | currency }}
            </div>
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
        <div v-for="(opt, idx) in grandTotalDiscountOptions" :key="'gd'+idx" class="text-success">
          - w/ disc : {{ opt | currency }}
        </div>
      </div>
    </div>

  </div>
</template>

<script>
import woView2 from './view2-mixin.js';

/* Logika (props / data / watch / computed / methods) ada di view2-mixin.js
   -> template di atas TIDAK memanggil helper apa pun, semuanya langsung. */
export default {
  name: 'ViewWoTablet',
  mixins: [woView2],
}
</script>

<style scoped>
/* =============================================================
   KHUSUS TABLET (541 - 1032px) — halaman view WORK ORDER
   -------------------------------------------------------------
   Root    : .view-wo-2 (aturan global WO tetap berlaku)
           + .wo-r-wrap (gaya responsif global)
           + .view-wo-tablet (knob khusus halaman INI)
   Section khas WO (status-row, mechanics, request, stooring,
   warranty, COP, parts) memakai class desktop APA ADANYA —
   hanya ukuran yang di-override di bawah ini.
   ============================================================= */

/* =============================================================
   VARIABEL HALAMAN — kalau mau adjust, ubah cukup di sini saja
   ============================================================= */
.view-wo-tablet {
  --wot-row1-info1: 15%;        /* lebar info-1 (type)             */
  --wot-row1-info2: 15%;        /* lebar info-2 (estimator)        */
  --wot-row1-info3: 70%;        /* lebar info-3 (no + tanggal)     */
  --wot-row1-height: auto;      /* tinggi baris 1 (auto = ikut isi)*/
  --wot-row2-pic: 55%;          /* lebar vehicle pic               */
  --wot-row2-engine: 45%;       /* lebar info-4 (engine)           */
  --wot-row2-height: 280px;     /* tinggi minimum baris 2          */
  --wot-engine-grid-left: 48%;  /* posisi teks engine dari kiri box*/
  --wot-cust-height: 240px;     /* tinggi box customer             */

  /* ---- gaya global (wo-r-*) : nilai tablet (= default global) ---- */
  --wo-r-gap: 12px;
  --wo-r-pad: 12px 14px;
  --wo-r-sub-size: 11px;
  --wo-r-grand-size: 18px;
  --wo-r-grand-border: 3px;
  --wo-r-disc-size: 12px;
}

/* =============================================================
   VehiclePic — nilai tablet (sama seperti estimation tablet)
   ============================================================= */
.view-wo-tablet .vehicle-pic {
  --veh-img-h: 160px;          /* tinggi gambar */
  --veh-img-out: 0.6;
  --veh-img-maxw: 88%;
  --veh-noicon-size: 22px;
  --veh-noicon-font: 12px;
  --veh-flow-gap: 5px;
  --veh-flow-pad-under: 0px;
  --veh-flow-pad-x: 15px;
  --veh-flow-pad-bottom: 12px;
  --veh-card-h: 280px;         /* tinggi kartu (patok) */
  --veh-plate-min-w: 45%;
  --veh-plate-pad: 4px 14px;
  --veh-plate-mt: 2px;
  --veh-nopol-size: 14px;
  --veh-stnk-size: 9px;
  --veh-odo-icon: 22px;
  --veh-odo-size: 16px;
  --veh-brand-size: 17px;
  --veh-color-size: 13px;
  --veh-color-icon: 13px;
  --veh-vin-icon: 22px;
  --veh-vin-val-size: 14px;
  --veh-hist-icon: 20px;
}

/* =============================================================
   STATUS ROW (TABLET) — DESAIN BARU
     BARIS ATAS = status (kiri) | payment (kanan)
     BARIS 1    = KIRI (users) | KANAN (progress)
     BARIS 2    = note | rating | chevron
   LEBAR kolom & SEMUA ukuran bisa di-adjust lewat variabel di bawah.
   ============================================================= */
.view-wo-tablet .status-row {
  /* ---------- LEBAR 2 KOLOM (baris 1) ---------- */
  --wot-status-left-w: 30%;       /* lebar kolom kiri (users + status/payment) */
  --wot-status-right-w: 70%;      /* lebar kolom kanan (progress)              */
  --wot-status-col-gap: 0px;     /* jarak kolom kiri <-> kanan                */

  /* ---------- BARIS ATAS : status (kiri) | payment (kanan) ---------- */
  --wot-top-gap: 12px;                /* jarak status <-> payment (baris atas) */
  --wot-status-indicator-size: 32px;  /* diameter icon/spinner status*/
  --wot-status-value-size: 18px;      /* tulisan nama status        */
  --wot-status-head-gap: 8px;         /* jarak icon -> value (status, sebaris) */
  --wot-status-pay-icon-size: 32px;   /* ukuran icon payment        */
  --wot-status-pay-value-size: 18px;  /* tulisan nilai payment      */
  --wot-status-pay-gap: 8px;          /* jarak value -> icon (payment, sebaris) */

  /* ---------- override variabel global (ramping untuk tablet) ---------- */
  --wo-status-gap: 8px;              /* jarak antar blok/baris */
  --wo-status-avatar-size: 38px;     /* diameter foto SA & Foreman */
  --wo-status-user-width: 100px;      /* lebar tiap blok user */
  --wo-status-percent-size: 24px;    /* tulisan persen */
  --wo-status-bar-height: 12px;      /* tebal progress bar */
  --wo-status-bar-min-width: 120px;  /* lebar minimum bar */
  --wo-status-track-gap: 12px;       /* jarak kiri/kanan area progress */
  --wo-status-dot-size: 14px;        /* diameter titik Pending/Close */
  --wo-status-dot-gap: 10px;         /* jarak titik ke bar */
  --wo-status-note-max-height: 48px; /* batas tinggi isi note */
}

/* ---------- BARIS 1 : 2 kolom sebaris ---------- */
.view-wo-tablet .wo-status-row1 {
  display: flex;
  flex-direction: row;
  align-items: stretch;
  flex-wrap: nowrap;
  gap: var(--wot-status-col-gap, 16px);
  width: 100%;
  box-sizing: border-box;
}
/* KOLOM KIRI : hanya users (status/payment sudah pindah ke BARIS ATAS) */
.view-wo-tablet .wo-status-row1 .wo-status-col-left {
  flex: 0 0 var(--wot-status-left-w, 46%);
  min-width: 0;
  display: flex;
  flex-direction: column;
  justify-content: center;
}
/* KOLOM KANAN : progress */
.view-wo-tablet .wo-status-row1 .wo-status-col-right {
  flex: 0 0 var(--wot-status-right-w, 54%);
  min-width: 0;
  display: flex;
  align-items: center;
}

/* ---------- KIRI ATAS : users (avatar TETAP sejajar walau nama panjang) ---------- */
.view-wo-tablet .wo-status-row1 .wo-status-users {
  flex: 0 0 auto;               /* menimpa flex:1 1 100% media max-992 */
  align-items: flex-start;      /* kedua kolom mulai dari ATAS -> avatar sejajar;
                                   nama panjang -> TEKS turun, avatar TIDAK ikut geser */
  justify-content: flex-start;
  width: 100%;
  gap: 10px;
}
.view-wo-tablet .wo-status-row1 .wo-status-user {
  width: var(--wo-status-user-width, 78px);
}

/* ---------- BARIS ATAS : STATUS (kiri) | PAYMENT (kanan) — sebaris ----------
   status = icon lalu value ; payment = value lalu icon (dipojokkan ke kanan) */
.view-wo-tablet .wo-status-row-top {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: var(--wot-top-gap, 12px);
  width: 100%;
  box-sizing: border-box;
}
/* STATUS : icon lalu value (kiri) */
.view-wo-tablet .wo-status-row-top .wo-status-head {
  flex: 0 0 auto;               /* menimpa media max-992 */
  flex-direction: row;
  align-items: center;
  justify-content: flex-start;
  gap: var(--wot-status-head-gap, 8px);
  min-width: 0;
}
.view-wo-tablet .wo-status-row-top .wo-status-indicator {
  width: var(--wot-status-indicator-size, 40px);
  height: var(--wot-status-indicator-size, 40px);
}
.view-wo-tablet .wo-status-row-top .wo-status-value {
  font-size: var(--wot-status-value-size, 15px);
  text-align: left;
  white-space: nowrap;
}
/* PAYMENT : value lalu icon (kanan) */
.view-wo-tablet .wo-status-row-top .wo-status-payment {
  flex: 0 0 auto;
  flex-direction: row;
  align-items: center;
  justify-content: flex-end;
  gap: var(--wot-status-pay-gap, 8px);
  margin-bottom: 0;
  padding: 0;
}
.view-wo-tablet .wo-status-row-top .wo-status-pay-icon {
  width: var(--wot-status-pay-icon-size, 28px);
  height: var(--wot-status-pay-icon-size, 28px);
}
.view-wo-tablet .wo-status-row-top .wo-status-pay-value {
  font-size: var(--wot-status-pay-value-size, 14px);
  text-align: right;
  white-space: nowrap;
}

/* ---------- KANAN : progress (memenuhi kolom) ---------- */
.view-wo-tablet .wo-status-row1 .wo-status-col-right .wo-status-progress {
  flex: 1 1 auto;
  width: 100%;
  min-width: 0;
}

/* ---------- BARIS 2 : note | rating | chevron ---------- */
.view-wo-tablet .wo-status-row2 {
  display: flex;
  flex-direction: row;
  flex-wrap: wrap;
  align-items: center;
  gap: 12px;
  width: 100%;
  box-sizing: border-box;
}
.view-wo-tablet .wo-status-row2 .wo-status-note {
  flex: 1 1 auto;
  width: auto;                  /* menimpa width:100% global -> sebaris dgn rating/chevron */
  min-width: 0;
}
.view-wo-tablet .wo-status-row2 .wo-rating {
  flex: 0 0 auto;
  margin-top: 0;
  line-height: 1;
}
/* chevron : SELALU nempel tepi KANAN wo-status-row2 (walau rating tidak ada) */
.view-wo-tablet .wo-status-row2 .wo-status-chevron {
  flex: 0 0 auto;
  margin-left: auto;
}   

/* ---------- AREA DETAIL : RATA KANAN (menimpa flex-start media max-992) ---------- */
.view-wo-tablet .status-row .wo-status-detail {
  justify-content: flex-end;
}

/* =============================================================
   BARIS INFO 1 : info-1 | info-2 | info-3
   (media global max-992 mengubah jadi 100% -> dikembalikan ke %)
   ============================================================= */
.wot-row1 {
  display: flex;
  flex-direction: row;
  align-items: stretch;
  gap: 2px;
  width: 100%;
  height: var(--wot-row1-height, auto);
  box-sizing: border-box;
}
.view-wo-tablet .wot-row1 .info-1 { width: var(--wot-row1-info1, 15%); padding: 0 6px 0 0; }
.view-wo-tablet .wot-row1 .info-2 { width: var(--wot-row1-info2, 15%); padding: 0 6px; }
.view-wo-tablet .wot-row1 .info-3 { width: var(--wot-row1-info3, 70%); padding: 0 0 0 6px; }

/* isi info-3 dirapatkan supaya tidak keluar box */
.view-wo-tablet .wot-row1 .info-3 .area-box { padding: 8px 12px; overflow: hidden; }
.view-wo-tablet .wot-row1 .info-3 .info-3-left { gap: 4px; }
.view-wo-tablet .wot-row1 .info-3 .info-3-no { font-size: 20px; }
.view-wo-tablet .wot-row1 .info-3 .info-3-date-title { font-size: 9px; margin: 0; }
.view-wo-tablet .wot-row1 .info-3 .info-3-date-val { font-size: 13px; }
.view-wo-tablet .wot-row1 .info-3 .info-3-right { padding: 0; gap: 2px; }
.view-wo-tablet .wot-row1 .info-3 .area-title-info-3 { font-size: 20px; line-height: 1.2; }
.view-wo-tablet .wot-row1 .info-3 .group-item .input-title { font-size: 10px; line-height: 1.1; margin: 0; }
.view-wo-tablet .wot-row1 .info-3 .group-item > p:not(.input-title) { font-size: 13px; line-height: 1.2; margin: 0; }
.view-wo-tablet .wot-row1 .info-3 .separator { padding: 0 8px; }
/* badge Return (sekarang ada di status-row) */
.view-wo-tablet .wo-status-return { font-size: 11px; }
.view-wo-tablet .wot-row1 .info-3 .info-3-rows { gap: 4px; }
/* chevron di baris 1 (saat tidak ada note & rating) */
.view-wo-tablet .wo-status-row1.has-chevron .wo-status-col-right {
  flex: 1 1 0;              /* menimpa 0 0 70% : progress + chevron sharing sisa lebar */
  min-width: 0;
}
.view-wo-tablet .wo-status-row1 .wo-status-chevron {
  flex: 0 0 auto;
  align-self: center;
  margin-left: auto;
}
/* rating & chevron di baris 2 : tetap di posisinya */
.view-wo-tablet .wo-status-row2 .wo-rating { white-space: nowrap; }

/* =============================================================
   BARIS INFO 2 : vehicle pic (55%) | engine (45%)
   ============================================================= */
.wot-row2 {
  display: flex;
  flex-direction: row;
  align-items: stretch;
  gap: 12px;
  width: 100%;
  min-height: var(--wot-row2-height, 280px);
  box-sizing: border-box;
}
.view-wo-tablet .wot-row2 .wo-vehicle-pic { width: var(--wot-row2-pic, 55%); min-width: 0; padding: 0; }
.view-wo-tablet .wot-row2 .info-4 { width: var(--wot-row2-engine, 45%); min-width: 0; padding: 0; }

/* engine : background contain + nempel kiri, teks mulai 48% */
.view-wo-tablet .wot-row2 .area-box.area-box-info-4 {
  background-size: contain;
  background-position: left center;
  background-repeat: no-repeat;
}
.view-wo-tablet .wot-row2 .wo-info4-grid {
  left: var(--wot-engine-grid-left, 48%);
  gap: 5px;
  padding: 8px 14px;
  grid-template-columns: minmax(0, 1fr);
}
.view-wo-tablet .wot-row2 .info4-item { gap: 8px; min-width: 0; }
.view-wo-tablet .wot-row2 .info4-icon { font-size: 24px; }
.view-wo-tablet .wot-row2 .info4-icon img { width: 22px; height: 22px; }
.view-wo-tablet .wot-row2 .info4-info { min-width: 0; }
.view-wo-tablet .wot-row2 .info4-title { font-size: 9px; }
.view-wo-tablet .wot-row2 .info4-value {
  font-size: 14px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* <= 767px : pic & engine di-stack vertikal */
@media (max-width: 767px) {
  .wot-row2 { flex-direction: column; min-height: 0; }
  .view-wo-tablet .wot-row2 .wo-vehicle-pic,
  .view-wo-tablet .wot-row2 .info-4 { width: 100%; }
  .view-wo-tablet .wot-row2 .wo-vehicle-pic { min-height: 260px; }
  .view-wo-tablet .wot-row2 .info-4 { min-height: 230px; }
}

/* =============================================================
   BARIS INFO 3 : customer (tinggi WAJIB, isi box absolute)
   ============================================================= */
.view-wo-tablet .info-5 {
  width: 100%;
  padding: 0;
  height: var(--wot-cust-height, 240px);
}

/* =============================================================
   FOOTER SERVICE : Est. Time (kiri) | Total Service + disc (kanan)
   ============================================================= */
.view-wo-tablet .service-footer { justify-content: space-between; }

/* =============================================================
   STOORING / WARRANTY : full width di wrap kolom
   (menimpa flex 0 0 25% yang ditujukan untuk kolom desktop)
   ============================================================= */
.view-wo-tablet .stooring-info-box,
.view-wo-tablet .warranty-info-box {
  flex: 0 0 auto;
  min-height: 0;
}
.view-wo-tablet .stooring-info-box {
  --wo-st-track-gap: 14px;
}
.view-wo-tablet .warranty-info-box {
  --wo-wr-track-gap: 12px;
  --wo-wr-dot-size: 28px;
  --wo-wr-label-min-height: 6px;
}
.view-wo-tablet .wo-mec-svc-info { --wo-mec-svc-gap: 0px; }
.view-wo-tablet .wo-mec-svc-name { --wo-mec-svc-name-line-height: 1.3; }
</style>