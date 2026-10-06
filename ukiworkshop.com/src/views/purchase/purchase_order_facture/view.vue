<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}
						<span class="badge badge-primary">{{models.no}}</span>
					</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Facture Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.purchase_order">
							<b-col md="6">
								<b-form-group label="No">
									{{ models.no }}
								</b-form-group>
								<b-form-group v-if="models.partman_detail" label="Partman">
									{{ models.partman_detail.nik}} - {{ models.partman_detail.name}}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Date">
									{{ models.date | formatDate }}
								</b-form-group>
								<b-form-group label="Expired At">
									{{ models.expired_at | formatDate }}
								</b-form-group>
								<b-form-group label="Status">
									{{ models.status_display }} <i v-if="models.status == 'cancel'"> - {{models.cancel_reason}}</i>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Purchase Order Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.purchase_order">
							<b-col md="6">
								<b-form-group label="Purchase Order No">
									{{ models.purchase_order.no }}
								</b-form-group>
								<b-form-group label="Date">
									{{ models.purchase_order.date | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Note">
									{{ models.purchase_order.note}}
								</b-form-group>
								<b-form-group label="Status">
									{{ models.purchase_order.status_display}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>

				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Purchase Order Receive Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.purchase_order_receive">
							<b-col md="6">
								<b-form-group label="No">
									{{ models.purchase_order_receive.no }}
								</b-form-group>
								<b-form-group label="Date">
									{{ models.purchase_order_receive.date | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Status">
									{{ models.purchase_order_receive.status_display }}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Supplier Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.supplier_detail">
							<b-col md="6">
								<b-form-group label="Name">
									{{ models.supplier_detail.name }}
								</b-form-group>
								<b-form-group label="Address">
									{{ models.supplier_detail.address }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Phone">
									{{ models.supplier_detail.phone }}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Part Information
					</b-col>
					<b-col md="10" class="py-3">
						<table class="table b-table table-striped">
							<thead>
								<tr>
									<th width="25%">Part</th>
									<th width="15%">Facture No</th>
									<th class="text-right" width="15%">Qty</th>
									<th class="text-right" width="15%">Price</th>
									<th class="text-left" width="1%"></th>
									<th class="text-right" width="15%">Sell Price</th>
									<th class="text-right" width="15%">Subtotal</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.items.length > 0">
									<tr v-for="(v,k) in models.items" :key="k">
										<td>
											<template v-if="v.part_detail">
												<p class="m-0 fw-700">{{ v.part_detail.barcode }}</p>
												<p class="m-0">{{ v.part_detail.part_name }}</p>
												<p class="m-0">Type Order : {{ v.part_detail.type_order }}</p>
												<p class="m-0">PO : {{ v.po ? v.po.no : '-' }}</p>
												<p class="m-0">Correction Price : {{v.part.correction_price | currency}}</p>
												<p v-if="models.purchase_order && models.purchase_order.supplier_type === 'Goods Supplier'" class="m-0">
    												Delivery No : {{ v.delivery_no || '-' }}
												</p>
											</template>
										</td>
										<td align="left">
											{{ v.facture_no }}
										</td>
										<td align="right">
											{{ v.qty }}
										</td>
										<td align="right">
											{{ v.price | currency }}
											<span
    											v-if="v.part && v.part.correction_price != null && Number(v.price) > Number(v.part.correction_price)"
    											class="badge badge-danger mt-1"
    											style="display:block;"
											>
    											<i class="fa fa-exclamation-circle mr-1"></i>
    											You Hit<br>the "Correction Price"
											</span>
										</td>
										<td align="left">
											<i v-if="v.part_id" class="fa fa-tags text-success ml-2" style="cursor:pointer"
	 											@click="openPriceHistory(v.part_id)" title="History"></i>
										</td>
										<td align="right">
											{{ v.sell_price | currency }}
										</td>
										<td align="right">
											{{ (v.qty * v.price) | currency }}
										</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="7" align="center">
										No Data Available
									</td>
								</tr>
							</tbody>
						</table>
					</b-col>
				</b-row>
				<b-row v-if="$store.state.permission.payment || $store.state.permission.void" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Payment Information
					</b-col>
					<b-col md="10" class="py-3">
						<Payment 
							:purchase_order_id="models.purchase_order_id" 
							:purchase_order_facture_id="models.id"
							:payment_remaining="models.payment_remaining"
							:status_facture="models.status"
							@getById="getById" />
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="10" class="py-3">
						<template v-if="models.grand_total">
							<div class="d-flex">
								<label class="w-25 fw-70">Note:</label>
								<p class="w-75">{{models.note}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-70">File:</label>
								<p class="w-75" v-if="models.file">
									<a :href="models.file" target="_blank">View File</a>
								</p>
							</div>
							<div class="d-flex" v-if="models.supplier_detail && models.supplier_detail.id">
								<label class="w-25 fw-700">Cut Bills<br>( Part Warranty Claim ):</label>
								<div class="w-75">
									<template v-if="$store.state.permission.payment || $store.state.permission.void">
										<!-- Editable untuk user payment -->
										<template v-if="cutBillsOptions.length && !selectedCutBills.length && models.cut_bill_amount > 0">
											<strong>Total Cut Bills :</strong>
											<span class="ml-2">{{models.cut_bill_amount | currency}}</span>
										</template>
										<template v-else>
											<multiselect
												v-model="selectedCutBills"
												:options="cutBillsOptions"
												:multiple="true"
												:close-on-select="false"
												:clear-on-select="false"
												:preserve-search="true"
												placeholder="Select Cut Bills"
												label="text"
												track-by="value"
												:preselect-first="false"
												@input="onCutBillsChange"
											>
												<template #option="{ option }">
													<div>
														<strong>{{ option.text }}</strong>
														<div v-if="option.note">
															<small>{{ option.note }}</small>
														</div>
													</div>
												</template>
											</multiselect>
											<div class="mt-2 d-flex align-items-center">
												<strong>{{models.cut_bill_amount | currency}}</strong>
												<button
													type="button"
													class="btn-action text-success btn-sm ml-2"
													@click="saveCutBillsFacture"
													title="Save Cut Bills"
													style="padding:0;"
												>
													<i class="fa fa-save"></i>
												</button>
											</div>
										</template>
									</template>
									<template v-else>
										<!-- Readonly untuk user non-payment -->
										<span class="w-75 fw-700">{{models.cut_bill_amount | currency}}</span>
									</template>
								</div>
							</div>
							<div class="d-flex">
    							<label class="w-25 fw-700">Price Reduction:</label>
    							<p class="w-75 fw-700">{{models.price_reduction | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Grand Total:</label>
								<p class="w-75 fw-700">{{models.grand_total | currency}}</p>
							</div>
						</template>
					</b-col>
				</b-row>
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
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="$store.state.permission.create && $store.state.permission.update" type="button" @click="checkCancelFacture" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-ban mr-2"></i>
									Cancel
								</button>
								<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
							</template>
							<button v-if="models.status !== 'cancel'" type="button" @click="printPO" class="btn btn-dark-blue pull-right">
								<i class="fa fa-print"></i>
							</button>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this purchase order facture?</h5>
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
		<PurchaseOrderFactureItemModal ref="po_facture_item" />
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import Payment from './payment';
	import PurchaseOrderFactureItemModal from '@/components/modals/purchase_order_facture_item';
	import Multiselect from 'vue-multiselect';

	export default {
		name: 'ViewPurchaseOrderFacture',
		components: {
			ResponseAlert,
			Payment,
			PurchaseOrderFactureItemModal,
			Multiselect,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					purchase_order: {},
					supplier_detail: {},
					items: [],
					cut_bill_amount: 0,
            		grand_total: 0,
				},
				cutBillsOptions: [],
        		selectedCutBills: [],
        		selectedCutBillsDetails: [],
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		methods: {
			printPO() {
				const _ = this
				window.open(_.models.print_url);
			},
			// getById() {
			// 	const _ = this;
			// 	if (_.$route.params.id) {
			// 		_.$axios.get(`${api.po_facture}/${_.$route.params.id}`)
			// 			.then(res => {
			// 				_.models = res.data.data;

			// 				// Tambahkan delivery_no ke setiap item
            //         		if (_.models.purchase_order_receive && _.models.purchase_order_receive.items) {
            //             		_.models.items.forEach(item => {
            //                 		let deliveryNo = null;
            //                 		const found = _.models.purchase_order_receive.items.find(
            //                     		receiveItem => String(receiveItem.part_id) === String(item.part_detail.id)
            //                 		);
            //                 		if (found) {
            //                     		deliveryNo = found.delivery_no || null;
            //                 		}
            //                 		item.delivery_no = deliveryNo;
            //             		});
            //         		}
			// 			}).catch(() => _.$router.push({
			// 				name: 'page404'
			// 			}));
			// 	}
			// },
			async getById() {
    			const _ = this;
    			if (_.$route.params.id) {
        			try {
            			const res = await _.$axios.get(`${api.po_facture}/${_.$route.params.id}`);
            			_.models = res.data.data;

            			// Setelah supplier_detail sudah pasti terisi, baru loadCutBillsOptions
            			await _.loadCutBillsOptions();

            			// Set selectedCutBills dari cut_bills yang sudah terhubung
            			if (_.models.cut_bills && _.models.cut_bills.length) {
                			_.selectedCutBills = _.cutBillsOptions.filter(opt =>
                    			_.models.cut_bills.map(cb => cb.id).includes(opt.value)
                			);
                			_.selectedCutBillsDetails = _.models.cut_bills;
            			} else {
                			_.selectedCutBills = [];
                			_.selectedCutBillsDetails = [];
			            }

            			// Tambahkan delivery_no ke setiap item
            			if (_.models.purchase_order_receive && _.models.purchase_order_receive.items) {
                			_.models.items.forEach(item => {
                    			let deliveryNo = null;
                    			const found = _.models.purchase_order_receive.items.find(
                        			receiveItem => String(receiveItem.part_id) === String(item.part_detail.id)
                    			);
                    			if (found) {
                        			deliveryNo = found.delivery_no || null;
			                    }
                    			item.delivery_no = deliveryNo;
                			});
			            }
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this purchase order facture ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep PO Facture',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.po_facture}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.po_facture}/cancel/${_.models.id}`,{
					cancel_reason: _.models.cancel_reason
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				});
			},
			checkCancelFacture() {
    			const _ = this;
    			_.$axios.get(`${api.po_facture}/check-cancel/${_.models.id}`)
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
			async loadCutBillsOptions() {
    			const supplierId = this.models.supplier_detail.id || this.models.supplier_id;
    			if (!supplierId) {
        			this.cutBillsOptions = [];
        			this.cutBillsDetails = [];
        			return;
			    }

    			// Ambil cut bills supplier dengan status waiting_supplier
    			// Tampilkan yang belum dihubungkan ke PO Facture atau sudah dihubungkan ke PO Facture ini
    			const res = await this.$axios.get(`${api.cut_bills}`, {
        			params: {
            			supplier_id: supplierId,
            			// status_claim: 'waiting_supplier',
			        }
    			});
    			const list = res.data.data.data || [];
    			// Filter: tampilkan yang purchase_order_facture_id null atau sama dengan current PO Facture
    			const filtered = list.filter(cb =>
        			(cb.purchase_order_facture_id === null || cb.purchase_order_facture_id === this.models.id) &&
        			cb.claim &&
        			cb.claim.status !== 'cancel' &&
        			cb.claim.status !== 'rejected'
    			);
    			this.cutBillsOptions = filtered.map(cb => ({
        			value: cb.id,
        			text: `${cb.claim && cb.claim.no ? cb.claim.no : '-'} | ${this.$options.filters.currency(cb.amount)}`,
        			note: cb.note || ''
    			}));
    			this.cutBillsDetails = filtered;
			},
			onCutBillsChange() {
    			// selectedCutBills tetap array of object
    			this.selectedCutBillsDetails = this.cutBillsDetails.filter(cb =>
        			this.selectedCutBills.map(opt => opt.value).includes(cb.id)
    			);
    			const total = this.selectedCutBillsDetails.reduce((sum, cb) => sum + (cb.amount || 0), 0);
    			this.models.cut_bill_amount = total;
    			this.models.grand_total = (this.models.subtotal || 0) - total;
			},
			async saveCutBillsFacture() {
    			const _ = this;
    			const cutBillIds = _.selectedCutBills.map(opt => opt.value);
    			const totalAmount = _.models.cut_bill_amount || 0;
    			const grandTotal = (_.models.subtotal || 0) - totalAmount;

    			if (grandTotal < 0) {
        			_.$refs.response.setResponse('Total of Cut Bills exceeds Grand Total. Grand Total cannot be minus !', 'danger');
        			return;
			    }

    			try {
        			const res = await _.$axios.post(`${api.po_facture}/save-cut-bills/${_.models.id}`, {
            			cut_bill_ids: cutBillIds,
            			total_amount: totalAmount,
        			});
        			_.$refs.response.setResponse(res.data.message, 'success');
        			await _.getById(); // refresh data
    			} catch (err) {
        			let msg = err.response && err.response.data && err.response.data.message
            			? err.response.data.message
            			: 'Failed to save cut bills';
        			_.$refs.response.setResponse(msg, 'danger');
    			}
			},
			openPriceHistory(partId) {
				this.$refs.po_facture_item.show(partId);
			},
		},
		watch: {
    		selectedCutBills(newVal, oldVal) {
        		// Cari cut bills yang dihapus
        		const removed = oldVal.filter(
            		oldOpt => !newVal.map(n => n.value).includes(oldOpt.value)
        		);
        		// Cek apakah yang dihapus ada yang status claim-nya 'done'
        		const removedDone = removed.filter(opt => {
            		const cb = this.cutBillsDetails.find(c => c.id === opt.value);
            		return cb && cb.claim && cb.claim.status === 'done';
        		});
        		if (removedDone.length) {
            		// Konfirmasi sebelum benar-benar menghapus
            		this.$dialog.confirm(
                		`<div class="text-center">
                    		<i class="fa fa-exclamation text-danger fa-5x mb-2"></i>
                    		<div class="mb-2 mt-2 font-weight-bold">
                        		This Cut Bills status is <span class="text-success">DONE</span>
								<br>Are you sure<br>you want to delete this Cut Bills ?
                    		</div>
                		</div>`,
		                {
        		            okText: '<i class="fa fa-trash"></i> Delete',
                		    okClass: 'btn btn-danger btn-delete-dialog',
                    		cancelText: 'Keep Cut Bills',
                    		html: true
		                }
        		    ).catch(() => {
		                // Jika batal, kembalikan ke kondisi sebelumnya
        		        this.selectedCutBills = oldVal;
						this.onCutBillsChange();
            		});
		        }
    		}
		},
	}
</script>
