<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}
						<!-- <span class="badge badge-primary">{{models.sales_number}}</span> -->
					</strong>
				</div>
				<ResponseAlert ref="response" />

				<!-- DISPATCHER device -->
				<component
  					:is="activeView"
  					:models="models"
  					:customer-deposits="customerDeposits"
  					:part-notes="partNotes"
  					:return-consignments="returnConsignments"
					@openPriceHistory="openPriceHistory"
				/>

				<!-- FOOTER BUTTONS -->
				<template #footer>
					<div v-if="!isMobileView" class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div class="d-flex align-items-center">
							<template v-if="models.status === 'waiting_facture'">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="warning" class="btn-action text-danger">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="canCancelSalesOrder" type="button" @click="$bvModal.show('cancelModal')" variant="danger" class="btn-action text-danger">
									<i class="fa fa-ban mr-2"></i>
									Cancel
								</button>
								<button v-if="showReturnConsignmentButton" type="button" class="btn-action text-warning" @click="showReturnConsignmentModal">
									<i class="fa fa-undo mr-1"></i>
									Return Consignment
								</button>
								<router-link :to='`/purchase-order/add?so_id=${models.id}`' title="Purchase Parts" class="btn-action text-success">
									<i class="fa fa-truck mr-1"></i>
									Purchase Parts
								</router-link>
								<router-link v-if="canEditSalesOrder" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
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

			<!-- FAB (mobile) -->
			<fab-speed-dial v-if="isMobileView" :items="fabItems" />
		</div>

		<!-- MODALS -->
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this sales order?</h5>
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

		<b-modal id="returnConsignmentModal" size="lg" hide-footer hide-header>
  			<form class="form-horizontal" @submit.prevent="submitReturnConsignment">
    			<b-card class="position-relative">
      				<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('returnConsignmentModal')"></i>
      				<h5 class="mb-4">Return Consignment</h5>
      				<b-row>
        				<b-col md="12">
          					<table class="table b-table table-striped">
            					<thead>
              						<tr>
                						<th width="40%">Part</th>
                						<th width="20%">Qty Available</th>
                						<th width="20%">Qty Return</th>
              						</tr>
            					</thead>
            					<tbody>
              						<tr v-for="(item, idx) in returnConsignmentItems" :key="item.part_id">
                						<td>
                  							<div class="fw-700">{{ item.part ? item.part.barcode : '-' }}</div>
                  							<div class="size12 text-gray-500">{{ item.part ? item.part.part_name : '-' }}</div>
                						</td>
                						<td>{{ item.max_qty }}</td>
                						<td>
                  							<input type="number" min="0" :max="item.max_qty" class="form-control" v-model.number="item.qty_return" />
                						</td>
              						</tr>
              						<tr v-if="returnConsignmentItems.length === 0">
                						<td colspan="3" class="text-center">No available part to return</td>
              						</tr>
            					</tbody>
          					</table>
        				</b-col>
      				</b-row>
      				<b-row>
        				<b-col md="12" class="d-flex justify-content-between align-items-center">
        					<button type="button" @click="$bvModal.hide('returnConsignmentModal')" class="btn-action text-muted">
        						<i class="fa fa-arrow-left mr-2"></i>Back
      						</button>
          					<b-button type="submit" variant="primary">
            					<i class="fa fa-save mr-2"></i>Save
          					</b-button>
        				</b-col>
    				</b-row>
    			</b-card>
  			</form>
		</b-modal>

		<SalesOrderFactureItemModal ref="so_facture_item"/>
	</div>
</template>

