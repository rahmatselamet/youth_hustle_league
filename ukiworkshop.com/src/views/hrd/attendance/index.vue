<template>
	<div class="animated fadeIn">
		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">{{$route.meta.label}}</strong>
			</div>
			<ResponseAlert ref="response" />
			<b-row>
				<div class="col-sm-12 mb-3">
					<template v-for="(v,k) in master.status">
						<button :key="k" :class="'btn btn-status' + (config.search.status == v.id ? ' active':'')" @click="searchByStatus(v.id)" type="button">{{v.name}}</button>
					</template>
				</div>
				<div class="col-sm-12 mb-3">
					<b-row>
						<div class="col-sm-6">
							<div class="d-flex justify-content-start align-items-center">
								<button class="btn btn-default w-50 ml-2" @click="$bvModal.show('searchModal')">Advance Search</button>
								<button v-if="$store.state.permission.import" class="btn btn-default w-50 ml-2" @click="reset">Reset Search</button>
							</div>
						</div>
						<div class="col-sm-6">
							<div class="d-flex align-items-center justify-content-end">
								<button @click="$bvModal.show('importModal')" v-if="$store.state.permission.import"  class="btn-action text-tinfo mr-2">
									<i class="fa fa-upload mr-1"></i>
									Import
								</button>
								<router-link v-if="$store.state.permission.create" :to="'/'+config.uri+'/add'" 
									class="btn btn-success pull-right w-sm-100">
									<i class="fa fa-plus mr-2"></i>
									Attendance
								</router-link>
							</div>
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
										<td>{{row.date | formatDate}}</td>
										<td>
											<span v-if="row.employee">
												{{ row.employee.name }}<br>
												{{ row.employee.phone }}
												<div v-if="isShiftMismatch(row)" class="text-danger mt-1" style="font-size:12px;">
            										Actual Time doesn't match with "Shift Schedule".
													<br>Corrections first before generate Payslip.
        										</div>
											</span>
										</td>
										<td>{{row.actual_entered_at | formatTime}}</td>
										<td>{{row.actual_leaved_at | formatTime}}</td>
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
							<b-form-group v-if="$store.state.permission.import" label="Employee">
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
								<button v-if="$store.state.permission.import" type="button" @click="reset" variant="default" class="btn-action text-muted">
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
		<b-modal id="importModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="importExcel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('importModal')"></i>
                    <h5 class="mb-4">Import by Excel</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<input type="file" 
                                accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                v-on:change="setFile"/>
							<div class="d-flex justify-content-end">
								<!-- <b-button v-if="models.file" type="submit" variant="primary" class="btn-min-width float-right">
									Import
								</b-button> -->
								<b-button v-if="models.file" type="button" variant="info" class="btn-min-width float-right mt-4" @click="showConfirmImport">
    								<i class="fa fa-upload mr-2"></i>
									Import
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="confirmImportModal" size="md" hide-footer hide-header>
    		<div class="text-center py-4">
        		<h5>Please check the shifts of each employee.</h5><br>
        		<p>To the next process?</p>
        		<button variant="light" class="btn-action text-muted mx-2" @click="$bvModal.hide('confirmImportModal')">Cancel</button>
        		<b-button variant="success" class="mx-2" @click="confirmImport">Yes, Continue</b-button>
    		</div>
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
		name: 'ListAttendance',
		components: {
			ResponseAlert,
			EmployeeModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.attendance,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "date",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						start_date: "",
						end_date: "",
						employee_id: "",
						employee: {},
					},
					headers: [{
						title: "Date",
						value: "date",
						align: "text-left",
						width: "15%",
					}, {
						title: "Employee",
						value: "employe_id",
						align: "text-left",
						width: "20%",
					},{
						title: "Entered at",
						value: "entered_at",
						align: "text-left",
						width: "12%",
					},{
						title: "Leaved at",
						value: "leaved_at",
						align: "text-left",
						width: "12%",
					},{
						title: "Action",
						value: false,
						class: "text-center",
						width: "10%",
					}],
				},
				models: {
					file: ""
				},
				master: {	
				},
			}
		},
		created() {
			const _ = this;
			if(!_.$store.state.permission.import){
				_.config.search.employee_id = _.user.id;
				_.config.search.employee = _.user;
			}
			_.get();
		},
		computed: {
			...mapGetters({
				user: 'user'
			})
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
			setFile(event){
                const file = event.target.files[0];
				this.models.file = file;
			},
			importExcel(){
				const _ = this;
				_.FormData = new FormData();
				_.FormData.append('file', _.models.file);
				_.$axios.post(`${api.attendance}/import`, _.FormData)
				.then(() => {
					_.models.file = '';
					_.get();
					_.$bvModal.hide('importModal');
				});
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
			showConfirmImport() {
    			this.$bvModal.show('confirmImportModal');
			},
			confirmImport() {
    			const _ = this;
    			_.FormData = new FormData();
    			_.FormData.append('file', _.models.file);
    			_.$axios.post(`${api.attendance}/import`, _.FormData)
        			.then(() => {
            			_.models.file = '';
            			_.get();
            			_.$bvModal.hide('importModal');
            			_.$bvModal.hide('confirmImportModal');
        			});
			},
			isShiftMismatch(row) {
    			if (!row.entered_at || !row.actual_entered_at) return false;
    			const shiftIn = row.entered_at.substr(11, 5);
    			const actualIn = row.actual_entered_at.substr(11, 5);
    			const tolerance = 200; // 3 jam 20 menit

    			function toMinutes(str) {
        			if (!str) return null;
        			const [h, m] = str.split(':');
        			return parseInt(h) * 60 + parseInt(m);
    			}

    			const shiftInMin = toMinutes(shiftIn);
    			const actualInMin = toMinutes(actualIn);

    			let mismatch = false;

    			if (shiftInMin !== null && actualInMin !== null && Math.abs(shiftInMin - actualInMin) > tolerance) {
        			mismatch = true;
    			}

    			if (row.leaved_at && row.actual_leaved_at) {
        			const shiftOut = row.leaved_at.substr(11, 5);
        			const actualOut = row.actual_leaved_at.substr(11, 5);
        			const shiftOutMin = toMinutes(shiftOut);
        			const actualOutMin = toMinutes(actualOut);
        			if (shiftOutMin !== null && actualOutMin !== null && Math.abs(shiftOutMin - actualOutMin) > tolerance) {
            			mismatch = true;
        			}

        			// Hitung total jam kerja aktual
        			if (actualInMin !== null && actualOutMin !== null) {
            			const actualWorkMinutes = actualOutMin - actualInMin;
            			if (actualWorkMinutes < 360) { // < 6 jam
                			mismatch = false;
            			}
        			}
    			}

    			return mismatch;
			},
		},
	}
</script>