<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />

				<!-- MODE PENCARIAN CUSTOMER (hanya ADD dan customer belum dipilih) -->
				<div v-if="!isEdit && !customerSelected" class="form-so-customer-picker">
					<div class="area-box form-so-area-box-search-customer">
						<div class="search-customer-content">
							<p>Search Customer to start {{ $route.meta.label }}</p>
							<button type="button" class="btn btn-light btn-lg" @click="openCustomerModal">
								<img class="search-customer-icon mr-2" src="/img/icon/search.png" alt="Search Customer" />
								Customer
							</button>
						</div>
					</div>
				</div>

				<!-- FORM UTAMA -->
				<template v-else>
					<!-- DISPATCHER device -->
					<component
						:is="activeView"
						:models="models"
						:is-edit="isEdit"
						:show-consignment-toggle="showConsignmentToggle"
						:customer-selected="customerSelected"
						:customer-deposits="customerDeposits"
						:part-notes="partNotes"
                        :errors="$validator.errors"
						@update:models="models = $event"
                        @open-customer-modal="openCustomerModal"
						@select-customer="selectCustomer"
						@select-part="selectPart"
						@open-part-modal="openPartModalFromChild"
						@open-price-history="openPriceHistory"
						@add-parts="addParts"
						@remove-item="models.items.splice($event, 1)"
						@toggle-consignment="models.consignment = !models.consignment"
						@toggle-delivery="models.delivery = !models.delivery"
						@save="save"
						@back="$router.go(-1)"
						@show-part-notes="showPartNotesModal"
						@add-part-note-row="addPartNoteRow"
						@open-part-note-modal="openPartModal"
						@select-part-note="selectPartNote"
						@remove-part-note="removePartNote"
						@save-part-notes="savePartNotes"
						@duplicate-parts-to-notes="duplicatePartsToNotes"
					/>
				</template>

				<template #footer>
					<div v-if="(isEdit || customerSelected) && activeView !== 'FormSalesOrderMobile'" class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i> Back
							</button>
						</div>
						<div>
							<b-button
								v-if="models.consignment"
								variant="info"
								class="ml-2"
								@click="showPartNotesModal"
							>
								<i class="fa fa-sticky-note mr-1"></i> Notes Part
							</b-button>
							<b-button type="submit" variant="primary" class="btn-min-width float-right" @click="save">
								<template v-if="!$route.query.reopen_wo">
									<i class="fa fa-save mr-2"></i> Save
								</template>
								<template v-else>
									Send to Foreman
								</template>
							</b-button>
						</div>
					</div>
				</template>
			</b-card>
		</div>

		<!-- MODALS -->
		<PartModal ref="part" @selectPart="selectPart" @openPriceHistory="openPriceHistory"/>
		<CustomerModal ref="customer_modal" @selectCustomer="selectCustomer"/>
		<SalesOrderFactureItemModal ref="so_facture_item"/>
		<b-modal id="partNotesModal" size="lg" hide-footer hide-header>
			<b-card>
				<h5 class="mb-3">Part Notes</h5>
				<table class="table b-table table-striped">
					<thead>
						<tr>
							<th width="25%">Part</th>
							<th class="text-right" width="10%">Qty</th>
							<th class="text-center" width="15%">Status</th>
							<th class="text-center" width="15%"></th>
						</tr>
					</thead>
					<tbody>
						<template v-if="partNotes.length > 0">
							<tr v-for="(v, k) in partNotes" :key="v.id || k">
								<td>
									<div class="form-group-border">
										<div v-if="!v.part" class="text-center">
											<a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="openPartModal(k)">
												<i class="fa fa-search mr-2" />Search Part
											</a>
										</div>
										<div v-else class="my-1 cursor-pointer" @click="openPartModal(k)">
											<p class="m-0 fw-700">{{ v.part.barcode }}</p>
											<p class="m-0">{{ v.part.part_name }}</p>
										</div>
									</div>
								</td>
								<td>
									<input type="number" min="1" class="form-control text-right" v-model.number="v.qty" />
								</td>
								<td class="text-center">
									<span :class="{
										'badge badge-success': v.status === 'completed',
										'badge badge-warning': v.status === 'pending'
									}">
										{{ v.status }}
									</span>
								</td>
								<td align="center">
									<a class="btn btn-success btn-sm my-1" v-if="(k+1) == partNotes.length" href="javascript:void(0)" @click="addPartNoteRow">
										<i class="fa fa-plus"></i>
									</a>
									<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="removePartNote(k)">
										<i class="fa fa-trash"></i>
									</a>
								</td>
							</tr>
						</template>
						<tr v-else>
							<td colspan="4" align="center">
								<a href="javascript:void(0);" @click="addPartNoteRow" class="btn btn-success btn-sm">
									<i class="fa fa-plus mr-2"></i> Part
								</a>
							</td>
						</tr>
					</tbody>
				</table>
				<div class="d-flex justify-content-end">
					<b-button variant="primary" @click="savePartNotes">
						<i class="fa fa-save mr-2"></i> Save
					</b-button>
				</div>
			</b-card>
			<PartModal ref="partNoteModal" @selectPart="selectPartNote"/>
		</b-modal>
	</div>
