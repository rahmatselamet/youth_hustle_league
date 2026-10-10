<template>
  <div class="form-horizontal">
    <div class="animated fadeIn">
      <b-card>
        <!-- ============================================================
             TAMPILAN MENYESUAIKAN LEBAR LAYAR (pola delivery_schedule,
             patokan sama dengan dashboard.vue):
               desktop >= 1025px  |  tablet 541-1032px  |  HP <= 540px
        ============================================================ -->
        <component
          :is="activeView"
          :models="models"
          :customer-deposits="customerDeposits"
          :helpers="viewHelpers"
          :actions="viewActions"
        />

        <!-- ============ MODAL : SEND ESTIMATION TO WO (tetap di container) ============ -->
        <b-modal id="sendWoModal" size="md" hide-footer hide-header>
          <form class="form-horizontal" @submit.prevent="sendWo">
            <b-card class="position-relative">
              <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('sendWoModal')"></i>
              <h5 class="mb-4">Send Estimation to Work Order</h5>
              <ResponseAlert ref="response" />
              <b-row>
                <b-col md="12" class="mb-2">
                  <b-form-group v-bind:class="{ 'is-invalid': errors.has('Date of Receive Car')}" label="Date of Receive Car">
                    <b-form-input
                      type="date" v-model="models.submission_date" v-validate="'required'" data-vv-name="Date of Receive Car">
                    </b-form-input>
                    <div v-if="errors.has('Date of Receive Car')">
                      <p class="text-danger">{{ errors.first('Date of Receive Car') }}</p>
                    </div>
                  </b-form-group>
                  <b-form-group v-bind:class="{ 'is-invalid': errors.has('Current Odometer')}" label="Current Odometer">
                    <b-form-input
                      type="number" v-model="models.odometer_in" v-validate="'required'" data-vv-name="Current Odometer">
                    </b-form-input>
                    <div v-if="errors.has('Current Odometer')">
                      <p class="text-danger">{{ errors.first('Current Odometer') }}</p>
                    </div>
                  </b-form-group>
                  <b-form-group v-bind:class="{ 'is-invalid': errors.has('Estimation Complete')}" label="Estimation Complete">
                    <input
                      type="time"
                      step="60"
                      class="form-control"
                      v-model="models.estimation_note"
                      v-validate="'required'"
                      data-vv-name="Estimation Complete"
                    />
                    <div v-if="errors.has('Estimation Complete')">
                      <p class="text-danger">{{ errors.first('Estimation Complete') }}</p>
                    </div>
                  </b-form-group>
                  <div class="d-flex justify-content-end">
                    <b-button type="submit" variant="primary" class="btn-min-width float-right">
                      <i class="fa fa-save mr-2"></i>
                      Save
                    </b-button>
                  </div>
                </b-col>
              </b-row>
            </b-card>
          </form>
        </b-modal>

        <!-- ============ MODAL : VEHICLE HISTORY (tetap di container) ============ -->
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

        <!-- ============ FOOTER BUTTONS (tetap di container) ============ -->
        <template #footer>
          <div v-if="!isMobileView" class="d-flex justify-content-between align-items-center est2-footer">
            <div>
              <button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
                <i class="fa fa-arrow-left mr-2"></i>
                Back
              </button>
            </div>
            <div class="d-flex align-items-center">
              <button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger mr-2">
                <i class="fa fa-trash mr-2"></i>
                Delete
              </button>
              <router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
                <i class="fa fa-pencil mr-2"></i>
                Edit
              </router-link>
              <b-button v-if="$store.state.permission.send" type="button" @click="openSendWoModal" variant="success" class="btn-min-width float-right">
                <i class="fa fa-upload mr-2"></i>
                Set as WO
              </b-button>
              <b-dropdown variant="dark-blue" class="pull-right">
                <template #button-content>
                  <i class="fa fa-print mr-2"></i>
                </template>
                <b-dropdown-item @click="printWorkOrder">Work Order (PDF)</b-dropdown-item>
                <b-dropdown-item @click="printWorkOrderImage">Work Order (Image)</b-dropdown-item>
              </b-dropdown>
            </div>
          </div>
        </template>
      </b-card>
	  <!-- ============================================================
           FAB SPEED-DIAL "BUNGA MATAHARI" (khusus HP)
           - Pusat bunga = tombol utama (pojok kanan bawah)
           - Kelopak ICON-ONLY melingkar, urutan bawah -> atas :
             Delete -> Edit -> Print -> Set as WO
           - Back = lingkaran terpisah di pojok KIRI, sejajar tombol utama
           - Ubah jarak kelopak lewat --est2-fab-radius di <style>
      ============================================================ -->
      <div v-if="isMobileView" class="est2-fab-wrap" :class="{ 'is-open': fabOpen }">
        <!-- BACKDROP : klik area gelap untuk menutup -->
        <div v-if="fabOpen" class="est2-fab-backdrop" @click="closeFab"></div>

        <!-- BACK : pojok KIRI layar, sejajar dgn tombol utama -->
        <button
          type="button"
          class="est2-fab-side"
          title="Back"
          @click="closeFab(); $router.go(-1)"
        >
          <i class="fa fa-arrow-left"></i>
        </button>

        <!-- AREA KANAN : pusat bunga = tombol utama -->
        <div class="est2-fab-anchor">
          <!-- SUBMENU PRINT : panel di ATAS bunga -->
          <div v-if="fabPrintOpen" class="est2-fab-sub">
            <button type="button" class="est2-fab-subitem" @click="closeFab(); printWorkOrder()">
              <i class="fa fa-file-pdf-o"></i> Work Order (PDF)
            </button>
            <button type="button" class="est2-fab-subitem" @click="closeFab(); printWorkOrderImage()">
              <i class="fa fa-picture-o"></i> Work Order (Image)
            </button>
          </div>

          <!-- KELOPAK : icon-only melingkar.
               --est2-fab-angle : -90deg = kiri (paling bawah), 0deg = atas
               --est2-fab-delay : jeda mekar (bawah dulu -> atas kemudian) -->
          <div class="est2-fab-menu">
            <!-- 1. DELETE (kelopak paling bawah) : hanya user ber-akses delete -->
            <div class="est2-fab-slot" style="--est2-fab-angle: -90deg; --est2-fab-delay: 0s;">
              <button
                v-if="$store.state.permission.delete"
                type="button"
                class="est2-fab-item is-danger"
                title="Delete"
                @click="closeFab(); destroy()"
              >
                <i class="fa fa-trash"></i>
              </button>
            </div>

            <!-- 2. EDIT -->
            <div class="est2-fab-slot" style="--est2-fab-angle: -60deg; --est2-fab-delay: 0.05s;">
              <router-link
                v-if="$store.state.permission.update"
                :to="`/${config.uri}/edit/${models.id}`"
                class="est2-fab-item  is-primary"
                title="Edit"
                @click.native="closeFab"
              >
                <i class="fa fa-pencil"></i>
              </router-link>
            </div>

            <!-- 3. PRINT -> buka submenu -->
            <div class="est2-fab-slot" style="--est2-fab-angle: -30deg; --est2-fab-delay: 0.10s;">
              <button
                type="button"
                class="est2-fab-item"
                :class="{ 'is-sub-open': fabPrintOpen }"
                title="Print"
                @click="fabPrintOpen = !fabPrintOpen"
              >
                <i class="fa fa-print text-tinfo"></i>
              </button>
            </div>

            <!-- 4. SET AS WO (kelopak paling ATAS) -->
            <div class="est2-fab-slot" style="--est2-fab-angle: 0deg; --est2-fab-delay: 0.15s;">
              <button
                v-if="$store.state.permission.send"
                type="button"
                class="est2-fab-item"
                title="Set as WO"
                @click="closeFab(); openSendWoModal()"
              >
                <i class="fa fa-upload text-success"></i>
              </button>
            </div>
          </div>

          <!-- TOMBOL UTAMA (pusat bunga) -->
          <button
            type="button"
            class="est2-fab-main"
            :title="fabOpen ? 'Close' : 'More actions'"
            @click="toggleFab()"
          >
            <i class="fa" :class="fabOpen ? 'fa-times' : 'fa-ellipsis-h'"></i>
          </button>
        </div>
      </div>
	  </div>
  </div>
