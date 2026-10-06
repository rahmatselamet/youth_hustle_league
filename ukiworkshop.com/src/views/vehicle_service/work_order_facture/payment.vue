<template>
    <div>
        <ResponseAlert ref="response" />
        <b-row>
            <div v-if="$store.state.permission.payment" class="col-sm-8">
                <button v-if="status_facture != 'paid' && status_facture != 'cancel'" @click="showPaymentForm" class="btn btn-success btn-sm w-sm-100 mb-3">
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
									<td>
										{{row.payment_method_detail ? row.payment_method_detail.name : "-"}}
										<div
    										v-if="row.payment_method_detail && row.payment_method_detail.code === '05' && row.customer_deposit_id"
    										class="text-muted"
    										style="font-size: 0.8em;"
  										>
    										<span v-if="depositNumbers[row.customer_deposit_id]">
      											{{ depositNumbers[row.customer_deposit_id] }}
    										</span>
    										<span v-else>
      											<span v-if="fetchDepositNumber(row.customer_deposit_id)"></span>
    										</span>
  										</div>
									</td>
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
                                    <option v-for="(v,i) in masters.payment_methods" :value="v" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                            </b-form-group>
							<!-- Bank Transfer -->
							<template v-if="models.payment_method.code === '02'">
								<b-form-group label="Bank Name">
									<input type="text" v-model="models.payment_detail.bank_name" class="form-control" required/>
								</b-form-group>
								<b-form-group label="Account Number">
									<input type="text" v-model="models.payment_detail.account_number" class="form-control" required/>
								</b-form-group>
								<b-form-group label="Account Name">
									<input type="text" v-model="models.payment_detail.account_name" class="form-control" required/>
								</b-form-group>
							</template>
							<template v-if="models.payment_method.code === '03' || models.payment_method.code === '04'">
								<b-form-group label="Card Number">
									<input type="text" v-model="models.payment_detail.card_number" class="form-control" required/>
								</b-form-group>
							</template>

							<!-- <b-form-group v-if="models.payment_method.code == '05'" label="Deposit Remaining">
                                {{customer.total_deposit | currency}}
                            </b-form-group> -->
							<!-- <b-form-group v-if="models.payment_method.code == '05'" label="Deposit No">
    							<select v-model="models.customer_deposit_id" @change="setSelectedDeposit" class="form-control" required>
        							<option value="">Select Deposit</option>
        							<option v-for="d in masters.customer_deposits" :value="d.id" :key="d.id">
            							{{ d.no }} - {{ d.cust_name ? d.cust_name : '' }} - {{ d.remaining_amount | currency }} | ({{ d.used_status }}) | Branch: {{ d.branch_id }}
										{{ d.no }} | {{ d.cust_name ? d.cust_name : '' }} | {{ d.remaining_amount | currency }} | ({{ d.used_status }}) | {{ d.branch ? d.branch.name : '-' }}
        							</option>
    							</select>
							</b-form-group> -->
							<b-form-group v-if="models.payment_method.code == '05'" label="Deposit No">
    							<multiselect
        							v-model="selectedDeposit"
        							:options="masters.customer_deposits"
        							:searchable="true"
        							:close-on-select="true"
        							:clear-on-select="false"
        							:allow-empty="true"
        							:show-labels="false"
        							placeholder="Select Deposit"
        							:custom-label="depositLabel"
        							track-by="id"
        							:max="1"
        							:multiple="false"
        							@input="onSelectDeposit"
    							>
									<template #option="{ option }">
        								<span :style="option.branch_id && String(option.branch_id) !== String(userBranchId) ? 'color: orange;' : ''">
            								{{ depositLabel(option) }}
        								</span>
    								</template>
								</multiselect>
							</b-form-group>
							<b-form-group v-if="models.payment_method.code == '05' && selectedDeposit" label="Deposit Remaining">
    							{{selectedDeposit.remaining_amount | currency}}
							</b-form-group>

							<b-form-group v-if="models.payment_method.code == '06'" label="Point Remaining">
                                {{customer.point | currency}}
                            </b-form-group>

							<!-- not deposit and point -->
							<b-form-group v-if="models.payment_method.code != '05' && models.payment_method.code != '06'" label="Wallet">
                                <select v-model="models.wallet_id" required class="form-control">
                                    <option :value="0">Select Wallet</option>
                                    <option v-for="(v,i) in masters.wallets" :value="v.id" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                            </b-form-group>
							<b-form-group label="Amount">
								<money class="form-control" v-model="models.payment_amount" required>
								</money>
							</b-form-group>
							<b-form-group v-if="models.payment_method && models.payment_method.code && models.payment_method.code !== '01' && models.payment_method.code !== '05' && models.payment_method.code !== '06'" label="Upload Receipt">
								<input type="file" accept="image/png, image/jpeg, image/jpg" class="form-control" v-on:change="uploadFile($event)"/>
								<!-- <p v-if="models.receipt" class="help-text">
									<a :href="models.receipt" target="_blank">View Receipt</a>
								</p> -->
								<p v-if="models.receipt_url" class="help-text">
        							<a :href="models.receipt_url" target="_blank">View Receipt</a>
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
									<div
    									v-if="models.payment_method_detail && models.payment_method_detail.code === '05' && models.customer_deposit_id"
    									class="text-muted"
    									style="font-size: 0.8em;"
  									>
    									<span v-if="depositNumbers[models.customer_deposit_id]">
    										{{ depositNumbers[models.customer_deposit_id] }}
    									</span>
    									<span v-else>
      										<span v-if="fetchDepositNumber(models.customer_deposit_id)"></span>
    									</span>
  									</div>
								</b-form-group>
								<!-- Bank Transfer -->
								<template v-if="models.payment_method_detail.code === '02'">
									<b-form-group label="Bank Name">
										{{models.payment_detail.bank_name}}
									</b-form-group>
									<b-form-group label="Account Number">
										{{models.payment_detail.account_number}}
									</b-form-group>
									<b-form-group label="Account Name">
										{{models.payment_detail.account_name}}
									</b-form-group>
								</template>
								<template v-if="models.payment_method_detail.code === '03' || models.payment_method_detail.code === '04'">
									<b-form-group label="Card Number">
										{{models.payment_detail.card_number}}
									</b-form-group>
								</template>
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
								<!-- <p v-if="models.receipt" class="help-text">
									<a :href="models.receipt" target="_blank">View Receipt</a>
								</p> -->
								<p v-if="models.receipt_url || models.receipt" class="help-text">
        							<a :href="models.receipt_url || models.receipt" target="_blank">View Receipt</a>
    							</p>
							</b-form-group>
							<b-form-group label="Cashier">
								{{models.kasir_detail.name}}
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center">
								<div>
									<button type="button" @click="$bvModal.hide('viewPayment')" variant="default" class="btn-action text-muted">
										<i class="fa fa-arrow-left mr-2"></i>
										Back
									</button>
								</div>
								<div class="d-flex align-items-center">
									<button type="button" v-if="$store.state.permission.void" @click="voidPayment" variant="danger" class="btn-action text-danger mr-2">
										<i class="fa fa-money mr-2"></i>
										Void
									</button>
									<button type="button" @click="printReceipt" class="btn btn-dark-blue pull-right">
										<i class="fa fa-print"></i>
									</button>
								</div>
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
	import Multiselect from 'vue-multiselect'

	export default {
		name: 'ListWorkOrderFacturePayment',
		components: {
			ResponseAlert,
			Multiselect,
		},
        props: {
            work_order_facture_id: {
                type: Number,
            },
            work_order_id: {
                type: Number,
            },
			status_facture: {
				type: String
			},
			payment_remaining: {
				type: Number
			},
			customer: {
				type: Object
			},
			role: {
				type: String
			}
        },
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.wo_facture_payment,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 0,
					page: 0,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						work_order_facture_id: this.work_order_facture_id,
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
				selectedDeposit: null,
                masters: {
                    payment_methods: [],
					wallets: [],
					customer_deposits: [],
                },
				userBranchId: this.$cookies.get('branchId'),
				depositNumbers: {},
			}
		},
		created() {
			const _ = this;
			_.get();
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
                    work_order_id: _.work_order_id,
                    work_order_facture_id: _.work_order_facture_id,
					customer_id: _.customer.id,
                    payment_amount : _.payment_remaining,
                    payment_method_id: "",
					payment_method: {},
					payment_detail: {},
					wallet_id: 0,
					receipt: "",
                };
            },
			setPaymentMethod(){
				const _ = this;
				_.models.payment_method_id = _.models.payment_method.id;
				_.models.wallet_id = 0;
				if(this.models.payment_method.code == '05'){
                    this.getCustomerDeposits();
                }
				_.getWallets();
			},
			getCustomerDeposits() {
				const _ = this;
				_.$axios.get('customer-deposit/available', {
					params: { customer_id: _.customer.id }
				}).then(res => {
					_.masters.customer_deposits = res.data.data;
				});
			},
			setSelectedDeposit() {
				this.selectedDeposit = this.masters.customer_deposits.find(d => d.id == this.models.customer_deposit_id);
			},
			uploadFile(event) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);

				// Tambahkan menu dan branch_id
    			_.FormData.append('menu', 'work_order_facture_payment');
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
            async addPayment() {
                const _ = this;
                // Cek jika deposit dan branch_id tidak sama
                if (
                    _.models.payment_method.code === '05' &&
                    _.selectedDeposit &&
                    String(_.selectedDeposit.branch_id) !== String(_.userBranchId)
                ) {
                    // Tampilkan konfirmasi
                    const branchName = _.selectedDeposit.branch && _.selectedDeposit.branch.name ? _.selectedDeposit.branch.name : '-';
                    const confirmed = await this.$dialog.confirm(
                        `This deposit from <b>${branchName}</b>.<br>Are you sure to use this?`,
                        {
                            html: true,
                            okText: "Yes",
                            cancelText: "No"
                        }
                    ).catch(() => false);
                    if (!confirmed) return; // Jika user klik No, batal proses
                }

                // Lanjutkan proses simpan seperti biasa
                if (
                    _.models.payment_method.code !== '01' &&
                    _.models.payment_method.code !== '05' &&
                    _.models.payment_method.code !== '06' &&
                    _.models.payment_detail.receipt == ""
                ) {
                    alert("Receipt is required");
                } else {
                    _.$axios.post(api.wo_facture_payment, _.models)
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
						_.$axios.delete(`${api.wo_facture_payment}/${_.models.id}`)
						.then(() => {
							_.get();
							_.$emit('getById');
							_.$bvModal.hide('viewPayment');
						}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'))
					});
			},
			printReceipt() {
				const _ = this
				window.open(_.models.print_url);
			},
			onSelectDeposit(val) {
        		this.models.customer_deposit_id = val ? val.id : '';
    		},
			async fetchDepositNumber(depositId) {
    			if (!depositId) return;
    			if (this.depositNumbers[depositId]) return; // sudah ada
    			try {
      				const res = await this.$axios.get(`/customer-deposit/${depositId}`);
				    this.$set(this.depositNumbers, depositId, res.data.data.no);
    			} catch (e) {
      				this.$set(this.depositNumbers, depositId, '-');
    			}
  			},
		},
		watch: {
  			work_order_facture_id(newVal) {
    			this.config.search.work_order_facture_id = newVal;
    			this.get();
  			}
		},
		computed: {
			depositLabel() {
				return (option) => {
					if (!option) return '';
					return `${option.no} | ${option.cust_name ? option.cust_name : ''} | ${this.$options.filters.currency(option.remaining_amount)} | (${option.used_status}) | ${option.branch ? option.branch.name : '-'}`;
				}
			},
		},
	}
</script>