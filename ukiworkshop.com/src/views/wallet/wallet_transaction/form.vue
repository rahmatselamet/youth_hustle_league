<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">
						{{$route.meta.label}}
					</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-4">
						<div class="d-flex align-items-center">
							<div class="input-group align-items-center">
								<div class="group-item">
									<p class="input-title">Date</p>
									<input type="date" v-model="models.date" v-validate="'required'" data-vv-name="Estimation Date"/>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Transaction Information
					</b-col>
					<b-col md="9" class="py-3">

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('type')}" label="Type">
							<select v-model="models.type" v-validate="'required'" data-vv-name="type" class="form-control">
								<option value="">Select Type</option>
								<option value="D">Debit</option>
								<option value="K">Credit</option>
								<option value="T">Transfer</option>
							</select>
							<div v-if="errors.has('type')">
								<p class="text-danger">{{ errors.first('type') }}</p>
							</div>
						</b-form-group>

						<b-form-group v-if="models.type === 'K'">
    						<b-form-checkbox v-model="takeProfitToggle" switch>
        						Take Profit
    						</b-form-checkbox>
						</b-form-group>

						<b-form-group v-if="models.type === 'K' && takeProfitToggle" label="Nett Profit">
    						<select v-model="selectedNettProfit" class="form-control">
        						<option value="">Select Nett Profit</option>
        						<option v-for="np in masters.nettProfits" :value="np.id" :key="np.id">
            						{{ formatNettProfitOption(np) }}
        						</option>
    						</select>
						</b-form-group>

						<b-form-group v-if="models.type === 'D'">
    						<b-form-checkbox v-model="couponRecapToggle" switch @change="onCouponRecapToggle">
        						Coupon Service Recap
    						</b-form-checkbox>
						</b-form-group>

						<b-form-group v-if="models.type === 'D'">
    						<b-form-checkbox v-model="employeeLoanToggle" switch @change="onEmployeeLoanToggle">
        						Employee Loan Repayment
    						</b-form-checkbox>
						</b-form-group>

						<b-form-group v-if="models.type === 'D' && couponRecapToggle" label="Document No.">
    						<select v-model="selectedRecap" class="form-control">
        						<option value="">Select Document No.</option>
        						<option v-for="recap in masters.couponRecaps" :value="recap.no" :key="recap.no">
            						{{ recap.no }} | {{ recap.total | currency }}
        						</option>
    						</select>
						</b-form-group>

						<b-form-group v-if="models.type === 'D' && employeeLoanToggle" label="Outcome No.">
    						<select v-model="selectedEmployeeLoanOutcome" class="form-control">
        						<option value="">Select Outcome No.</option>
        						<option v-for="loan in masters.employeeLoanOutcomes" :value="loan.id" :key="loan.id">
            						{{ loan.no }} | {{ loan.employee_name }} | Installment : {{ loan.payment_per_installment | currency }} | Remaining : {{ loan.sisa_pinjaman | currency }}
        						</option>
    						</select>
						</b-form-group>

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Wallet')}" label="Wallet">
							<select v-model="models.wallet_id" v-validate="'required'" data-vv-name="Wallet" class="form-control">
								<option value="">Select Wallet</option>
								<option v-for="(v,i) in masters.wallets" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('Wallet')">
								<p class="text-danger">{{ errors.first('Wallet') }}</p>
							</div>
						</b-form-group>

						<b-form-group v-if="models.type === 'T'" v-bind:class="{ 'is-invalid': errors.has('Transfer to')}" label="Transfer to">
							<select v-model="models.wallet_destination_id" v-validate="'required'" data-vv-name="Transfer to" class="form-control">
								<option :value="0">Select Wallet</option>
								<option v-for="(v,i) in masters.wallets" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('Transfer to')">
								<p class="text-danger">{{ errors.first('Transfer to') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Amount')}" label="Amount">
							<money v-model="models.amount" class="form-control"></money>
							<input type="hidden" v-model="models.amount" v-validate="'required'" data-vv-name="Amount"/>
							<div v-if="errors.has('Amount')">
								<p class="text-danger">{{ errors.first('Amount') }}</p>
							</div>
							<div v-if="amountNotMultiple" class="text-danger">
        						Amount must be a multiple of payment per installment.
    						</div>
							<div v-if="amountExceedsLoan" class="text-danger">
        						Amount cannot be greater than remaining loan.
    						</div>
							<div v-if="amountExceedsNettProfit" class="text-danger">
    							Amount cannot be greater than remaining nett profit.
							</div>
							<span class="small text-gray-500" v-if="selectedRecap && models.amount" style="font-size: 13px;">
            					<strong>Recommendation after tax :</strong><br>
            					2% = <strong>{{ afterTax(models.amount, 2) | currency }}</strong><br>
            					2.5% = <strong>{{ afterTax(models.amount, 2.5) | currency }}</strong>
    						</span>
						</b-form-group>
						<b-form-group label="Note">
							<textarea rows="3" class="form-control" v-model="models.note"></textarea>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Receipt')}" label="Upload Receipt">
							<input type="hidden" v-model="models.file" v-validate="'required'" data-vv-name="Receipt"/>
							<input type="file" accept="image/png, image/jpeg, image/jpg" class="form-control" v-on:change="uploadFile($event)"/>
							<p v-if="models.file_url || models.file" class="help-text">
								<a :href="models.file_url || models.file" target="_blank">View Receipt</a>
							</p>
							<div v-if="errors.has('Receipt')">
								<p class="text-danger">{{ errors.first('Receipt') }}</p>
							</div>
						</b-form-group>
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
						<div>
							<b-button type="submit" variant="primary" class="btn-min-width float-right">
								<i class="fa fa-save mr-2"></i>
								Save
							</b-button>
						</div>
					</div>
				</template>
			</b-card>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import moment from 'moment';

	export default {
		name: 'FormWalletTransaction',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					date: moment().format('YYYY-MM-DD'),
					wallet_id: "",
					wallet_destination_id: 0,
					amount:'',
					type: '',
					note: '',
					file: '',
					coupon_service_recap_no: ''
				},
				masters: {
					wallets: [],
					couponRecaps: [],
					employeeLoanOutcomes: [],
					nettProfits: [],
				},
				couponRecapToggle: false,
        		selectedRecap: '',
				employeeLoanToggle: false,
        		selectedEmployeeLoanOutcome: '',
				amountExceedsLoan: false,
				amountNotMultiple: false,
				takeProfitToggle: false,
				selectedNettProfit: '',
				nettProfitAmountLimit: 0,
				amountExceedsNettProfit: false,
			}
		},
		watch: {
    		selectedRecap(val) {
        		const recap = this.masters.couponRecaps.find(r => r.no === val);
        		if (recap) {
            		this.models.amount = recap.total;
            		this.models.coupon_service_recap_no = recap.no;
        		} else {
            		this.models.amount = '';
            		this.models.coupon_service_recap_no = '';
        		}
    		},
    		couponRecapToggle(val) {
        		if (!val) {
            		this.selectedRecap = '';
            		this.models.amount = '';
            		this.models.coupon_service_recap_no = '';
        		} else {
            		this.getCouponRecaps();
        		}
    		},
			employeeLoanToggle(val) {
        		if (val) {
            		this.getEmployeeLoanOutcomes();
        		} else {
            		this.selectedEmployeeLoanOutcome = '';
        		}
    		},
    		selectedEmployeeLoanOutcome(val) {
        		const loan = this.masters.employeeLoanOutcomes.find(l => l.id == val);
        		if (loan && this.models.amount) {
            		this.amountExceedsLoan = parseFloat(this.models.amount) > parseFloat(loan.sisa_pinjaman);

            		// Validasi kelipatan payment_per_installment
            		const installment = parseFloat(loan.payment_per_installment);
            		const amount = parseFloat(this.models.amount);
            		if (installment > 0 && amount > 0) {
                		this.amountNotMultiple = (amount % installment) !== 0;
            		} else {
                		this.amountNotMultiple = false;
		            }
        		} else {
            		this.amountExceedsLoan = false;
            		this.amountNotMultiple = false;
        		}
    		},
			selectedNettProfit(val) {
        		const np = this.masters.nettProfits.find(n => n.id == val);
				if (np) {
    				this.models.amount = Number(np.remaining); // pastikan number
    				this.nettProfitAmountLimit = Number(np.remaining);
				} else {
    				this.models.amount = '';
    				this.nettProfitAmountLimit = 0;
				}
    		},
    		'models.amount'(val) {
        		if (this.takeProfitToggle && this.nettProfitAmountLimit > 0) {
            		this.amountExceedsNettProfit = parseFloat(val) > parseFloat(this.nettProfitAmountLimit);
        		} else {
            		this.amountExceedsNettProfit = false;
        		}
    		},
    		takeProfitToggle(val) {
        		if (val) {
            		this.getNettProfits();
        		} else {
            		this.selectedNettProfit = '';
            		this.nettProfitAmountLimit = 0;
		        }
    		},
    		'models.amount'(val) {
        		const loan = this.masters.employeeLoanOutcomes.find(l => l.id == this.selectedEmployeeLoanOutcome);
        		if (loan && val) {
            		this.amountExceedsLoan = parseFloat(val) > parseFloat(loan.sisa_pinjaman);

            		// Validasi kelipatan payment_per_installment
            		const installment = parseFloat(loan.payment_per_installment);
            		const amount = parseFloat(val);
            		if (installment > 0 && amount > 0) {
                		this.amountNotMultiple = (amount % installment) !== 0;
            		} else {
                		this.amountNotMultiple = false;
            		}
        		} else {
            		this.amountExceedsLoan = false;
            		this.amountNotMultiple = false;
		        }
    		},
		},
		created() {
			let _ = this
			_.getById();
			_.getWallets();
		},
		methods: {
			getWallets() {
				const _ = this;
				_.$axios
				.get(`${api.wallet}`, {
					params: {
						branch_id: this.$cookies.get('branchId'),
						orderby: 'id',
						sort: 'asc',
					}
				}).then(res => {
					_.masters.wallets = res.data.data.data;
				});
			},
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.wallet_transaction}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.date = moment(data.date).format('YYYY-MM-DD');
							_.models.type = data.type;
							_.models.note = data.note;
							_.models.wallet_id = data.wallet_id;
							_.models.wallet_destination_id = data.wallet_destination_id || 0;
							_.models.amount = data.amount;
							_.models.file = data.file;
							_.models.coupon_service_recap_no = data.coupon_service_recap_no || '';

							// Coupon Recap logic
                			if (data.type === 'D' && data.coupon_service_recap_no) {
                    			_.couponRecapToggle = true;
                    			_.getCouponRecaps(data.coupon_service_recap_no).then(() => {
                        			_.selectedRecap = data.coupon_service_recap_no;
                        			// Isi amount manual jika recap sudah ada di list
                        			const recap = _.masters.couponRecaps.find(r => r.no === _.selectedRecap);
                        			if (recap) {
                            			_.models.amount = recap.total;
                        			}
                    			});
                			} else {
                    			_.couponRecapToggle = false;
                    			_.selectedRecap = '';
                			}

							// Employee Loan Repayment logic
                    		if (data.type === 'D' && data.employee_loan_outcome_id) {
                        		_.employeeLoanToggle = true;
                        		// Ambil data outcome, lalu set selectedEmployeeLoanOutcome
                        		_.getEmployeeLoanOutcomes().then(() => {
                            		_.selectedEmployeeLoanOutcome = String(data.employee_loan_outcome_id);
                        		});
                    		} else {
                        		_.employeeLoanToggle = false;
                        		_.selectedEmployeeLoanOutcome = '';
                    		}

							// Take Profit logic
                			if (data.type === 'K' && data.nett_profit_id) {
                    			_.takeProfitToggle = true;
                    			_.getNettProfits().then(() => {
                        			_.selectedNettProfit = String(data.nett_profit_id);
                    			});
                			} else {
                    			_.takeProfitToggle = false;
                    			_.selectedNettProfit = '';
                			}

						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			uploadFile(event) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);

				// Tambahkan menu dan branch_id
    			_.FormData.append('menu', 'wallet_transaction');
    			_.FormData.append('branch_id', this.$cookies.get('branchId'));

				if (_.models.file) {
        			// Ambil nama file lama dari URL
        			const oldFileName = _.models.file.replace(/^.*\/storage\//, '');
        			_.FormData.append('old_file', oldFileName);
    			}
				
				_.$axios.post(`upload`, _.FormData)
				.then((resp) => {
					_.models.file = resp.data.data.file;
					_.models.file_url = resp.data.data.url;
				});
            },
			getCouponRecaps(selectedNo = '') {
    			const _ = this;
    			return _.$axios.get(`${api.coupon_service_recap}/available`)
        			.then(res => {
            			_.masters.couponRecaps = res.data.data;
            			if (selectedNo && !_.masters.couponRecaps.find(r => r.no === selectedNo)) {
                			return _.$axios.get(`${api.coupon_service_recap}/${selectedNo}`)
                    			.then(resp => {
                        			const recap = resp.data.data;
                        			if (recap) {
                            			_.masters.couponRecaps.push({
                                			no: recap.no,
                                			total: recap.total
                            			});
                        			}
                    			});
            			}
        			});
			},
			afterTax(amount, percent) {
            	const val = parseFloat(amount) || 0;
            	return val - (val * percent / 100);
        	},
			getNettProfits() {
        		const _ = this;
        		return _.$axios.get(`${api.nett_profit}/available`, {
            		params: { branch_id: this.$cookies.get('branchId') }
        		}).then(res => {
            		_.masters.nettProfits = res.data.data.filter(np => Number(np.remaining) > 0);
        		});
    		},
    		formatNettProfitOption(np) {
        		const date = moment(np.date).format('MM/YYYY');
        		return `${date} | ${parseInt(np.remaining).toLocaleString('id-ID')} | ${np.status}`;
    		},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let error = '';
						if(_.models.type == 'T' && _.models.wallet_id == _.models.wallet_destination_id){
							error = 'Wallet must be different';
						}

						if(_.models.type == 'D' && _.couponRecapToggle && !_.selectedRecap){
                    		error = 'Please select Document No.';
                		}

						if (_.employeeLoanToggle && !_.selectedEmployeeLoanOutcome) {
                    		error = 'Please select Outcome No.';
                		}
                		if (_.employeeLoanToggle && _.amountExceedsLoan) {
                    		error = 'Amount cannot be greater than remaining loan.';
                		}
						if (_.employeeLoanToggle && _.amountNotMultiple) {
                			error = 'Amount must be a multiple of payment per installment.';
            			}
						if (_.takeProfitToggle && !_.selectedNettProfit) {
                    		error = 'Please select Nett Profit.';
                		}
                		if (_.takeProfitToggle && _.amountExceedsNettProfit) {
                    		error = 'Amount cannot be greater than remaining nett profit.';
		                }
						
						if(!error){
							let request = "";
							_.models.nett_profit_id = _.takeProfitToggle ? _.selectedNettProfit : null;
							_.models.employee_loan_outcome_id = _.employeeLoanToggle ? _.selectedEmployeeLoanOutcome : null;
							if (!_.$route.params.id) {
								request = _.$axios.post(api.wallet_transaction, _.models);
							} else {
								request = _.$axios.put(`${api.wallet_transaction}/${_.$route.params.id}`, _.models);
							}
							request
							.then((resp) =>{
								_.$router.push({
									name: "viewWalletTransaction",
									params: {
										id: resp.data.data.id
									}
								})
							})
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
						} else {
							_.$refs.response.setResponse(error, 'danger');
							window.scrollTo(0, 0);
						}
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			getEmployeeLoanOutcomes() {
        		const _ = this;
        		return _.$axios.get(`${api.outcome}/employee-loan-options`)
            		.then(res => {
                		_.masters.employeeLoanOutcomes = res.data.data;
            		});
    		},
			onCouponRecapToggle(val) {
            	if (val) {
                	this.employeeLoanToggle = false;
	            }
    	    },
        	onEmployeeLoanToggle(val) {
            	if (val) {
                	this.couponRecapToggle = false;
            	}
        	},
		}
	}
</script>
