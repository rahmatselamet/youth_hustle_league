<template>
	<div class="animated fadeIn">
		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">{{$route.meta.label}}</strong>
			</div>
			<ResponseAlert ref="response" />
			<b-row>
				<div class="col-sm-12 mb-3">
					<b-row>
						<div class="col-sm-6">
							<div class="d-flex justify-content-start align-items-center">
								<button class="btn btn-default w-50 ml-2" @click="$bvModal.show('searchModal')">Advance Search</button>
								<button v-if="$store.state.permission.create" class="btn btn-default w-50 ml-2" @click="reset">Reset Search</button>
							</div>
						</div>
						<div class="col-sm-6">
							<router-link v-if="$store.state.permission.create" :to="'/'+config.uri+'/add'" 
								class="btn btn-success pull-right w-sm-100">
								<i class="fa fa-cogs mr-2"></i>
								Generate Payslip
							</router-link>
						</div>
					</b-row>
				</div>
				<b-col sm="12">
					<div class="table-responsive table-brown">
						<table class="table b-table table-striped">
							<thead v-if="config.total_data">
								<tr>
									<th v-for="(row, key) in config.headers" :width="row.width" :key="key"
										:class="row.class">
										<a v-if="row.value" class="sort dark-font" v-on:click="sort(row.value)"
											href="javascript:void(0)">
											{{row.title}}
											<i :id="row.value" class="fa fa-sort"></i>
										</a>
										<a v-else class="sort dark-font" :id="row.value" href="javascript:void(0)">
											{{row.title}}
										</a>
									</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="config.total_data">
									<tr v-for="(row, key) in config.rows" :key="key">
										<td>{{row.no}}</td>
										<td>{{row.created_at | formatDate}}</td>
										<td>{{row.start_date | formatDate}} - {{row.end_date | formatDate}}</td>
										<td>
											<span v-if="row.employee_detail">
												{{ row.employee_detail.name }}<br>
												{{ row.employee_detail.phone }}
											</span>
										</td>
										<td>{{row.actual_work_hours}}</td>
										<td>
											<a v-if="row.outcome" :href="'/#/outcome/view/' + row.outcome.id" target="_blank">
												{{ row.outcome.no}}
											</a>
											<span v-else>-</span>
										</td>
										<!-- Tambahkan kolom Monthly Bonus di sini -->
										<td>
											<span v-if="row.items">
												<span v-if="getMonthlyBonus(row.items) !== null">
													{{ getMonthlyBonus(row.items) | currency }}
												</span>
												<span v-else>-</span>
											</span>
											<span v-else>-</span>
										</td>
										<td>{{row.take_home_pay | currency}}</td>
										<td align="center">
											<div class="btn-group" role="group">
												<router-link v-if="$store.state.permission.read" :to='`/${config.uri}/view/${row.id}`' title="View" class="btn-light btn btn-sm">
													View
												</router-link>
											</div>
										</td>
									</tr>
								</template>
								<tr v-if="!config.total_data">
									<td :colspan="config.headers.length" align="center" class="text-info-dark no-border"> No available data. </td>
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
		</b-card>
		<b-modal id="searchModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="search">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('searchModal')"></i>
                    <h5 class="mb-4">Search</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<b-row>
								<b-form-group class="col-md-6" label="Start Date">
									<b-form-input type="date" v-model="config.search.start_date">
									</b-form-input>
								</b-form-group>
								<b-form-group class="col-md-6" label="End Date">
									<b-form-input type="date" v-model="config.search.end_date">
									</b-form-input>
								</b-form-group>
							</b-row>
							<b-form-group v-if="$store.state.permission.create" label="Employee">
								<div class="form-group-border p-2">
									<div class="text-center">
										<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.employee_modal.show('employee_id')">
											<i class="fa fa-search mr-2" /> Search Employee
										</a>
									</div>
									<b-form-group class="mt-2" v-if="config.search.employee_id">
										Name : {{ config.search.employee.name }} <br>
										<p class="m-0" v-if="config.search.employee">Address : 
											{{ config.search.employee.address }}<br>
											<template v-if="config.search.employee.city && config.search.employee.province">
												{{ config.search.employee.city.name }} {{ config.search.employee.province.name }}
											</template>
										</p>
										<p class="m-0" v-if="config.search.employee">Phone : {{ config.search.employee.phone }}</p>
									</b-form-group>
								</div>
							</b-form-group>
							<div class="d-flex justify-content-end">
								<button v-if="$store.state.permission.create" type="button" @click="reset" variant="default" class="btn-action text-muted">
									<i class="fa fa-refresh mr-2"></i>
									Reset
								</button>
								<b-button type="submit" variant="primary" class="btn-min-width float-right">
									<i class="fa fa-search mr-2"></i>
									Search
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		
		<EmployeeModal ref="employee_modal" @selectEmployee="selectEmployee"/>
	</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import { getClassStatus } from '@/utils/helpers';
	import EmployeeModal from '@/components/modals/employee';
	import { mapGetters } from 'vuex';
	export default {
		name: 'ListPayslip',
		components: {
			ResponseAlert,
			EmployeeModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.payslip,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						start_date: "",
						end_date: "",
						employee_id: "",
						employee: {},
					},
					headers: [{
						title: "No",
						value: "date",
						align: "text-left",
						width: "10%",
					}, {
						title: "Generate At",
					 	value: "date",
						align: "text-left",
						width: "10%",
					},{
						title: "Period",
						value: "start_date",
						align: "text-left",
						width: "15%",
					}, {
						title: "Employee",
						value: "employe_id",
						align: "text-left",
						width: "15%",
					},{
						title: "Total Work Hours",
						value: "actual_work_hours",
						align: "text-left",
						width: "12%",
					},{
						title: "Loan Number",
						value: false,
						align: "text-left",
						width: "12%",
					},{
						title: "Monthly Bonus",
    					value: "monthly_bonus",
    					align: "text-left",
    				 	width: "12%",
					},{
						title: "Take Home Pay",
						value: "take_home_pay",
						align: "text-left",
						width: "12%",
					},{
						title: "Action",
						value: false,
						class: "text-center",
						width: "10%",
					}],
				},
				master: {	
				},
			}
		},
		computed: {
			...mapGetters({
				user: 'user'
			})
		},
		created() {
			const _ = this;
			if(!_.$store.state.permission.create){
				_.config.search.employee_id = _.user.id;
				_.config.search.employee = _.user;
			}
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
			getClassStatus(status) {
				return getClassStatus(status);
			},
			search(){
				const _ = this;
				_.get();
				_.$bvModal.hide('searchModal');
			},
			selectEmployee(target, row){
				const _ = this;
				_.config.search.employee_id = row.id;
				_.config.search.employee = row;
			},
			reset(){
				const _ = this;
				_.config.search = {
					branch_id: this.$cookies.get('branchId'),
					start_date: "",
					end_date: "",
					employee_id: "",
					employee: {}
				};
				_.get();
				_.$bvModal.hide('searchModal');
			},
			getMonthlyBonus(items) {
        		const found = items.find(i => i.name === 'Monthly Bonus');
				if (!found || !found.amount) return null;
        		return found.amount;
    		},
		},
	}
</script>