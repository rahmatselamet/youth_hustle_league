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
      <div class="wo-status-note" v-if="models.note">
        <img class="wo-status-note-icon" src="/img/icon/post_it.png" alt="Note to Customer" />
        <div class="wo-status-note-body">
          <span class="wo-status-note-value">{{ models.note }}</span>
        </div>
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
      <!-- ============ Kolom 1 : WO VEHICLE PIC ============ -->
      <div class="wo-vehicle-pic">
        <div class="area-box area-vehicle-pic">
          <div class="wo-pic-wrapper">
            <!-- LAYER 1 : GAMBAR kendaraan -->
            <img
              v-if="models.vehicle_detail && models.vehicle_detail.model_detail && models.vehicle_detail.model_detail.image"
              :src="models.vehicle_detail.model_detail.image"
              class="wo-pic-img"
              alt="Vehicle Picture"
            />
            <div v-else class="wo-pic-noimage">
              <i class="fa fa-car"></i>
              <p>Vehicle Picture</p>
            </div>

            <!-- LAYER 2 : CAPTION panel KIRI -->
            <div class="wo-pic-caption" v-if="models.vehicle_detail">
              <div class="wo-pc-top">
                <p class="wo-pc-brand" v-if="models.vehicle_detail.brand_detail">{{ models.vehicle_detail.brand_detail.name }}</p>
                <p class="wo-pc-type" v-if="models.vehicle_detail.type_detail">{{ models.vehicle_detail.type_detail.name }}</p>
                <p class="wo-pc-model" v-if="models.vehicle_detail.model_detail">
                  {{ models.vehicle_detail.model_detail.model }} | {{ models.vehicle_detail.year_production }}<br>
                  <img class="wo-pc-ic-img-small" src="/img/icon/color_wheel.png"/> {{ models.vehicle_detail.color_detail ? models.vehicle_detail.color_detail.name : 'N/A' }}
                </p>
              </div>
              <div class="wo-pc-row">
                <img class="wo-pc-ic-img" src="/img/icon/chassis.png" alt="VIN" />
                <div class="wo-pc-info">
                  <span class="wo-pc-label">VIN</span>
                  <span class="wo-pc-val">{{ models.vehicle_detail.chassis_number }}</span>
                </div>
              </div>
            </div>

            <!-- PLAT NOMOR : pojok kanan atas -->
            <div class="wo-pic-plate" v-if="models.vehicle_detail">
              <p class="wo-plate-nopol">{{ models.vehicle_detail.vehicle_number }}</p>
              <span class="wo-plate-line"></span>
              <p class="wo-plate-stnk">{{ models.vehicle_detail.stnk_date | formatDate }}</p>
            </div>

            <!-- ODOMETER + HISTORY : pojok kanan bawah -->
            <div class="wo-pic-odo">
              <div class="wo-odo-block">
                <img class="wo-odo-img" src="/img/icon/odo.png" alt="Odometer" />
                <div class="wo-odo-info">
                  <span class="wo-odo-label">Odometer</span>
                  <span class="wo-odo-val">{{ models.odometer_in | currency }}</span>
                </div>
              </div>
              <button type="button" class="wo-odo-history" @click="openVehicleHistoryModal" title="Vehicle History">
                <img class="wo-odo-img" src="/img/icon/history.png" alt="History" />
              </button>
            </div>
          </div>
        </div>
      </div>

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
            <div class="area-box">
              <!-- KOLOM KIRI : WO No + Return + Date of Receive Car -->
              <div class="info-3-left">
                <div class="badge badge-primary info-3-no">{{ models.no }}</div>
                <div v-if="models.wo_return_number" class="badge badge-warning info-3-return">
                  Return : {{ models.wo_return_number }}
                </div>
                <div class="info-3-date">
                  <p class="info-3-date-title">Date of Receive Car</p>
                  <p class="info-3-date-val">{{ models.submission_date | formatDate }}</p>
                </div>
              </div>
              <!-- KOLOM KANAN : judul + tanggal + rating + SA/Foreman -->
              <div class="info-3-right">
                <div class="area-title-info-3">{{ $route.meta.label }}</div>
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

    <!-- ============================================================
         PHASE 2 (belum dipasang) — tinggal tempelkan ke depan satu per satu:
         1. Status Information  : status_display, status_complaints_display,
                                  status_unit_checklist_display (link @openUnitChecklist),
                                  mechanic_status_display, partman_status_display,
                                  status_payment_display, note, Used Part Image
                                  (uploadSecondPart)
         2. Stooring Information: models.stooring_detail (visit_by, distance,
                                  location, hour_of_departure) + switch "On Loc"
         3. Warranty Information: main_operation, ofp, service_history, form_delta,
                                  pwc, file_attacment, dpc (uploadDpc)
         4. Foreman's Request   : models.requests (+ @addRequest/@editRequest/
                                  @deleteRequest, onToggleRequestStatus, onRejectRequest)
         5. Mechanics           : models.assignments (+ @openModalActionProgress/
                                  @startProgress/@pauseProgress/@finishProgress/
                                  @reOpenMechanic, user_id & role mechanic)
         Semua method-nya SUDAH disimpan di <script> di bawah.
    ============================================================= -->

    <!-- ============================================================
         MODAL : VEHICLE HISTORY
    ============================================================= -->
    <b-modal id="VehicleHistoryModal" size="xl" hide-footer hide-header>
      <b-card class="position-relative">
        <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('VehicleHistoryModal')"></i>
        <h5 class="my-4 form-subtitle">Vehicle History</h5>
        <ReportUnitService
          v-if="models.vehicle_detail && models.vehicle_detail.vehicle_number"
          :vehicleNumber="models.vehicle_detail.vehicle_number"
          :fromViewWo="true"
          @close="closeVehicleHistoryModal"
        />
      </b-card>
    </b-modal>
  </div>
