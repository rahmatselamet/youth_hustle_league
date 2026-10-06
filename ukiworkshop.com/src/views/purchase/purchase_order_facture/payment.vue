<template>
    <div>
        <ResponseAlert ref="response" />
        <b-row>
            <div class="col-sm-8" v-if="$store.state.permission.payment && status_facture != 'cancel' && status_facture != 'paid'" >
                <button @click="showPaymentForm" class="btn btn-success btn-sm w-sm-100 mb-3">
                    <i class="fa fa-plus mr-2"></i>
					Payment
                </button>
            </div>
            <b-col sm="12">
                <div class="table-responsive">
                    <table class="table b-table table-striped">
                        <thead v-if="config.total_data">
                            <tr>
                                <th v-for="(row, key) in config.headers" :width="row.width" :key="key" :class="row.class">
                                    {{row.title}}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="config.total_data">
                                <tr v-for="(row, key) in config.rows" :key="key">
                                    <td><b>{{row.no}}</b></td>
                                    <td>{{row.date | formatDate}}</td>
                                    <td>{{row.payment_method_detail ? row.payment_method_detail.name : "-"}}</td>
                                    <td>{{row.payment_amount | currency}}</td>
                                    <td>{{row.kasir_detail.name}}</td>
                                    <td align="center">
                                        <button title="View" @click="viewPayment(row)" class="btn-action text-muted btn-sm">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr v-if="!config.total_data">
                                <td :colspan="config.headers.length" align="center" class="text-info-dark no-border"> No
                                    available data. </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="config.total_data">
                            <tr>
                                <td :colspan="config.headers.length" class="no-padding">
                                    <div class="pull-left table-information mt-25">
                                        <p>Showing page {{config.page}} of {{config.total_page}}</p>
                                    </div>
                                    <div class="pull-right pagination mt-25">
                                        <b-pagination @change="gotoPage" :total-rows="config.total_data"
                                            v-model="config.page" :per-page="config.per_page">
                                        </b-pagination>
                                    </div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </b-col>
        </b-row>
        <b-modal id="addPayment" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="addPayment">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('addPayment')"></i>
                    <h5 class="mb-4">Add Payment</h5>
					<ResponseAlert ref="response" />
                    <b-row>
                        <b-col v-if="models.payment_method" md="12" class="mb-2">
                            <b-form-group label="Date">
								<input type="date" class="form-control" v-model="models.date" required/>
							</b-form-group>
                            <b-form-group  label="Payment Method">
                                <select v-model="models.payment_method" @change="setPaymentMethod" required class="form-control">
                                    <option :value="{}">Select Payment Method</option>
									<template v-for="(v,i) in masters.payment_methods" >
										<option v-if="v.code != '05' && v.code != '06' && v.code != '03' && v.code != '04'" :value="v" :key="i">
											{{v.name}}
										</option>
									</template>
                                </select>
                            </b-form-group>
							<b-form-group label="Wallet">
                                <select v-model="models.wallet_id" required class="form-control">
                                    <option value="">Select Wallet</option>
                                    <option v-for="(v,i) in masters.wallets" :value="v.id" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                            </b-form-group>
							<b-form-group label="Amount">
								<money class="form-control" v-model="models.payment_amount" required>
								</money>
							</b-form-group>
							<b-form-group v-if="models.payment_method && models.payment_method.code && models.payment_method.code !== '01'" label="Upload Receipt">
								<input type="file" accept="image/png, image/jpeg, image/jpg" class="form-control" v-on:change="uploadFile($event)"/>
								<!-- <p v-if="models.receipt" class="help-text">
									<a :href="models.receipt" target="_blank">View Receipt</a>
								</p> -->
								<p v-if="models.receipt_url || models.receipt" class="help-text">
        							<a :href="models.receipt_url || models.receipt" target="_blank">View Receipt</a>
    							</p>
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center">
								<button type="button" @click="$bvModal.hide('addPayment')" variant="default" class="btn-action text-muted">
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
		<b-modal id="viewPayment" size="md" hide-footer hide-header>
			<div v-if="models.no">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('viewPayment')"></i>
                    <h5 class="mb-4">View Payment</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group label="No">
								{{ models.no }}
							</b-form-group>
							<b-form-group label="Date">
								{{ models.date | formatDate}}
							</b-form-group>
							<template v-if="models.payment_method_detail">
								<b-form-group  label="Payment Method">
									{{ models.payment_method_detail ? models.payment_method_detail.name : "-" }}
								</b-form-group>
							</template>

							<b-form-group v-if="models.wallet_detail" label="Wallet">
                                {{ models.wallet_detail.name || "-" }}
								<template v-if="models.wallet_detail.type === 'cashless'">
									<br> {{models.wallet_detail.bank_name}} {{models.wallet_detail.account_number}} a/n {{models.wallet_detail.account_name}}
								</template>
                            </b-form-group>
							<b-form-group label="Amount">
								{{models.payment_amount | currency}}
							</b-form-group>
							<b-form-group label="Receipt">
								<p v-if="models.receipt_url || models.receipt" class="help-text">
									<a :href="models.receipt_url || models.receipt" target="_blank">View Receipt</a>
								</p>
							</b-form-group>
							<b-form-group label="Cashier">
								{{models.kasir_detail.name}}
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center">
								<button type="button" @click="$bvModal.hide('viewPayment')" variant="default" class="btn-action text-muted">
									<i class="fa fa-arrow-left mr-2"></i>
									Back
								</button>
								<button type="button" v-if="$store.state.permission.void" @click="voidPayment" variant="danger" class="btn-action text-danger">
									<i class="fa fa-money mr-2"></i>
									Void
								</button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</div>
		</b-modal>
    </div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import moment from 'moment';

	export default {
		name: 'ListPurchaseOrderFacturePayment',
		components: {
			ResponseAlert,
		},
        props: {
            purchase_order_facture_id: {
                type: Number,
            },
            purchase_order_id: {
                type: Number,
            },
			status_facture: {
				type: String
			},
			payment_remaining: {
				type: Number
			},
			role: {
				type: String
			}
        },
		watch: { 
			purchase_order_facture_id: function(newVal) {
				this.config.search.purchase_order_facture_id = newVal;
				this.get();
			}
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.po_facture_payment,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						purchase_order_facture_id: this.purchase_order_facture_id,
						start_date: "",
						end_date: "",
						key: ""
					},
					headers: [{
						title: "No",
						value: "no",
						align: "text-left",
						width: "15%",
					}, 
                    {
						title: "Date",
						value: "date",
						align: "text-left",
						width: "15%",
					}, 
                    {
						title: "Payment Method",
						value: "payment_method_id",
						align: "text-left",
						width: "12%",
					}, 
                    {
						title: "Amount",
						value: "payment_amount_id",
						align: "text-left",
						width: "12%",
					},
					{
						title: "Cashier",
						value: "kasir_id",
						align: "text-left",
						width: "12%",
					},
					{
						title: "Action",
						value: false,
						class: "text-center",
						width: "8%",
					},
					],
				},
                models: {
					payment_method: {},
                },
                masters: {
                    payment_methods: [],
					wallets: [],
                }
			}
		},
		methods: {
			get() {
				table.get(this.config)
			},
			sort(orderby) {
				table.sort(this.config, orderby)
			},
			gotoPage(page) {
				table.gotoPage(this.config, page)
			},
            getPaymentMethods(){
				const _ = this;
				_.$axios
				.get(`${api.payment_method}`, {
					params: {
						status: 'active',
						orderby: 'code',
						sort: 'asc',
					}
				})
				.then(res => _.masters.payment_methods = res.data.data.data);
			},
			getWallets(){
				const _ = this;
				_.$axios
				.get(`${api.wallet}`, {
					params: {
						branch_id: this.$cookies.get('branchId'),
						type: _.models.payment_method.code === '01' ? 'cash' : 'cashless',
						status: 'active',
						orderby: 'id',
						sort: 'asc',
					}
				})
				.then(res => _.masters.wallets = res.data.data.data);
			},
            showPaymentForm(){
                const _ = this;
                _.$bvModal.show('addPayment');
                _.getPaymentMethods();
                _.models = {
                    date:  moment().format('YYYY-MM-DD'),
                    purchase_order_id: _.purchase_order_id,
                    purchase_order_facture_id: _.purchase_order_facture_id,
                    payment_amount : _.payment_remaining,
                    payment_method_id: "",
					payment_method: {},
					payment_detail: {},
					wallet_id: "",
					receipt: "",
                };
            },
			setPaymentMethod(){
				const _ = this;
				_.models.payment_method_id = _.models.payment_method.id;
				_.models.wallet_id = '';
				_.getWallets();
			},
			uploadFile(event) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);

				// Tambahkan menu dan branch_id
    			_.FormData.append('menu', 'purchase_order_facture_payment');
    			_.FormData.append('branch_id', this.$cookies.get('branchId'));

				if (_.models.receipt) {
        			// Ambil nama file lama dari URL
        			const oldFileName = _.models.receipt.replace(/^.*\/storage\//, '');
        			_.FormData.append('old_file', oldFileName);
    			}

				_.$axios.post(`upload`, _.FormData)
				.then((resp) => {
					_.models.receipt = resp.data.data.file;
					_.models.receipt_url = resp.data.data.url;
				});
            },
            addPayment() {
				const _ = this;
				if(_.models.payment_method.code != '01' && _.models.receipt == ""){
					alert("Receipt is required");
				} else {
					_.$axios.post(api.po_facture_payment, _.models)
					.then(() => {
						_.get();
						_.$emit('getById');
						_.$bvModal.hide('addPayment');
					})
					.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
				}
			},
			viewPayment(payment) {
				const _ = this;
                _.$bvModal.show('viewPayment');
                _.models = payment;
			},
			voidPayment(){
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
						_.$axios.delete(`${api.po_facture_payment}/${_.models.id}`)
						.then(() => {
							_.get();
							_.$emit('getById');
							_.$bvModal.hide('viewPayment');
						}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'))
					});
			}
		},
	}
</script>