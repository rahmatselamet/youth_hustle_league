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
						Employee Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="12">
								<b-form-group label="Employee">
									<div class="form-group-border p-2">
										<div class="text-center">
											<input type="hidden" v-validate="'required'" v-model="models.employee_id" data-vv-name="Employee">
											<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.employee_modal.show('employee_id')">
												<i class="fa fa-search mr-2" /> Search Employee
											</a>
										</div>
										<b-form-group class="mt-2" v-if="models.employee_detail.id">
											Name : {{ models.employee_detail.name }} <br>
											<p class="m-0" v-if="models.employee_detail">Address : 
												{{ models.employee_detail.address }}<br>
												<template v-if="models.employee_detail.city && models.employee_detail.province">
													{{ models.employee_detail.city.name }} {{ models.employee_detail.province.name }}
												</template>
											</p>
											<p class="m-0" v-if="models.employee_detail">Phone : {{ models.employee_detail.phone }}</p>
										</b-form-group>
									</div>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>

				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Outcome Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-col md="12">
							<b-form-group label="Outcome Purpose" v-bind:class="{'is-invalid': errors.has('Outcome Purpose')}">
								<select v-model="models.outcome_purpose_id" class="form-control" v-validate="'required'" data-vv-name="Outcome Purpose" @change='updateOutcome()'>
									<option value="">Select Purpose</option>
									<option v-for="(v, index) in masters.purpose_outcomes" :value="v.id" :key="index">
										{{ v.name }}
									</option>
								</select>
								<div v-if="errors.has('Outcome Purpose')">
									<p class="text-danger">{{ errors.first('Outcome Purpose') }}</p>
								</div>
							</b-form-group>

							<!-- Tambahkan toggle Get Payslip Data jika outcome_purpose_id == 5 -->
							<b-form-group v-if="[5,7].includes(models.outcome_purpose_id)">
  								<b-form-checkbox v-model="showPayslipToggle" switch size="sm">
    								Get Payslip Data
  								</b-form-checkbox>
							</b-form-group>

							<!-- Tabel payslip jika toggle ON -->
							<div v-if="[5,7].includes(models.outcome_purpose_id) && showPayslipToggle" class="mb-3">
  								<div class="d-flex justify-content-between align-items-center mb-2">
    								<span class="fw-700">Payslip List</span>
    								<b-button size="sm" variant="success" @click="$refs.payslip_modal.show()">
										<i class="fa fa-folder-open mr-2"></i>
										Payslip
									</b-button>
  								</div>
  								<table class="table b-table table-striped">
    								<thead>
      									<tr>
        									<th>No.</th>
        									<th>Generate At</th>
        									<th>Period</th>
        									<th>Employee</th>
        									<th>Take Home Pay</th>
        									<th></th>
      									</tr>
    								</thead>
    								<tbody>
      									<tr v-for="(row, idx) in models.payslips" :key="row.id">
        									<td>{{ row.no }}</td>
        									<td>{{ row.created_at | formatDate }}</td>
        									<td>{{ row.start_date | formatDate }} - {{ row.end_date | formatDate }}</td>
        									<td>
          										<span v-if="row.employee_detail">
            										{{ row.employee_detail.name }}<br>
            										{{ row.employee_detail.phone }}
          										</span>
        									</td>
        									<td>{{ getPayslipAmount(row) | currency }}</td>
        									<td>
          										<button class="btn btn-danger btn-sm" @click="removePayslip(idx)">
            										<i class="fa fa-trash"></i>
          										</button>
        									</td>
      									</tr>
      									<tr v-if="!models.payslips.length">
        									<td colspan="6" class="text-center">No payslip selected.</td>
      									</tr>
    								</tbody>
									<tfoot v-if="models.payslips.length">
    									<tr>
      										<td colspan="4" class="text-right"><strong>Total</strong></td>
      										<td><strong>{{ totalTakeHomePay | currency }}</strong></td>
      										<td></td>
    									</tr>
  									</tfoot>
  								</table>
							</div>
							<b-form-group v-if="['011', '012', '013'].includes(models.outcome_purpose.code)" label="WO Number"> 
								<b-form-input type="text" v-model="models.wo_number" v-bind:value="models.wo_number" data-vv-name="WO Number" placeholder="Verify on Work Order before submitting">
								</b-form-input>
							</b-form-group>
							<b-form-group v-if="['012', '013'].includes(models.outcome_purpose.code)">
  								<b-form-checkbox v-model="models.has_part">
    								Is there any part ?
  								</b-form-checkbox>
							</b-form-group>
							<b-form-group v-if="['012', '013'].includes(models.outcome_purpose.code) && models.has_part" label="PO Number"> 
								<b-form-input type="text" v-model="models.po_number" v-bind:value="models.po_number" data-vv-name="PO Number" placeholder="Verify on Purchase before submitting">
								</b-form-input>
							</b-form-group>
							<div v-if="overtimeInfo" class="alert alert-warning py-2 px-3 mb-2" style="font-size:0.95em;">
  								{{ overtimeInfo }}
							</div>
							<div v-if="showOvertimeToggle" class="form-group" style="margin-left:0;padding-left:0;">
    							<b-form-checkbox v-model="isOvertime" switch size="sm" class="pl-2 ml-1">
        							Overtime
									<span v-if="isOvertime" class="text-default" style="font-size: 0.95em;">
      									Fee + {{ Number(overtimeFee).toLocaleString('id-ID') }}
    								</span>
    							</b-form-checkbox>
							</div>
							<b-form-group>
								<div v-if="models.outcome_purpose.code === '011' && fuelConsumptionInfo">
        							<div class="text-muted ml-2" style="font-size:0.95em">
            							<b>Fuel Consumption Calculation :</b><br>
            							Distance : {{ fuelConsumptionInfo.distance }} km<br>
            							Visit By : {{ fuelConsumptionInfo.visitBy }}<br>
            							<!-- Fuel Consumption: {{ fuelConsumptionInfo.fuelConsumption }} km/l<br> -->
            							<span class="text-danger">Fuel Costs : {{ fuelConsumptionInfo.fuelCosts | currency }}</span>
        							</div>
    							</div>
							</b-form-group>
							<b-form-group label="Note">
								<b-form-textarea
								id="note"
								v-model="models.note"
								name="note"
								rows="7"
								class="form-control"
								v-validate="'required'"
								data-vv-as="Note"
								></b-form-textarea>
								<span v-if="errors.has('note')" class="text-danger">{{ errors.first('note') }}</span>
							</b-form-group>
							<b-form-group v-bind:class="{ 'is-invalid': errors.has('Request Amount')}" label="Request Amount">
								<money v-model="models.request_amount" class="form-control" :readonly="isPayslipReadonly || models.outcome_purpose.code === '011'"></money>
								<input type="hidden" v-model="models.request_amount" v-validate="'required'" data-vv-name="Request Amount"/>
								<div v-if="errors.has('Request Amount')">
									<p class="text-danger">{{ errors.first('Request Amount') }}</p>
								</div>
							</b-form-group>
							<b-form-group v-if="models.outcome_purpose.code === '020'" label="Tenor x Payment"> 
  								<b-form-input type="text" required v-model="models.tenor" data-vv-name="Tenor"></b-form-input>
  								<div v-if="models.tenor > 0 && models.request_amount">
    								<span class="d-block mt-2" style="font-size: 0.8rem;">
      									Credit per Payment : 
      									<strong>
        									{{ (parseFloat(models.request_amount || 0) / parseInt(models.tenor || 1)).toLocaleString('id-ID', { style: 'currency', currency: 'IDR' }) }}
      									</strong>
    								</span>
  								</div>
							</b-form-group>
						</b-col>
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
			<EmployeeModal ref="employee_modal" @selectEmployee="selectEmployee"/>
			<PayslipModal
  				ref="payslip_modal"
  				:selected="models.payslips"
  				:outcomePurposeId="models.outcome_purpose_id"
  				@select="addPayslip"
			/>
		</div>
	</form>