</template>
<style scoped>
/* =============================================================
   SEMUA style halaman ini SUDAH DIPINDAH ke file bersama:
   src/assets/scss/_wo-layout.scss
   (bagian "8. SKIN HALAMAN WORK ORDER", dibungkus selector .view-wo-2).

   Blok <style> ini sengaja dibiarkan KOSONG.
   ============================================================= */
</style>
<script>
	import api from '@/utils/api.js';
	import StarRating from 'vue-star-rating'
    import ReportUnitService from '@/views/report/unit_service/index.vue';
    export default {
        name: 'ViewWo',
        components: {
			StarRating,
            ReportUnitService
		},
        props: {
            models: {
                type: Object,
            },
            role: {
                type: String,
                default: 'service_advisor'
            },
            user_id: {
                type: Number,
                default: 0
            }
        },
        data() {
            return {
                FormData: '',
                customerDeposits: [],
                vehicleHistoryLink: '',
                serviceDiscounts: [],
                canEditOnLoc: false,
                showStatusDetail: false,
            }
        },
        watch: {
            // NOTE: dulu di file WO ada 2 watcher dengan key 'models.customer_id'
            // (key duplikat -> yang pertama hilang, akibatnya Customer Order Part
            //  tidak pernah ter-fetch saat halaman dibuka). Sekarang digabung.
            'models.customer_id': {
                immediate: true,
                handler(val) {
                    if (val) {
                        this.fetchCustomerDeposits(val);
                    }
                    this.tryFetchServiceDiscounts();
                }
            },
            'models.services': {
                handler() {
                    this.tryFetchServiceDiscounts();
                },
                deep: true
            },
            'models.customer_detail.customer_type_id': {
                handler() {
                    this.tryFetchServiceDiscounts();
                },
                immediate: true
            }
        },
        computed: {
            // Singkatan tipe WO (WO memakai 'Warranty', estimation 'Warranty Claim')
            typeAbbr() {
                switch (this.models.type) {
                    case 'General Service': return 'GR';
                    case 'Stooring':        return 'STO';
                    case 'Warranty':        return 'W-CL';
                    case 'Warranty Claim':  return 'W-CL';
                    case 'Return':          return 'RTN';
                    default:                return this.models.type;
                }
            },
            // Estimator WO ada di models.estimation_created_by
            // (di estimation letaknya di models.created_by)
            estimatorName() {
                const by = this.models.estimation_created_by;
                if (!by) return '-';
                if (typeof by === 'string') {
                    try {
                        const parsed = JSON.parse(by);
                        return parsed && parsed.name ? parsed.name : '-';
                    } catch (e) {
                        return '-';
                    }
                }
                return by.name || '-';
            },
            // Icon "Visit By" pada section Stooring
            // nilai visit_by dari form : 'motorcycle' | 'car' | 'towing'
            stooringVisitIcon() {
                const visit = (this.models.stooring_detail && this.models.stooring_detail.visit_by)
                    ? String(this.models.stooring_detail.visit_by).toLowerCase()
                    : '';
                if (visit === 'motorcycle') return '/img/icon/motorcycle.png';
                if (visit === 'car')        return '/img/icon/van.png';
                if (visit === 'towing')     return '/img/icon/towing.png';
                return '';   // kalau kosong -> fallback icon fa-truck di template
            },
            // =============================================================
            // WARRANTY INFORMATION (progress bar 5 checkpoint)
            // Dipakai di area yang sama dengan Stooring Information.
            // Checkpoint : service_history 20% | form_delta 40% | pwc 60%
            //              file_attacment 80% | dpc 100%
            // =============================================================
            warrantySteps() {
                const m = this.models || {};
                return [
                    { key: 'service_history', label: 'History',         value: 20,  file: m.service_history, done: !!m.service_history },
                    { key: 'form_delta',     label: 'Form Delta',       value: 40,  file: m.form_delta,     done: !!m.form_delta },
                    { key: 'pwc',            label: 'PWC',              value: 60,  file: m.pwc,            done: !!m.pwc },
                    { key: 'file_attacment', label: 'Attachment',       value: 80,  file: m.file_attacment, done: !!m.file_attacment },
                    { key: 'dpc',            label: 'DPC',              value: 100, file: m.dpc,            done: !!m.dpc },
                ];
            },
            // Persentase = checkpoint TERJAUH yang sudah ada file.
            // Khusus DPC : kalau sudah ada langsung 100%,
            // walaupun service_history s/d file_attacment masih kosong.
            warrantyProgress() {
                if (this.models && this.models.dpc) return 100;

                let progress = 0;
                this.warrantySteps.forEach(step => {
                    if (step.done) {
                        progress = Math.max(progress, step.value);
                    }
                });
                return progress;
            },
            // Gradasi hijau SAMA seperti battery-bar dashboard.vue, tapi horizontal
            warrantyBarGradient() {
                return 'linear-gradient(90deg, #006400 0%, #32cd32 50%, #a8ff78 100%)';
            },
            canAddRequest() {
                return !this.models.wo_return_number
                    && this.role === 'foreman'
                    && ['on_progress', 'checking_karu', 'checking_sa'].includes(this.models.status)
                    && this.models.status_unit_checklist === 'done';
            },
            // =============================================================
            // MECHANICS : kelompokkan assignment per mekanik
            // (1 mekanik bisa punya banyak service)
            // Assignment tanpa work_order_service dilewati, sama seperti
            // perilaku components/work_order/view.vue sebelumnya.
            // =============================================================
            mechanicGroups() {
                const groups = [];
                const map = {};
                (this.models.assignments || []).forEach(item => {
                    if (!item.work_order_service) return;
                    const key = item.mechanic_id ? item.mechanic_id : 0;
                    if (!map[key]) {
                        map[key] = {
                            mechanic_id: key,
                            // mechanic berbentuk JSON snapshot User (foto termasuk)
                            // kalau kosong ([]) dibuat null supaya aman di template
                            mechanic: (item.mechanic && item.mechanic.name) ? item.mechanic : null,
                            items: []
                        };
                        groups.push(map[key]);
                    }
                    map[key].items.push(item);
                });
                return groups;
            },
            // =============================================================
            // STATUS ROW : progress 8 indikator (1 indikator = 1 point)
            //   pending = 0%
            //   1 on progress            -> status sudah on_progress
            //   2 checklist done         -> status_unit_checklist = done
            //   3 part done              -> partman_status = done
            //   4 mechanic waiting queue -> mechanic_status waiting_queue/processing/review/done
            //   5 mechanic processing    -> mechanic_status = processing
            //   6 checking by foreman    -> status checking_karu / mechanic_status review_foreman
            //   7 checking by sa         -> status checking_sa
            //   8 close                  -> status close  (100%)
            // =============================================================
            woProgressLevel() {
                const m = this.models || {};
                const status = m.status;
                const mech = m.mechanic_status;
                const checklistDone = m.status_unit_checklist === 'done';
                const partDone = m.partman_status === 'done';

                let level = 0;

                // indikator 1 : WO sudah masuk pengerjaan
                if (['on_progress', 'checking_karu', 'checking_sa', 'close'].includes(status)) level = 1;
                // indikator 2 : unit checklist selesai
                if (level >= 1 && checklistDone) level = 2;
                // indikator 3 : part selesai
                if (level >= 2 && partDone) level = 3;
                // indikator 4 : mekanik sudah menerima job
                if (level >= 3 && ['waiting_queue', 'processing', 'review_foreman', 'done'].includes(mech)) level = 4;
                // indikator 5 : mekanik sedang mengerjakan
                if (level >= 4 && mech === 'processing') level = 5;
                // indikator 6 : checking by foreman
                if (level >= 4 && (status === 'checking_karu' || mech === 'review_foreman')) level = 6;
                // indikator 7 : checking by sa
                if (level >= 1 && status === 'checking_sa') level = 7;
                // indikator 8 : close
                if (level >= 1 && status === 'close') level = 8;

                return level;
            },
            // persentase = (indikator terpenuhi / 8) * 100
            woProgressPercent() {
                return Math.round((this.woProgressLevel / 8) * 100);
            },
             statusBarGradient() {
                return 'linear-gradient(90deg, #006400 0%, #32cd32 50%, #a8ff78 100%)';
            },
            statusIcon() {
                switch (this.models && this.models.status) {
                    case 'pending': return '/img/icon/caution.png';
                    case 'close':   return '/img/icon/check_3.png';
                    case 'cancel':  return '/img/icon/times.png';
                    default:        return '';
                }
            },
			hasAnyServiceDiscount() {
    			// Cek apakah ada minimal satu jasa yang punya diskon dan diskonnya valid untuk ditampilkan
    			return this.models.services.some(s => {
      				const discounts = this.serviceDiscountMap[s.service_id] || [];
      				// Syarat diskon tampil, misal: diskon ada dan harga memenuhi syarat
      				return discounts.length > 0 && Number(s.service_price) >= ((s.service_detail && s.service_detail.price) ? s.service_detail.price : 0);
    			});
  			},
  			// List diskon per jasa, hasilnya: { [service_id]: [ {discount_type, value, name}, ... ] }
  			serviceDiscountMap() {
    			const map = {};
    			this.serviceDiscounts.forEach(item => {
      				map[item.service_id] = item.discounts;
    			});
    			return map;
  			},
  			// Hitung semua kombinasi diskon (misal: opsi a dan b)
  			serviceDiscountOptions() {
  				// Untuk setiap jasa, buat array kemungkinan harga setelah diskon
  				const perServiceOptions = this.models.services.map(s => {
    				const price = Number(s.service_price);
    				const discounts = this.serviceDiscountMap[s.service_id] || [];
    				// Jika ada diskon, buat array harga setelah diskon
    				if (discounts.length > 0 && price >= ((s.service_detail && s.service_detail.price) ? s.service_detail.price : 0)) {
      					return discounts.map(d => {
        					if (d.discount_type === 'percent') {
          						return price - (price * Number(d.value) / 100);
        					} else if (d.discount_type === 'nominal') {
          						return price - Number(d.value);
        					} else {
          						return price;
				        	}
      					});
    				} else {
      				// Jika tidak ada diskon, hanya harga asli
      					return [price];
    				}
  				});
  				// Hitung semua kombinasi (cartesian product)
  				const combos = this.cartesianProduct(perServiceOptions);
  				// Setiap kombinasi adalah array harga per jasa, jumlahkan
  				return combos.map(combo => combo.reduce((a, b) => a + b, 0)).sort((a, b) => a - b);
			},
  			// Grand total diskon (masing-masing opsi)
  			// grandTotalDiscountOptions() {
    		// 	return this.serviceDiscountOptions.map(opt => opt + Number(this.models.total_part || 0));
  			// },
            grandTotalDiscountOptions() {
                const isStooring = this.models.type === 'Stooring';
                const stooringEstimation = isStooring && this.models.stooring_detail && this.models.stooring_detail.estimation_cost
                    ? Number(this.models.stooring_detail.estimation_cost)
                    : 0;
                // sort ascending
                return this.serviceDiscountOptions
                    .map(opt => opt + Number(this.models.total_part || 0) + stooringEstimation)
                    .sort((a, b) => a - b);
            },
            cloudBackground() {
                const hour = new Date().getHours();
                if (hour >= 5 && hour < 10) {
                    return '/img/cloud/morning.png';   // jam 5 pagi - jam 10
                } else if (hour >= 10 && hour < 15) {
                    return '/img/cloud/noon.png';      // jam 10 - jam 15
                } else if (hour >= 15 && hour < 18) {
                    return '/img/cloud/evening.png';   // jam 15 - jam 18
                } else {
                    return '/img/cloud/night.png';     // jam 18 - jam 5 pagi
                }
            },
            weatherIcon() {
                const hour = new Date().getHours();
                if (hour >= 5 && hour < 10) {
                    return '/img/icon/cloud.png';          // jam 5 pagi - jam 10
                } else if (hour >= 10 && hour < 17) {
                    return '/img/icon/day_mode.png';       // jam 10 pagi - jam 5 sore
                } else {
                    return '/img/icon/cloudy_night.png';   // jam 5 sore - jam 5 pagi
                }
            }
		},
        methods: {
        // Tooltip pin Start (icon gear.png)  -> "Start : <formatDateTime>"
            pinStartTitle(item) {
                const value = (item && item.start_at)
                    ? this.$options.filters.formatDateTime(item.start_at)
                    : '-';
                return 'Start : ' + value;
            },
            // Tooltip pin Finish (icon vehicle_check.png) -> "Finish : <formatDateTime>"
            pinFinishTitle(item) {
                const value = (item && item.finish_at)
                    ? this.$options.filters.formatDateTime(item.finish_at)
                    : '-';
                return 'Finish : ' + value;
            },
            mechanicBadgeClass(status) {
                switch (status) {
                    case 'waiting_queue':  return 'badge-warning';
                    case 'on_progress':    return 'badge-info';
                    case 'pause_progress': return 'badge-muted';
                    case 'finish':         return 'badge-dark-green';
                    case 'done':           return 'badge-success';
                    case 'cancel':         return 'badge-danger';
                    default:               return 'badge-muted';
                }
            },
			uploadSecondPart(event) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);

                // Menu untuk used part image
                _.FormData.append('menu', 'wo_second_part');

                // Ambil branch_id dari work order
                const branch_id = _.models.branch_id || this.$cookies.get('branchId');
                _.FormData.append('branch_id', branch_id);

                // Path file lama jika ada
                if (_.models.files) {
                    const oldFile = _.models.files.replace(/^.*\/storage\//, '');
                    _.FormData.append('old_file', oldFile);
                }

				_.$axios.post(`${api.wo}/upload-second-part/${_.models.id}`, _.FormData)
				.then(() => {
					_.$emit('getById');
				});
            },
            uploadDpc(event) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);

                // Tambahkan menu dan branch_id
                _.FormData.append('menu', 'wo_dpc');
                _.FormData.append('branch_id', _.models.branch_id || this.$cookies.get('branchId'));
                if (_.models.dpc) {
                    const oldFile = _.models.dpc.replace(/^.*\/storage\//, '');
                    _.FormData.append('old_file', oldFile);
                }

				_.$axios.post(`${api.wo}/upload-dpc/${_.models.id}`, _.FormData)
				.then(() => {
					_.$emit('getById');
				});
            },
            async fetchCustomerDeposits(customer_id) {
                const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
                // Ambil array deposit dari res.data.data.data
                const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
                this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
            },
            async toggleCustApprove(part) {
                try {
                    const newValue = !part.cust_approve;
                    await this.$axios.post(`${api.wo}/work-order-part/${part.id}/cust-approve`, {
                        cust_approve: newValue
                    });
                    part.cust_approve = newValue; // update langsung di frontend
                    // Optional: tetap panggil getById jika ingin sync data lain
                    // this.$emit('getById');
                } catch (e) {
                    alert('Failed to update approval');
                }
            },
            openVehicleHistoryModal() {
                this.$bvModal.show('VehicleHistoryModal');
            },
            closeVehicleHistoryModal() {
                this.$bvModal.hide('VehicleHistoryModal');
            },
            async onToggleRequestStatus(request) {
                try {
                    if (request.status === 'done') {
                        // Jika sudah done, ubah ke reject
                        await this.$axios.put(`${api.wo_request}/reject/${request.id}`);
                        request.status = 'reject';
                    } else {
                        // Jika bukan done (open/reject), ubah ke done
                        await this.$axios.put(`${api.wo_request}/done/${request.id}`);
                        request.status = 'done';
                    }
                    // Optional: refresh data
                    // this.$emit('getById');
                } catch (e) {
                    alert('Failed to update request status');
                }
            },
            async onRejectRequest(request) {
                try {
                    await this.$axios.put(`${api.wo_request}/reject/${request.id}`);
                    request.status = 'reject';
                } catch (e) {
                    alert('Failed to update request status');
                }
            },
            async fetchServiceDiscounts() {
  				const serviceIds = this.models.services.map(s => s.service_id);
  				const customerTypeId = this.models.customer_detail && this.models.customer_detail.customer_type_id;
  				if (!serviceIds.length || !customerTypeId) return;

  				const res = await this.$axios.post(
    				`${api.discount_service}/by-services`,
    				{ service_ids: serviceIds, customer_type_id: customerTypeId }
  				);
 				 this.serviceDiscounts = res.data.data || [];

                 // Inject diskon ke masing-masing jasa
                this.models.services.forEach(service => {
                    const found = this.serviceDiscounts.find(d => d.service_id == service.service_id);
                    service.discounts = found ? found.discounts : [];
                });
			},
			cartesianProduct(arr) {
  				return arr.reduce((a, b) => a.flatMap(d => b.map(e => d.concat([e]))), [[]]);
			},
            tryFetchServiceDiscounts() {
                // Pastikan semua data yang dibutuhkan sudah ada
                if (
                    this.models &&
                    this.models.services &&
                    this.models.services.length > 0 &&
                    this.models.customer_detail &&
                    this.models.customer_detail.customer_type_id
                ) {
                    this.fetchServiceDiscounts();
                }
            },
            canCheckComplaint(complaint) {
                return this.role === 'foreman'
                    && complaint
                    && complaint.status === 'open'
                    && this.models.status === 'checking_karu';
            },
            openStooringMaps() {
                const rawUrl = (this.models.stooring_detail && this.models.stooring_detail.maps || '').trim();
                const url = rawUrl
                    ? (/^https?:\/\//i.test(rawUrl) ? rawUrl : `https://${rawUrl}`)
                    : 'https://www.google.com/maps';
                const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(navigator.userAgent);
                if (isMobile) { window.location.href = url; return; }
                const width = 1200, height = 600;
                const left = window.screenX + Math.max(0, (window.outerWidth - width) / 2);
                const top  = window.screenY + Math.max(0, (window.outerHeight - height) / 2);
                window.open(url, 'StooringMapsPopup', `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`);
            },
        }
    }
</script>