</template>
<style scoped>
/* =============================================================
   KHUSUS CONTAINER view2.vue
   ============================================================= */

/* Footer tombol : jangan overflow di layar kecil (tablet) */
.est2-footer {
  flex-wrap: wrap;
  gap: 8px;
}

/* =============================================================
   FAB SPEED-DIAL "BUNGA MATAHARI" (khusus HP <= 540px)
   -------------------------------------------------------------
   Pusat bunga = .est2-fab-main (pojok kanan bawah).
   Kelopak icon melingkar mengelilinginya, mekar dari bawah ke atas.
   Back = lingkaran terpisah di pojok KIRI, sejajar tombol utama.
   VARIABEL ADJUST ada di blok .est2-fab-wrap.
   ============================================================= */
.est2-fab-wrap {
  position: fixed;
  left: 0;
  right: 0;
  bottom: calc(40px + env(safe-area-inset-bottom, 0px));  /* aman utk iPhone */
  z-index: 1030;                 /* di bawah modal bootstrap (1050) */
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 20px;
  pointer-events: none;          /* hanya tombol yang bisa diklik —
                                    konten halaman di belakang tetap jalan */

  /* ---------- VARIABEL YANG BISA DI-ADJUST ---------- */
  --est2-fab-size: 42px;         /* diameter tombol utama & tombol Back */
  --est2-fab-item-size: 42px;    /* diameter kelopak (icon) */
  --est2-fab-radius: 90px;      /* jarak kelopak dari pusat
                                    (makin besar = makin melebar) */
}

