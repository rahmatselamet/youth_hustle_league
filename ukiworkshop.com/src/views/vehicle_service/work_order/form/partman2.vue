<template>
    <form class="form-horizontal" @submit.prevent="save">
        <div class="animated fadeIn">
            <b-card>
                <ResponseAlert ref="response" />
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
                                        <img v-if="statusIcon" class="wo-status-icon" :src="statusIcon" :alt="models.status_display" :title="models.status_display" />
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
                                            <span class="wo-status-dot wo-status-dot-end" :class="{ 'is-done': woProgressLevel >= 8 }"></span>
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
                            <!-- ============ Kolom 1 : WO VEHICLE PIC ============ -->
                            <div class="wo-vehicle-pic">
                                <div class="area-box area-vehicle-pic">
                                    <div class="wo-pic-wrapper">
                                        <!-- LAYER 1 : GAMBAR kendaraan -->
                                        <img v-if="models.vehicle_detail && models.vehicle_detail.model_detail && models.vehicle_detail.model_detail.image"
                                             :src="models.vehicle_detail.model_detail.image"
                                             class="wo-pic-img"
                                             alt="Vehicle Picture" />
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
                                                    {{ models.vehicle_detail.model_detail.model }} | {{ models.vehicle_detail.year_production }}<br />
                                                    <img class="wo-pc-ic-img-small" src="/img/icon/color_wheel.png" /> {{ models.vehicle_detail.color_detail ? models.vehicle_detail.color_detail.name : 'N/A' }}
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
                                        <div class="wo-pic-plate" v-if="models.vehicle_detail && models.vehicle_detail.vehicle_number">
                                            <p class="wo-plate-nopol">{{ models.vehicle_detail.vehicle_number }}</p>
                                            <span class="wo-plate-line"></span>
                                            <p class="wo-plate-stnk">{{ models.vehicle_detail.stnk_date | formatDate }}</p>
                                        </div>

                                        <!-- ODOMETER (read-only) + HISTORY : pojok kanan bawah -->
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
                            <!-- ============ Kolom 2 : WO INFO (read-only) ============ -->
                            <div class="wo-info">
                                <!-- Baris ATAS : 3 kolom -->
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
                                            <!-- KIRI : No badge + Return + Date of Receive Car -->
                                            <div class="info-3-left">
                                                <div v-if="models.no" class="badge badge-primary info-3-no">{{ models.no }}</div>
                                                <div v-if="models.wo_return_number" class="badge badge-warning info-3-return">
                                                    Return : {{ models.wo_return_number }}
                                                </div>
                                                <div class="info-3-date">
                                                    <p class="info-3-date-title">Date of Receive Car</p>
                                                    <p class="info-3-date-val">{{ models.submission_date | formatDate }}</p>
                                                </div>
                                            </div>
                                            <!-- KANAN : judul + WO date / expire date -->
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
                             Read-only untuk form Partman.
                        ============================================================ -->
                        <div class="wo-row-mid" v-if="(mechanicGroups && mechanicGroups.length > 0) || (models.requests && models.requests.length > 0)">
                            <!-- ============ KOLOM KIRI : MECHANICS (read-only) ============ -->
                            <div class="wo-mid-col wo-mid-left" v-if="mechanicGroups && mechanicGroups.length > 0">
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
                                                <tr v-for="(g, gi) in mechanicGroups" :key="'mec' + gi" class="enable">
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
                            <!-- ============ KOLOM KANAN : FOREMAN'S REQUEST (read-only) ============ -->
                            <div class="wo-mid-col" :class="(mechanicGroups && mechanicGroups.length > 0) ? 'wo-mid-right' : ''" :style="(!(mechanicGroups && mechanicGroups.length > 0)) ? 'flex: 1 1 100%;' : ''">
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
                            <!-- KOLOM 1 : ISSUE INFORMATION (read-only) -->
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

                            <!-- ============ SISI KANAN (78%) ============ -->
                            <div class="row-down-right">
                                <div class="row-down-right-top">
                                    <!-- KOLOM 2 : SERVICE INFORMATION -->
                                    <div class="row-down-col row-down-service">
                                        <!-- ============ STOORING INFORMATION (khusus tipe Stooring) ============ -->
                                        <div class="area-box stooring-info-box" v-if="models.type === 'Stooring' && models.stooring_detail">
                                            <h6 class="area-title">Stooring Information</h6>

                                            <!-- BARIS ATAS : distance (tengah) + bar + pin + labels -->
                                            <div class="wo-st-top">
                                                <div class="wo-st-distance">{{ models.stooring_detail.distance }} Km</div>

                                                <div class="wo-st-track">
                                                    <span class="wo-st-node"></span>
                                                    <div class="wo-st-bar">
                                                        <div class="wo-st-bar-fill"></div>
                                                    </div>
                                                    <i class="fa fa-map-marker text-danger wo-st-pin"
                                                        :class="{ 'is-empty': !(models.stooring_detail && models.stooring_detail.maps) }"
                                                        :title="(models.stooring_detail && models.stooring_detail.maps) ? 'Open Location' : 'No maps link'"
                                                        @click="openStooringMaps"></i>
                                                </div>

                                                <div class="wo-st-labels">
                                                    <span class="wo-st-label-time" title="Hour of Departure">
                                                        <i class="fa fa-clock-o"></i> start : {{ models.stooring_detail.hour_of_departure }}</span>
                                                    <span class="wo-st-label-loc" title="Location">{{ models.stooring_detail.location }}</span>
                                                </div>
                                            </div>

                                            <!-- BARIS BAWAH : Visit By + Stooring Est. -->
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
                                                    <img class="wo-used-icon" src="/img/icon/money.png" alt="Stooring Est." title="Stooring Est." />
                                                    <span>Stooring Est.</span>
                                                    <strong style="font-size: 16px">{{ models.stooring_detail.estimation_cost | currency }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- ============ /STOORING INFORMATION ============ -->
                                        <!-- ============ WARRANTY INFORMATION (khusus tipe Warranty) ============
                                             Read-only untuk form Partman (upload dilakukan SA / admin). -->
                                        <div class="area-box warranty-info-box" v-if="['Warranty', 'Warranty Claim'].includes(models.type)">
                                            <h6 class="area-title" style="padding-bottom: 0;">Warranty Information</h6>

                                            <!-- BARIS ATAS : Approval + progress bar 5 checkpoint -->
                                            <div class="wo-wr-top">
                                                <div class="wo-wr-approval">
                                                    <span class="wo-wr-approval-label">Approval Process</span>
                                                    <span class="wo-wr-approval-value">{{ warrantyProgress }}%</span>
                                                </div>

                                                <!-- BAR : bergradasi hijau -->
                                                <div class="wo-wr-bar">
                                                    <div class="wo-wr-bar-fill"
                                                        :style="{ width: warrantyProgress + '%', background: warrantyBarGradient }"></div>
                                                </div>

                                                <!-- CHECKPOINT : 5 titik -->
                                                <div class="wo-wr-dots">
                                                    <div class="wo-wr-dot-col" v-for="(step, i) in warrantySteps" :key="'dt' + i">
                                                        <span class="wo-wr-dot" :class="{ 'is-done': step.done }" :title="step.label">
                                                            <i class="fa fa-check"></i>
                                                        </span>
                                                    </div>
                                                </div>

                                                <!-- LABELS : nama komponen + icon file (kalau ada) -->
                                                <div class="wo-wr-labels">
                                                    <div class="wo-wr-label-col" v-for="(step, i) in warrantySteps" :key="'lb' + i">
                                                        <span class="wo-wr-label-text" :class="{ 'is-done': step.done }">{{ step.label }}</span>
                                                        <a v-if="step.done" :href="step.file" target="_blank" class="wo-wr-file-link" :title="'Open ' + step.label">
                                                            <img class="wo-wr-file-icon" src="/img/icon/file.png" alt="File" />
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- BARIS BAWAH : Main Operation + OFP -->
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
                                            </div>
                                        </div>
                                        <!-- ============ /WARRANTY INFORMATION ============ -->
                                        <!-- ============ SERVICE INFORMATION (read-only) ============ -->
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
                                            <!-- FOOTER TIDAK KENA SCROLL -->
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
                                    <!-- /row-down-service -->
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

                                        <!-- ============ PARTS INFORMATION (EDITABLE — inti form partman) ============ -->
                                        <div class="area-box parts-info-box">
                                            <h6 class="area-title">Parts Information</h6>
                                            <div class="parts-scroll">
                                                <table class="table b-table table-striped parts-table">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-left" width="40%">Part</th>
                                                            <!-- <th class="text-center" width="12%">Image</th> -->
                                                            <th class="text-right" width="10%">Qty</th>
                                                            <th class="text-right" width="19%">Price</th>
                                                            <th class="text-right" width="15%">Total</th>
                                                            <th class="text-center" width="10%"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <template v-if="models.parts.length > 0">
                                                            <tr v-for="(v,k) in models.parts" :key="k">
                                                                <!-- PART : read-only bila sudah approve (partman_status === 2) -->
                                                                <td>
                                                                    <div class="form-group-border">
                                                                        <template v-if="v.partman_status === 2">
                                                                            <div class="my-1">
                                                                                <p class="m-0 fw-700">{{ v.part ? v.part.barcode : '-' }}</p>
                                                                                <p class="m-0">{{ v.part ? v.part.part_name : '-' }}</p>
                                                                            </div>
                                                                        </template>
                                                                        <div v-else-if="!v.part.id" class="text-center">
                                                                            <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown"
                                                                                @click="$refs.part.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id, false, '', false, models.parts.filter(p => p.part && p.part.id).map(p => p.part.id))">
                                                                                <i class="fa fa-search mr-2" />Search Part
                                                                            </a>
                                                                        </div>
                                                                        <div v-else class="my-1 cursor-pointer" @click="$refs.part.show(k, models.vehicle_detail.model_id, models.vehicle_detail.brand_id, false)">
                                                                            <p class="m-0 fw-700">{{ v.part.barcode }}</p>
                                                                            <p class="m-0">{{ v.part.part_name }}</p>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <!-- IMAGE -->
                                                                <!-- <td align="center">
                                                                    <img v-if="v.image" class="part-thumb" :src="v.image" alt="Part" />
                                                                    <span v-else>-</span>
                                                                </td> -->
                                                                <!-- QTY -->
                                                                <td align="right">
                                                                    <template v-if="v.partman_status === 2">{{ v.qty }}</template>
                                                                    <input v-else type="number" min="0" step="any" class="form-control text-right" v-model="v.qty" />
                                                                </td>
                                                                <!-- PRICE -->
                                                                <td align="right">
                                                                    <template v-if="v.partman_status === 2">
                                                                        <template v-if="v.part">{{ v.part.price | currency }}</template>
                                                                    </template>
                                                                    <money v-else v-model="v.price" class="form-control"></money>
                                                                </td>
                                                                <!-- TOTAL -->
                                                                <td align="right">
                                                                    <template v-if="v.partman_status === 2">
                                                                        <template v-if="v.part">{{ (v.qty * v.part.price) | currency }}</template>
                                                                    </template>
                                                                    <template v-else>{{ (v.qty * v.price) | currency }}</template>
                                                                </td>
                                                                <!-- ACTION -->
                                                                <td align="center">
                                                                    <div class="wo-row-actions">
                                                                        <a class="btn btn-success btn-sm" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="addParts"><i class="fa fa-plus"></i></a>
                                                                        <a v-if="v.partman_status !== 2" class="btn btn-danger btn-sm" href="javascript:void(0)" @click="models.parts.splice(k, 1)"><i class="fa fa-trash"></i></a>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </template>
                                                        <tr v-else>
                                                            <td colspan="6" align="center">
                                                                <a href="javascript:void(0);" @click="addParts" class="btn btn-success btn-sm"><i class="fa fa-plus mr-2"></i>Part</a>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <!-- FOOTER TIDAK KENA SCROLL -->
                                            <div class="parts-footer">
                                                <!-- USED PART IMAGE (read-only) -->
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
                                    <!-- /row-down-parts -->
                                </div>
                                <!-- /row-down-right-top -->

                                <!-- CALCULATION (read-only) -->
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
                            <!-- /row-down-right -->
                        </div>
                        <!-- /wo-row-down -->


                    </template>
                </div>
                <!-- /view-wo-2 form-mode -->

                <template #footer>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <button type="button" class="btn-action text-muted" @click="$router.go(-1)">
                                <i class="fa fa-arrow-left mr-2"></i>
                                Back
                            </button>
                        </div>
                        <div v-if="vehicleSelected">
                            <b-button type="submit" variant="primary" class="btn-min-width float-right">
                                <i class="fa fa-save mr-2"></i>
                                Save
                            </b-button>
                        </div>
                    </div>
                </template>
            </b-card>
            <PartModal ref="part" @selectPart="selectPart"/>
            <b-modal id="VehicleHistoryModal" size="xl" hide-footer hide-header>
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('VehicleHistoryModal')"></i>
                    <h5 class="my-4 form-subtitle">Vehicle History</h5>
                    <ReportUnitService
                        :vehicleNumber="models.vehicle_detail.vehicle_number"
                        :fromViewWo="true"
                        @close="closeVehicleHistoryModal"
                    />
                </b-card>
            </b-modal>
        </div>
    </form>
</template>
<style scoped>
/* =============================================================
   KHUSUS PARTMAN2.VUE — form Work Order untuk role Partman

   Skin layout BERSAMA (status-row, wo-row-up, wo-row-mid, wo-row-down,
   stooring/warranty box, calc dll) sudah ada di
   src/assets/scss/_wo-layout.scss dibungkus selector .view-wo-2,
   sehingga otomatis terpakai oleh file ini tanpa duplikasi.

   Style di bawah HANYA override versi FORM : tinggi baris & box
   yang isi agar tidak terpotong.
   ============================================================= */

/* ---------- form-mode : tinggi baris atas/bawah (pola sa2.vue) ---------- */
.form-mode .form-control { font-size: 13px; }
@media (min-width: 993px) {
  .form-mode .wo-info-row-up { height: 30%; }
  .form-mode .wo-info-row-down { height: 70%; }
}

/* ---------- Issue Instruction (read-only text, pola view2) ---------- */
.issue-instruction .issue-instr-text {
  min-height: 80px;
  font-size: 13px;
}

/* ---------- kotak stooring/warranty : tinggi mengikuti isi (pola sa2) ---------- */
.view-wo-2 .row-down-service .stooring-info-box {
  flex: 0 0 auto;
  overflow: visible;
  gap: 6px;
}
.view-wo-2 .row-down-service .warranty-info-box {
  flex: 0 0 auto;
  overflow: visible;
}

/* ---------- tabel versi form : tampilan lebih ringkas ---------- */
.parts-table .form-control { font-size: 14px; padding: 2px 6px; height: 24px; }

/* ---------- thumb gambar part ---------- */
.parts-table .part-thumb {
  max-width: 56px;
  max-height: 42px;
  object-fit: cover;
  border-radius: 4px;
}

/* ---------- Foreman's Request / Mechanics : min-height box ---------- */
.wo-row-mid .wo-mid-box { min-height: 120px; }
</style>

<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import PartModal from '@/components/modals/part';
	import ReportUnitService from '@/views/report/unit_service/index.vue';

	export default {
		name: 'FormPartman',
		components: {
			ResponseAlert,
			PartModal,
			ReportUnitService,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				showStatusDetail: false, // buka/tutup detail status-row
				models: {
					no: "",
					type: "",
					date: "",
					expired_at: "",
					submission_date: "",
					vehicle_id: "",
					vehicle_detail: {
						model_id: ''
					},
					customer_id: "",
					customer_detail: {},
					pic_name: "",
					pic_phone: "",
					grand_total: "",
					estimation_time: "",
					estimation_cost: "",
					estimation_note: "",
					status: "",
					status_display: "",
					status_payment_display: "",
					status_complaints: "",
					status_complaints_display: "",
					status_unit_checklist: "",
					status_unit_checklist_display: "",
					partman_status: "",
					partman_status_display: "",
					mechanic_status: "",
					mechanic_status_display: "",
					created_by: null,
					karu_detail: null,
					estimation_created_by: null,
					note: "",
					cancel_reason: "",
					wo_return_number: "",
					complaints: [],
					requests: [],
					assignments: [],
					parts: [],
					services: [],
					stooring_detail: {
						location: "",
						distance: "",
						visit_by: "",
						estimation_cost: 0,
						hour_of_departure: "",
						maps: "",
						latitude: "",
						longitude: "",
					},
					main_operation: "",
					ofp: "",
					service_history: "",
					form_delta: "",
					pwc: "",
					file_attacment: "",
					dpc: "",
					files: "",
					odometer_in: '',
					instruction: ""
				},
				masters: {
					total_service: 0,
					total_part: 0,
				},
				customerDeposits: [],
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		computed: {
			// Vehicle sudah ter-load dari API?
			vehicleSelected() {
				return !!(this.models.vehicle_detail && this.models.vehicle_detail.id);
			},
			// Singkatan tipe WO (sama seperti view2.vue / sa2.vue)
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
			// Icon status (caution / check_3 / times)
			statusIcon() {
				switch (this.models && this.models.status) {
					case 'pending': return '/img/icon/caution.png';
					case 'close':   return '/img/icon/check_3.png';
					case 'cancel':  return '/img/icon/times.png';
					default:        return '';
				}
			},
			// Progress 8 indikator (logika identik view2.vue / sa2.vue)
			woProgressLevel() {
				const m = this.models || {};
				const status = m.status;
				const mech = m.mechanic_status;
				const checklistDone = m.status_unit_checklist === 'done';
				const partDone = m.partman_status === 'done';

				let level = 0;
				if (['on_progress', 'checking_karu', 'checking_sa', 'close'].includes(status)) level = 1;
				if (level >= 1 && checklistDone) level = 2;
				if (level >= 2 && partDone) level = 3;
				if (level >= 3 && ['waiting_queue', 'processing', 'review_foreman', 'done'].includes(mech)) level = 4;
				if (level >= 4 && mech === 'processing') level = 5;
				if (level >= 4 && (status === 'checking_karu' || mech === 'review_foreman')) level = 6;
				if (level >= 1 && status === 'checking_sa') level = 7;
				if (level >= 1 && status === 'close') level = 8;
				return level;
			},
			woProgressPercent() {
				return Math.round((this.woProgressLevel / 8) * 100);
			},
			// Background awan + icon cuaca (sama seperti view2.vue)
			cloudBackground() {
				const hour = new Date().getHours();
				if (hour >= 5 && hour < 10) return '/img/cloud/morning.png';
				if (hour >= 10 && hour < 15) return '/img/cloud/noon.png';
				if (hour >= 15 && hour < 18) return '/img/cloud/evening.png';
				return '/img/cloud/night.png';
			},
			weatherIcon() {
				const hour = new Date().getHours();
				if (hour >= 5 && hour < 10) return '/img/icon/cloud.png';
				if (hour >= 10 && hour < 17) return '/img/icon/day_mode.png';
				return '/img/icon/cloudy_night.png';
			},
			// Icon "Visit By" pada Stooring (sama seperti view2.vue)
			stooringVisitIcon() {
				const visit = (this.models.stooring_detail && this.models.stooring_detail.visit_by)
					? String(this.models.stooring_detail.visit_by).toLowerCase()
					: '';
				if (visit === 'motorcycle') return '/img/icon/motorcycle.png';
				if (visit === 'car')        return '/img/icon/van.png';
				if (visit === 'towing')     return '/img/icon/towing.png';
				return '';
			},
			// WARRANTY : 5 checkpoint (History 20 | Form Delta 40 | PWC 60 | Attachment 80 | DPC 100)
			warrantySteps() {
				const m = this.models || {};
				return [
					{ key: 'service_history', label: 'History',     value: 20,  file: m.service_history, done: !!m.service_history },
					{ key: 'form_delta',     label: 'Form Delta',   value: 40,  file: m.form_delta,     done: !!m.form_delta },
					{ key: 'pwc',            label: 'PWC',          value: 60,  file: m.pwc,            done: !!m.pwc },
					{ key: 'file_attacment', label: 'Attachment',   value: 80,  file: m.file_attacment, done: !!m.file_attacment },
					{ key: 'dpc',            label: 'DPC',          value: 100, file: m.dpc,            done: !!m.dpc },
				];
			},
			// persentase = checkpoint TERJAUH yang sudah ada file (kalau DPC ada -> 100%)
			warrantyProgress() {
				if (this.models && this.models.dpc) return 100;
				let progress = 0;
				this.warrantySteps.forEach(step => {
					if (step.done) progress = Math.max(progress, step.value);
				});
				return progress;
			},
			// warna bar hijau (sama seperti view2.vue)
			warrantyBarGradient() {
				return 'linear-gradient(90deg, #006400 0%, #32cd32 50%, #a8ff78 100%)';
			},
			// MECHANICS : kelompokkan assignment per mekanik (sama seperti view2/sa2)
			mechanicGroups() {
				const groups = [];
				const map = {};
				(this.models.assignments || []).forEach(item => {
					if (!item.work_order_service) return;
					const key = item.mechanic_id ? item.mechanic_id : 0;
					if (!map[key]) {
						map[key] = {
							mechanic_id: key,
							mechanic: (item.mechanic && item.mechanic.name) ? item.mechanic : null,
							items: []
						};
						groups.push(map[key]);
					}
					map[key].items.push(item);
				});
				return groups;
			},
		},
		methods: {
			// =============================================================
			// LOAD DATA WO (read-only kecuali parts)
			// =============================================================
			async getById() {
				const _ = this;
				if (_.$route.params.id) {
					try {
						const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
						const { data } = res.data;
						_.models.no = data.no;
						_.models.wo_return_number = data.wo_return_number;
						_.models.type = data.type;
						_.models.date = data.date;
						_.models.expired_at = data.expired_at;
						_.models.submission_date = data.submission_date;
						_.models.vehicle_id = data.vehicle_id;
						_.models.vehicle_detail = data.vehicle_detail;
						_.models.customer_id = data.customer_id;
						_.models.customer_detail = data.customer_detail;
						_.models.stooring_detail = Object.assign(
							{ location: "", distance: "", visit_by: "", estimation_cost: 0, hour_of_departure: "", maps: "", latitude: "", longitude: "" },
							data.stooring_detail || {}
						);
						_.models.pic_name = data.pic_name;
						_.models.pic_phone = data.pic_phone;
						_.models.complaints = data.complaints;
						_.models.requests = data.requests || [];
						_.models.assignments = data.assignments || [];
						_.models.instruction = data.instruction;
						_.models.odometer_in = data.odometer_in;
						_.models.estimation_cost = data.estimation_cost;
						_.models.estimation_note = data.estimation_note;
						_.models.estimation_time = data.estimation_time;
						_.models.status = data.status;

						// STATUS ROW
						_.models.status_display = data.status_display || '';
						_.models.status_payment_display = data.status_payment_display || '';
						_.models.status_complaints = data.status_complaints || '';
						_.models.status_complaints_display = data.status_complaints_display || '';
						_.models.status_unit_checklist = data.status_unit_checklist || '';
						_.models.status_unit_checklist_display = data.status_unit_checklist_display || '';
						_.models.partman_status = data.partman_status || '';
						_.models.partman_status_display = data.partman_status_display || '';
						_.models.mechanic_status = data.mechanic_status || '';
						_.models.mechanic_status_display = data.mechanic_status_display || '';
						_.models.created_by = data.created_by || null;
						_.models.karu_detail = data.karu_detail || null;
						_.models.estimation_created_by = data.estimation_created_by || null;
						_.models.note = data.note || '';
						_.models.cancel_reason = data.cancel_reason || '';

						// WARRANTY
						_.models.main_operation = data.main_operation;
						_.models.ofp = data.ofp;
						_.models.service_history = data.service_history;
						_.models.form_delta = data.form_delta;
						_.models.pwc = data.pwc;
						_.models.file_attacment = data.file_attacment;
						_.models.dpc = data.dpc || "";
						_.models.files = data.files || "";

						// Kosongkan dulu sebelum push (hindari duplikasi saat reload)
						_.models.parts = [];
						_.models.services = [];

						(data.parts || []).forEach((v) => {
							v.part = v.part_detail;
							delete v.part_detail;
							_.models.parts.push(v);
						});

						(data.services || []).forEach((v) => {
							v.service = v.service_detail;
							if (v.service) {
								v.service.price = v.service_price;
							}
							delete v.service_detail;
							_.models.services.push(v);
						});
					} catch (e) {
						_.$router.push({ name: 'page404' });
					}
				}
			},
			// Tambah baris part baru (partman_status kosong -> bisa diedit)
			addParts(){
				this.models.parts.push({
					id: 0,
					part: {},
					price: 0,
					qty: 1,
					image: "",
					sa_status: 2
				});
			},
			selectPart(target, row){
				const _ = this;
				let price = row.price;
				if(_.models.customer_detail.customer_type.code === 'PS'){
					price = row.price_partshop;
				}
				if(_.models.customer_detail.customer_type.code === 'WS'){
					price = row.price_workshop;
				}
				_.models.parts[target].part = row;
				_.models.parts[target].price = price;
			},
			// Hitung total service / part / grand total.
			// Stooring estimation TIDAK dihitung ulang — pakai nilai dari SA
			// (formula cabang di sa2.vue sudah memperhitungkan visit_by & fee).
			calculate(){
				const _ = this;
				_.models.estimation_time = 0;
				_.models.grand_total = 0;
				_.masters.total_service = 0;
				_.masters.total_part = 0;

				_.models.services.forEach((v) => {
					if(v.service){
						_.masters.total_service += Number(v.service.price);
						_.models.estimation_time += Number(v.service.service_time);
						_.models.grand_total += Number(v.service.price);
					}
				});

				_.models.parts.forEach((v) => {
					if(v.part){
						_.masters.total_part += Number(v.price) * Number(v.qty);
						_.models.grand_total += Number(v.price) * Number(v.qty);
					}
				});

				_.models.estimation_time = parseFloat(Number(_.models.estimation_time).toFixed(3));

				if (_.models.type === 'Stooring' && _.models.stooring_detail) {
					_.models.grand_total += Number(_.models.stooring_detail.estimation_cost || 0);
				}
			},
			// Validasi dulu di frontend, lalu POST ke endpoint partman
			save() {
				const _ = this;

				if (_.models.parts.length === 0) {
					_.$bvToast.toast('Parts is required. Please add at least one part.', {
						title: 'Warning',
						variant: 'danger',
						solid: true
					});
					return;
				}

				// Semua baris part wajib sudah dipilih dari modal search
				const emptyPart = _.models.parts.find(v => !v.part || !v.part.id);
				if (emptyPart) {
					_.$bvToast.toast('Please select a part for all rows before saving.', {
						title: 'Warning',
						variant: 'danger',
						solid: true
					});
					return;
				}

				// Harga tidak boleh di bawah Base Price (HPP)
				const invalidPart = _.models.parts.find(v =>
					v.part && Number(v.price) < Number(v.part.hpp)
				);
				if (invalidPart) {
					_.$bvToast.toast(
						`${invalidPart.part.code} cannot be less than "Base Price".`,
						{
							title: 'Warning',
							variant: 'danger',
							solid: true,
						}
					);
					return;
				}

				// Harga tidak boleh di bawah Minimum Price (setelah diskon maksimal)
				const invalidDiscountPart = _.models.parts.find(v =>
					v.part &&
					v.part.price &&
					v.part.maximum_discount &&
					Number(v.price) <= (Number(v.part.price) - (Number(v.part.price) * Number(v.part.maximum_discount) / 100)) &&
					Number(v.price) !== Number(v.part.price_partshop) &&
					Number(v.price) !== Number(v.part.price_workshop)
				);
				if (invalidDiscountPart) {
					_.$bvToast.toast(
						`${invalidDiscountPart.part.code} cannot be less than "Minimum Price".`,
						{
							title: 'Warning',
							variant: 'danger',
							solid: true,
						}
					);
					return;
				}

				_.$validator.validate().then(valid => {
					if (valid) {
						_.$axios.post(`${api.wo}/partman/${_.$route.params.id}`, _.models)
							.then((resp) => {
								_.$router.push({
									name: "viewWorkOrder",
									params: {
										id: resp.data.data.work_order.id
									}
								})
							})
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			async fetchCustomerDeposits(customer_id) {
				const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
				const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
				this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
			},
			// Tooltip pin Start (icon gears.png) -> "Start : <formatDateTime>"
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
			openVehicleHistoryModal() {
				this.$bvModal.show('VehicleHistoryModal');
			},
			closeVehicleHistoryModal() {
				this.$bvModal.hide('VehicleHistoryModal');
			},
			// Buka link Google Maps stooring di tab/popup baru
			// (sama seperti view2.vue / sa2.vue)
			openStooringMaps() {
				const rawUrl = (this.models.stooring_detail && this.models.stooring_detail.maps || '').trim();
				const url = rawUrl
					? (/^https?:\/\//i.test(rawUrl) ? rawUrl : `https://${rawUrl}`)
					: 'https://www.google.com/maps';
				const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(navigator.userAgent);
				if (isMobile) {
					window.location.href = url;
					return;
				}
				const width = 1200, height = 600;
				const left = window.screenX + Math.max(0, (window.outerWidth - width) / 2);
				const top  = window.screenY + Math.max(0, (window.outerHeight - height) / 2);
				window.open(url, 'StooringMapsPopup', `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`);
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
		},
		watch:{
			'models.parts': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.customer_id': {
				immediate: true,
				handler(val) {
					if (val) this.fetchCustomerDeposits(val);
				}
			},
		}
	}
</script>


