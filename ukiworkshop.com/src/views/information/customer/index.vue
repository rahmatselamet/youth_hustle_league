<template>
	<div class="animated fadeIn">
		<b-card>
			<div class="display-table full-width mb-2">
				<strong class="card-title">{{$route.meta.label}}</strong>
			</div>
			<ResponseAlert ref="response" />
			<b-row>
				<div class="col-sm-12 mb-3">
    				<div class="d-flex align-items-center">
        				<div style="min-width: 220px; margin-right: 12px;">
            				<b-form-group label="Search">
                				<select class="form-control form-control-sm" v-model="config.search.field">
                    				<option value="name">Name</option>
                    				<option value="vehicle">Vehicle Number</option>
                    				<option value="chassis_number">Chassis Number</option>
                    				<option value="engine_number">Engine Number</option>
                    				<option value="code">Code Customer</option>
                    				<option value="customer_type">Customer Type</option>
                    				<option value="phone">Phone</option>
                    				<option value="status">Status</option>
                				</select>
            				</b-form-group>
        				</div>
        				<div style="min-width: 220px; margin-right: 12px;">
            				<b-form-group>
                				<label>&nbsp;</label>
                				<div class="input-group group-transparent">
                    				<input type="text" placeholder="Search.." v-model="config.search.key" v-on:keyup.enter="get()"
                        				class="form-control form-control-sm" />
                    				<div class="input-group-prepend">
                        				<div class="input-group-text" v-on:click="get()">
                            				<i class="fa fa-search"></i>
                        				</div>
                    				</div>
                				</div>
            				</b-form-group>
        				</div>
        				<div class="flex-grow-1"></div>
        				<div class="mt-3">
            				<router-link :to="'/'+config.uri+'/add'" v-if="$store.state.permission.create" 
                				class="btn btn-success">
        	    				<i class="fa fa-plus mr-2"/>
								Customer
        					</router-link>
        				</div>
    				</div>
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
										<td>
											<b>{{row.code}}</b>
										</td>
										<td>
											{{row.customer_type ? row.customer_type.name : '-'}}
										</td>
										<td>
											{{row.name}}
										</td>
										<td>
											{{row.phone}}
										</td>
										<td>
											{{row.is_member ? 'Yes' : 'No'}}<br>
											{{row.is_member ? row.card_number : ''}}
										</td>
										<td>
											<span :class="'badge badge-' + getClassStatus(row.status)">
												{{row.status}}
											</span>
										</td>
										<td align="center">
											<router-link v-if="$store.state.permission.read"  :to='`/${config.uri}/view/${row.id}`' title="View"
												class="btn-action">
												<i class="fa fa-eye text-muted"></i>
											</router-link>
											<button v-if="$store.state.permission.read"  @click="showVehicle(row.id)" title="List Vehicle" class="btn-action">
												<i class="fa fa-car text-tinfo"></i>
											</button>
											<button v-if="$store.state.permission.read"  @click="showDepositUsage(row.id)" title="Deposit Usage" class="btn-action">
												<i class="fa fa-money text-success"></i>
											</button>
											<button v-if="$store.state.permission.read"  @click="showPointUsage(row.id)" title="Point Usage" class="btn-action">
												<i class="fa fa-dollar text-warning"></i>
											</button>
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
		<b-modal id="CustomerVehicleList" size="xl" hide-footer hide-header>
			<h5 class="my-4 form-subtitle">Vehicle Information</h5>
			<VehicleList :customer_id="customer_id" />
		</b-modal>
		<b-modal id="CustomerDepositUsage" size="xl" hide-footer hide-header>
			<h5 class="my-4 form-subtitle">Deposit Usage</h5>
			<DepositUsage :customer_id="customer_id" />
		</b-modal>
		<b-modal id="CustomerPointUsage" size="xl" hide-footer hide-header>
			<h5 class="my-4 form-subtitle">Point Usage</h5>
			<PointUsage :customer_id="customer_id" />
		</b-modal>
	</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import { getClassStatus } from '@/utils/helpers';
    import VehicleList from './vehicle/index';
    import DepositUsage from './deposit_usage/list';
    import PointUsage from './point_usage/list';

	export default {
		name: 'ListBranch',
		components: {
			ResponseAlert,
			VehicleList,
			DepositUsage,
			PointUsage,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.customer,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						// field: "vehicle",
						field: String(this.$cookies.get('branchId')) === '4' ? 'name' : 'vehicle',
						key: ""
					},
					headers: [{
						title: "Code",
						value: "code",
						align: "text-left",
						width: "10%",
					}, {
						title: "Type",
						value: "customer_type_id",
						align: "text-left",
						width: "12%",
					}, {
						title: "Name",
						value: "name",
						align: "text-left",
						width: "15%",
					}, {
						title: "Phone",
						value: "phone",
						align: "text-left",
						width: "15%",
					}, {
						title: "Member",
						value: "is_member",
						align: "text-left",
						width: "15%",
					}, {
						title: "Status",
						value: "status",
						align: "text-left",
						width: "15%",
					}, {
						title: "Action",
						value: false,
						class: "text-center",
						width: "15%",
					}],
				},
				customer_id: 0,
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
			getClassStatus(status) {
				return getClassStatus(status);
			},
			showVehicle(id) {
				const _ = this;
				_.customer_id = id;
				_.$bvModal.show('CustomerVehicleList');
			},
			showDepositUsage(id){
				const _ = this;
				_.customer_id = id;
				_.$bvModal.show('CustomerDepositUsage');
			},
			showPointUsage(id){
				const _ = this;
				_.customer_id = id;
				_.$bvModal.show('CustomerPointUsage');
			}
		},
	}
</script>