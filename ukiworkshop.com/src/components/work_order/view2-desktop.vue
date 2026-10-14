<template>
  <div class="view-wo-2">
    <!-- ============================================================
         STATUS ROW (paling atas, di atas wo-row-up)
         BARIS 1 : spinner + status + progress bar (persen di tengah ATAS bar)
         BARIS 2 : foto SA & Foreman (kiri) + Payment & chevron (kanan, sebaris)
    ============================================================= -->
    <div class="status-row area-box">
      <!-- ============ BARIS 1 : SPINNER + STATUS + PROGRESS BAR ============ -->
      <div class="wo-status-row1">
        <!-- KIRI : spinner + status -->
        <div class="wo-status-head">
          <!-- spinner (loading.png) : kecepatan putar diatur --wo-status-spinner-speed -->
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

          <div class="wo-status-head-text">
            <p class="wo-status-title">Status</p>
            <p class="wo-status-value">{{ models.status_display }}</p>
          </div>
        </div>

        <!-- KANAN : progress bar (+ persen TEPAT DI TENGAH ATAS bar) -->
        <div class="wo-status-progress">
          <!-- persen -->
          <div class="wo-status-percent-row">
            <span class="wo-status-percent">{{ woProgressPercent }} %</span>
          </div>

          <!-- PROGRESS : titik Pending (terpisah) - bar - titik Close (terpisah) -->
          <div class="wo-status-track">
            <!-- TITIK AWAL : Pending -->
            <div class="wo-status-point">
              <span class="wo-status-dot wo-status-dot-start"></span>
              <span class="wo-status-point-label">Pending</span>
            </div>

            <!-- BAR PROGRESS + 2 garis vertical (checking by foreman & checking by sa) -->
            <div class="wo-status-bar">
              <div class="wo-status-bar-fill" :style="{ width: woProgressPercent + '%' }"></div>
              <span class="wo-status-mark wo-status-mark-1" title="Checking By Foreman"></span>
              <span class="wo-status-mark wo-status-mark-2" title="Checking By SA"></span>
            </div>

            <!-- TITIK AKHIR : Close -->
            <div class="wo-status-point">
              <span
                class="wo-status-dot wo-status-dot-end"
                :class="{ 'is-done': woProgressLevel >= 8 }"
              ></span>
              <span class="wo-status-point-label">Close</span>
            </div>
          </div>
        </div>
        <!-- ============ 3. USERS : Service Advisor & Foreman ============ -->
        <div class="wo-status-users">
          <!-- Service Advisor (models.created_by) -->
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

          <!-- Foreman (models.karu_detail) -->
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

        <!-- ============ 4. PAYMENT + CHEVRON ============ -->
        <div class="wo-status-pay-group">
          <!-- blok payment (info saja, tidak diklik) -->
          <div class="wo-status-payment">
            <img class="wo-status-pay-icon" src="/img/icon/bill.png" alt="Payment" />
            <div class="wo-status-pay-info">
              <p class="wo-status-pay-title">Payment</p>
              <p class="wo-status-pay-value">{{ models.status_payment_display || '-' }}</p>
            </div>
          </div>

          <!-- chevron : tombol kecil TERPISAH, sebaris dengan payment -->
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
      </div>
      <p class="wo-status-cancel" v-if="models.status === 'cancel'">
        {{ models.cancel_reason || '-' }}
      </p>

      <!-- ============ NOTE TO CUSTOMER ============
           Muncul HANYA kalau models.note ada (diisi SA saat WO di-close).
           Satu area dengan alasan cancel, tepat di bawah baris 1.
      ============================================ -->
      <!-- NOTE (kiri) + RATING (kanan, rata kanan status-row) -->
      <div
        class="wo-status-note-row"
        v-if="models.note || models.rating > 0"
        :class="{ 'has-rating': models.rating > 0 }"
      >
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
            :star-size="18">
          </star-rating>
        </div>
      </div>

      <!-- BADGE RETURN (pindahan dari info-3) : di bawah note -->
      <div v-if="models.wo_return_number" class="badge badge-warning wo-status-return">
        Return : {{ models.wo_return_number }}
      </div>

      <!-- ============ AREA DETAIL (muncul saat chevron diklik) ============ -->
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
         WO ROW UP (baris atas utama) — width: 100%
    ============================================================= -->
    <div class="wo-row-up">
      <!-- ============ Kolom 1 : WO VEHICLE PIC (component bersama) ============ -->
      <vehicle-pic :models="models" @open-history="openVehicleHistoryModal" />

      <!-- ============ Kolom 2 : WO INFO ============ -->
      <div class="wo-info">
        <!-- Baris ATAS dari wo-info (3 kolom) -->
        <div class="wo-info-row-up">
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
                <span class="type-full-info2"><i class="fa fa-user"></i>Estimator</span>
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

        <!-- Baris BAWAH dari wo-info (2 kolom) -->
        <div class="wo-info-row-down">
          <div class="info-4">
            <div class="area-box area-box-info-4">
              <div class="wo-info4-grid" v-if="models.vehicle_detail && models.vehicle_detail.model_detail">
                <!-- 1. ENGINE NAME -->
                <div class="info4-item">
                  <div class="info4-icon">
                    <img src="/img/icon/engine.png" alt="Engine" />
                  </div>
                  <div class="info4-info">
                    <p class="info4-title">Engine Name</p>
                    <p class="info4-value">{{ models.vehicle_detail.model_detail.engine_name }}</p>
                  </div>
                </div>
                <!-- 2. ENGINE NUMBER -->
                <div class="info4-item">
                  <div class="info4-icon">
                    <img src="/img/icon/eight.png" alt="Engine Number" />
                  </div>
                  <div class="info4-info">
                    <p class="info4-title">Engine Number</p>
                    <p class="info4-value">{{ models.vehicle_detail.engine_number }}</p>
                  </div>
                </div>
                <!-- 3. VOLUME (cc) -->
                <div class="info4-item">
                  <div class="info4-icon">
                    <img src="/img/icon/cc.png" alt="Volume" />
                  </div>
                  <div class="info4-info">
                    <p class="info4-title">Volume</p>
                    <p class="info4-value">{{ models.vehicle_detail.model_detail.cc }} CC</p>
                  </div>
                </div>
                <!-- 4. CYLINDER -->
                <div class="info4-item">
                  <div class="info4-icon">
                    <img src="/img/icon/piston.png" alt="Cylinder" />
                  </div>
                  <div class="info4-info">
                    <p class="info4-title">Cylinder</p>
                    <p class="info4-value">{{ models.vehicle_detail.model_detail.cylinder }} Cylinder</p>
                  </div>
                </div>
                <!-- 5. TRANSMISSION (MT / AT) -->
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
        </div>
      </div>
    </div>

    <!-- ============================================================
         WO ROW MID : FOREMAN'S REQUEST (kiri) | MECHANICS (kanan)
         diletakkan di antara wo-row-up dan wo-row-down
    ============================================================= -->
    <div class="wo-row-mid">
      <!-- ============ KIRI : MECHANICS ============ -->
      <div class="wo-mid-col wo-mid-left">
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
                <!-- ============ MECHANICS : DIKELOMPOKKAN PER MEKANIK ============ -->
                <tr
                  v-for="(g, gi) in mechanicGroups"
                  :key="'mec' + gi"
                  :class="role === 'mechanic' ? (user_id == g.mechanic_id ? 'enable' : 'disable') : 'enable'"
                >
                  <!-- ---------- KOLOM 1 : FOTO (lingkaran) + NAMA MEKANIK ---------- -->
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

                  <!-- ---------- KOLOM 2 : SERVICE MILIK MEKANIK INI (scroll sendiri kalau banyak) ---------- -->
                  <td class="wo-mec-td-service">
                    <div class="wo-mec-services">
                      <div
                        class="wo-mec-service"
                        :class="'is-' + (v.status || '')"
                        v-for="(v, si) in g.items"
                        :key="'svc' + gi + '-' + si"
                      >
                        <!-- BARIS 1 : info service (kiri) + time & status (kanan) -->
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

                        <!-- BARIS 2 : time_display (tengah ATAS) + progress bar + stall (tengah BAWAH) -->
                        <div class="wo-mec-track-wrap">
                          <!-- time_display : tepat di tengah atas bar -->
                          <div class="wo-mec-time-row" v-if="v.time_display">
                            <span class="wo-mec-time">{{ v.time_display }}</span>
                          </div>

                          <!-- progress line : gear -> bar -> vehicle_check -->
                          <div class="wo-mec-track">
                            <img
                              class="wo-mec-pin"
                              src="/img/icon/gears.png"
                              alt="Start"
                              :title="pinStartTitle(v)"
                            />
                            <div class="wo-mec-bar">
                              <div class="wo-mec-bar-fill"></div>
                            </div>
                            <img
                              class="wo-mec-pin"
                              src="/img/icon/vehicle_check.png"
                              alt="Finish"
                              :title="pinFinishTitle(v)"
                            />
                          </div>

                          <!-- stall : icon lift + nama (TENGAH) + tombol mechanic di KIRI & KANAN,
                               semuanya satu baris (sejajar) -->
                          <div class="wo-mec-stall-row">
                            <!-- ---------- SLOT KIRI : tepat di bawah icon gears.png ---------- -->
                            <div class="wo-mec-foot-left">
                              <template v-if="models.status !== 'cancel' && role === 'mechanic' && user_id == v.mechanic_id">
                                <!-- START : belum/berhenti jalan -->
                                <button
                                  v-if="v.status === 'waiting_queue' || v.status === 'pause_progress'"
                                  type="button"
                                  class="btn btn-success btn-sm"
                                  title="Start"
                                  @click="$emit('startProgress', v.id)"
                                >
                                  <i class="fa fa-play"></i>
                                </button>
                                <!-- PAUSE : saat sedang jalan -> menempati posisi play (slot kiri) -->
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

                            <!-- ---------- SLOT TENGAH : stall (icon lift + nama) ---------- -->
                            <div class="wo-mec-stall">
                              <img class="wo-mec-stall-icon" src="/img/icon/lift.png" alt="Stall" />
                              <span class="wo-mec-stall-name">{{ (v.stall && v.stall.name) ? v.stall.name : '-' }}</span>
                            </div>

                            <!-- ---------- SLOT KANAN : tepat di bawah icon vehicle_check.png ---------- -->
                            <div class="wo-mec-foot-right">
                              <template v-if="models.status !== 'cancel' && role === 'mechanic' && user_id == v.mechanic_id">
                                <!-- FINISH : aktif saat sedang jalan atau sedang di-pause -->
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

                        <!-- BARIS 3 : tombol aksi role (SAMA seperti sebelumnya) -->
                        <div class="wo-mec-actions" v-if="models.status !== 'cancel' && role === 'foreman'">
                          <!-- FOREMAN : complete assignment -->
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

                          <!-- FOREMAN : reopen mechanic (WO Return) -->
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

                <!-- ============ KOSONG ============ -->
                <tr v-if="mechanicGroups.length === 0">
                  <td colspan="2" align="center">No Data Available</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ============ KIRI : FOREMAN'S REQUEST ============ -->
      <div class="wo-mid-col wo-mid-right">
        <div class="area-box wo-mid-box">
          <div class="wo-mid-head">
            <h6 class="area-title">Foreman's Request</h6>
            <!-- tombol Request : kondisi SAMA seperti view.vue -->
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

          <div class="wo-mid-scroll">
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
                    <td>
                      <div class="wo-mid-actions">
                        <!-- SERVICE ADVISOR : reject + switch status (pakai method lokal, API dipanggil langsung) -->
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

                        <!-- FOREMAN : edit + delete (emit ke parent) -->
                        <template v-if="role === 'foreman' && v.status === 'open' && models.status !== 'cancel'">
                          <button
                            type="button"
                            class="btn btn-primary btn-sm"
                            title="Edit"
                            @click="$emit('editRequest', v)"
                          >
                            <i class="fa fa-pencil"></i>
                          </button>
                          <button
                            type="button"
                            class="btn btn-danger btn-sm"
                            title="Delete"
                            @click="$emit('deleteRequest', v.id)"
                          >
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
      </div>
    </div>
    <!-- /wo-row-mid -->

    <!-- ============================================================
         WO ROW DOWN : ISSUE (20%) | RIGHT 80% (service+part+calc)
    ============================================================= -->
    <div class="wo-row-down">
      <!-- KOLOM 1 : ISSUE INFORMATION -->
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
                      <!-- FOREMAN : saat WO "checking by foreman" & complaint masih 'open',
                           badge DIGANTIKAN tombol fa-check (Complete Complaint).
                           Setelah selesai -> parent getById() -> v.status = 'done' -> badge kembali. -->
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
          <div class="issue-instruction">
            <h6 class="area-title">Instruction</h6>
            <div class="issue-instr-text">{{ models.instruction || "-" }}</div>
          </div>
        </div>
      </div>

      <!-- ============ SISI KANAN (80%) ============ -->
      <div class="row-down-right">
        <div class="row-down-right-top">
          <!-- KOLOM 2 : SERVICE INFORMATION -->
          <div class="row-down-col row-down-service">
            <!-- ============ STOORING INFORMATION (di atas Service, khusus tipe Stooring) ============ -->
            <div class="area-box stooring-info-box" v-if="models.type === 'Stooring' && models.stooring_detail">
              <h6 class="area-title">Stooring Information</h6>

              <!-- ---------- BARIS ATAS : jarak tempuh (progress bar) ---------- -->
              <div class="wo-st-top">
                <!-- distance : di tengah atas bar -->
                <div class="wo-st-distance">{{ models.stooring_detail.distance }} Km</div>

                <!-- progress bar : titik awal (bulat) + bar + titik akhir (map-marker) -->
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

                <!-- keterangan bawah bar : kiri = jam berangkat, kanan = lokasi (boleh wrap) -->
                <div class="wo-st-labels">
                  <span class="wo-st-label-time" title="Hour of Departure">
                    <i class="fa fa-clock-o"></i> start : {{ models.stooring_detail.hour_of_departure }}</span>
                  <span class="wo-st-label-loc" title="Location">{{ models.stooring_detail.location }}</span>
                </div>
              </div>

              <!-- ---------- BARIS BAWAH : Visit By + Stooring Est. ---------- -->
              <div class="wo-st-bottom">
                <!-- VISIT BY : icon sesuai jenis kendaraan -->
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

                <!-- STOORING EST. : modelnya SAMA dengan "Est. Cost"
                     (pakai class parts-footer-left supaya warna font & size benar-benar identik) -->
                <div class="wo-st-cost parts-footer-left" style="font-size: 16px">
                  <i class="fa fa-money"></i>
                  <span>Stooring Est.</span>
                  <strong style="font-size: 16px">{{ models.stooring_detail.estimation_cost | currency }}</strong>
                </div>
              </div>
            </div>
            <!-- ============ /STOORING INFORMATION ============ -->

            <!-- ============ WARRANTY INFORMATION ============ -->
            <!-- posisi & ukuran area SAMA dengan Stooring Information
                 (sistem tidak memungkinkan Stooring & Warranty muncul bersamaan) -->
            <div
              class="area-box warranty-info-box"
              v-if="['Warranty', 'Warranty Claim'].includes(models.type)"
            >
              <h6 class="area-title" style="padding-bottom: 0;">Warranty Information</h6>

              <!-- ---------- BARIS ATAS : Approval + progress bar 5 checkpoint ---------- -->
              <div class="wo-wr-top">
                <!-- keterangan approval : kiri label, kanan persen -->
                <div class="wo-wr-approval">
                  <span class="wo-wr-approval-label">Approval Process</span>
                  <span class="wo-wr-approval-value">{{ warrantyProgress }}%</span>
                </div>

                <!-- BAR : track abu + isi bergradasi hijau (horizontal, sama seperti battery-bar) -->
                <div class="wo-wr-bar">
                  <div
                    class="wo-wr-bar-fill"
                    :style="{ width: warrantyProgress + '%', background: warrantyBarGradient }"
                  ></div>
                </div>

                <!-- CHECKPOINT : 5 titik (lingkaran + fa fa-check), menempel pas di bar -->
                <div class="wo-wr-dots">
                  <div class="wo-wr-dot-col" v-for="(step, i) in warrantySteps" :key="'dt' + i">
                    <span
                      class="wo-wr-dot"
                      :class="{ 'is-done': step.done }"
                      :title="step.label"
                    >
                      <i class="fa fa-check"></i>
                    </span>
                  </div>
                </div>

                <!-- KETERANGAN : nama komponen di bawah tiap checkpoint -->
                <div class="wo-wr-labels">
                  <div class="wo-wr-label-col" v-for="(step, i) in warrantySteps" :key="'lb' + i">
                    <span class="wo-wr-label-text" :class="{ 'is-done': step.done }">
                      {{ step.label }}
                    </span>
                    <!-- icon file.png muncul kalau file komponen ini sudah ada -->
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

              <!-- ---------- BARIS BAWAH : Main Operation + OFP ---------- -->
              <div class="wo-wr-bottom">
                <div class="wo-wr-item">
                  <div class="wo-wr-icon">
                    <img src="/img/icon/spanner.png" alt="Main Operation" />
                  </div>
                  <div class="wo-wr-info">
                    <p class="wo-wr-title">Main Operation</p>
                    <p class="wo-wr-value">{{ models.main_operation || '-' }}</p>
                  </div>
                </div>
                <div class="wo-wr-item justify-content-end">
                  <div class="wo-wr-icon">
                    <img src="/img/icon/box.png" alt="OFP" />
                  </div>
                  <div class="wo-wr-info">
                    <p class="wo-wr-title">OFP</p>
                    <p class="wo-wr-value">{{ models.ofp || '-' }}</p>
                  </div>
                </div>
                <!-- ---------- UPLOAD DPC (admin) : di tengah antara Main Operation & OFP ---------- -->
                <label
                  v-if="role === 'admin'"
                  class="wo-wr-upload"
                  :title="models.dpc ? 'Replace DPC File' : 'Upload DPC File'"
                >
                  <img class="wo-wr-upload-icon" src="/img/icon/clip.png" alt="Upload DPC" />
                  <span class="wo-wr-upload-text">DPC</span>
                  <!-- input asli disembunyikan, klik kotak = buka file picker -->
                  <input type="file" class="wo-wr-upload-input" v-on:change="uploadDpc" />
                </label>
              </div>
            </div>
            <!-- ============ /WARRANTY INFORMATION ============ -->

            <!-- ============ SERVICE INFORMATION ============ -->
            <div class="area-box service-info-box">
              <h6 class="area-title">Service Information</h6>
              <div class="service-scroll">
                <table class="table b-table table-striped service-table">
                  <thead>
                    <tr>
                      <th width="45%">Service</th>
                      <th width="30%">Price</th>
                      <!-- <th width="14%">Reason</th> -->
                      <th class="text-center" width="15%">Action</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    <template v-if="(models.services || []).length > 0">
                      <template v-for="(v,k) in models.services">
                        <tr :key="k">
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
                                  :key="i"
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
                                  <template v-else>
                                    {{ d.value }}
                                  </template>
                                  <!-- TERMS -->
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

                            <!-- ============ SWITCH ON LOC (khusus Stooring) ============ -->
                            <!-- dipasang di bawah Terms, hanya muncul kalau data Stooring ada -->
                            <div
                              v-if="models.type === 'Stooring' && v.service_detail"
                              class="wo-onloc"
                            >
                              <span class="wo-onloc-label">On Loc</span>
                              <b-form-checkbox
                                v-model="v.on_loc"
                                switch
                                :disabled="!canEditOnLoc"
                              ></b-form-checkbox>
                            </div>
                            <!-- ============ /SWITCH ON LOC ============ -->
                          </td>
                          <!-- <td>{{ v.reason || "-" }}</td> -->
                          <td align="center">
                            <!-- STATUS SERVICE -->
                            <template v-if="models.status !== 'cancel'">
                              <span :class="'badge ' + (v.is_done ? 'badge-success' : 'badge-info')">
                                {{ v.is_done ? 'Done' : 'Open' }}
                              </span>
                            </template>
                            <span v-else class="badge badge-danger">cancel</span>
                          </td> 
                          <td>
                            <!-- AKSI ROLE -->
                            <div class="wo-row-actions" v-if="models.status !== 'cancel'">
                              <button
                                v-if="role === 'foreman' && models.status === 'on_progress' && models.status_unit_checklist === 'done' && !v.is_finish"
                                type="button"
                                class="btn btn-success btn-sm"
                                title="Assign Mechanics"
                                @click="$emit('openFormAssignMechanics', v)">
                                <i class="fa fa-users"></i>
                              </button>
                              <button
                                v-if="role === 'service_advisor' && models.status !== 'pending' && models.status !== 'close' && !models.wo_return_number"
                                type="button"
                                class="btn btn-danger btn-sm"
                                title="Cancel"
                                @click="$emit('deleteService', v.id)">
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
              <!-- FOOTER TIDAK KENA SCROLL -->
              <div class="service-footer">
                <div class="service-footer-left text-muted">
                  <img
                    class="wo-est-time-icon"
                    src="/img/icon/hourglass.png"
                    alt="Est. Time"
                    title="Est. Time"
                  />
                  <span>Est. Time</span>
                  <strong>{{ models.estimation_time }} Hour</strong>
                </div>
                <div class="service-footer-right">
                  <div class="service-total">
                    Total Service : <strong>{{ models.total_service | currency }}</strong>
                  </div>
                  <div v-if="hasAnyServiceDiscount">
                    <div
                      v-for="(opt, idx) in serviceDiscountOptions"
                      :key="idx"
                      class="text-success"
                      style="font-size:12px;"
                    >
                      - w/ disc : {{ opt | currency }}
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
                      <th class="text-left" width="39%">Part</th>
                      <th class="text-right" width="10%">Qty</th>
                      <th class="text-right" width="13%">Price</th>
                      <th class="text-right" width="13%">Total</th>
                      <th class="text-center" width="25%">Cust. Approve</th>
                    </tr>
                  </thead>
                  <tbody>
                    <template v-if="(models.parts || []).length > 0">
                      <tr v-for="(v,k) in models.parts" :key="k">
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
                              @click="$emit('deletePart', v.id)">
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
              <!-- FOOTER TIDAK KENA SCROLL -->
              <div class="parts-footer">
                <!-- ============ USED PART IMAGE ============
                     Menggantikan "Est. Cost" (Est. Cost dipindah ke row-down-calc).
                     - FOREMAN saat status 'checking_karu' : bisa UPLOAD gambar part bekas
                     - Role lain / sudah ada file : link "Open File"
                ============================================ -->
                <div class="wo-used-part">
                  <img
                    class="wo-used-icon"
                    src="/img/icon/folder.png"
                    alt="Used Part Image"
                    title="Used Part Image"
                  />
                  <span class="wo-used-label text-muted">Used Part :</span>

                  <!-- FOREMAN & status checking_karu : input upload -->
                  <input
                    v-if="role === 'foreman' && models.status === 'checking_karu'"
                    type="file"
                    class="wo-used-input"
                    accept="image/png, image/gif, image/jpeg, image/jpg"
                    v-on:change="uploadSecondPart"
                  />

                  <!-- file sudah ada : link buka -->
                  <a
                    v-if="models.files"
                    :href="models.files"
                    target="_blank"
                    class="wo-used-link"
                  >
                    <i class="fa fa-external-link mr-1"></i>Open File
                  </a>
                  <!-- belum ada file & bukan momen upload : tanda "-" -->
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
          </div>
        </div>
        <!-- /row-down-right-top -->

        <!-- CALCULATION -->
        <div class="row-down-calc glass">
          <!-- ============ KIRI : ESTIMATION COMPLETE (atas) + EST. COST (bawah) ============ -->
          <div class="calc-left">
            <!-- Estimation Complete : icon bendera finish -->
            <div class="calc-left-item">
              <img
                class="calc-left-icon"
                src="/img/icon/finish_flag.png"
                alt="Estimation Complete"
                title="Estimation Complete"
              />
              <span class="calc-left-label text-muted">Est. Complete</span>
              <strong class="calc-left-value text-muted">{{ models.estimation_note || '-' }}</strong>
            </div>

            <!-- Est. Cost : icon money.png (dulu di parts-footer-left) -->
            <div class="calc-left-item">
              <img
                class="calc-left-icon"
                src="/img/icon/money.png"
                alt="Est. Cost"
                title="Est. Cost"
              />
              <span class="calc-left-label text-muted">Est. Cost</span>
              <strong class="calc-left-value text-muted">{{ models.estimation_cost | currency }}</strong>
            </div>
          </div>

          <!-- ============ KANAN : GRAND TOTAL (tetap) ============ -->
          <div class="calc-inner">
            <div class="calc-block">
              <span class="calc-row-label">Grand Total</span>
              <span class="calc-row-value">{{ models.grand_total | currency }}</span>
            </div>
            <div v-if="hasAnyServiceDiscount" class="calc-disc">
              <div
                v-for="(opt, idx) in grandTotalDiscountOptions"
                :key="idx"
                class="text-success"
                style="font-size:12px;"
              >
                - w/ disc : {{ opt | currency }}
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- /row-down-right -->
    </div>
    <!-- /wo-row-down -->
  </div>
