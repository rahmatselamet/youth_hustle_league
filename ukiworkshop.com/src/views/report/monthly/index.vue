<template>
	<div class="animated fadeIn">
		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">{{ $route.meta.label }}</strong>
			</div>
			<ResponseAlert ref="response" />
			<b-row>
				<div class="col-sm-12 mb-3">
					<b-row>
						<div class="col-sm-12">
							<b-form @submit.prevent="submit">
								<div class="row">
    								<div class="col-sm-4">
        								<b-form-group label="Year" label-for="year-select" class="mb-0">
            								<b-form-select v-model="master.year" :options="master.yearOptions"
                								id="year-select">
                								<option :value="null" disabled>Select an option</option>
            								</b-form-select>
        								</b-form-group>
    								</div>
    								<div class="col-sm-4">
        								<b-form-group label="Month" label-for="month-select" class="mb-0">
            								<b-form-select v-model="master.month" :options="master.monthOptions"
                								id="month-select">
                								<option :value="null" disabled>Select an option</option>
            								</b-form-select>
        								</b-form-group>
    								</div>
    								<div class="col-sm-4">
    									<div class="d-flex align-items-end h-100">
            								<button variant="success" @click="exportExcel"
                								class="btn-action text-success">
                								<i class="fa fa-download mr-2"></i>
                								Export
            								</button>
            								<b-button variant="success" type="submit" class="btn ml-2">
                								<i class="fa fa-cogs mr-2"></i>
                								Generate
            								</b-button>
        								</div>
    								</div>
								</div>
							</b-form>
						</div>
					</b-row>
				</div>

			</b-row>
		</b-card>
		<b-card v-if="master.year && master.month">
			<b-row>
				<b-col sm="12">
					<div class="table-responsive table-brown">
						<div>
							<table class="table b-table table-striped">
								<thead>
									<tr>
										<th class="text-white">Service</th>
										<th class="text-white">Total</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>Revenue</td>
										<td>{{ data.service_income | currency }}</td>
									</tr>
									<tr>
										<td>Base Price</td>
										<td>{{ data.service_hpp | currency }}</td>
									</tr>
									<tr>
										<td>Gross Profit</td>
										<td>{{ data.service_profit | currency }}</td>
									</tr>
								</tbody>
								<tfoot>

								</tfoot>
							</table>

							<table class="table b-table table-striped">
								<thead>
									<tr>
										<th class="text-white">Parts</th>
										<th class="text-white">Total</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>Revenue</td>
										<td>{{ data.part_income | currency }}</td>
									</tr>
									<tr>
										<td>Base Price</td>
										<td>{{ data.part_hpp | currency }}</td>
									</tr>
									<tr>
										<td>Gross Profit</td>
										<td>{{ data.part_profit | currency }}</td>
									</tr>
								</tbody>
								<tfoot>
								</tfoot>
							</table>
						</div>
					</div>

					<div class="table-responsive table-brown">
						<div>
							<table class="table b-table table-striped">
								<thead>
									<tr>
										<th class="text-white" colspan="3">Summary</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td width="300" class="text-left">Target Revenue Achieved</td>
										<td width="10">:</td>
										<td class="text-left">{{ targetRevenue | currency }} %</td>
									</tr>
									<tr>
										<td width="300" class="text-left">Total Revenue</td>
										<td width="10">:</td>
										<td class="text-left">{{ totalRevenue | currency }}
										</td>
									</tr>
									<tr>
										<td width="300" class="text-left">Total Gross Profit</td>
										<td width="10">:</td>
										<td class="text-left">{{ data.total_profit | currency }}</td>
									</tr>
									<tr>
                    					<td width="300" class="text-left">Total Outcome</td>
                    					<td width="10">:</td>
                    					<td class="text-left">{{ data.total_outcome | currency }}</td>
                					</tr>
									<tr>
										<td width="300" class="text-left">Nett Profit</td>
										<td width="10">:</td>
										<td class="text-left">
											{{ data.laba_bersih | currency }}
											<span v-if="nettProfitStatus" class="text-dark ml-2">|</span>
											<span v-if="nettProfitStatus" :class="['ml-2', statusClass]">{{ nettProfitStatus }}</span>
										</td>
									</tr>
									<tr>
    									<td width="300" class="text-left">Shareability Profit</td>
    									<td width="10">:</td>
    									<td class="text-left">
        									{{ data.dividend | currency }}
											<span class="text-dark ml-2">|</span>
											<span class="text-muted ml-2">{{ data.dividend_percent }}%</span>
											<span v-if="!isShareable" class="text-danger ml-2">do not share</span>
        									<span v-else class="text-success ml-2">shareable</span>
    									</td>
									</tr>




								</tbody>
								<tfoot>

								</tfoot>
							</table>
						</div>
					</div>

					<div class="table-responsive table-brown">
						<div>
							<table class="table b-table table-striped">
								<thead>
									<tr>
										<th class="text-white" colspan="3">Other Information</th>
									</tr>
								</thead>
								<tbody>
									<tr>
    									<td width="300" class="text-left">Retained Earning</td>
    									<td width="10">:</td>
    									<td class="text-left">{{ retainedEarning | currency }}</td>
									</tr>
									<tr>
										<td width="300" class="text-left">Total Discount</td>
										<td width="10">:</td>
										<td class="text-left">{{ data.discount | currency }}</td>
									</tr>
									<!-- Pembelian Part -->
									<tr>
										<td width="300" class="text-left">Purchase Part</td>
										<td width="10">:</td>
										<td class="text-left">{{ data.total_po | currency }}</td>
									</tr>

									<!-- Pembayaran supplier -->
									<tr>
										<td width="300" class="text-left">Supplier Payment</td>
										<td width="10">:</td>
										<td class="text-left">{{ data.total_po_payment | currency }}</td>
									</tr>
									<!-- Investasi Bengkel -->
									<tr>
										<td width="300" class="text-left">Branch Invesment</td>
										<td width="10">:</td>
										<td class="text-left">{{ data.total_invest | currency }}</td>
									</tr>

									<!-- Hutang Bengkel -->
									<tr>
										<td width="300" class="text-left">Debt</td>
										<td width="10">:</td>
										<td class="text-left">{{ data.total_hutang | currency }}</td>
									</tr>

									<!-- Save Money Unsed -->
									<tr>
										<td width="300" class="text-left">Customer Deposit Unused</td>
										<td width="10">:</td>
										<td class="text-left">{{ data.save_money_unused | currency }}</td>
									</tr>

									<!-- Anggaran -->
									<tr>
										<td width="300" class="text-left">Budget limit for PO</td>
										<td width="10">:</td>
										<td class="text-left">{{ data.anggaran | currency }}</td>
									</tr>

									<!-- New Customer -->
									<tr>
										<td width="300" class="text-left">New Customer</td>
										<td width="10">:</td>
										<td class="text-left">{{ data.new_customer | currency }}</td>
									</tr>
								</tbody>
								<tfoot>

								</tfoot>
							</table>
						</div>
					</div>


				</b-col>
			</b-row>
		</b-card>

	</div>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