/* BACKDROP gelap di seluruh layar (hanya saat terbuka) */
.est2-fab-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.35);
  pointer-events: auto;
  z-index: 0;
}

/* ---------- BACK : pojok KIRI, sejajar dgn tombol utama ----------
   HANYA muncul saat FAB terbuka (lihat aturan
   ".est2-fab-wrap:not(.is-open) .est2-fab-side" di bawah) */
.est2-fab-side {
  position: relative;
  z-index: 2;                    /* di atas backdrop : Back tetap bisa diklik */
  pointer-events: auto;
  width: var(--est2-fab-size, 42px);
  height: var(--est2-fab-size, 42px);
  border: none;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgb(190, 190, 190);
  color: #888;
  font-size: 16px;
  cursor: pointer;
  /* box-shadow: 0 0 12px var(--uki-brand, rgba(187, 62, 8, 0.4)); */
  /* animasi : meluncur masuk dari kiri saat FAB dibuka */
  opacity: 1;
  transform: translateX(0);
  transition: opacity 0.18s ease, transform 0.22s ease;
}
.est2-fab-side:active { transform: scale(0.93); }

/* kondisi TERTUTUP : Back disembunyikan + tidak bisa diklik */
.est2-fab-wrap:not(.is-open) .est2-fab-side {
  opacity: 0;
  visibility: hidden;
  transform: translateX(-16px);  /* meluncur keluar ke kiri */
  pointer-events: none;
  transition: opacity 0.15s ease, transform 0.18s ease, visibility 0.18s;
}

/* ---------- AREA KANAN : pusat bunga = tombol utama ---------- */
.est2-fab-anchor {
  position: relative;
  z-index: 1;
  width: var(--est2-fab-size, 42px);
  height: var(--est2-fab-size, 42px);
  pointer-events: auto;
}

/* ---------- KELOPAK : panel lingkar icon ---------- */
.est2-fab-menu {
  position: absolute;
  left: 50%;
  top: 50%;                      /* pusat = tengah tombol utama */
  width: 0;
  height: 0;
  z-index: 1;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.18s ease, visibility 0.18s;
}
.est2-fab-wrap.is-open .est2-fab-menu {
  opacity: 1;
  visibility: visible;
}

/* 1 slot = 1 kelopak : diputar ke sudut lalu digeser sejauh radius,
   lalu diputar BALIK supaya icon selalu tegak (tidak ikut miring) */
.est2-fab-slot {
  position: absolute;
  left: 0;
  top: 0;
  width: 0;
  height: 0;
  transform:
    rotate(var(--est2-fab-angle, 0deg))
    translateY(calc(-1 * var(--est2-fab-radius, 110px)))
    rotate(calc(-1 * var(--est2-fab-angle, 0deg)));
}

/* kelopak : lingkaran ICON SAJA (tanpa label) */
.est2-fab-item {
  position: absolute;
  left: 0;
  top: 0;
  width: var(--est2-fab-item-size, 32px);
  height: var(--est2-fab-item-size, 32px);
  border: none;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #ffffff;
  color: #444444;
  font-size: 16px;
  text-decoration: none;
  cursor: pointer;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
  /* animasi : kuncup -> mekar */
  opacity: 0;
  transform: translate(-50%, -50%) scale(0.3);
  transition: opacity 0.18s ease, transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1),
              background 0.15s, color 0.15s, box-shadow 0.15s;
}
.est2-fab-wrap.is-open .est2-fab-item {
  opacity: 1;
  transform: translate(-50%, -50%) scale(1);
  /* mekar BERURUTAN dari bawah (Delete) ke atas (Set as WO) */
  transition-delay: var(--est2-fab-delay, 0s);
}
.est2-fab-item:active { transform: translate(-50%, -50%) scale(0.92); }