<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import SalesOrderFactureItemModal from '@/components/modals/sales_order_facture_item';
    import SalesOrderViewDesktop from './device/view/view2-desktop.vue';
    import SalesOrderViewTablet from './device/view/view2-tablet.vue';
    import SalesOrderViewMobile from './device/view/view2-mobile.vue';
	import FabSpeedDial from '@/components/fab_speed_dial.vue';

	export default {
		name: 'ViewSalesOrder2',
		components: {
			ResponseAlert,
			SalesOrderFactureItemModal,
            SalesOrderViewDesktop,
            SalesOrderViewTablet,
            SalesOrderViewMobile,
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
				hasFacture: false,
				returnConsignmentItems: [],
				hasAvailableItems: false,
				returnConsignments: [],
				partNotes: [],

				// responsive
				isTabletView: false,
				isMobileView: false,
				viewportQueries: null,
				viewportHandler: null,
			}
		},
		computed: {
			activeView() {
				if (this.isMobileView) return 'SalesOrderViewMobile';
				if (this.isTabletView) return 'SalesOrderViewTablet';
				return 'SalesOrderViewDesktop';
			},
			canCancelSalesOrder() {
				if (!this.$store.state.permission.create || !this.$store.state.permission.update) return false;
				if (this.hasFacture) return false;
				if (!this.models.delivery) return true;
				return this.models.latest_delivery_schedule
					&& this.models.latest_delivery_schedule.status === 'cancel';
			},
			isDeliveryLocked() {
				return this.models.active_delivery_schedule
					&& ['on_delivery', 'delivered'].includes(this.models.active_delivery_schedule.status);
			},
			canEditSalesOrder() {
				return this.$store.state.permission.update && !this.hasFacture && !this.isDeliveryLocked;
			},
			showReturnConsignmentButton() {
				return (
					this.models.consignment &&
					this.models.status === 'waiting_facture' &&
					this.hasFacture &&
					this.hasAvailableItems
				);
			},
			fabItems() {
				const _ = this;
				const items = [];
				if (_.models.status === 'waiting_facture') {
					if (_.$store.state.permission.delete) items.push({ icon: 'fa fa-trash', title: 'Delete', class: 'is-danger', click: () => _.destroy() });
					if (_.canCancelSalesOrder) items.push({ icon: 'fa fa-ban', title: 'Cancel', class: 'is-danger', click: () => _.$bvModal.show('cancelModal') });
					if (_.showReturnConsignmentButton) items.push({ icon: 'fa fa-undo text-warning', title: 'Return Consignment', click: () => _.showReturnConsignmentModal() });
					items.push({ icon: 'fa fa-truck text-success', title: 'Purchase Parts', click: () => _.$router.push(`/purchase-order/add?so_id=${_.models.id}`) });
					if (_.canEditSalesOrder) items.push({ icon: 'fa fa-pencil', title: 'Edit', class: 'is-primary', click: () => _.$router.push(`/${_.config.uri}/edit/${_.models.id}`) });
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
					_.$axios.get(`${api.sales_order}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
							_.fetchCustomerDeposits(_.models.customer_id);
							_.checkFacture(_.models.id);
							_.fetchReturnConsignments(_.models.id);
							_.fetchPartNotes(_.models.id);
						}).catch(() => _.$router.push({ name: 'page404' }));
				}
			},
			async fetchCustomerDeposits(customer_id) {
				if (!customer_id) { this.customerDeposits = []; return; }
				const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
				const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
				this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
			},
			async checkFacture(salesOrderId) {
				const res = await this.$axios.get(`${api.sales_order}/${salesOrderId}/has-facture`);
				this.hasFacture = res.data.data.has_facture;
				this.checkAvailableItems(salesOrderId);
			},
			async fetchReturnConsignments(salesOrderId) {
				const res = await this.$axios.get(`/sales-order/${salesOrderId}/return-consignments`);
				this.returnConsignments = res.data.data || [];
			},
			async checkAvailableItems(salesOrderId) {
				const res = await this.$axios.get(`/sales-order/${salesOrderId}/available-items`);
				this.hasAvailableItems = (res.data.data || []).length > 0;
			},
			async fetchPartNotes(salesOrderId) {
				const res = await this.$axios.get(`/sales-order-part-notes/${salesOrderId}`);
				this.partNotes = res.data.data || [];
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `<div class="delete-dialog-custom text-center">
                        <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                        <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this sales order ?</div>
                    </div>`,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Sales Order',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.sales_order}/${_.models.id}`)
						.then(() => _.$router.push({ name: _.config.uri }))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.sales_order}/cancel/${_.models.id}`, {
					cancel_reason: _.models.cancel_reason
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				});
			},
			printSO() {
				const _ = this;
				window.open(_.models.print_url);
			},
			async showReturnConsignmentModal() {
				const _ = this;
				try {
					const res = await _.$axios.get(`/sales-order/${_.models.id}/available-items`);
					_.returnConsignmentItems = (res.data.data || []).map(item => ({ ...item, qty_return: item.max_qty }));
					_.$bvModal.show('returnConsignmentModal');
				} catch (e) {
					_.$refs.response.setResponse('Failed to load available items', 'danger');
				}
			},
			async submitReturnConsignment() {
				const _ = this;
				const itemsToReturn = _.returnConsignmentItems.filter(i => i.qty_return > 0);
				if (itemsToReturn.length === 0) {
					_.$refs.response.setResponse('Please input at least one part to return.', 'danger');
					return;
				}
				try {
					await _.$axios.post(`/sales-order/return-consignment/${_.models.id}`, {
						items: itemsToReturn.map(i => ({ part_id: i.part_id, qty: i.qty_return }))
					});
					_.$bvModal.hide('returnConsignmentModal');
					_.getById();
					_.$refs.response.setResponse('Consignment returned successfully', 'success');
				} catch (e) {
					_.$refs.response.setResponse('Failed to return consignment', 'danger');
				}
			},
			openPriceHistory(partId) {
				const customerName = this.models.customer_detail && this.models.customer_detail.name
					? this.models.customer_detail.name : '';
				if (this.$refs && this.$refs.so_facture_item) {
					this.$refs.so_facture_item.show(partId, customerName);
				}
			},
		},
	}
</script>