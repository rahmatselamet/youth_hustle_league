<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
                <div class="display-table full-width">
					<strong class="card-title mb-2">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />

				<!-- ============================================================
				     DISPATCHER (pengatur tampilan) — mode lihat WORK ORDER FACTURE
				       desktop >= 1033px  ->  view2-desktop
				       tablet  541-1032px ->  view2-tablet
				       HP      <= 540px   ->  view2-mobile
				============================================================ -->
				<component
    				:is="activeView"
    				:models="models"
    				:roles="roles"
    				:payments="models.payments || []"
    				@viewPayment="viewPayment"
    				@getById="getById"
    				:show-deposit-info="showDepositInfo"
    				:deposit-cust-name="depositCustName"
				/>

				<!-- ============ FOOTER BUTTONS (tetap di container, gaya estimation) ============ -->
				<template #footer>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div class="d-flex align-items-center">
							<template v-if="models.status === 'waiting_payment'">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="$store.state.permission.create && $store.state.permission.update" type="button" @click="checkCancelFacture" variant="danger" class="btn-action text-danger">
									<i class="fa fa-ban mr-2"></i>
									Cancel
								</button>
								<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
							</template>
							<template v-if="models.status !== 'cancel'">
								<b-button type="button" v-if="$store.state.permission.payment && models.is_close === false" @click="$bvModal.show('CustomerSatisfactionModal')" variant="success" class="btn-min-width float-right text-white">
									<i class="fa fa-star mr-2"></i>
									Satisfaction
								</b-button>
								<b-dropdown variant="dark-blue" class="pull-right">
									<template #button-content>
										<i class="fa fa-print mr-2"></i>
									</template>
									<b-dropdown-item @click="printFactureImage">Invoice (Image)</b-dropdown-item>
									<b-dropdown-item @click="printFacture">Invoice (PDF)</b-dropdown-item>
									<b-dropdown-item @click="printDeliveryNote">Delivery Note</b-dropdown-item>
								</b-dropdown>
							</template>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<b-modal id="viewWofPayment" size="md" hide-footer hide-header>
  <div v-if="selectedPayment">
    <b-card class="position-relative">
      <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('viewWofPayment')"></i>
      <h5 class="mb-4">View Payment</h5>
      <b-row>
        <b-col md="12" class="mb-2">
          <b-form-group label="No">{{ selectedPayment.no }}</b-form-group>
          <b-form-group label="Date">{{ selectedPayment.date | formatDate }}</b-form-group>
          <template v-if="selectedPayment.payment_method_detail">
            <b-form-group label="Payment Method">{{ selectedPayment.payment_method_detail ? selectedPayment.payment_method_detail.name : "-" }}</b-form-group>
            <template v-if="selectedPayment.payment_method_detail.code === '05' && selectedPayment.customer_deposit_id">
              <b-form-group label="Deposit No">
                <span v-if="depositNumbers[selectedPayment.customer_deposit_id]">
                  {{ depositNumbers[selectedPayment.customer_deposit_id] }}
                </span>
                <span v-else>
                  {{ fetchDepositNumber(selectedPayment.customer_deposit_id) }}
                </span>
              </b-form-group>
            </template>
            <template v-if="selectedPayment.payment_method_detail.code === '02'">
              <b-form-group label="Bank Name">{{ selectedPayment.payment_detail.bank_name }}</b-form-group>
              <b-form-group label="Account Number">{{ selectedPayment.payment_detail.account_number }}</b-form-group>
              <b-form-group label="Account Name">{{ selectedPayment.payment_detail.account_name }}</b-form-group>
            </template>
            <template v-if="selectedPayment.payment_method_detail.code === '03' || selectedPayment.payment_method_detail.code === '04'">
              <b-form-group label="Card Number">{{ selectedPayment.payment_detail.card_number }}</b-form-group>
            </template>
          </template>
          <b-form-group v-if="selectedPayment.wallet_detail" label="Wallet">
            {{ selectedPayment.wallet_detail.name || "-" }}
            <template v-if="selectedPayment.wallet_detail.type === 'cashless'">
              <br>{{ selectedPayment.wallet_detail.bank_name }} {{ selectedPayment.wallet_detail.account_number }} a/n {{ selectedPayment.wallet_detail.account_name }}
            </template>
          </b-form-group>
          <b-form-group label="Amount">{{ selectedPayment.payment_amount | currency }}</b-form-group>
          <b-form-group label="Receipt">
            <p v-if="selectedPayment.receipt_url || selectedPayment.receipt" class="help-text">
              <a :href="selectedPayment.receipt_url || selectedPayment.receipt" target="_blank">View Receipt</a>
            </p>
          </b-form-group>
          <b-form-group label="Cashier">{{ selectedPayment.kasir_detail.name }}</b-form-group>
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <button type="button" @click="$bvModal.hide('viewWofPayment')" variant="default" class="btn-action text-muted">
                <i class="fa fa-arrow-left mr-2"></i> Back
              </button>
            </div>
            <div class="d-flex align-items-center">
              <button type="button" v-if="$store.state.permission.void" @click="voidPayment(selectedPayment)" variant="danger" class="btn-action text-danger mr-2">
                <i class="fa fa-money mr-2"></i> Void
              </button>
              <button type="button" @click="printReceipt(selectedPayment)" class="btn btn-dark-blue pull-right">
                <i class="fa fa-print"></i>
              </button>
            </div>
          </div>
        </b-col>
      </b-row>
    </b-card>
  </div>