</template>
<script>
    import api from '@/utils/api.js'
    import ResponseAlert from '@/components/response_alert';
    import EmployeeModal from '@/components/modals/employee';
	import PayslipModal from '@/components/modals/payslip/index.vue';
    import moment from 'moment';
	import axios from 'axios';

    export default {
        name: 'FormConsumable',
        components: {
            ResponseAlert,
            EmployeeModal,
			PayslipModal
        },
        data() {
            return {
                config: {
                    uri: this.$route.meta.permission.link,
                },
				showPayslipToggle: false,
                models: {
                    employee_id: "",
                    employee_detail: {},
                    date: moment().format('YYYY-MM-DD'),
                    note: "",
                    status: "waiting_approve",
                    outcome_purpose_id: "",
                    outcome_purpose:{},
                    request_amount:'',
                    wo_number: "",
                    po_number: "",
                    tenor: 0,
                    has_part: false,
					payslips: [],
                },
                masters: {
                    purpose_outcomes: [],
                },
				fuelConsumptionInfo: null,
				showOvertimeToggle: false,
            	isOvertime: false,
            	shiftData: null,
            	woData: null,
				overtimeFee: 0,
				baseRequestAmount: 0,
				overtimeEligibleMechanics: [],
    			overtimeInfo: '',
				overtime_fee: 0,
            }
        },
        created() {
            let _ = this
            _.getById();
            _.getPurposeOutcomes();
        },
        watch: {
            'models.wo_number': {
        		handler(val) {
            		// Panggil logic overtime toggle
            		this.handleOvertimeToggleCheck();
            		// Panggil logic lama (jika ada)
            		if (typeof this.autoFillRequestAmount === 'function') {
                		this.autoFillRequestAmount();
		            }
        		},
    		},
    		'models.outcome_purpose_id': {
        		handler(val) {
            		this.handleOvertimeToggleCheck();
            		if (typeof this.autoFillRequestAmount === 'function') {
                		this.autoFillRequestAmount();
		            }
        		},
    		},
    		'models.employee_detail': {
        		handler(val) {
            		this.handleOvertimeToggleCheck();
        		},
		        deep: true
		    },
			isOvertime(val) {
        		if (val) {
            		this.fetchOvertimeFee();
        		} else {
            		// Reset ke base amount jika toggle off
            		// this.models.request_amount = this.baseRequestAmount;
					this.recalculateRequestAmountWithOnloc();
		        }
    		},
			showPayslipToggle(val) {
    			if (!val) {
      				this.models.payslips = [];
      				this.models.request_amount = 0; // reset amount jika toggle OFF
    			}
  			},
    		'models.payslips': {
  				handler() {
    				if ([5, 7].includes(this.models.outcome_purpose_id) && this.showPayslipToggle) {
      					this.updateRequestAmountFromPayslips();
    				}
  				},
  				deep: true
			},
    		'models.outcome_purpose_id'(val) {
  				if (![5, 7].includes(val)) {
    				this.showPayslipToggle = false;
    				this.models.payslips = [];
  				}
			},
        },
		computed: {
  			isPayslipReadonly() {
  				return [5, 7].includes(this.models.outcome_purpose_id) && this.showPayslipToggle && this.models.payslips.length > 0;
			},
  			totalTakeHomePay() {
    			return this.models.payslips.reduce((sum, row) => sum + this.getPayslipAmount(row), 0);
  			}
		},
        methods: {
			async recalculateRequestAmountWithOnloc() {
  				const _ = this;
  				const code = (_.models.outcome_purpose && _.models.outcome_purpose.code) ? _.models.outcome_purpose.code : '';
  				if (code !== '011' || !_.models.wo_number) {
    				_.models.request_amount = _.baseRequestAmount;
    				return;
				}
  				let base = _.baseRequestAmount || 0;
  				let overtime = (_.isOvertime && _.overtimeFee) ? _.roundUpToNearest500(parseInt(_.overtimeFee)) : 0;
  				let onloc = 0;
  				try {
    				onloc = await _.fetchOnLocCalculation(_.models.wo_number);
					onloc = _.roundUpToNearest500(onloc);
  				} catch (e) { onloc = 0; }
  				_.models.request_amount = base + overtime + onloc;
			},
            updateOutcome(){
                const result = this.masters.purpose_outcomes.find(obj => obj.id === this.models.outcome_purpose_id);
                this.models.outcome_purpose = result
            },
            selectEmployee(target, row){
                const _ = this;
                _.models.employee_id = row.id;	
                _.models.employee_detail = row;
				if (this.woData) {
                	this.checkOvertimeToggle(this.woData, row);
            	}
            },
            getById() {
                const _ = this;
                if (_.$route.params.id) {
                    _.$axios.get(`${api.outcome}/${_.$route.params.id}`)
                        .then(res => {
                			const { data } = res.data;
                			_.models.date = moment(data.created_at, 'YYYY-MM-DD HH:mm:ss').format('YYYY-MM-DD');
                			_.models.employee_id = data.employee_id;
                			_.models.employee_detail = data.employee_detail;
                			_.models.note = data.note;
                			_.models.outcome_purpose_id = data.outcome_purpose_id;
                			_.models.outcome_purpose = data.outcome_purpose;
                			_.models.tenor = data.tenor;
                			_.models.request_amount = data.request_amount;
                			_.models.wo_number = data.wo_number;
                			_.models.po_number = data.po_number;

                			// Tambahkan ini untuk mapping payslips
                			if (data.payslips && Array.isArray(data.payslips)) {
    							_.models.payslips = data.payslips.map(p => {
        							let payslip = p.payslip || {};
        							return {
            							...payslip,
            							id: p.payslip_id,
            							no: payslip.no,
            							created_at: p.generate_at,
            							start_date: p.start_date,
            							end_date: p.end_date,
            							employee_detail: payslip.employee_detail || (p.employee ? p.employee : {}),
            							take_home_pay: payslip.take_home_pay,
            							items: payslip.items || [],
            							branch_id: p.branch_id,
        							};
    							});
    							if (_.models.payslips.length > 0) {
        							_.showPayslipToggle = true;
    							}
							} else {
    							_.models.payslips = [];
							}

							if (data.overtime_fee && Number(data.overtime_fee) > 0) {
    							_.isOvertime = true;
    							_.overtimeFee = Number(data.overtime_fee);
    							_.models.overtime_fee = Number(data.overtime_fee);
							} else {
    							_.isOvertime = false;
    							_.overtimeFee = 0;
    							_.models.overtime_fee = 0;
							}

            			}).catch(() => _.$router.push({
                			name: 'page404'
            			}));
    			}
			},
			getPurposeOutcomes() {
				const _ = this;
				_.$axios.get(api.purpose_outcomes, {
					params: {
						orderby: 'id',
						sort: 'asc',
						per_page: "All"
					}
				}).then((res) => {
					// Mapping res.data.data
					_.masters.purpose_outcomes = res.data.data.map(item => {
					// Memastikan item.name tidak null atau undefined
					if (item.name) {
						// Mengubah huruf pertama menjadi huruf besar
						item.name = item.name.charAt(0).toUpperCase() + item.name.slice(1);
					}
					return item;
					});
				});
			},
			roundUpToNearest500(amount) {
        		const base = Math.floor(amount / 1000) * 1000;
        		const remainder = amount - base;
        		if (remainder === 0) return amount;
        		if (remainder <= 500) return base + 500;
        		return base + 1000;
    		},
			async fetchOvertimeFee() {
    			// Pastikan wo_number ada
    			if (!this.models.wo_number) return;
    			try {
        			const res = await axios.get(`/work-order/${this.models.wo_number}/overtime-fee`);
        			if (res.data && res.data.status) {
            			this.overtimeFee = res.data.data || 0;
						this.models.overtime_fee = res.data.data;
            			// Tambahkan ke request_amount
            			this.models.request_amount = (parseInt(this.baseRequestAmount) || 0) + (parseInt(this.overtimeFee) || 0);
        			} else {
            			this.overtimeFee = 0;
						this.models.overtime_fee = 0;
			        }
    			} catch (e) {
        			this.overtimeFee = 0;
					this.models.overtime_fee = 0;
			    }
				this.recalculateRequestAmountWithOnloc();
			},
			async handleOvertimeToggleCheck() {
  				const { outcome_purpose_id, employee_detail, wo_number } = this.models;
  				this.overtimeEligibleMechanics = [];
  				this.overtimeInfo = '';
  				if (outcome_purpose_id !== 11 || !wo_number) {
    				this.showOvertimeToggle = false;
				    return;
				}
  				try {
    				const res = await this.$axios.get(`/work-order/${wo_number}`);
    				const wo = res.data.data;
    				this.woData = wo;
    				const assignments = wo.assignments || [];
    				// Cek semua mechanic yang eligible overtime
    				let eligibleMechanics = [];
    				let stooring = wo.stooring_detail;
    				if (typeof stooring === 'string') {
      					try { stooring = JSON.parse(stooring); } catch {}
				    }
    				if (!stooring || !stooring.hour_of_departure) {
      					this.showOvertimeToggle = false;
      					return;
				    }
    				for (const a of assignments) {
    	  				// Cek shift mechanic
	      				let shift = null;
      					if (a.mechanic && a.mechanic.shift_id) {
        					try {
          						const shiftRes = await axios.get(`/shift/${a.mechanic.shift_id}`);
          						if (shiftRes.data && shiftRes.data.status && shiftRes.data.data) {
					            	shift = shiftRes.data.data;
        	  					}
					        } catch (e) {}
					    }
      					if (!shift || !shift.clock_out) continue;
      					const hourOfDeparture = stooring.hour_of_departure;
      					const clockOut = shift.clock_out;
      					const today = this.$moment ? this.$moment().format('YYYY-MM-DD') : moment().format('YYYY-MM-DD');
      					const dep = moment(`${today} ${hourOfDeparture}`, 'YYYY-MM-DD HH:mm');
      					const out = moment(`${today} ${clockOut}`, 'YYYY-MM-DD HH:mm');
      					const diff = out.diff(dep, 'hours', true);
      					if (diff >= 0 && diff <= 2) {
				        	eligibleMechanics.push(a.mechanic);
				    	}
    				}
    				this.overtimeEligibleMechanics = eligibleMechanics;
    				// Cek apakah employee yang dipilih di form termasuk
    				if (
				      	employee_detail &&
      					employee_detail.id &&
					    eligibleMechanics.some(m => m.id == employee_detail.id)
    				) {
      					this.showOvertimeToggle = true;
      					this.overtimeInfo = '';
    				} else if (eligibleMechanics.length > 0) {
      					this.showOvertimeToggle = false;
      					// Buat pesan info
      					const names = eligibleMechanics.map(m => m.name).join(', ');
      					this.overtimeInfo = `There is an overtime fee for ${wo.no} (${names})`;
    				} else {
      					this.showOvertimeToggle = false;
      					this.overtimeInfo = '';
    				}
  				} catch (e) {
    				this.showOvertimeToggle = false;
    				this.overtimeInfo = '';
				}
			},
			// async autoFillRequestAmount() {
    		// 	const _ = this;
    		// 	const code = (_.models.outcome_purpose && _.models.outcome_purpose.code) ? _.models.outcome_purpose.code : '';
    		// 	// Jika WO Number dikosongkan, kosongkan juga request_amount
    		// 	if (!_.models.wo_number) {
        	// 		_.models.request_amount = '';
        	// 		return;
    		// 	}
    		// 	if (code === '011' && _.models.wo_number) {
        	// 		try {
            // 			const res = await _.$axios.get(`/work-order/${_.models.wo_number}`);
            // 			const wo = res.data.data;
            // 			let stooring = wo.stooring_detail;
			// 			if (!wo || !wo.type || wo.type.toLowerCase() !== 'stooring') {
            //     			_.models.request_amount = '';
            //     			return;
            // 			}
            // 			if (typeof stooring === 'string') {
            //     			try { stooring = JSON.parse(stooring); } catch {}
            // 			}
            // 			// Jika stooring_detail null/tidak ada
            // 			if (!stooring) {
            //     			_.models.request_amount = '';
            //     			return;
            // 			}
            // 			const distance = stooring.distance ? parseFloat(stooring.distance) : 0;
            // 			const branch = wo.branch || (wo.branch_detail || null);
            // 			if (!branch) {
            //     			_.models.request_amount = '';
            //     			return;
            // 			}
            // 			const flatRate = branch.flat_rate;
            // 			const fee = branch.fee_per_distance;
            // 			function calculateBaseFare(flatRate, visitBy) {
            //     			const percentageMap = {
            //         			motorcycle: 0.2141,
            //         			car: 0.2497,
            //         			towing: 0.5708,
            //     			};
            //     			const percentage = percentageMap[visitBy];
            //     			if (!percentage) return 0;
            //     			return flatRate * percentage;
            // 			}
            // 			const baseFare = calculateBaseFare(flatRate, 'motorcycle');
            // 			let estimation = 0;
            // 			if (distance <= 2.5) {
            //     			estimation = baseFare;
            // 			} else {
            //     			estimation = baseFare + (((distance * 2) - 5) * fee);
            // 			}
            // 			estimation = Math.ceil(estimation);
            // 			const rawAmount = Math.round(estimation * 0.4);
            //     		_.models.request_amount = _.roundUpToNearest500(rawAmount);
        	// 		} catch (e) {
            // 			_.models.request_amount = '';
        	// 		}
    		// 	}
			// },

			async autoFillRequestAmount() {
    			const _ = this;
    			const code = (_.models.outcome_purpose && _.models.outcome_purpose.code) ? _.models.outcome_purpose.code : '';
    			if (!_.models.wo_number) {
        			_.models.request_amount = '';
					_.baseRequestAmount = 0;
			        return;
    			}
    			if (code === '011' && _.models.wo_number) {
        			try {
            			const res = await _.$axios.get(`/work-order/${_.models.wo_number}`);
            			const wo = res.data.data;
            			let stooring = wo.stooring_detail;
            			if (!wo || !wo.type || wo.type.toLowerCase() !== 'stooring') {
                			_.models.request_amount = '';
							_.baseRequestAmount = 0;
                			return;
			            }
            			if (typeof stooring === 'string') {
                			try { stooring = JSON.parse(stooring); } catch {}
			            }
            			if (!stooring) {
                			_.models.request_amount = '';
							_.baseRequestAmount = 0;
			                return;
            			}
            			const distance = stooring.distance ? parseFloat(stooring.distance) : 0;
            			const branch = wo.branch || (wo.branch_detail || null);
            			if (!branch) {
                			_.models.request_amount = '';
							_.baseRequestAmount = 0;
                			return;
			            }
            			const flatRate = branch.flat_rate;
            			const fee = branch.fee_per_distance;

            			// Ambil tipe kendaraan dari WO/branch, default ke 'motorcycle' jika tidak ada
            			const visitBy = stooring.visit_by || branch.visit_by || 'motorcycle';
            			const fuelConsumptionMap = {
			                motorcycle: 35,
            			    car: 10,
			                towing: 6
            			};
            			const fuelConsumption = fuelConsumptionMap[visitBy] || 35;

            			function calculateBaseFare(flatRate, visitBy) {
                			const percentageMap = {
			                    motorcycle: 0.2141,
            			        car: 0.2497,
                    			towing: 0.5708,
                			};
                			const percentage = percentageMap[visitBy] || percentageMap['motorcycle'];
                			return flatRate * percentage;
			            }
            			const baseFare = calculateBaseFare(flatRate, visitBy);

            			let estimation = 0;
            			if (distance <= 2.5) {
			                estimation = baseFare;
            			} else {
			                estimation = baseFare + (((distance * 2) - 5) * fee);
            			}
            			estimation = Math.ceil(estimation);

            			// Hitung fuel costs
            			// const fuelCosts = ((distance * 2) / fuelConsumption) * 10000; // harus di rubah jika harga pertalite berubah
						const fuelCosts = ((distance * 2) / fuelConsumption) * (branch.fuel_costs);

            			// Estimation dikurangi fuel costs, tidak boleh minus
            			let afterFuel = estimation - fuelCosts;
            			if (afterFuel < 0) afterFuel = 0;

            			// Ambil 40% dari hasil pengurangan
            			const rawAmount = Math.round(afterFuel * 0.4);
						const finalAmount = _.roundUpToNearest500(rawAmount);
						_.baseRequestAmount = finalAmount;

            			// Bulatkan ke kelipatan 500 terdekat
            			// _.models.request_amount = _.roundUpToNearest500(rawAmount);
						
						// Jika overtime aktif, tambahkan fee
            			// if (_.isOvertime && _.overtimeFee) {
                		// 	_.models.request_amount = finalAmount + _.overtimeFee;
            			// } else {
                		// 	_.models.request_amount = finalAmount;
			            // }

						// Set info untuk ditampilkan di UI
            			_.fuelConsumptionInfo = {
			                distance,
            			    visitBy,
			                fuelConsumption,
            			    fuelCosts
            			};

						await _.recalculateRequestAmountWithOnloc();
						
        			} catch (e) {
            			_.models.request_amount = '';
						_.baseRequestAmount = 0;
						_.fuelConsumptionInfo = null;
			        }
    			}
			},

    		async save() {
        		const _ = this;
        		// Validasi khusus untuk reimbursement wo
        		if ([11, 12, 13].includes(_.models.outcome_purpose_id)) {
            		const trimmedWONumber = _.models.wo_number ? _.models.wo_number.trim() : '';
            		if (!trimmedWONumber) {
                		_.$refs.response.setResponse("WO Number is required", "danger");
                		window.scrollTo(0, 0);
                		return;
            		}

					// Validasi tambahan untuk outcome_purpose_id 12 dan 13
        			if ([12, 13].includes(_.models.outcome_purpose_id)) {
            			try {
                			// Ambil data WO dari API
                			const res = await _.$axios.get(`/work-order/${trimmedWONumber}`);
                			const wo = res.data.data;
                			// Validasi status
                			const allowedStatus = ['on_progress', 'checking_karu', 'checking_sa'];
                			if (!allowedStatus.includes(wo.status)) {
                    			_.$refs.response.setResponse("Work order status must be on progress, checking by foreman, or checking by SA.", "danger");
                    			window.scrollTo(0, 0);
                    			return;
			                }
                			// Validasi division_id 201 pada services
                			const hasOPLService = (wo.services || []).some(s => {
                    			let detail = s.service_detail;
                    			if (typeof detail === 'string') {
                        			try { detail = JSON.parse(detail); } catch {}
			                    }
            			        return detail && detail.division_id == 201;
                			});
                			if (!hasOPLService) {
                    			_.$refs.response.setResponse("There are no services related to OPL / Reimbursement.", "danger");
                    			window.scrollTo(0, 0);
                    			return;
			                }
            			} catch (e) {
                			_.$refs.response.setResponse("Failed to validate WO Number. Please check the WO Number.", "danger");
                			window.scrollTo(0, 0);
                			return;
			            }
        			}
        		}

				// Validasi khusus untuk reimbursement po
				if ([12, 13].includes(_.models.outcome_purpose_id) && _.models.has_part) {
					const trimmedPONumber = _.models.po_number ? _.models.po_number.trim() : '';

					if (!trimmedPONumber) {
						_.$refs.response.setResponse("PO Number is required", "danger");
						window.scrollTo(0, 0);
						return;
					}
				}

				// _.$validator.validate().then(valid => {
				// 	if (valid) {
				// 		let request = "";
				// 		if (!_.$route.params.id) {
				// 			request = _.$axios.post(api.outcome, _.models);
				// 		} else {
				// 			request = _.$axios.put(`${api.outcome}/${_.$route.params.id}`, _.models);
				// 		}
				// 		request
				// 			.then(() => _.$router.push({
				// 				name: _.config.uri
				// 			}))
				// 			.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
				// 	} else {
				// 		window.scrollTo(0, 0);
				// 	}
				// });
				_.$validator.validate().then(valid => {
        			if (valid) {
            			let request = "";
            			// Buat payload baru agar overtime_fee pasti ikut
            			const payload = {
                			..._.models,
                			overtime_fee: _.models.overtime_fee || 0 // pastikan field ini selalu ada
            			};
            			if (!_.$route.params.id) {
                			request = _.$axios.post(api.outcome, payload);
            			} else {
            	    		request = _.$axios.put(`${api.outcome}/${_.$route.params.id}`, payload);
            			}
            			request
                			.then(() => _.$router.push({
                    			name: _.config.uri
                			}))
                			.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
    				} else {
    	    			window.scrollTo(0, 0);
		        	}
    			});
			},
			getPayslipAmount(row) {
  				if (this.models.outcome_purpose_id == 7) {
    				if (row.items && Array.isArray(row.items) && row.items.length > 0) {
      					const found = row.items.find(i => i.name === 'Monthly Bonus');
      					if (found && found.amount) return parseFloat(found.amount);
    				}
    				// fallback jika items kosong, pakai take_home_pay dari outcome_payslips
    				if (row.take_home_pay) return parseFloat(row.take_home_pay);
    				return 0;
  				}
  				return this.getTHPMinusBonus(row);
			},
			getTHPMinusBonus(row) {
      			let thp = parseFloat(row.take_home_pay) || 0;
      			let bonus = 0;
      			if (row.items && Array.isArray(row.items)) {
        			const found = row.items.find(i => i.name === 'Monthly Bonus');
        			if (found && found.amount) bonus = parseFloat(found.amount);
      			}
      			return thp - bonus;
    		},
    		addPayslip(row) {
      			if (!this.models.payslips.find(r => r.id === row.id)) {
        			this.models.payslips.push(row);
      			}
    		},
    		removePayslip(idx) {
      			this.models.payslips.splice(idx, 1);
    		},
    		updateRequestAmountFromPayslips() {
  				let total = 0;
  				if (this.models.outcome_purpose_id == 5) {
    				total = this.models.payslips.reduce((sum, row) => sum + this.getTHPMinusBonus(row), 0);
  				} else if (this.models.outcome_purpose_id == 7) {
    				total = this.models.payslips.reduce((sum, row) => {
      				if (row.items && Array.isArray(row.items)) {
        				const found = row.items.find(i => i.name === 'Monthly Bonus');
        				if (found && found.amount) return sum + parseFloat(found.amount);
      				}
      				return sum;
    				}, 0);
  				}
  				this.models.request_amount = total;
			},
			async fetchOnLocCalculation(woNumber) {
    			try {
        			const res = await axios.get(`/work-order/onloc-calc/${woNumber}`);
        			if (res.data && typeof res.data.on_loc_total !== 'undefined') {
            			return res.data.on_loc_total || 0;
			        }
        			return 0;
    			} catch (e) {
        			return 0;
    			}
			},
		},
	}
</script>