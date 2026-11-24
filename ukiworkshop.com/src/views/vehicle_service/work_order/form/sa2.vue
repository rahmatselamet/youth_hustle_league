<template>
  <form class="form-horizontal" @submit.prevent="save">
    <div class="animated fadeIn">
      <b-card>
        <ResponseAlert ref="response" />

        <!-- TAMPILAN MENYESUAIKAN LEBAR LAYAR -->
        <component
          :is="activeView"
          :models="models"
          :masters="masters"
          :customer-deposits="customerDeposits"
          :helpers="viewHelpers"
          :actions="viewActions"
          :errors="errors"
          :is-edit="isEdit"
          :vehicle-selected="vehicleSelected"
          :show-stooring-maps="showStooringMaps"
          :extracting-coordinates="extractingCoordinates"
        />

        <template #footer>
			<div v-if="!isMobileView" class="d-flex justify-content-between align-items-center">
            <div>
              <button type="button" class="btn-action text-muted" @click="$router.go(-1)">
                <i class="fa fa-arrow-left mr-2"></i>
                Back
              </button>
            </div>
            <div>
              <b-button type="submit" variant="primary" class="btn-min-width float-right">
                <i :class="$route.query.reopen_wo ? 'fa fa-paper-plane mr-2' : 'fa fa-save mr-2'"></i>
                {{$route.query.reopen_wo ? "Send to Foreman" : "Save"}}
              </b-button>
            </div>
          </div>
        </template>
      </b-card>

	  <!-- FAB SPEED-DIAL (mobile, pola form2.vue estimation) -->
      <fab-speed-dial v-if="isMobileView" :items="fabItems" />

      <!-- MODALS (tetap di dispatcher) -->
      <VehicleModal ref="vehicle" @selectVehicle="selectVehicle"/>
      <PartModal ref="part" @selectPart="selectPart"/>
      <ServiceModal ref="service" @selectService="selectService"/>
      <EstimationModal ref="estimation" @selectEstimation="selectEstimation"/>

      <b-modal
        id="confirm-part-modal"
        v-model="showConfirmPartModal"
        title="Are you sure to input this additives part?"
        @ok="confirmSave"
        @cancel="cancelSave"
      >
        <div class="text-center">
          <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
        </div>
        <div v-for="part in issueParts" :key="part.id">
          - {{ part.part_barcode }} | {{ part.part_name }}
        </div>
        <template #modal-footer="{ ok, cancel }">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <button class="btn-action text-danger" @click="cancel()">
                <i class="fa fa-ban mr-2"></i>
                Cancel
              </button>
            </div>
            <div>
              <b-button variant="danger" @click="ok()">
                <i class="fa fa-tint mr-2"></i>
                Use Additives
              </b-button>
            </div>
          </div>
        </template>
      </b-modal>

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

      <b-modal
        id="confirm-credit-limit-modal"
        v-model="showCreditLimitModal"
        title="Credit Limit Warning"
        @ok="confirmCreditLimit"
        @cancel="cancelCreditLimit"
      >
        <div class="text-center">
          <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
        </div>
        <div class="text-center" v-if="creditLimitModalType === 'self'">
          This customer has reached the credit limit.<br>
          Please contact the management.<br><br>
          <b>Credit Limit :</b> {{ creditLimit | currency }}<br>
          <b>Not Paid Yet :</b> {{ totalDebit | currency }}<br><br>
          Are you sure to create work order?
        </div>
        <div class="text-center" v-else>
          This customer has reached the credit limit at another branch.<br><br>
          <table class="table" style="margin: 0 auto; width: 90%;">
            <thead>
              <tr>
                <th>Branch Name</th>
                <th>Credit</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="b in branchLimits" :key="b.branch_id">
                <td>{{ b.branch_name }}</td>
                <td>{{ b.debit | currency }}</td>
              </tr>
            </tbody>
          </table>
          <br>
          Are you sure to create work order?
        </div>
        <template #modal-footer="{ ok, cancel }">
          <button class="btn-action text-danger" @click="cancel()">
            <i class="fa fa-ban mr-2"></i>
            Cancel
          </button>
          <b-button variant="danger" @click="ok()">
            <i class="fa fa-check mr-2"></i>
            Yes, Force Limit
          </b-button>
        </template>
      </b-modal>
    </div>
  </form>
</template>
<style scoped>
/* =============================================================
   KHUSUS SA2.VUE — form Work Order (mode tambah / ubah)

   Skin layout BERSAMA (status-row, wo-row-up, wo-row-mid, wo-row-down,
   stooring/warranty box, calc dll) sudah ada di
   src/assets/scss/_wo-layout.scss dibungkus selector .view-wo-2,
   sehingga otomatis terpakai oleh file ini tanpa duplikasi.

   Style di bawah HANYA override versi FORM : sizing input, tinggi baris,
   layar STEP 1 search vehicle, form Stooring & form Warranty.
   ============================================================= */

/* ---------- STEP 1 : layar search vehicle (pola estimation/form2.vue) ---------- */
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

/* ---------- TOOLBAR pemilih tipe WO (mode tambah) ---------- */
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

/* ---------- Instruction (form) : textarea isi sisa ruang ---------- */
.issue-instruction textarea {
  min-height: 120px;
  height: 92%;
  font-size: 13px;
}

/* ---------- header Issue Information : judul kiri, tombol Open Estimation kanan ---------- */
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
/* ---------- form-mode : tinggi baris & sizing input (pola estimation/form2.vue) ---------- */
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

/* tombol ganti vehicle : ikut alur di dalam slot actions component VehiclePic */
.wo-pic-change { position: static; flex: 0 0 auto; }

/* ---------- VEHICLE PIC : PLAT NOMOR + STNK (khusus form SA) ----------
   Override variable --veh-* HARUS ditulis di elemen .vehicle-pic
   (tempat component vehicle_pic.vue mendeklarasikan semua variable-nya).
   Selector ".form-mode .vehicle-pic" di-compile Vue scoped menjadi
   ".form-mode .vehicle-pic[data-v-xxx]" = spesifisitas 0-3-0 -> MENANG atas
   style scoped component ".vehicle-pic[data-v-yyy]" = 0-2-0.
   [data-v] milik sa2.vue -> override TIDAK bocor ke view WO / halaman lain.

   Nilai di bawah = SAMA PERSIS dengan components/work_order/view2-desktop.vue. */
.form-mode .vehicle-pic {
  /* ---- PLAT NOMOR + STNK ---- */
  --veh-plate-min-w: 35%;          /* <<< KNOB lebar plat (ubah % sesuai kebutuhan) */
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
}