</template>
<style scoped>
/* =============================================================
   ADJUST VehiclePic — KHUSUS halaman ini (components/work_order/view2-desktop.vue)
   -------------------------------------------------------------
   Kenapa selector ".view-wo-2 .vehicle-pic"?
   1. vehicle_pic.vue mendeklarasikan SEMUA variabel --veh-* di elemen
      .vehicle-pic -> jadi override harus menyasar elemen yang SAMA
      (menulis di .view-wo-2 saja TIDAK berpengaruh, karena yang di elemen
      selalu menang atas yang diwariskan dari ancestor).
   2. Di <style scoped> file ini, selector di-compile menjadi
      ".view-wo-2 .vehicle-pic[data-v-xxx]" = spesifisitas 0-3-0 ->
      MENANG atas style scoped component ".vehicle-pic[data-v-yyy]" = 0-2-0,
      tidak tergantung urutan CSS bundle. (Kalau ditulis di _wo-layout.scss
      hanya ".view-wo-2 .vehicle-pic" -> 0-2-0 = TIE -> berisiko kalah.)
   3. [data-v-xxx] milik file INI -> override TIDAK bocor ke view
      estimation, TIDAK bocor ke view2-tablet/mobile (file terpisah,
      punya [data-v] sendiri), dan TIDAK bocor ke form WO (sa2.vue)
      yang root-nya juga ".view-wo-2".

   SEMUA nilai di bawah = DEFAULT component (tampil 100% sama dengan
   sebelum blok ini ada). Ubah angkanya sesuai kebutuhan halaman WO;
   baris yang dihapus juga AMAN (component punya fallback var()).
   ============================================================= */
