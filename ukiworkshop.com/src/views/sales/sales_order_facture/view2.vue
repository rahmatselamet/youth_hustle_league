<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />

				<!-- DISPATCHER device -->
				<component
  					:is="activeView"
  					:models="models"
					:show-deposit-info="showDepositInfo"
   					:deposit-cust-name="depositCustName"
					@refresh="getById"
					@openPriceHistory="openPriceHistory"
					@showDiscountDetail="showDiscountDetail"
				/>

				<!-- FOOTER BUTTONS (hanya desktop & tablet) -->
				<template #footer>
					<div v-if="!isMobileView" class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div class="d-flex align-items-center">
							<template v-if="models.status === 'waiting_payment'">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="warning" class="btn-action text-danger">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="$store.state.permission.create && $store.state.permission.update" type="button" @click="checkCancelFacture" variant="danger" class="btn-action text-danger">
									<i class="fa fa-ban mr-2"></i>
									Cancel
								</button>
								<router-link
    								v-if="$store.state.permission.update && !isSalesOrderDeliveryLocked"
    								:to='`/${config.uri}/edit/${models.id}`'
    								title="Edit"
    								class="btn float-right btn-primary"
								>
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
							</template>
							<button v-if="models.status !== 'cancel'" type="button" @click="printSO" class="btn btn-dark-blue pull-right">
								<i class="fa fa-print"></i>
							</button>
						</div>
					</div>
				</template>
			</b-card>

			<!-- FAB (mobile only) -->
			<fab-speed-dial v-if="isMobileView" :items="fabItems" />
		</div>

		<!-- MODALS -->
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this sales order facture?</h5>
					<b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Reason">
								<textarea required="required" class="form-control" rows="4" v-model="models.cancel_reason"></textarea>
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center">
								<div>
									<button type="button" @click="$bvModal.hide('cancelModal')" variant="default" class="btn-action text-muted">
										<i class="fa fa-arrow-left mr-2"></i>
										Back
									</button>
								</div>
								<div>
									<b-button type="submit" variant="primary" class="btn-min-width float-right">
										<i class="fa fa-save mr-2"></i>
										Save
									</b-button>
								</div>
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
				</div>
  				<div v-else>
    				<i>No Data Available</i>
  				</div>
  			</b-card>
		</b-modal>

		<SalesOrderFactureItemModal ref="so_facture_item" />
	</div>
</template>

<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import Payment from './payment';
	import SalesOrderFactureItemModal from '@/components/modals/sales_order_facture_item';
    import SalesOrderFactureViewDesktop from './device/view/view2-desktop.vue';
    import SalesOrderFactureViewTablet from './device/view/view2-tablet.vue';
    import SalesOrderFactureViewMobile from './device/view/view2-mobile.vue';
	import FabSpeedDial from '@/components/fab_speed_dial.vue';

	export default {
		name: 'ViewSalesOrderFacture2',
		components: {
			ResponseAlert,
			Payment,
			SalesOrderFactureItemModal,
            SalesOrderFactureViewDesktop,
            SalesOrderFactureViewTablet,
            SalesOrderFactureViewMobile,
			FabSpeedDial,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					items: []
				},
				customerDeposits: [],
            	depositCustName: '',
            	showDepositInfo: false,
				discountDetailsMap: {},
    			showDiscountInfo: false,
    			selectedDiscount: null,

				// responsive
				isTabletView: false,
				isMobileView: false,
				viewportQueries: null,
				viewportHandler: null,
			}
		},
		computed: {
			activeView() {
				if (this.isMobileView) return 'SalesOrderFactureViewMobile';
				if (this.isTabletView) return 'SalesOrderFactureViewTablet';
				return 'SalesOrderFactureViewDesktop';
			},
			isSalesOrderDeliveryLocked() {
				const delivery = this.models.sales_order && this.models.sales_order.active_delivery_schedule;
				return !!(
					this.models.sales_order &&
					this.models.sales_order.delivery &&
					delivery &&
					['on_delivery', 'delivered'].includes(delivery.status)
				);
			},
			fabItems() {
				const _ = this;
				const items = [];
				if (_.models.status === 'waiting_payment') {
					if (_.$store.state.permission.delete) items.push({ icon: 'fa fa-trash', title: 'Delete', class: 'is-danger', click: () => _.destroy() });
					if (_.$store.state.permission.create && _.$store.state.permission.update) items.push({ icon: 'fa fa-ban', title: 'Cancel', class: 'is-danger', click: () => _.checkCancelFacture() });
					if (_.$store.state.permission.update && !_.isSalesOrderDeliveryLocked) items.push({ icon: 'fa fa-pencil', title: 'Edit', class: 'is-primary', click: () => _.$router.push(`/${_.config.uri}/edit/${_.models.id}`) });
				}
				if (_.models.status !== 'cancel') items.push({ icon: 'fa fa-print text-tinfo', title: 'Print', click: () => _.printSO() });
				return items;
			},
		},
		created() {
			this.getById();
		},
		mounted() {
			this.bindViewport();
		},
		beforeDestroy() {
			this.unbindViewport();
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
        	}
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
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.sales_order_facture}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
							if (_.models.customer && _.models.customer.id) {
                                _.fetchCustomerDeposits(_.models.customer.id);
                            }
							_.fetchAllDiscountDetails();
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			async fetchCustomerDeposits(customerId) {
            	const _ = this;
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this sales order facture ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep SO Facture',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.sales_order_facture}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.sales_order_facture}/cancel/${_.models.id}`,{
					cancel_reason: _.models.cancel_reason
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				});
			},
			printSO() {
				const _ = this
				window.open(_.models.print_url);
			},
			checkCancelFacture() {
    			const _ = this;
    			_.$axios.get(`${api.sales_order_facture}/check-cancel/${_.models.id}`)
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
			openPriceHistory(partId) {
    			const customerName =
        			(this.models.customer_detail && this.models.customer_detail.name) ||
        			(this.models.customer && this.models.customer.name) ||
        			'';

    			if (this.$refs && this.$refs.so_facture_item) {
    				this.$refs.so_facture_item.show(partId, customerName);
    			}
			},
			async fetchAllDiscountDetails() {
    			const ids = new Set();
    			(this.models.items || []).forEach(item => { if (item.discount_id) ids.add(item.discount_id); });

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
		},
	}
</script>