/* PIC name / PIC phone di info-5 */
.wo-info5-pic { display: flex; flex-direction: row; align-items: center; gap: 10px; min-width: 0; flex-wrap: wrap; }
.wo-info5-pic-item { display: flex; flex-direction: column; min-width: 0; }
.wo-info5-pic-label { font-size: 12px; font-weight: 500; color: #555; margin: 0; }
.wo-info5-pic .form-control { font-size: 11px; padding: 1px 6px; height: 22px; width: 108px; }

/* tabel service / parts / issue versi form : input lebih ringkas */
.service-table .form-control,
.parts-table .form-control,
.issue-table .form-control { font-size: 14px; padding: 2px 6px; height: 24px; }

/* ---------- STOORING INFORMATION (form, tata letak mengikuti view2) ---------- */
.wo-st-form-label { font-size: 11px; font-weight: 600; color: #666; }

/* kotak stooring: tinggi mengikuti isi supaya blok maps & lat/long tidak terpotong */
.view-wo-2 .row-down-service .stooring-info-box {
  flex: 0 0 auto;
  overflow: visible;
  gap: 6px;
}
/* netralkan margin-top:auto bawaan view2 supaya blok maps tetap rapat di bawah */
.view-wo-2 .stooring-info-box .wo-st-bottom { margin-top: 0; }
.view-wo-2 .stooring-info-box .wo-st-item { flex: 1 1 auto; }
.view-wo-2 .stooring-info-box .wo-st-info { flex: 1 1 auto; }

/* DISTANCE (input tengah atas) */
.view-wo-2 .wo-st-distance { display: flex; justify-content: center; }
.view-wo-2 .wo-st-distance-input {
  width: 170px; height: 26px; padding: 1px 8px;
  font-size: 14px; font-weight: 700; text-align: center;
}

/* LABELS : hour of departure (kiri) + location (kanan) */
.view-wo-2 .wo-st-labels { align-items: center; }
.view-wo-2 .wo-st-time-input { width: 120px; height: 26px; padding: 1px 6px; font-size: 13px; font-weight: 600; }
.view-wo-2 .wo-st-loc-input { width: 100%; height: 26px; padding: 1px 8px; font-size: 13px; }

/* VISIT BY (dropdown) */
.view-wo-2 .wo-st-visit-select {
  height: 28px; padding: 1px 22px 1px 8px;
  font-size: 13px; font-weight: 600;
}

/* TOGGLE chevron Google Maps (gaya sama seperti .wo-status-chevron) */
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

/* MAPS URL + LAT/LONG (isi, muncul saat chevron diklik) */
.view-wo-2 .wo-st-maps {
  margin-top: 2px; padding-top: 4px;
  display: flex; flex-direction: column; gap: 4px;
}
.view-wo-2 .wo-st-maps .form-control { height: 30px; font-size: 13px; }
.view-wo-2 .wo-st-latlng { display: flex; flex-direction: row; gap: 12px; }
.view-wo-2 .wo-st-latlng-item { display: flex; flex-direction: column; gap: 4px; flex: 1 1 0; min-width: 0; }

/* ---------- WARRANTY INFORMATION (form, tata letak mengikuti view2) ---------- */
/* kotak warranty : tinggi mengikuti isi supaya baris checkpoint + upload tidak terpotong */
.view-wo-2 .row-down-service .warranty-info-box {
  flex: 0 0 auto;
  overflow: visible;
}
/* baris aksi di bawah tiap checkpoint : Open File (file.png) + tombol upload (clip.png) */
.view-wo-2 .warranty-info-box .wo-wr-label-actions {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: center;
  gap: 4px;
  flex-wrap: wrap;
  margin-top: 2px;
}
/* baris bawah : Main Operation + OFP (input) */
.view-wo-2 .warranty-info-box .wo-wr-item { flex: 1 1 45%; }
.view-wo-2 .warranty-info-box .wo-wr-info { flex: 1 1 auto; min-width: 0; }
.view-wo-2 .warranty-info-box .wo-wr-info .form-control {
  height: 30px;
  font-size: 13px;
  padding: 2px 8px;
}
.view-wo-2 .warranty-info-box .wo-wr-info .text-danger { font-size: 11px; }

/* Foreman's Request : satu kolom penuh (tanpa kolom Mechanics) */
.wo-row-mid .wo-mid-box { min-height: 120px; }

@media (max-width: 540px) {
  /* Footer di HP digantikan FAB (pola form2.vue) */
  .card-footer { display: none !important; }
}
</style>
<script>
	import api from '@/utils/api.js'
	import { calculateBaseFare, calculateOplPrice } from "@/utils/helpers"
	import ResponseAlert from '@/components/response_alert';
	import VehicleModal from '@/components/modals/vehicle';
	import PartModal from '@/components/modals/part';
	import ServiceModal from '@/components/modals/service';
	import EstimationModal from '@/components/modals/estimation';
	import ReportUnitService from '@/views/report/unit_service/index.vue';
	import FormSaDesktop from './device/sa/sa2-desktop.vue';
	import FormSaTablet from './device/sa/sa2-tablet.vue';
	import FormSaMobile from './device/sa/sa2-mobile.vue';
	import moment from 'moment';
	import VueTimepicker from 'vue2-timepicker';
	import 'vue2-timepicker/dist/VueTimepicker.css';
	import FabSpeedDial from '@/components/fab_speed_dial.vue';

	export default {
		name: 'FormPkb',
		components: {
			ResponseAlert,
			VehicleModal,
			PartModal,
			ServiceModal,
			EstimationModal,
			VueTimepicker,
			ReportUnitService,
			FormSaDesktop,
      		FormSaTablet,
		    FormSaMobile,
			FabSpeedDial,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					no: "",
					type: "General Service",
					date: moment().format('YYYY-MM-DD'),
					expired_at: moment().format('YYYY-MM-DD'),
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
					status: "pending",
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
					parts: [],
					services: [],
					stooring_detail: {
						location: "",
						distance: "",
						visit_by: "",
						estimation_cost: 0,
						hour_of_departure: "",
						maps: "",        // URL Google Maps (baru)
						latitude: "",    // hasil "Get Coordinates" (baru)
						longitude: "",   // hasil "Get Coordinates" (baru)
					},

					main_operation: "",
					ofp: "",
					service_history: "",
					form_delta: "",
					pwc: "",
					file_attacment: "",
					dpc: "",
					files: "",

					requests: [],
					assignments: [],
					odometer_in: '',
					instruction: "",
					estimation_note: ""
				},
				masters: {
					total_service: 0,
					total_part: 0,
				},
				outcomeOptions: {}, // { [serviceIndex]: [outcomeList] }
				showConfirmPartModal: false,
				issueParts: [],
				pendingSave: false,
				customerDeposits: [],
				showCreditLimitModal: false,
				creditLimit: 0,
				totalDebit: 0,
				pendingVehicleRow: null,
				branchLimits: [],
				creditLimitModalType: 'self', // atau 'other'
				onLocToggles: [],
				showStatusDetail: false, // buka/tutup detail status-row (mode edit)
				extractingCoordinates: false, // loading tombol Get Coordinates (stooring)
				showStooringMaps: false, // buka/tutup blok Google Maps (stooring)
				isTabletView: false,
        		isMobileView: false,
        		viewportQueries: null,
        		viewportHandler: null,
			}
		},
		created() {
			let _ = this
			_.getById().then(() => {
				_.models.services.forEach((v, k) => {
					if (v.service.division_id == 201 && _.models.no) {
						_.fetchOutcomeOptions(k, _.models.no).then(() => {
							// Mapping selectedOutcome agar value-nya benar-benar object dari options
							if (v.outcome_number) {
								v.selectedOutcome = (_.outcomeOptions[k] || []).find(o => o.no === v.outcome_number) || null;
							}
						});
					}
				});
			});
		},
		mounted() { this.bindViewport(); },
beforeDestroy() { this.unbindViewport(); },
		computed: {
			// STEP 1 / STEP 2 : apakah vehicle sudah dipilih?
			vehicleSelected() {
				return !!(this.models.vehicle_detail && this.models.vehicle_detail.id);
			},
			isEdit() { return !!this.$route.params.id; },
activeView() {
  if (this.isMobileView) return 'FormSaMobile';
  if (this.isTabletView) return 'FormSaTablet';
  return 'FormSaDesktop';
},
viewHelpers() {
  const _ = this;
  return {
    typeAbbr: _.typeAbbr,
    estimatorName: _.estimatorName,
    statusIcon: _.statusIcon,
    woProgressLevel: _.woProgressLevel,
    woProgressPercent: _.woProgressPercent,
    cloudBackground: _.cloudBackground,
    weatherIcon: _.weatherIcon,
    stooringVisitIcon: _.stooringVisitIcon,
    warrantySteps: _.warrantySteps,
    warrantyProgress: _.warrantyProgress,
    warrantyBarGradient: _.warrantyBarGradient,
    mechanicGroups: _.mechanicGroups,
    mechanicBadgeClass: s => _.mechanicBadgeClass(s),
    pinStartTitle: v => _.pinStartTitle(v),
    pinFinishTitle: v => _.pinFinishTitle(v),
    getAvailableOutcomeOptions: k => _.getAvailableOutcomeOptions(k),
    hasAnyServiceDiscountInfo: _.hasAnyServiceDiscountInfo,
    totalServiceWithDiscounts: _.totalServiceWithDiscounts,
    totalGrandWithDiscounts: _.totalGrandWithDiscounts,
  };
},
viewActions() {
  const _ = this;
  return {
    searchVehicle: () => _.$refs.vehicle.show('vehicle_detail'),
    openEstimationModal: () => _.$refs.estimation.show(_.models.vehicle_detail.model_id),
    openServiceModal: k => _.$refs.service.show(k, _.models.vehicle_detail.model_id, _.models.vehicle_detail.brand_id),
    openPartModal: (k, isExisting) => {
      if (isExisting) {
        _.$refs.part.show(k, _.models.vehicle_detail.model_id, _.models.vehicle_detail.brand_id, false);
      } else {
        _.$refs.part.show(k, _.models.vehicle_detail.model_id, _.models.vehicle_detail.brand_id, false, '', false, _.models.parts.filter(p => p.part && p.part.id).map(p => p.part.id));
      }
    },
    setExpiredAt: () => _.setExpiredAt(),
    addComplaint: () => _.addComplaint(),
    addServices: () => _.addServices(),
    addParts: () => _.addParts(),
    onOutcomeSelected: (k, o) => _.onOutcomeSelected(k, o),
    handleOnLocToggle: v => _.handleOnLocToggle(v),
    openStooringMaps: () => _.openStooringMaps(),
    extractStooringCoordinates: () => _.extractStooringCoordinates(),
    storeImage: (e, key) => _.storeImage(e, key),
    openVehicleHistoryModal: () => _.openVehicleHistoryModal(),
    closeVehicleHistoryModal: () => _.closeVehicleHistoryModal(),
    toggleStooringMaps: () => { _.showStooringMaps = !_.showStooringMaps; },
  };
},
// FAB mobile (pola form2.vue estimation) : Save / Send to Foreman
fabItems() {
  const _ = this;
  const items = [];
  if (this.isEdit || this.vehicleSelected) {
    const isReopen = !!this.$route.query.reopen_wo;
    items.push({
      icon: isReopen ? 'fa fa-paper-plane text-success' : 'fa fa-save',
      title: isReopen ? 'Send to Foreman' : 'Save',
      class: 'is-primary',
      click: () => _.save(),
    });
  }
  return items;
},
			// Singkatan tipe WO (sama seperti components/work_order/view2.vue)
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
			// Icon status (caution / check_3 / times) - hanya untuk status-row mode edit
			statusIcon() {
				switch (this.models && this.models.status) {
					case 'pending': return '/img/icon/caution.png';
					case 'close':   return '/img/icon/check_3.png';
					case 'cancel':  return '/img/icon/times.png';
					default:        return '';
				}
			},
			// Progress 8 indikator (logika identik components/work_order/view2.vue)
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
			// Background awan + icon cuaca (sama seperti view2)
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
			// Icon "Visit By" pada Stooring (sama seperti components/work_order/view2.vue)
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
			// warna bar hijau (sama seperti components/work_order/view2.vue)
			warrantyBarGradient() {
				return 'linear-gradient(90deg, #006400 0%, #32cd32 50%, #a8ff78 100%)';
			},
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
	    	hasInvalidReason() {
        		return this.models.services.some(v =>
            		v.service.division_id != 201 &&
            		Number(v.service.price) < Number(v.service.default_price) &&
            		(!v.reason || v.reason.trim().length < 15)
        		);
    		},
			hasAnyServiceDiscountInfo() {
    			return (this.models.services || []).some(s =>
      				s.discounts &&
      				s.discounts.length > 0 &&
      				(!s.service.default_price || s.service.price >= s.service.default_price)
    			);
  			},
  			totalServiceWithDiscounts() {
    			const services = this.models.services || [];
    			let discountOptions = services.map(s => {
      				let price = s.service.price || 0;
      				const showDiscount = s.discounts && s.discounts.length > 0 && (!s.service.default_price || s.service.price >= s.service.default_price);
      				if (showDiscount) {
        				return s.discounts.map(d => {
          					if (d.discount_type === 'percent') {
            					return Math.round(price - (price * parseFloat(d.value) / 100));
          					} else if (d.discount_type === 'nominal') {
            					return Math.round(price - parseFloat(d.value));
          					} else {
            					return price;
          					}
        				});
      				} else {
        				return [Math.round(price)];
      				}
    			});

    			function combine(arr) {
      				return arr.reduce((a, b) => {
        				let result = [];
        				a.forEach(x => {
          					b.forEach(y => {
            					result.push([].concat(x, y));
          					});
        				});
        				return result;
      				});
    			}

    			let allCombinations = [];
    			if (discountOptions.length === 0) return [];
    			if (discountOptions.length === 1) {
      				allCombinations = discountOptions[0].map(x => [x]);
    			} else {
      				allCombinations = combine(discountOptions);
    			}

    			let totals = allCombinations.map(arr => arr.reduce((a, b) => a + b, 0));
    			totals = [...new Set(totals)].sort((a, b) => a - b);

    			return totals;
  			},
  			// totalGrandWithDiscounts() {
    		// 	const totalPart = this.masters.total_part || 0;
    		// 	return this.totalServiceWithDiscounts.map(totalService => totalService + totalPart);
  			// },
			totalGrandWithDiscounts() {
    			// Pastikan totalServiceWithDiscounts dan total_part sudah ada
    			const serviceDiscounts = this.totalServiceWithDiscounts || [];
    			const totalPart = Number(this.masters.total_part) || 0;
    			const isStooring = this.models.type === 'Stooring';
    			const stooringEstimation = isStooring && this.models.stooring_detail && this.models.stooring_detail.estimation_cost
      				? Number(this.models.stooring_detail.estimation_cost)
      				: 0;

    			// Hitung grand total per diskon
    			return serviceDiscounts.map(totalService => {
      				let grand = Number(totalService) + totalPart;
      				if (isStooring) {
        				grand += stooringEstimation;
      				}
      				return grand;
    			});
  			},
		},
		methods: {
			// async getById() {
    		// 	const _ = this;
    		// 	if (_.$route.params.id) {
        	// 		try {
            // 			const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
            // 			const { data } = res.data;
            // 			_.models.no = data.no;
            // 			_.models.wo_return_number = data.wo_return_number;
            // 			_.models.type = data.type;
            // 			_.models.date = data.date;
            // 			_.models.vehicle_id = data.vehicle_id;
            // 			_.models.vehicle_detail = data.vehicle_detail;
            // 			_.models.customer_id = data.customer_id;
            // 			_.models.customer_detail = data.customer_detail;
            // 			_.models.stooring_detail = data.stooring_detail;
            // 			_.models.pic_name = data.pic_name;
            // 			_.models.pic_phone = data.pic_phone;
            // 			_.models.complaints = data.complaints;
            // 			_.models.requests = data.requests;
            // 			_.models.instruction = data.instruction;
            // 			_.models.odometer_in = data.odometer_in;
            // 			_.models.submission_date = data.submission_date;
            // 			_.models.estimation_cost = data.estimation_cost;
            // 			_.models.estimation_note = data.estimation_note;
            // 			_.models.status = data.status;

            // 			// Warranty
            // 			_.models.main_operation = data.main_operation;
            // 			_.models.ofp = data.ofp;
            // 			_.models.service_history = data.service_history;
            // 			_.models.form_delta = data.form_delta;
            // 			_.models.pwc = data.pwc;
            // 			_.models.file_attacment = data.file_attacment;
			// 			_.models.dpc = data.dpc || "";

            // 			data.services.forEach(async (v) => {
            //     			v.service = v.service_detail;
            //     			v.service.price = v.service_price;
			// 				// Ambil harga default dari tabel services (API)
    		// 				try {
        	// 					const resService = await this.$axios.get(`/service/${v.service.id}`);
        	// 					v.service.default_price = Number(resService.data.data.price);
    		// 				} catch (e) {
        	// 					v.service.default_price = Number(v.service.price); // fallback
    		// 				}
            //     			// mapping outcome_number ke selectedOutcome
            //     			if (v.outcome_number) {
            //         			v.selectedOutcome = { no: v.outcome_number };
            //     			 }
            //     			 delete v.service_detail;
            //     			 _.models.services.push(v);
            // 			});
            // 			data.parts.forEach((v) => {
            //     			v.part = v.part_detail;
            //     			delete v.part_detail;
            //     			_.models.parts.push(v);
            // 			});
            // 			if(_.$route.query.reopen_wo){
            //     			_.models.type = 'Return'
            // 			}
            // 			if(_.models.wo_return_number){
            //     			window.location = '/#/work-order';
            // 			}
        	// 		} catch (e) {
            // 			_.$router.push({ name: 'page404' });
        	// 		}
    		// 	}
			// },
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
            			_.models.requests = data.requests;
						_.models.assignments = data.assignments || [];
            			_.models.instruction = data.instruction;
            			_.models.odometer_in = data.odometer_in;
            			_.models.submission_date = data.submission_date;
            			_.models.estimation_cost = data.estimation_cost;
            			_.models.estimation_note = data.estimation_note;
            			_.models.status = data.status;

            			// STATUS ROW (khusus mode edit) : field yang dibutuhkan view2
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

            			// Warranty
            			_.models.main_operation = data.main_operation;
            			_.models.ofp = data.ofp;
            			_.models.service_history = data.service_history;
            			_.models.form_delta = data.form_delta;
            			_.models.pwc = data.pwc;
            			_.models.file_attacment = data.file_attacment;
            			_.models.dpc = data.dpc || "";
						_.models.files = data.files || "";
						_.showStooringMaps = !!((_.models.stooring_detail && _.models.stooring_detail.maps));

            			// Kosongkan dulu services dan parts
            			_.models.services = [];
            			_.models.parts = [];

            			// Load services dari API
            			for (const [k, v] of data.services.entries()) {
                			v.service = v.service_detail;
                			v.service.price = v.service_price;
                			// Ambil harga default dari tabel services (API)
                			try {
                    			const resService = await this.$axios.get(`/service/${v.service.id}`);
                    			v.service.default_price = Number(resService.data.data.price);
                			} catch (e) {
                    			v.service.default_price = Number(v.service.price); // fallback
                			}
                			// mapping outcome_number ke selectedOutcome
                			if (v.outcome_number) {
                    			v.selectedOutcome = { no: v.outcome_number };
                			}
                			delete v.service_detail;
							// if (v.service) {
    						// 	v.service.original_price = v.service.price; // simpan harga master
    						// 	v.service.price = v.service_price; // harga transaksi
							// }
							// PASTIKAN discounts selalu ada
							v.discounts = [];
                			_.models.services.push(v);
            			}

            			// Setelah semua services di-load, fetch outcome options untuk setiap OPL
            			await Promise.all(
                			_.models.services.map(async (v, k) => {
                    			if (v.service.division_id == 201 && _.models.no) {
                        			await _.fetchOutcomeOptions(k, _.models.no);
                        			// Mapping selectedOutcome agar value-nya benar-benar object dari options
                        			if (v.outcome_number) {
                            			v.selectedOutcome = (_.outcomeOptions[k] || []).find(o => o.no === v.outcome_number) || null;
                        			}
                    			}
                			})
            			);

            			// Load parts dari API
            			data.parts.forEach((v) => {
                			v.part = v.part_detail;

							// === OPSI A: harga part lama yang desimal dibuat integer ===
                			v.price = Math.ceil(Number(v.price) || 0);
                			// ==========================================================
							
                			delete v.part_detail;
                			_.models.parts.push(v);
            			});

						// === Ambil diskon untuk semua service ===
            			const serviceIds = _.models.services.map(s => s.service_id);
            			const customerTypeId = _.models.customer_detail && _.models.customer_detail.customer_type_id;
            			if (serviceIds.length && customerTypeId) {
                			try {
                    			const resDiscount = await _.$axios.post('/discount-service/by-services', {
			                        service_ids: serviceIds,
            			            customer_type_id: customerTypeId
                    			});
                    			const discountsArr = resDiscount.data && resDiscount.data.data ? resDiscount.data.data : [];
                    			const discountsMap = {};
			                    discountsArr.forEach(item => {
            			            discountsMap[item.service_id] = item.discounts;
                    			});
                    			_.models.services.forEach(s => {
                        			s.discounts = discountsMap[s.service_id] || [];
                    			});
                			} catch (e) {
                    			_.models.services.forEach(s => {
                        			s.discounts = [];
                    			});
			                }
            			} else {
                			_.models.services.forEach(s => {
                    			s.discounts = [];
                			});
			            }
            			// === END Tambahan ===

            			if(_.$route.query.reopen_wo){
                			_.models.type = 'Return'
            			}
            			if(_.models.wo_return_number){
                			window.location = '/#/work-order';
            			}
        			} catch (e) {
            			_.$router.push({ name: 'page404' });
        			}
    			}
			},
			async selectVehicle(target, row) {
				const _ = this;
				const branchId = this.$cookies.get('branchId');
				try {
					// 1. Cek estimasi draft di cabang sendiri
					const resSelf = await _.$axios.get('/work-order', {
						params: {
							vehicle_id: row.id,
							status: 'draft',
							branch_id: branchId
						}
					});
					if (resSelf.data.data && resSelf.data.data.data && resSelf.data.data.data.length > 0) {
						_.$bvToast.toast(
							'Vehicle number is in the estimate. Please process via the estimate menu.',
							{
								title: 'Warning',
								variant: 'danger',
								solid: true
							}
						);
						return;
					}

					// 2. Cek estimasi draft di cabang lain
					const resOther = await _.$axios.get('/work-order', {
						params: {
							vehicle_id: row.id,
							status: 'draft'
							// tanpa branch_id, supaya cek semua cabang
						}
					});
					// Filter hasil, exclude cabang sendiri
					const otherBranchEst = (resOther.data.data && resOther.data.data.data)
						? resOther.data.data.data.filter(e => e.branch_id !== branchId)
						: [];
					if (otherBranchEst.length > 0) {
						// Ambil nama cabang-cabang lain
    					const branchNames = otherBranchEst
        					.map(e => e.branch ? e.branch.name : (e.branch_detail ? e.branch_detail.name : 'Unknown Branch'))
        					.filter((v, i, a) => v && a.indexOf(v) === i) // unik
        					.join(', ');
    					_.$bvToast.toast(
        					`Warning: This vehicle is in estimation at another branch (${branchNames}).`,
        					{
            					title: 'Info',
            					variant: 'warning',
            					solid: true
        					}
    					);
					}

					// Setelah cek estimasi, lakukan pengecekan limit kredit
    				const customerId = row.customer_detail.id;
    				const resCredit = await _.$axios.get(`/customer/${customerId}/credit-status?branch_id=${branchId}`);
    				const { limit, total_debit, other_branch_debit, branch_limits } = resCredit.data.data;
    				
      				// Simpan data untuk proses selanjutnya
      				_.creditLimit = limit;
      				_.totalDebit = total_debit;
					_.otherBranchDebit = other_branch_debit;
					_.branchLimits = branch_limits || [];
					if (limit > 0 && total_debit > limit) {
      					_.pendingVehicleRow = row;
      					_.showCreditLimitModal = true;
						_.creditLimitModalType = 'self';
      					return;
    				}

					// Jika cabang lain sudah limit, munculkan modal info
        			if (_.branchLimits.length > 0) {
            			_.pendingVehicleRow = row;
            			_.showCreditLimitModal = true;
            			_.creditLimitModalType = 'other';
            			return;
        			}

				} catch (e) {
					// Optional: handle error
				}
				// Lanjutkan proses seperti biasa
				_.models.vehicle_detail = row;
				_.models.vehicle_id = row.id;
				_.models.customer_detail = row.customer_detail;
				_.models.customer_id = row.customer_detail.id;
				_.setExpiredAt();
			},
			addParts(){
				this.models.parts.push({
					id: 0,
					part: {},
					price: 0,
					qty: 1,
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

				// === OPSI A: harga part yang masuk ke WO selalu integer ===
				price = Math.ceil(Number(price) || 0);
				// ===========================================================

				_.models.parts[target].part = row;
				_.models.parts[target].price = price;
			},
			addServices(){
				this.models.services.push({
					id: 0,
					service: {
						code: "",
						service_time: 0,
						other_information: "",
					},
					note: "",
					status: 2,
					mechanics: [],
					selectedOutcome: null,
					discounts: [] // tambahkan ini
				});
			},
			async fetchOutcomeOptions(serviceIndex, woNumber) {
				const _ = this;
				if (!woNumber) return;
				try {
					const res = await _.$axios.get('/outcome', {
						params: {
							wo_number: woNumber
						}
					});
					// Simpan hasil ke outcomeOptions per index service
					_.outcomeOptions = {
						..._.outcomeOptions,
						[serviceIndex]: res.data.data.data || res.data.data || []
					};
				} catch (e) {
					_.outcomeOptions = { ..._.outcomeOptions, [serviceIndex]: [] };
				}
			},
			async onOutcomeSelected(serviceIndex, outcome) {
    			const service = this.models.services[serviceIndex];
    			if (!outcome) {
        			// Ambil harga asli dari tabel services via API
        			try {
            			const res = await this.$axios.get(`/service/${service.service.id}`);
            			const originalPrice = res.data.data.price;
            			service.service.price = originalPrice;
        			} catch (e) {
            			// Jika gagal, fallback ke 0 atau default_price
            			service.service.price = service.service.default_price || 0;
        			}
        			return;
    			}
    			const requestAmount = Number(outcome.request_amount || 0);
    			const price = calculateOplPrice(requestAmount);
    			service.service.price = price;
			},
			// selectService(target, row){
			// 	const _ = this;
			// 	_.models.services[target].service = row;
			// 	_.models.services[target].service.default_price = row.price; // <-- simpan harga default
			// 	_.models.services[target].reason = "";
			// 	if (row.division_id == 201 && _.models.no) {
			// 		_.fetchOutcomeOptions(target, _.models.no);
			// 	}
			// },
			async selectService(target, row) {
    			const _ = this;
    			// Set data service seperti biasa
    			_.models.services[target].service = row;
    			_.models.services[target].service.default_price = row.price; // simpan harga default
    			_.models.services[target].reason = "";

    			// Ambil customer_type_id
    			const customerTypeId = _.models.customer_detail && _.models.customer_detail.customer_type_id;
    			if (!customerTypeId) {
        			_.models.services[target].discounts = [];
        			return;
    			}

    			// Ambil diskon dari API
    			try {
        			const res = await _.$axios.get(`${api.discount_service}/by-services`, {
            			params: {
                			service_ids: [row.id], // pastikan row.id adalah id service
                			customer_type_id: customerTypeId
            			}
        			});
        			const data = res.data.data || [];
        			const found = data.find(d => d.service_id == row.id);
        			_.models.services[target].discounts = found ? found.discounts : [];
    			} catch (e) {
        			_.models.services[target].discounts = [];
			    }

    			// Logika OPL tetap jalan
    			if (row.division_id == 201 && _.models.no) {
        			_.fetchOutcomeOptions(target, _.models.no);
    			}
			},
			addComplaint(){
				this.models.complaints.push({
					id: 0,
					complaint: "",
					status: "open"
				});
			},
			calculate(){
				const _ = this;
				_.models.stooring_detail.estimation_cost = 0;
				if(_.models.type === 'Stooring'){
					const visitBy = _.models.stooring_detail.visit_by; // default jika belum dipilih
					const distance = parseFloat(_.models.stooring_detail.distance || 0);
					const branch = _.$store.state.user.branch;

					if (!visitBy || !branch) return;

					let fee = 0;
					if (visitBy === 'motorcycle') {
						fee = branch.fee_per_distance;
					} else if (visitBy === 'car') {
						fee = branch.fee_by_car;
					} else if (visitBy === 'towing') {
						fee = branch.fee_by_towing;
					}

					const flatRate = branch.flat_rate;
					const baseFare = calculateBaseFare(flatRate, visitBy);

					let estimation = 0;
					if (distance <= 2.5) //2.5 limit basefare
						estimation = baseFare;
					 else
						estimation = baseFare + (((distance * 2) - 5) * fee); //5 diambil dari limit basefare *2 pulang pergi

					_.models.stooring_detail.estimation_cost = Math.ceil(estimation);
				}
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
				_.models.grand_total += _.models.stooring_detail.estimation_cost;
			},
			setExpiredAt(){
				const _ = this;
				let top = 0;
				if(_.models.customer_detail){
					top = _.models.customer_detail.customer_type ?  _.models.customer_detail.customer_type.top : 0;
				}
				_.models.expired_at = moment(_.models.date).add(top, 'days').format('YYYY-MM-DD');
			},
			// async selectEstimation(row) {
			// 	const _ = this;
			// 	_.models.parts = _.models.parts.concat(row.parts);

			// 	// Untuk services, mapping dulu agar setiap service punya default_price dari database
    		// 	for (const serviceObj of row.services) {
        	// 		// Pastikan ada id service
        	// 		if (serviceObj.service && serviceObj.service.id) {
            // 			try {
            //     			// Ambil harga default dari API
            //     			const res = await this.$axios.get(`/service/${serviceObj.service.id}`);
            //     			serviceObj.service.default_price = Number(res.data.data.price);
            // 			} catch (e) {
            //     			// fallback ke harga estimation jika gagal
            //     			serviceObj.service.default_price = Number(serviceObj.service.price);
            // 			}
        	// 		} else {
            // 			// fallback jika tidak ada id
            // 			serviceObj.service.default_price = Number(serviceObj.service.price || 0);
        	// 		}
        	// 		// Pastikan kolom reason ada
        	// 		if (typeof serviceObj.reason === 'undefined') {
            // 			serviceObj.reason = "";
        	// 		}
    		// 	}

			// 	_.models.services = _.models.services.concat(row.services);
			// },
			async selectEstimation(row) {
    			const _ = this;
    			_.models.parts = _.models.parts.concat(row.parts);

    			// Untuk services, mapping dulu agar setiap service punya default_price dari database
    			for (const serviceObj of row.services) {
			        // Pastikan ada id service
        			if (serviceObj.service && serviceObj.service.id) {
            			try {
                			// Ambil harga default dari API
                			const res = await this.$axios.get(`/service/${serviceObj.service.id}`);
                			serviceObj.service.default_price = Number(res.data.data.price);
            			} catch (e) {
                			// fallback ke harga estimation jika gagal
			                serviceObj.service.default_price = Number(serviceObj.service.price);
            			}
        			} else {
            			// fallback jika tidak ada id
            			serviceObj.service.default_price = Number(serviceObj.service.price || 0);
        			}
        			// Pastikan kolom reason ada
        			if (typeof serviceObj.reason === 'undefined') {
            			serviceObj.reason = "";
        			}
    			}

    			// Tambahkan ke models.services
    			const beforeCount = _.models.services.length;
    			_.models.services = _.models.services.concat(row.services);

    			// === PROSES DISKON ===
    			const customerTypeId = _.models.customer_detail && _.models.customer_detail.customer_type_id;
    			if (!customerTypeId) {
        			for (let i = beforeCount; i < _.models.services.length; i++) {
            			this.$set(_.models.services[i], 'discounts', []);
        			}
        			this.calculate && this.calculate();
        			return;
    			}

    			for (let i = beforeCount; i < _.models.services.length; i++) {
        			const serviceObj = _.models.services[i];
        			if (serviceObj.service && serviceObj.service.id) {
            			// Simpan harga asli (untuk kebutuhan diskon)
            			serviceObj.service.original_price = serviceObj.service.price;
            			try {
                			const res = await this.$axios.get(`${api.discount_service}/by-services`, {
                    			params: {
                        			service_ids: [serviceObj.service.id],
                        			customer_type_id: customerTypeId
                    			}
                			});
                			const data = res.data.data || [];
                			const found = data.find(d => d.service_id == serviceObj.service.id);
                			this.$set(serviceObj, 'discounts', found ? found.discounts : []);
            			} catch (e) {
                			this.$set(serviceObj, 'discounts', []);
            			}
        			} else {
            			this.$set(serviceObj, 'discounts', []);
			        }
    			}
    			this.calculate && this.calculate();
			},
			storeImage(event, models) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);
				
				// Tentukan menu sesuai field
    			let menu = models;
    			// Untuk field yang tidak langsung sama, bisa mapping manual jika perlu
    			// Contoh: if (models === 'file_attacment') menu = 'wo_file_attachment';

    			_.FormData.append('menu', menu);

    			// Ambil branch_id dari user login
    			const branch_id = this.$cookies.get('branchId');
    			_.FormData.append('branch_id', branch_id);

				if (_.models[models]) {
        			// Ambil nama file lama dari URL
        			const oldFileName = _.models[models].replace(/^.*\/storage\//, '');
        			_.FormData.append('old_file', oldFileName);
    			}
				_.$axios.post(`/upload`, _.FormData)
				.then((resp) => {
					_.models[models] = resp.data.data.file;
					//console.log(_.models[models]);

					// Tambahkan update ke backend jika sudah ada work order id
        			if (this.$route.params.id) {
            			// Update field ke backend
            			_.$axios.post(`${api.wo}/${this.$route.params.id}`, {
                			..._.models,
                			[models]: resp.data.data.file // pastikan path relatif
            			}).then(() => {
                			// Optional: reload data dari backend
                			_.getById();
            			});
			        }
				});
			},
			save() {
				const _ = this;
				// Validasi OPL: harga tidak boleh < request_amount outcome
				const oplInvalid = _.models.services.find(v =>
        			v.service.division_id == 201 &&
        			v.selectedOutcome &&
        			Number(v.service.price) < Number(v.selectedOutcome.request_amount)
    			);
    			if (oplInvalid) {
        			_.$bvToast.toast('Please check the outcome. It must not be under submission.', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
    			}
				// Validasi wajib isi outcome untuk OPL
				//const oplServiceWithoutOutcome = _.models.services.find(
				//	v => v.service.division_id == 201 && !v.selectedOutcome
				//);
				//if (oplServiceWithoutOutcome) {
				//	_.$bvToast.toast('Please fill in the outcome for OPL.', {
				//		title: 'Warning',
				//		variant: 'danger',
				//		solid: true
				//	});
				//	return;
				//}
				// ✅ Validasi manual: visit_by harus diisi jika type adalah 'Stooring'
				if (_.models.type === 'Stooring' && !_.models.stooring_detail.visit_by) {
					_.$bvToast.toast('Visit By is required when the type is Stooring.', {
						title: 'Warning',
						variant: 'danger',
						solid: true
					});
					return; // stop proses simpan
				}
				if (_.models.type === 'Stooring' && !_.models.stooring_detail.distance) {
  					_.$bvToast.toast('Distance is required when the type is Stooring.', {
    					title: 'Warning',
    					variant: 'danger',
    					solid: true
  					});
  					return;
				}
				// ✅ Validasi tambahan: hour_of_departure wajib diisi jika Stooring
    			if (_.models.type === 'Stooring' && !_.models.stooring_detail.hour_of_departure) {
        			_.$bvToast.toast('Hour of Departure is required when the type is Stooring.', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
			    }
				// ✅ Validasi tambahan: estimation
				if (!_.models.estimation_cost || _.models.estimation_cost <= 0) {
					_.$bvToast.toast('Estimation Cost must be filled in.', {
						title: 'Warning',
						variant: 'danger',
						solid: true
					});
					return;
				}

				if (!_.models.estimation_note) {
					_.$bvToast.toast('Estimation Complete must be filled in.', {
						title: 'Warning',
						variant: 'danger',
						solid: true
					});
					return;
				}

				// Validasi part: sub_division_id 305 dan customer_type_id 2,3,4,9
    			var customerTypeId = _.models.customer_detail.customer_type && _.models.customer_detail.customer_type.id ? _.models.customer_detail.customer_type.id : null;
				var issueParts = _.models.parts
        			.filter(function (v) {
        				return v.part &&
            				v.part.sub_division_id == 305 &&
            				[2, 3, 4, 9].includes(customerTypeId);
    				})
    				.map(function (v) {
        				return {
            				id: v.part.id,
							part_barcode: v.part.barcode,
            				part_name: v.part.part_name
        				};
    				});

				if (issueParts.length > 0) {
    				_.issueParts = issueParts;
    				_.showConfirmPartModal = true;
    				_.pendingSave = true;
    				return;
				}

				// ✅ Validasi harga part vs HPP
    			const invalidPart = _.models.parts.find(v =>
        			v.part && Number(v.price) < Number(v.part.hpp)
    			);
    			if (invalidPart) {
        			_.$bvToast.toast(
            			`${invalidPart.part.code} cannot be less than "Base Price".`,
            			{
                			title: 'Warning',
                			variant: 'danger',
                			solid: true
            			}
        			);
        			return;
    			}

    			// ✅ Validasi harga setelah diskon maksimal vs HPP
    			const invalidDiscountPart = _.models.parts.find(v =>
        			v.part &&
					v.part.price && // tambah di sini
        			v.part.maximum_discount &&
        			// (Number(v.price) - (Number(v.part.maximum_discount) / 100) * Number(v.price)) < Number(v.part.hpp)
					// Number(v.price) <= (Number(v.part.price) - (Number(v.part.price) * Number(v.part.maximum_discount) / 100))
					Number(v.price) <= (Number(v.part.price) - (Number(v.part.price) * Number(v.part.maximum_discount) / 100)) &&
    				// Tambahkan pengecualian jika price sama dengan price_partshop atau price_workshop
    				Number(v.price) !== Number(v.part.price_partshop) &&
    				Number(v.price) !== Number(v.part.price_workshop)
    			);
    			if (invalidDiscountPart) {
        			_.$bvToast.toast(
            			`${invalidDiscountPart.part.code} cannot be less than "Minimum Price".`,
            			{
                			title: 'Warning',
                			variant: 'danger',
                			solid: true
            			}
        			);
        			return;
    			}

				// Validasi Reason wajib diisi jika harga turun (selain OPL)
    			const invalidReason = _.models.services.find(v =>
        			v.service.division_id != 201 &&
        			Number(v.service.price) < Number(v.service.default_price) &&
        			(!v.reason || v.reason.trim().length < 15)
    			);
    			if (invalidReason) {
        			_.$bvToast.toast('Please fill in the Reason for price reduction (min 15 characters).', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
    			}

				// List field file yang harus path relatif
    			const fileFields = [
        			'service_history',
        			'form_delta',
        			'pwc',
        			'file_attacment',
        			'dpc'
    			];
    			fileFields.forEach(field => {
        			if (_.models[field] && _.models[field].startsWith('http')) {
            			_.models[field] = _.models[field].replace(/^.*\/storage\//, '');
			        }
    			});

				// --- Tambahan validasi baris kosong ---
    			const emptyService = _.models.services.find(v => !v.service || !v.service.id);
    			if (emptyService) {
        			_.$bvToast.toast('Please select a service for all rows before saving.', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
			    }
    			const emptyPart = _.models.parts.find(v => !v.part || !v.part.id);
    			if (emptyPart) {
        			_.$bvToast.toast('Please select a part for all rows before saving.', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
			    }

				_.doSave();
			},
			doSave() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.wo, _.models);
						} else {
							request = _.$axios.post(`${api.wo}/${_.$route.params.id}`, _.models);
						}
						request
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
			confirmSave() {
    			this.showConfirmPartModal = false;
    			if (this.pendingSave) {
        			this.pendingSave = false;
        			this.doSave(); // panggil save lagi, tapi modal sudah tidak muncul
    			}
			},
			cancelSave() {
    			this.showConfirmPartModal = false;
    			this.pendingSave = false;
    			// Tidak melakukan apa-apa, tetap di halaman
			},
			getAvailableOutcomeOptions(serviceIndex) {
    			const allowedStatus = [
        			'waiting_approve', 'waiting_facture', 'waiting_payment', 'partial_payment', 'paid'
    			];
    			const usedOutcomeNos = this.models.services
        			.filter((v, idx) => idx !== serviceIndex && v.selectedOutcome && v.selectedOutcome.no)
        			.map(v => v.selectedOutcome.no);

    			const options = (this.outcomeOptions[serviceIndex] || [])
        			.filter(o => allowedStatus.includes(o.status) && !usedOutcomeNos.includes(o.no))
        			.map(o => ({
            			value: o,
            			text: `${o.no} - ${o.note} [${o.status}]`,
            			disabled: o.status === 'waiting_approve' // <-- disable jika status waiting_approve
        			}));

    			// Tambahkan pilihan kosong di paling atas
    			return [{ value: null, text: '-- Please Select Outcome --' }, ...options];
			},
			async fetchCustomerDeposits(customer_id) {
        		const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
        		const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
        		this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
    		},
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
			confirmCreditLimit() {
  				// User klik Yes, lanjut proses
  				if (this.pendingVehicleRow) {
    				const row = this.pendingVehicleRow;
    				this.models.vehicle_detail = row;
    				this.models.vehicle_id = row.id;
    				this.models.customer_detail = row.customer_detail;
    				this.models.customer_id = row.customer_detail.id;
    				this.setExpiredAt();
    				this.pendingVehicleRow = null;
  				}
  				this.showCreditLimitModal = false;
			},
			cancelCreditLimit() {
  				// User klik No, buka lagi VehicleModal
  				this.showCreditLimitModal = false;
  				this.pendingVehicleRow = null;
  				this.$refs.vehicle.show('vehicle_detail');
			},
			// Buka link Google Maps stooring di tab/popup baru.
			// Kalau link masih KOSONG -> tetap buka Google Maps (pola customer/form.vue => openMapsPopup).
			openStooringMaps() {
				const _ = this;
				const rawUrl = (_.models.stooring_detail && _.models.stooring_detail.maps || '').trim();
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
			// Ambil latitude & longitude dari link Google Maps stooring (pola customer/form.vue)
			async extractStooringCoordinates() {
				const _ = this;
				const rawUrl = (_.models.stooring_detail.maps || '').trim();
				if (!rawUrl) {
					_.$refs.response.setResponse('Please fill Google Maps URL first.', 'danger');
					return;
				}
				_.extractingCoordinates = true;
				try {
					const res = await _.$axios.post(`${api.maps}/extract-coordinate`, { url: rawUrl });
					const data = res.data.data || {};
					_.models.stooring_detail.maps = data.resolved_url || _.models.stooring_detail.maps;
					_.models.stooring_detail.latitude = data.latitude;
					_.models.stooring_detail.longitude = data.longitude;
					_.$bvToast.toast('Coordinates loaded successfully.', { title: 'Success', variant: 'success', solid: true });
				} catch (error) {
					const message = error && error.response && error.response.data && error.response.data.message
						? error.response.data.message
						: 'Failed to extract coordinates.';
					_.$refs.response.setResponse(message, 'danger');
				} finally {
					_.extractingCoordinates = false;
				}
			},
			getOnLocPrice(price) {
  				let percent = 0;
  				if (price <= 50000) percent = 0.5;
  				else if (price <= 299999) percent = 0.4;
  				else if (price <= 399999) percent = 0.3;
  				else percent = 0.2;
  				return Math.round(price + (price * percent));
			},
			async handleOnLocToggle(serviceObj) {
    			if (serviceObj.on_loc) {
      				if (!serviceObj.original_price) serviceObj.original_price = serviceObj.service.price;
      				serviceObj.service.price = this.getOnLocPrice(Number(serviceObj.original_price));
    			} else {
      				try {
        				const res = await this.$axios.get(`/service/${serviceObj.service.id}`);
        				serviceObj.service.price = Number(res.data.data.price);
        				serviceObj.original_price = Number(res.data.data.price);
      				} catch (e) {
        				serviceObj.service.price = serviceObj.service.default_price || 0;
        				serviceObj.original_price = serviceObj.service.default_price || 0;
      				}
    			}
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
			toggleStooringMaps() { this.showStooringMaps = !this.showStooringMaps; },
syncViewport() {
  const width = typeof window !== 'undefined' ? window.innerWidth : 999;
  this.isMobileView = width <= 540;
  this.isTabletView = width > 540 && width <= 1032;
},
bindViewport() {
  if (typeof window === 'undefined') return;
  this.syncViewport();
  if (window.matchMedia) {
    this.viewportQueries = [ window.matchMedia('(max-width: 1032px)'), window.matchMedia('(max-width: 540px)') ];
    this.viewportQueries.forEach(q => { if (q.addEventListener) q.addEventListener('change', this.syncViewport); else q.addListener(this.syncViewport); });
    return;
  }
  this.viewportHandler = this.syncViewport;
  window.addEventListener('resize', this.viewportHandler);
},
unbindViewport() {
  if (this.viewportQueries) {
    this.viewportQueries.forEach(q => { if (q.removeEventListener) q.removeEventListener('change', this.syncViewport); else q.removeListener(this.syncViewport); });
    this.viewportQueries = null;
  } else if (this.viewportHandler) {
    window.removeEventListener('resize', this.viewportHandler);
    this.viewportHandler = null;
  }
},
		},
		watch:{
			'models.type': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.services': {
        		handler(services) {
            		services.forEach((v) => {
                		if (
                    		v.service &&
                    		v.service.division_id != 201 &&
                    		Number(v.service.price) >= Number(v.service.default_price)
                		) {
                    		// Pastikan reason dihapus
                    		this.$set(v, 'reason', "");
                		}
            		});
            		this.calculate();
        		},
        		deep: true
    		},
			'models.parts': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.stooring_detail.visit_by': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.stooring_detail.distance': {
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
