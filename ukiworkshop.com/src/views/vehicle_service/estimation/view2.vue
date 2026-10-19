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
	    <!-- FAB SPEED-DIAL (mobile) : component bersama fab_speed_dial.vue -->
      <fab-speed-dial v-if="isMobileView" :items="fabItems" />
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

/* Footer lama sudah tidak dipakai di HP (di-v-if kan) */
@media (max-width: 540px) {
  .est2-footer { display: none; }
}
</style>

<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import ReportUnitService from '@/views/report/unit_service/index.vue';
	import ViewEstimationDesktop from './device/view/view2-desktop.vue';
	import ViewEstimationTablet from './device/view/view2-tablet.vue';
	import ViewEstimationMobile from './device/view/view2-mobile.vue';
  	import FabSpeedDial from '@/components/fab_speed_dial.vue';

	export default {
		name: 'ViewEstimation',
		components: {
			ResponseAlert,
			ReportUnitService,
			ViewEstimationDesktop,
			ViewEstimationTablet,
			ViewEstimationMobile,
      FabSpeedDial,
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
      // =============================================================
			// FAB (mobile) : daftar aksi — urutan BAWAH -> ATAS di lingkaran
			// Hak akses & kondisi status diputuskan DI SINI (bukan di component)
			// =============================================================
			fabItems() {
				const _ = this;
				const items = [];

				if (_.$store.state.permission.delete) {
					items.push({
						icon: 'fa fa-trash',
						title: 'Delete',
						class: 'is-danger',
						click: () => _.destroy(),
					});
				}
				if (_.$store.state.permission.update) {
					items.push({
						icon: 'fa fa-pencil',
						title: 'Edit',
						class: 'is-primary',
						click: () => _.$router.push('/' + _.config.uri + '/edit/' + _.models.id),
					});
				}
				if (_.$store.state.permission.send) {
					items.push({
						icon: 'fa fa-upload text-success',
						title: 'Set as WO',
						click: () => _.openSendWoModal(),
					});
				}
				items.push({
					icon: 'fa fa-print text-tinfo',
					title: 'Print',
					children: [
						{ label: 'Work Order (PDF)',   click: () => _.printWorkOrder() },
						{ label: 'Work Order (Image)', click: () => _.printWorkOrderImage() },
					],
				});
				return items;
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