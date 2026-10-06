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
				<b-row>
					<b-col md="12" class="mb-2">
						<div class="d-flex align-items-center">
							<div class="input-group align-items-center">
								<div class="group-item mr-3">
									<p class="input-title">Date</p>
									<p>{{models.date | formatDate}}</p>
								</div>
								<div class="group-item">
									<p class="input-title">Status</p>
									<p>{{models.status_display}} <i v-if="models.status == 'cancel'"> - {{models.cancel_reason}}</i></p>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Purchase Order Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.purchase_order_detail">
							<b-col md="6">
								<b-form-group label="Purchase Order No">
									{{ models.purchase_order_detail.no }}
								</b-form-group>
								<b-form-group label="Date">
									{{ models.purchase_order_detail.date | formatDate }}
								</b-form-group>
								<b-form-group label="Expired At">
									{{ models.purchase_order_detail.expired_at | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Grand Total">
									{{ models.grand_total |  currency}}
								</b-form-group>
								<b-form-group label="Note">
									{{ models.purchase_order_detail.note}}
								</b-form-group>
							</b-col>
						</b-row>
						<div v-if="errors.has('Purchase Order')">
							<p class="text-danger text-center">{{ errors.first('Purchase Order') }}</p>
						</div>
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
						<table class="table">
							<thead>
								<tr>
									<th width="30%">Part</th>
									<th v-if="models.purchase_order_detail.supplier_type === 'Goods Supplier'" width="15%">Delivery No</th>
									<th class="text-right" width="15%">Qty</th>
									<th class="text-right" width="20%">Price</th>
									<th class="text-right" width="20%">Total</th>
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
												<p class="m-0">PO : {{ v.purchase_order_no }}</p>
											</template>
										</td>
										<td v-if="models.purchase_order_detail.supplier_type === 'Goods Supplier'">
                							{{ v.delivery_no }}
            							</td>
										<td align="right">
											{{ v.qty }}
										</td>
										<td align="right">
											<template v-if="v.part_detail">
												{{ v.part_detail.hpp | currency }}
											</template>
										</td>
										<td align="right">
											<template v-if="v.part_detail">
												{{ (v.qty * v.part_detail.hpp) | currency }}
											</template>
										</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="4" align="center">
										No Data Available
									</td>
								</tr>
							</tbody>
						</table>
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
							<template v-if="models.status === 'waiting_facture'">
								<button v-if="$store.state.permission.create && $store.state.permission.update" type="button" @click="$bvModal.show('cancelModal')" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-ban mr-2"></i>
									Cancel
								</button>
							</template>
							<button v-if="models.status != 'cancel'" type="button" @click="printPOReceive" class="btn btn-dark-blue pull-right">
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
                    <h5 class="mb-4">Are you sure want to cancel this purchase order receive?</h5>
					<ResponseAlert ref="response" />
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
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';


	export default {
		name: 'ViewPurchaseOrderReceive',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					status:'',
					purchase_order_detail: {},
					supplier_detail: {},
					items: [],
				},
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		methods: {
			printPOReceive() {
				const _ = this
				window.open(_.models.print_url);
			},
			getById() {
    			const _ = this;
    			if (_.$route.params.id) {
        			_.$axios.get(`${api.po_receive}/${_.$route.params.id}`)
            			.then(res => {
                			const data = res.data.data;
                			// Mapping purchase_order_no ke setiap item
                			data.items = data.items.map(item => {
                    			item.purchase_order_no = item.purchase_order ? item.purchase_order.no : '-';
                    			return item;
                			});
                			_.models = data;
            			}).catch(() => _.$router.push({
                			name: 'page404'
            			}));
    			}
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.po_receive}/cancel/${_.models.id}`,{
					cancel_reason: _.models.cancel_reason
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				}).catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
		},
	}
</script>