</b-modal>
		<b-modal
    			id="CustomerSatisfactionModal"
    			size="md"
    			hide-footer
    			hide-header
    			centered
    			content-class="csat-modal-content"
			>
    		<form class="form-horizontal" @submit.prevent="rateWo">
        		<b-card class="position-relative csat-modal-card">
            		<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('CustomerSatisfactionModal')"></i>
            		<h5 class="mb-4 text-center csat-title">Please give us your star?</h5>
            		<div class="m-4 d-flex align-items-center justify-content-center">
                		<star-rating
                    		v-model="models.star"
                    		:increment="1"
                    		:show-rating="false"
                    		@rating-selected="onStarChange"
                    		:star-size="50"
                		></star-rating>
            		</div>
            		<div class="d-flex justify-content-center mb-3" style="font-size:3rem;">
                		<span v-if="models.star > 0">
                    		<span v-if="models.star <= 1">😭</span>
                    		<span v-else-if="models.star <= 2">🙏</span>
                    		<span v-else-if="models.star <= 3">😊</span>
                    		<span v-else-if="models.star <= 4">😍</span>
                    		<span v-else>❤️ 😍 ❤️</span>
                		</span>
            		</div>
            		<p class="text-center font-italic csat-feedback">{{ feedbackMessage }}</p>
            		<div class="d-flex justify-content-center mt-5">
						<button type="button" @click="$bvModal.hide('CustomerSatisfactionModal')" class="btn-action text-muted csat-btn">
							Cancel
						</button>
                		<b-button type="submit" variant="primary" class="btn-min-width float-right csat-btn">
                    		<i class="fa fa-save mr-2"></i>
							Save
                		</b-button>
            		</div>
        		</b-card>
    		</form>
		</b-modal>
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this work order facture?</h5>
					<b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Reason">
								<textarea required="required" class="form-control" rows="4" v-model="models.cancel_reason"></textarea>
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center">
								<button type="button" @click="$bvModal.hide('cancelModal')" variant="default" class="btn-action text-muted">
									<i class="fa fa-arrow-left mr-2"></i>
									Back
								</button>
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
		<b-modal v-model="showDiscountInfo" hide-footer hide-header>
			<b-card class="position-relative">
				<i class="fa fa-close btn-close-modal" @click="showDiscountInfo = false"></i>
				<h5 class="mb-4">Discount Info</h5>
  				<div v-if="selectedDiscount">
  					<div><b>Name :</b> <span class="text-muted ml-2">{{ selectedDiscount.name }}</span></div>
  					<div><b>Discount Type :</b> <span class="text-muted ml-2">{{ selectedDiscount.discount_type }}</span></div>
  					<div><b>Value :</b> <span class="text-muted ml-2">{{ selectedDiscount.value }}</span></div>
					<div><b>Terms :</b> <span class="text-muted ml-2">{{ selectedDiscount.terms_cond }}</span></div>
				</div>
  				<div v-else>
    				<i>No Data Available</i>
  				</div>
  			</b-card>
		</b-modal>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import Payment from './payment';
	import StarRating from 'vue-star-rating';
    import ViewWofDesktop from './device/view/view2-desktop.vue';
	import ViewWofTablet from './device/view/view2-tablet.vue';
	import ViewWofMobile from './device/view/view2-mobile.vue';

	export default {
		name: 'ViewWorkOrderFacture',
		components: {
			ResponseAlert,
			Payment,
			StarRating,
			ViewWofDesktop,
			ViewWofTablet,
			ViewWofMobile,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					work_order_detail: {
						vehicle_detail: {},
						customer_detail: {},
						parts: [],
						services: [],
						complaints: [],
						stooring_detail: {
							estimation_cost: 0,
						}
					},
					parts: {},
					services: {},
					star: 0
				},
				feedbackMessage: '',
				showDepositInfo: false,      // <--- Tambah ini
        		depositCustName: '',         // <--- Tambah ini
				specialDiscountUnlocked: false,
				loadingSpecialDiscount: false,
    			specialDiscountLoadingMessage: '',
    			maxSpecialDiscount: 0,
				specialDiscountInfo: { // untuk tahu info hitungan special discount
      				freq: null,
      				gross_profit: null,
      				percent: null,
    			},
				pph21Switch: false,
        		pph21Manual: false,
        		pph21Value: 0,
				serviceDiscountSwitch: false,
        		serviceDiscountValue: 0,
        		serviceDiscountNote: '',
				showServiceDiscountRow: false,
				discountDetailsMap: {}, // {id: {name, discount_type, value, ...}}
        		showDiscountInfo: false,
        		selectedDiscount: null,
                roles: [],
                // ==== RESPONSIVE : deteksi lebar layar ====
				isTabletView: false,     // 541 - 1032 px
				isMobileView: false,     // <= 540 px
				viewportQueries: null,
				viewportHandler: null,
				selectedPayment: null,
				depositNumbers: {},
			}
		},
        computed: {
			// ===== RESPONSIVE : pilih tampilan =====
			activeView() {
				if (this.isMobileView) return 'ViewWofMobile';
				if (this.isTabletView) return 'ViewWofTablet';
				return 'ViewWofDesktop';
			},
		},
		created() {
			let _ = this
			_.getById();
            _.fetchRoles();
			this.showServiceDiscountRow = !!this.models.service_discount_active;
		},
		watch: {
    		'models.customer': {
        		handler(val) {
            		if (val && val.id) {
                		this.fetchCustomerDeposits(val.id);
            		}
        		},
        		immediate: true
    		},
    		'models.status': {
        		handler() {
            		if (this.models.customer && this.models.customer.id) {
                		this.fetchCustomerDeposits(this.models.customer.id);
            		}
        		}
    		},
			'models.special_discount': {
    			handler(val) {
        			// Jika special_discount diubah ke 0, kunci lagi kolom dan munculkan plane
        			if (Number(val) === 0) {
            			this.specialDiscountUnlocked = false;
        			}
        			// Batasi agar tidak melebihi maxSpecialDiscount
        			if (this.maxSpecialDiscount && Number(val) > Number(this.maxSpecialDiscount)) {
            			this.models.special_discount = this.maxSpecialDiscount;
        			}
    			}
			},
			'models.pph21_active': {
        		handler(val) {
            		this.pph21Switch = !!val;
            		if (val) {
                		this.pph21Value = this.models.pph21;
            		} else {
                		this.pph21Value = 0;
            		}
        		},
        		immediate: true
    		},
			'models.service_discount_active': {
        		handler(val) {
					this.showServiceDiscountRow = !!val;
            		this.serviceDiscountSwitch = !!val;
            		if (val) {
                		this.serviceDiscountValue = this.models.service_discount;
            		} else {
                		this.serviceDiscountValue = 0;
		            }
        		},
        		immediate: true
    		},
			showServiceDiscountRow(val) {
        		if (!val) {
		            this.serviceDiscountSwitch = false;
        		    this.serviceDiscountValue = 0;
            		this.updateServiceDiscount(); // update ke backend
		        }
    		},
			serviceDiscountValue(val) {
        		const max = this.getMaxServiceDiscount();
        		if (Number(val) > max) {
            		this.serviceDiscountValue = max;
		        }
    		},
		},
		mounted(){
			this.bindViewport();
			setTimeout(() => {
				window.scrollTo(0, document.body.scrollHeight);
			},500);
		},
		beforeDestroy() {
			this.unbindViewport();
		},
		methods: {
            syncViewport() {
				const width = typeof window !== 'undefined' ? window.innerWidth : 999;
				this.isMobileView = width <= 540;
				this.isTabletView = width > 540 && width <= 1032;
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
			// 		_.$axios.get(`${api.wo_facture}/${_.$route.params.id}`)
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
            			const res = await _.$axios.get(`${api.wo_facture}/${_.$route.params.id}`);
            			_.models = res.data.data;
        			} catch {
            			_.$router.push({ name: 'page404' });
            			return;
			        }
			    }
    			await this.fetchAllDiscountDetails();
			},
			async fetchCustomerDeposits(customerId) {
        		const _ = this;
        		// hanya tampilkan jika status bukan cancel/paid
        		if (_.models.status === 'cancel' || _.models.status === 'paid') {
            		_.showDepositInfo = false;
            		return;
        		}
        		try {
            		const res = await _.$axios.get('/customer-deposit/available', {
                		params: { customer_id: customerId }
            		});
            		const deposits = res.data.data || [];
            		const available = deposits.find(d => d.status === 'approve' && d.remaining_amount > 0);
            		if (available) {
                		_.showDepositInfo = true;
                		_.depositCustName = available.cust_name || '';
            		} else {
                		_.showDepositInfo = false;
                		_.depositCustName = '';
            		}
        		} catch {
            		_.showDepositInfo = false;
            		_.depositCustName = '';
        		}
    		},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this work order facture ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Wo Facture',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wo_facture}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			updateSpecialDiscount(){
				const _ = this;
				_.$axios.post(`${api.wo_facture}/special_discount/${_.$route.params.id}`, {
					special_discount: _.models.special_discount,
				})
				.then(() => {
					_.getById();
				});
			},
			updateNote(){
				const _ = this;
				_.$axios.post(`${api.wo_facture}/update_note/${_.$route.params.id}`, {
					insurance_item: _.models.insurance_item,
				})
				.then(() => {
					_.getById();
				});
			},
			rateWo(){
				const _ = this;
				_.$axios.post(`${api.wo}/rate/${_.models.work_order_id}`, {
					star: _.models.star,
				})
				.then(() => {
					_.getById();
					_.$bvModal.hide('CustomerSatisfactionModal');
				});
			},
			printFacture() {
				const _ = this
				window.open(_.models.print_url);
			},
			printFactureImage() {
    			const _ = this
    			// Ganti url ke endpoint image
    			let url = _.models.print_url.replace('/print/', '/print-image/');
    			window.open(url);
			},
			printDeliveryNote() {
				const _ = this
				window.open(_.models.delivery_note_url);
			},
			checkCancelFacture() {
   		 		const _ = this;
    			_.$axios.get(`${api.wo_facture}/check-cancel/${_.models.id}`)
    			.then(() => {
        			_.$bvModal.show('cancelModal');
    			})
    			.catch(err => {
        			let msg = err.response && err.response.data && err.response.data.message
            			? err.response.data.message
            			: 'Cannot cancel this facture.';
        			_.$refs.response.setResponse(msg, 'danger');
    			});
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.wo_facture}/cancel/${_.models.id}`,{
					cancel_reason: _.models.cancel_reason
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				});
			},
			onStarChange(star) {
				this.models.star = star;
				if (star <= 1) {
					this.feedbackMessage = '" We apologize for the bad experience you had. We hope you will not be discouraged from coming again. "';
				} else if (star <= 2) {
					this.feedbackMessage = '" Thank you for the stars. We apologize if there are many shortcomings. We will try to improve our services. "';
				} else if (star <= 3) {
					this.feedbackMessage = '" It is an honor that you have a good experience with us. We will strive to be better. "';
				} else if (star <= 4) {
					this.feedbackMessage = '" Happy to hear that you are satisfied with our service ! We hope you will fall in love with our service in the future. "';
				} else {
					this.feedbackMessage = '" Wow !!! We are very happy to receive such a high ranking. May you always be healthy and continue to be blessed with good fortune. Thank you ! "';
				}
			},
			async startSpecialDiscountLoading() {
    			const _ = this;
    				_.loadingSpecialDiscount = true;
    				_.specialDiscountLoadingMessage = "ask to management programs.";
    				// Step 1
    				setTimeout(() => {
      					_.specialDiscountLoadingMessage = "system trying to calculate this facture.";
      						// Step 2
      						setTimeout(() => {
        						_.specialDiscountLoadingMessage = "looking into the possibility of giving a discount.";
        						// Step 3
        						setTimeout(() => {
          							_.specialDiscountLoadingMessage = "waiting for calculate discount.";
          							// Step 4
          							setTimeout(async () => {
            							// Selesai loading, jalankan kalkulasi
            							await _.unlockAndCalculateSpecialDiscount();
            							_.loadingSpecialDiscount = false;
            							_.specialDiscountLoadingMessage = '';
          							}, 5000);
        						}, 3000);
      						}, 3000);
    				}, 4000);
  			},
  			async unlockAndCalculateSpecialDiscount() {
    			const _ = this;
    			try {
      				const res = await _.$axios.post(`${api.wo_facture}/calculate-special-discount/${_.$route.params.id}`);
      				const maxDiscount = res.data.data.special_discount;
      				_.models.special_discount = maxDiscount;
      				_.specialDiscountUnlocked = true;
      				_.maxSpecialDiscount = maxDiscount;
					// Simpan info kalkulasi ( utk tau hasil hitungan special discount)
    				_.specialDiscountInfo.freq = res.data.data.freq;
    				_.specialDiscountInfo.gross_profit = res.data.data.gross_profit;
    				_.specialDiscountInfo.percent = res.data.data.percent;
      				// Langsung simpan ke backend
      				await _.$axios.post(`${api.wo_facture}/special_discount/${_.$route.params.id}`, {
        				special_discount: maxDiscount,
      				});
      				_.getById(); // refresh data dari backend
    			} catch (e) {
      				_.$refs.response.setResponse('Failed to calculate special discount', 'danger');
    			}
  			},
    		updateSpecialDiscount() {
    			const _ = this;
    			// Batasi input user tidak boleh melebihi maxSpecialDiscount
    			if (_.maxSpecialDiscount && Number(_.models.special_discount) > Number(_.maxSpecialDiscount)) {
        			_.models.special_discount = _.maxSpecialDiscount;
    			}
    			// Jika user hapus jadi 0, kunci lagi kolom
    			if (_.models.special_discount == 0) {
        			_.specialDiscountUnlocked = false;
    			}
    			_.$axios.post(`${api.wo_facture}/special_discount/${_.$route.params.id}`, {
        			special_discount: _.models.special_discount,
    			})
    			.then(() => {
        			_.getById();
    			});
			},
			async updatePph21() {
        		const _ = this;
        		await _.$axios.post(`${api.wo_facture}/update-pph21/${_.$route.params.id}`, {
            		pph21: _.pph21Value,
            		pph21_active: _.pph21Switch,
        		});
        		_.getById();
    		},
    		onTogglePph21(val) {
    			this.pph21Switch = val;
    			if (val) {
        			// Hitung subtotal service
        			const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        			const coupon = Number(this.models.coupon_discount || 0);
        			this.pph21Value = Math.round(0.025 * (subtotalService - coupon));
    			} else {
        			this.pph21Value = 0;
    			}
    			this.updatePph21();
			},
    		onManualPph21Input(val) {
        		this.pph21Value = val;
        		this.updatePph21();
    		},
			async updateServiceDiscount() {
        		const _ = this;
		        await _.$axios.post(`${api.wo_facture}/update-service-discount/${_.$route.params.id}`, {
        		    service_discount: _.serviceDiscountValue,
            		service_discount_active: _.serviceDiscountSwitch,
        		});
        		_.getById();
    		},
    		// onToggleServiceDiscount(val) {
    		// 	this.serviceDiscountSwitch = val;
    		// 	if (val) {
        	// 		// Hitung subtotal service
        	// 		const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        	// 		const coupon = Number(this.models.coupon_discount || 0);
			//         // Ganti optional chaining dengan pengecekan manual
        	// 		const percentage = this.models.branch && this.models.branch.service_discount_percentage
            // 			? Number(this.models.branch.service_discount_percentage)
            // 			: 0;
        	// 		this.serviceDiscountValue = Math.round(percentage / 100 * (subtotalService - coupon));
			//     } else {
        	// 		this.serviceDiscountValue = 0;
			//     }
    		// 	this.updateServiceDiscount();
			// },
			// jika di bawah 200rb, diskon service tetap 5rb
			onToggleServiceDiscount(val) {
    			this.serviceDiscountSwitch = val;
    			if (val) {
        			// Hitung subtotal service
        			const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        			const coupon = Number(this.models.coupon_discount || 0);
        			const afterCoupon = subtotalService - coupon;
        			const percentage = this.models.branch && this.models.branch.service_discount_percentage
            			? Number(this.models.branch.service_discount_percentage)
            			: 0;
        			if (afterCoupon < 200000) {
            			this.serviceDiscountValue = 5000;
        			} else {
            			this.serviceDiscountValue = Math.round(percentage / 100 * afterCoupon);
			        }
    			} else {
        			this.serviceDiscountValue = 0;
			    }
    			this.updateServiceDiscount();
			},
    		onManualServiceDiscountInput(val) {
    			const max = this.getMaxServiceDiscount();
    			if (Number(val) > max) {
        			this.serviceDiscountValue = max;
    			} else {
        			this.serviceDiscountValue = val;
			    }
    			this.updateServiceDiscount();
			},
			getMaxServiceDiscount() {
        		const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        		const coupon = Number(this.models.coupon_discount || 0);
        		const afterCoupon = subtotalService - coupon;
        		const percentage = this.models.branch && this.models.branch.service_discount_percentage
            		? Number(this.models.branch.service_discount_percentage)
            		: 0;
        		if (afterCoupon < 200000) {
            		return 5000;
        		} else {
		            return Math.round(percentage / 100 * afterCoupon);
		        }
    		},
			onInputServiceDiscount(val) {
		        const max = this.getMaxServiceDiscount();
        		if (Number(val) > max) {
            		this.serviceDiscountValue = max;
        		} else {
            		this.serviceDiscountValue = val;
		        }
    		},
			async fetchAllDiscountDetails() {
  				const ids = new Set();
  				(this.models.services || []).forEach(s => { if (s.discount_id) ids.add(s.discount_id); });
  				(this.models.parts || []).forEach(p => { if (p.discount_id) ids.add(p.discount_id); });

  				if (ids.size === 0) {
    				this.discountDetailsMap = {};
    				return;
				}

  				const map = {};
  				await Promise.all(Array.from(ids).map(async id => {
    				try {
      					const res = await this.$axios.get(`${api.discount}/${id}`);
      					if (res.data && res.data.data) {
        					map[id] = res.data.data;
      					}
    				} catch (e) {}
  				}));
  				this.discountDetailsMap = { ...map };
			},
    		showDiscountDetail(id) {
        		this.selectedDiscount = this.discountDetailsMap[id] || null;
        		this.showDiscountInfo = true;
    		},
            // Master role : utk menampilkan nama role kasir (kasir_detail.role_id -> name)
			fetchRoles() {
				const _ = this;
				_.$axios.get(`${api.role}?per_page=All`)
					.then((res) => { _.roles = (res.data && res.data.data) || []; })
					.catch(() => { _.roles = []; });
			},
			viewPayment(row) {
  this.selectedPayment = row;
  this.$bvModal.show('viewWofPayment');
},
voidPayment(payment) {
  const _ = this;
  _.$dialog.confirm(
    `
      <div class="delete-dialog-custom text-center">
        <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
        <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to void this payment ?</div>
      </div>
    `,
    {
      okText: '<i class="fa fa-hand-paper-o"></i> Yes, Void',
      okClass: 'btn btn-danger btn-delete-dialog',
      cancelText: 'Cancel',
      html: true
    })
    .then(() => {
      _.$axios.delete(`${api.wo_facture_payment}/${payment.id}`)
      .then(() => {
        _.$bvModal.hide('viewWofPayment');
        _.$refs.response.setResponse('Payment voided successfully', 'success');
        _.getById();
      }).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'))
    });
},
printReceipt(payment) {
  window.open(payment.print_url);
},
async fetchDepositNumber(depositId) {
  if (!depositId) return;
  if (this.depositNumbers[depositId]) return;
  try {
    const res = await this.$axios.get(`/customer-deposit/${depositId}`);
    this.$set(this.depositNumbers, depositId, res.data.data.no);
  } catch (e) {
    this.$set(this.depositNumbers, depositId, '-');
  }
},
		},
	}
</script>
<style scoped>
.csat-modal-content {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    background: #f8fafc;
}

.csat-modal-card {
    padding: 2.5rem 2rem;
    font-size: 1.25rem;
    border-radius: 1.5rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
}

.csat-title {
    font-size: 2rem;
    font-weight: 700;
}

.csat-feedback {
    font-size: 1.2rem;
    min-height: 2.5rem;
}

.csat-btn {
    font-size: 1.2rem;
    padding: 0.75rem 2.5rem;
    margin: 0 0.5rem;
    border-radius: 0.75rem;
}
</style>