/* warna per aksi (nuansa tombol footer lama) */
.est2-fab-item.is-danger { color: #dc3545; }
.est2-fab-item.is-primary {
  background: linear-gradient(135deg, var(--uki-brand-solid, #bb3e08), var(--uki-brand-deep, #b94d1f));
  color: #ffffff;
}
/* item Print saat submenu terbuka : ditandai glow brand */
.est2-fab-item.is-sub-open {
  color: var(--uki-brand, #bb3e08);
  box-shadow: 0 4px 14px rgba(185, 77, 31, 0.45);
}

/* ---------- SUBMENU PRINT : panel di ATAS bunga ---------- */
.est2-fab-sub {
  position: absolute;
  right: 0;
  bottom: calc(100% + var(--est2-fab-radius, 80px) + var(--est2-fab-item-size, 32px) / 2 + 6px);  /* di atas kelopak Print */
  z-index: 2;
  display: flex;
  gap: 6px;
  padding: 6px;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
  animation: est2-fab-pop 0.18s ease;
}
.est2-fab-subitem {
  border: none;
  background: transparent;
  padding: 8px 12px;
  border-radius: 10px;
  font-size: 12px;
  font-weight: 600;
  color: #444444;
  white-space: nowrap;
  cursor: pointer;
}
.est2-fab-subitem:active { background: rgba(185, 77, 31, 0.12); }
@keyframes est2-fab-pop {
  from { opacity: 0; transform: translateY(8px); }
  to   { opacity: 1; transform: none; }
}

/* ---------- TOMBOL UTAMA (pusat bunga) ---------- */
.est2-fab-main {
  position: relative;
  z-index: 1;
  width: 100%;
  height: 100%;
  border: none;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.4);
  color: #888;
  font-size: 16px;
  cursor: pointer;
  box-shadow: 0 0 12px var(--uki-brand, rgba(187, 62, 8, 0.4));
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.est2-fab-main:active { transform: scale(0.93); }
.est2-fab-main .fa { transition: transform 0.2s ease; }
.est2-fab-wrap.is-open .est2-fab-main .fa { transform: rotate(90deg); }

/* Footer lama sudah tidak dipakai di HP (di-v-if kan) */
@media (max-width: 540px) {
  .est2-footer { display: none; }
}
</style>

<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import ReportUnitService from '@/views/report/unit_service/index.vue';
	import ViewEstimationDesktop from './view2-desktop.vue';
	import ViewEstimationTablet from './view2-tablet.vue';
	import ViewEstimationMobile from './view2-mobile.vue';

	export default {
		name: 'ViewEstimation',
		components: {
			ResponseAlert,
			ReportUnitService,
			ViewEstimationDesktop,
			ViewEstimationTablet,
			ViewEstimationMobile,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					vehicle_detail: {},
					customer_detail: {},
					parts: [],
					services: [],
					complaints: [],
					submission_date: "",
					odometer_in: "",
				},
				customerDeposits: [],
				serviceDiscounts: [],
        // ==== RESPONSIVE : deteksi lebar layar ====
				isTabletView: false,     // 541 - 1032 px
				isMobileView: false,     // <= 540 px
				// ==== FAB SPEED-DIAL (khusus HP) ====
				fabOpen: false,        // menu FAB terbuka / tertutup
				fabPrintOpen: false,   // submenu Print (PDF / Image) terbuka / tertutup
				viewportQueries: null,
				viewportHandler: null,
			}
		},
		created() {
			let _ = this
			_.getById();
		},
    mounted() {
			this.bindViewport();
		},
		beforeDestroy() {
			this.unbindViewport();
		},
		computed: {
      typeAbbr() {
        switch (this.models.type) {
        case 'General Service': return 'GR';
        case 'Stooring':       return 'STO';
        case 'Warranty Claim': return 'W-CL';
        default:               return this.models.type;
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
  				return combos.map(combo => combo.reduce((a, b) => a + b, 0));
			  },
  			// Grand total diskon (masing-masing opsi)
  			grandTotalDiscountOptions() {
    			return this.serviceDiscountOptions.map(opt => opt + Number(this.models.total_part || 0));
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
      },
      // =============================================================
			// RESPONSIVE : pilih tampilan sesuai lebar layar
			//   desktop >= 1025px | tablet 541-1032px | HP <= 540px
			// =============================================================
			activeView() {
				if (this.isMobileView) return 'ViewEstimationMobile';
				if (this.isTabletView) return 'ViewEstimationTablet';
				return 'ViewEstimationDesktop';
			},
			// nilai computed yang dibutuhkan template anak (desktop/tablet/mobile)
			viewHelpers() {
				return {
					typeAbbr: this.typeAbbr,
					hasAnyServiceDiscount: this.hasAnyServiceDiscount,
					serviceDiscountOptions: this.serviceDiscountOptions,
					grandTotalDiscountOptions: this.grandTotalDiscountOptions,
					cloudBackground: this.cloudBackground,
					weatherIcon: this.weatherIcon,
				};
			},
			// method yang dibutuhkan template anak
			viewActions() {
				return {
					openVehicleHistoryModal: () => this.openVehicleHistoryModal(),
					closeVehicleHistoryModal: () => this.closeVehicleHistoryModal(),
				};
			},
		},
		methods: {
      // =============================================================
			// RESPONSIVE : deteksi lebar layar (pola delivery_schedule/index.vue)
			// =============================================================
			syncViewport() {
				const width = typeof window !== 'undefined' ? window.innerWidth : 999;
				this.isMobileView = width <= 540;                  // HP (patokan dashboard)
				this.isTabletView = width > 540 && width <= 1032;  // tablet / iPad (patokan dashboard)
			},
			bindViewport() {
				if (typeof window === 'undefined') return;
				this.syncViewport();
				if (window.matchMedia) {
					this.viewportQueries = [
						window.matchMedia('(max-width: 1032px)'),
						window.matchMedia('(max-width: 540px)'),
					];
					this.viewportQueries.forEach((q) => {
						if (q.addEventListener) q.addEventListener('change', this.syncViewport);
						else q.addListener(this.syncViewport);
					});
					return;
				}
				// fallback browser lama
				this.viewportHandler = this.syncViewport;
				window.addEventListener('resize', this.viewportHandler);
			},
			unbindViewport() {
				if (this.viewportQueries) {
					this.viewportQueries.forEach((q) => {
						if (q.removeEventListener) q.removeEventListener('change', this.syncViewport);
						else q.removeListener(this.syncViewport);
					});
					this.viewportQueries = null;
				} else if (this.viewportHandler) {
					window.removeEventListener('resize', this.viewportHandler);
					this.viewportHandler = null;
				}
			},
			// getById() {
			// 	const _ = this;
			// 	if (_.$route.params.id) {
			// 		_.$axios.get(`${api.wo}/${_.$route.params.id}`)
			// 			.then(res => {
			// 				_.models = res.data.data;
			// 			}).catch(() => _.$router.push({
			// 				name: 'page404'
			// 			}));
			// 	}
			// },
      
			async getById() {
    			const _ = this;
    			if (_.$route.params.id) {
        			try {
            			const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
            			_.models = res.data.data;

            			// --- Tambahan: Fetch diskon untuk setiap service ---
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
            			// --- END Tambahan ---

						await this.fetchServiceDiscounts();

        			} catch (e) {
            			_.$router.push({ name: 'page404' });
			        }
    			}
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this estimation ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Estimation',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wo}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			printWorkOrder() {
				const _ = this
				window.open(_.models.print_url);
			},
			printWorkOrderImage() {
        		const _ = this;
        		// Ganti '/print/' jadi '/print-image/' pada url
        		let url = _.models.print_url.replace('/print/', '/print-image/');
        		window.open(url);
    		},
			sendWo(){
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						_.$axios.post(`${api.wo}/send/${_.models.id}`, {
							submission_date: _.models.submission_date,
							odometer_in: _.models.odometer_in,
							estimation_note: _.models.estimation_note,
						}).then(() => _.$router.push({
							name: _.config.uri
						}))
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
			openVehicleHistoryModal() {
                this.$bvModal.show('VehicleHistoryModal');
            },
            closeVehicleHistoryModal() {
                this.$bvModal.hide('VehicleHistoryModal');
            },
			openSendWoModal() {
            	// Set tanggal hari ini (format: YYYY-MM-DD)
            	const today = new Date();
            	const yyyy = today.getFullYear();
            	const mm = String(today.getMonth() + 1).padStart(2, '0');
            	const dd = String(today.getDate()).padStart(2, '0');
            	this.models.submission_date = `${yyyy}-${mm}-${dd}`;
				this.models.estimation_note = "";
            	this.$bvModal.show('sendWoModal');
        	},
			// ==== FAB SPEED-DIAL (khusus HP) ====
			toggleFab() {
				this.fabOpen = !this.fabOpen;
				if (!this.fabOpen) this.fabPrintOpen = false;
			},
			closeFab() {
				this.fabOpen = false;
				this.fabPrintOpen = false;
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
			},
			cartesianProduct(arr) {
  				return arr.reduce((a, b) => a.flatMap(d => b.map(e => d.concat([e]))), [[]]);
			},
		},
		watch: {
    		'models.customer_id': {
        		immediate: true,
        		handler(val) {
            		if (val) this.fetchCustomerDeposits(val);
        		}
    		},
		},
	}
</script>