export default {
	name: 'ReportDaily',
	components: {
		ResponseAlert
	},
	data() {
		return {
			master: {
				year: null,
				month: null,
				branch_id: this.$cookies.get('branchId'),
				yearOptions: []
			},
			data: null,
			retainedEarning: 0,
			nettProfitStatus: null // <--- TAMBAHKAN INI
		}
	},
	created() {
		const _ = this;
		this.initializeYearOptions();
		this.initializeMonthOptions();
		_.get();
		this.getRetainedEarning();
		this.getNettProfitStatus(); // <--- TAMBAHKAN INI

	},
	computed: {
		totalRevenue() {
			return this.data.service_income + this.data.part_income;
		},
		targetRevenue() {
			return ((this.data.service_income + this.data.part_income - this.data.so_facture_income) / this.data.target_revenue) * 100;
		},
		isShareable() {
        	// Pastikan data sudah ada
        	if (!this.data) return false;
        	// Shareable hanya jika nett profit dan dividend positif, dan persentase >= 100
        	return this.data.laba_bersih > 0 && this.data.dividend > 0 && this.data.dividend_percent >= 100;
    	},
		statusClass() {
			if (this.nettProfitStatus === 'Not Distributed') return 'text-muted';
			if (this.nettProfitStatus === 'Partially Distributed') return 'text-info';
			if (this.nettProfitStatus === 'Fully Distributed') return 'text-success';
			return 'text-muted';
		},
	},
	methods: {
		submit() {
			const _ = this;
			_.$axios.get(`${api.report}/monthly/`, {
				params: {
					year: _.master.year,
					month: _.master.month,
					branch_id: _.master.branch_id
				}
			}).then((res) => {
				_.data = res.data.data;
				_.getRetainedEarning();
				_.getNettProfitStatus(); // <--- TAMBAHKAN INI
			});
		},
		exportExcel() {
			const _ = this;
			_.$axios.defaults.responseType = 'blob';
			_.$axios
				.post(`${api.report}/monthly/export/`, {
					year: _.master.year,
					month: _.master.month,
					branch_id: _.master.branch_id
				}).then((res) => {
					const url = window.URL.createObjectURL(new Blob([res.data], { type: 'application/vnd.ms-excel' }));
					const link = document.createElement('a');
					link.href = url;
					link.setAttribute('download', `Monthly Report ${_.master.year} - ${_.master.month}.xlsx`);
					document.body.appendChild(link);
					link.click();
					_.$axios.defaults.responseType = 'json'

				});
		},
		initializeYearOptions() {
			this.master.yearOptions = this.getYearOptions();
		},
		getYearOptions() {
			const currentYear = new Date().getFullYear();
			const startYear = 2020;
			let options = [];

			for (let year = startYear; year <= currentYear; year++) {
				options.push({ value: year, text: year.toString() });
			}

			return options;
		},
		initializeMonthOptions() {
			this.master.monthOptions = this.getMonthOptions();
		},
		getMonthOptions() {
			return [...Array(12).keys()].map(i => ({ value: i + 1, text: (i + 1).toString() }));
		},
		getRetainedEarning() {
        	const _ = this;
        	_.$axios.get(`${api.nett_profit}/retained-earning`, {
            	params: { branch_id: _.master.branch_id }
        	}).then(res => {
            	_.retainedEarning = res.data.data.retained_earning || 0;
        	});
    	},
		getNettProfitStatus() {
	        const _ = this;
    	    _.nettProfitStatus = null; // reset dulu
        	if (!_.master.year || !_.master.month || !_.master.branch_id) return;
        	_.$axios.get(`${api.nett_profit}/status-by-month`, {
            	params: {
                	year: _.master.year,
	                month: _.master.month,
    	            branch_id: _.master.branch_id
        	    }
        	}).then(res => {
            	_.nettProfitStatus = res.data.data.status;
        	});
    	},
	},

}
</script>