</template>

<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import PartModal from '@/components/modals/part';
	import CustomerModal from '@/components/modals/customer';
    import SalesOrderFactureItemModal from '@/components/modals/sales_order_facture_item';
    import FormSalesOrderDesktop from './device/form/form2-desktop.vue';
    import FormSalesOrderTablet from './device/form/form2-tablet.vue';
    import FormSalesOrderMobile from './device/form/form2-mobile.vue';
	import moment from 'moment';

	export default {
		name: 'FormSalesOrder2',
		components: {
			ResponseAlert,
			PartModal,
			CustomerModal,
			SalesOrderFactureItemModal,
            FormSalesOrderDesktop,
            FormSalesOrderTablet,
            FormSalesOrderMobile,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					date: moment().format('YYYY-MM-DD'),
					customer_id: "",
					customer_detail: {},
					customer_type_id: "",
					consignment: false,
					delivery: false,
					note: "",
					pickup_by: "",
					discount: 0,
					grand_total: "",
					status: "waiting_facture",
					items: [],
				},
				masters: {
					customer_type: [],
				},
				customerDeposits: [],
				partNotes: [],
        		editingNoteIdx: null,

				// responsive
				isTabletView: false,
				isMobileView: false,
				viewportQueries: null,
				viewportHandler: null,

				// customer selection for ADD mode
				customerSelected: false,
			}
		},
		computed: {
    		isEdit() {
        		return !!this.$route.params.id;
		    },
			currentBranchId() {
        		return Number(this.$cookies.get('branchId'));
    		},
    		showConsignmentToggle() {
        		const customerTypeId = Number(this.models.customer_type_id);

        		if (!customerTypeId) {
            		return false;
		        }

        		if (this.currentBranchId === 4) {
            		return true;
		        }

        		return customerTypeId === 5 || customerTypeId === 6;
    		},
			activeView() {
				if (this.isMobileView) return 'FormSalesOrderMobile';
				if (this.isTabletView) return 'FormSalesOrderTablet';
				return 'FormSalesOrderDesktop';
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
			async selectCustomer(target, row){
    			const _ = this;
    			_.models.customer_id = row.id;
    			_.models.customer_detail = row;
    			_.models.customer_type_id = row.customer_type_id;
    			_.customerSelected = true;

    			if (!_.isEdit) {
        			await _.fillPickupByFromHistory(row.id);
    			}
			},
			async fillPickupByFromHistory(customerId) {
    			if (!customerId) {
        			this.models.pickup_by = "";
        			return;
    			}

    			try {
        			const res = await this.$axios.get(`${api.sales_order}`, {
            			params: {
                			customer_id: customerId,
                			branch_id: this.$cookies.get('branchId'),
                			orderby: 'id',
                			sort: 'desc',
                			per_page: 1,
            			}
        			});

        			const rows = res.data &&
            			res.data.data &&
            			res.data.data.data
            			? res.data.data.data
            			: [];

        			const lastSalesOrder = rows.find(row => row.pickup_by);

        			this.models.pickup_by = lastSalesOrder
            			? lastSalesOrder.pickup_by
            			: "";
    			} catch (error) {
        			this.models.pickup_by = "";
    			}
			},
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.sales_order}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.date = data.date;
							_.models.customer_id = data.customer_id;
							_.models.customer_detail = data.customer_detail
							_.models.customer_type_id = data.customer_type_id;
							_.models.consignment = data.consignment;
							_.models.delivery = data.delivery;
							_.models.note = data.note;
							_.models.subtotal = data.subtotal;
							_.models.grand_total = data.grand_total;
							_.models.status = data.status;
							_.models.sales_number = data.sales_number;        // TAMBAHKAN INI
							_.models.active_delivery_schedule = data.active_delivery_schedule; // TAMBAHKAN INI (agar delivery status & toggle bisa muncul)
							_.models.pickup_by = data.pickup_by;
							_.models.discount = data.discount;
							_.models.items = [];
							data.items.forEach((v) => {
								v.part = v.part_detail;
								_.models.items.push(v)
							});

							_.customerSelected = true;

							if (data.active_delivery_schedule && data.active_delivery_schedule.status === 'on_delivery') {
    							this.$router.push({
        							name: 'viewSalesOrder',
        							params: { id: data.id }
    							});
    							return;
							}
							
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				} else {
					// ADD mode: customerSelected stays false until user picks customer
					this.customerSelected = false;
				}
			},
			addParts(){
				this.models.items.push({
					part_id: 0,
					part: {},
					price: 0,
					qty: 1,
					status: 'ready',
					note: '/',
					discount: 0,
					discount_detail: {}
				});
			},
			selectPart(target, row){
				const _ = this;
				let price = row.price;
				if(_.models.customer_detail.customer_type && _.models.customer_detail.customer_type.code === 'PS'){
					price = row.price_partshop;
				}
				if(_.models.customer_detail.customer_type && _.models.customer_detail.customer_type.code === 'WS'){
					price = row.price_workshop;
				}
				_.models.items[target].part = row;
				_.models.items[target].part_id = row.id;
				_.models.items[target].price = price;
			},
			calculate() {
				const _ = this;
				_.models.subtotal = 0;
				_.models.discount = 0;
				_.models.grand_total = 0;
				_.models.items.forEach((v) => {
					_.models.discount += v.discount;
					_.models.subtotal += (v.price * v.qty) - v.discount;
				});
				_.models.grand_total += _.models.subtotal - _.models.discount;
			},
			save() {
    			const _ = this;
    			_.$validator.validate().then(valid => {
        			if (valid) {

						// Sales Man wajib diisi
            			// (FAB mobile memanggil save() langsung, jadi atribut
            			//  required pada input tidak menahan proses ini)
            			if (!String(_.models.pickup_by || '').trim()) {
                			_.$refs.response.setResponse('Sales Man is required', 'danger');
                			window.scrollTo(0, 0);
                			return;
            			}
						
            			let request = "";
            			const isCreate = !_.$route.params.id;
            			if (isCreate) {
                			request = _.$axios.post(api.sales_order, _.models);
            			} else {
                			request = _.$axios.post(`${api.sales_order}/${_.$route.params.id}`, _.models);
			            }
            			request
                			.then(async (resp) => {
                    			const salesOrderId = isCreate
                        			? resp.data.data.sales_order.id
                        			: _.$route.params.id;
                    			if (_.partNotes.length > 0) {
                        			for (const note of _.partNotes) {
                            			if (!note.part_id || !note.qty) continue;
                            			if (note.id) {
                                			await _.$axios.put(`/sales-order-part-notes/update/${note.id}`, {
                                    			qty: note.qty,
                                    			note: note.note,
                                    			status: note.status
                                			});
                            			} else {
                                			await _.$axios.post(`/sales-order-part-notes/${salesOrderId}`, {
                                    			part_id: note.part_id,
                                    			qty: note.qty,
                                    			note: note.note
                                			});
			                            }
                        			}
			                    }
                    			await _.$axios.post(`/sales-order-part-notes/sync-status/${salesOrderId}`);
                    			_.$router.push({
                        			name: "viewSalesOrder",
                        			params: { id: salesOrderId }
                    			});
                			})
                			.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
        			} else {
            			window.scrollTo(0, 0);
        			}
    			});
			},
			openPriceHistory(partId) {
    			const customerName = this.models.customer_detail && this.models.customer_detail.name
        			? this.models.customer_detail.name
        			: '';
    			this.$refs.so_facture_item.show(partId, customerName);
			},
			async fetchCustomerDeposits(customer_id) {
        		if (!customer_id) {
            		this.customerDeposits = [];
            		return;
        		}
        		const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
        		const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
        		this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
    		},
			showPartNotesModal() {
        		this.fetchPartNotes();
        		this.$bvModal.show('partNotesModal');
    		},
    		async fetchPartNotes() {
        		if (!this.$route.params.id) {
            		this.partNotes = [];
            		return;
		        }
        		const res = await this.$axios.get(`/sales-order-part-notes/${this.$route.params.id}`);
        		this.partNotes = res.data.data || [];
    		},
    		addPartNoteRow() {
        		this.partNotes.push({
            		part: null,
            		part_id: null,
            		qty: 1,
            		note: '',
            		status: 'pending'
        		});
    		},
    		openPartModal(idx) {
        		this.editingNoteIdx = idx;
        		this.$refs.partNoteModal.show('partNote', '', '', true, '', false, this.partNotes.map(n => n.part_id).filter(Boolean));
    		},
			openPartModalFromChild(index) {
    			this.$refs.part.show(index);
			},
    		selectPartNote(target, part) {
        		if (this.editingNoteIdx !== null) {
            		this.partNotes[this.editingNoteIdx].part = part;
            		this.partNotes[this.editingNoteIdx].part_id = part.id;
		        }
    		},
    		removePartNote(idx) {
        		if (this.partNotes[idx].id) {
            		this.$axios.delete(`/sales-order-part-notes/${this.partNotes[idx].id}`).then(() => {
                		this.partNotes.splice(idx, 1);
            		});
        		} else {
            		this.partNotes.splice(idx, 1);
		        }
    		},
    		async savePartNotes() {
    			if (!this.$route.params.id) {
        			this.$bvModal.hide('partNotesModal');
        			return;
			    }
    			for (const note of this.partNotes) {
        			if (!note.part_id || !note.qty) continue;
        			if (note.id) {
            			await this.$axios.put(`/sales-order-part-notes/update/${note.id}`, {
                			qty: note.qty,
                			note: note.note,
                			status: note.status
            			});
        			} else {
            			await this.$axios.post(`/sales-order-part-notes/${this.$route.params.id}`, {
                			part_id: note.part_id,
                			qty: note.qty,
                			note: note.note
            			});
			        }
			    }
    			this.$bvModal.hide('partNotesModal');
    			this.fetchPartNotes();
			},
			duplicatePartsToNotes() {
    			this.models.items.forEach(item => {
        			const exists = this.partNotes.some(
            			note => note.part_id === item.part_id && note.qty === item.qty
        			);
        			if (!exists) {
            			this.partNotes.push({
                			part: item.part,
                			part_id: item.part_id,
                			qty: item.qty,
                			note: '',
                			status: 'pending'
            			});
			        }
    			});
    			this.$bvModal.show('partNotesModal');
			},
			async syncPartNotesStatus() {
        		if (!this.$route.params.id) return;
        		await this.$axios.post(`/sales-order-part-notes/sync-status/${this.$route.params.id}`);
        		this.fetchPartNotes();
    		},
            openCustomerModal() {
                this.$refs.customer_modal.show('customer_id');
            },
		},
		watch:{
			'models.items': {
				handler(){
					this.calculate();
					this.syncPartNotesStatus();
				},
				deep: true
			},
			'models.customer_id': {
        		immediate: true,
        		handler(val) {
            		this.fetchCustomerDeposits(val);
        		}
    		},
		},
	}
</script>