.view-wo-2 .vehicle-pic {
  /* ---- GAMBAR ---- */
  --veh-img-h: 200px;        /* contoh ubah: 200px kalau gambar terasa kecil */
  --veh-img-out: 0.54;        /* 0.6 = 60% gambar di atas tepi kartu */
  --veh-img-maxw: 88%;
  --veh-noicon-size: 22px;
  --veh-noicon-font: 12px;

  /* ---- ISI KARTU ---- */
  --veh-flow-gap: 5px;
  --veh-flow-pad-under: 0px;
  --veh-flow-pad-x: 18px;
  --veh-flow-pad-bottom: 12px;

  /* ---- TINGGI KARTU (area-vehicle-pic) ---- */
  --veh-card-h: 300px;   /* patok tinggi kartu desktop. auto = ikut stretch baris.
                            >>> lihat catatan penting di bawah sebelum mematok! */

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
  --veh-road-speed: 1.5s;    /* contoh ubah: 3s = jalan lebih pelan */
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

/* =============================================================
   INFO-3 : SAMAKAN dengan form sa2.vue
   -------------------------------------------------------------
   1) Tinggi baris : global memakai 25% : 75%, sedangkan form sa2
      memakai 30% : 70% -> kotak info-3 form lebih tinggi, sehingga
      No & judul halaman punya ruang atas lebih lega.
      View disamakan supaya sejajar dengan form.
   2) WO Date / Expire Date di view masih bentuk <p> (punya margin
      bawaan browser 16px), di form berupa input (rapat) -> margin
      <p> dinetralkan supaya tinggi konten sama dengan form.
   ============================================================= */
@media (min-width: 993px) {
  .view-wo-2 .wo-info-row-up   { height: 30%; }
  .view-wo-2 .wo-info-row-down { height: 70%; }
}
.view-wo-2 .info-3 .info-3-dates .group-item p {
  margin: 0;
}
</style>
<script>
import woView2 from './view2-mixin.js';

/* Template & style = PINDAHAN UTUH dari components/work_order/view2.vue.
   Logika (props / data / watch / computed / methods) ada di
   view2-mixin.js -> TIDAK perlu ditulis ulang di sini. */
export default {
  name: 'ViewWoDesktop',
  mixins: [woView2],
}
</script>