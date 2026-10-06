<template>
		<div>
			<ResponseAlert ref="response" />
			<b-row>
				<div class="col-sm-12 mb-3">
					<b-row>
						<div class="col-sm-4">
							<div class="input-group group-transparent">
								<input type="text" placeholder="Vehicle Number / Chassis / Engine" v-model="config.search.key" v-on:keyup.enter="get()"
									class="form-control form-control-sm" />
								<div class="input-group-prepend">
									<div class="input-group-text" v-on:click="get()">
										<i class="fa fa-search"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-8">
							<a href="javascript:void(0)" @click="$refs.VehicleForm.show()" 
								class="btn btn-success pull-right w-sm-100">
								<i class="fa fa-plus mr-2"/>
								Vehicle
							</a>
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
										<td>
											{{row.vehicle_number}}
										</td>
										<td>
											{{row.type_detail ? row.type_detail.name : "-"}}
										</td>
										<td>
											{{row.model_detail ? row.model_detail.model : "-"}}
										</td>
										<td>
											{{row.chassis_number}}
										</td>
										<td>
											{{row.engine_number}}
										</td>
										<td>
											{{row.stnk_date | formatDate}}
										</td>
										<td align="center">
											<a href="javascript:void(0)" @click="$refs.VehicleView.show(row)" 
												class="btn-action">
												<i class="fa fa-eye text-muted"></i>
											</a>
											<a href="javascript:void(0)" @click="$refs.VehicleForm.edit(row)" 
												class="btn-action">
												<i class="fa fa-pencil text-brown"></i>
											</a>
											<a href="javascript:void(0)" @click="destroy(row.id)" title="Delete" class="btn-action">
												<i class="fa fa-trash text-danger"></i>
											</a>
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
			<VehicleForm @reload="get" ref="VehicleForm" :customer_id="customer_id"  />
			<!-- <VehicleView ref="VehicleView" /> -->
			<VehicleView ref="VehicleView" @refresh="get" />
		</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import { getClassStatus } from '@/utils/helpers';
	import VehicleForm from './form';
	import VehicleView from './view';
	export default {
		name: 'ListVehicle',
		components: {
			ResponseAlert,
			VehicleForm,
			VehicleView,
		},
		props: {
			customer_id: {
                type: Number,
            },
        },
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.vehicle,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						key: "",
						customer_id: this.customer_id
					},
					headers: [{
						title: "Vehicle Number",
						value: "vehicle_number",
						align: "text-left",
						width: "15%",
					}, {
						title: "Type",
						value: "type_id",
						align: "text-left",
						width: "12%",
					}, {
						title: "Model",
						value: "model_id",
						align: "text-left",
						width: "12%",
					}, {
						title: "Chassis Number",
						value: "chassis_number",
						align: "text-left",
						width: "12%",
					}, {
						title: "Engine Number",
						value: "engine_number",
						align: "text-left",
						width: "12%",
					}, {
						title: "Registration At",
						value: "stnk_date",
						align: "text-left",
						width: "15%",
					}, {
						title: "Action",
						value: false,
						class: "text-center",
						width: "20%",
					}],
				},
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
			destroy(id) {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this vehicle ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Vehicle',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.vehicle}/${id}`)
						.then(res => {
							_.$refs.response.setResponse(res.data.message, 'success');
							_.get()
						})
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
		},
	}
</script>