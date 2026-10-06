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
									<option value="code">Code Supplier</option>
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
								class="btn btn-success pull-right w-sm-100">
								<i class="fa fa-plus mr-2"/> 
								Supplier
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
											{{row.supplier_type}}
										</td>
										<td>
											{{row.name}}
										</td>
										<td>
											{{row.phone}}
										</td>
										<td>
											<span v-if="row.limit > 0">
												{{ row.limit | currency }}
											</span>
											<span v-else>
												-
											</span>
											
										</td>
										<td>
											<span :class="'badge badge-' + getClassStatus(row.status)">
												{{row.status}}
											</span>
										</td>
										<td align="center">
											<div class="d-flex justify-content-center align-items-center">
												<router-link :to='`/${config.uri}/view/${row.id}`' title="View" v-if="$store.state.permission.read" 
													class="btn-action">
													<i class="fa fa-eye text-muted"></i>
												</router-link>
												<router-link :to='`/${config.uri}/edit/${row.id}`' title="Edit" v-if="$store.state.permission.update" 
													class="btn-action">
													<i class="fa fa-pencil text-brown"></i>
												</router-link>
												<button @click="destroy(row.id)" v-if="$store.state.permission.delete"  title="Delete" class="btn-action">
													<i class="fa fa-trash text-danger"></i>
												</button>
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
	</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import { getClassStatus } from '@/utils/helpers';
	export default {
		name: 'ListSupplier',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.supplier,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						field: "name",
						key: ""
					},
					headers: [{
						title: "Code",
						value: "code",
						align: "text-left",
						width: "15%",
					}, {
						title: "Type",
						value: "supplier_type",
						align: "text-left",
						width: "15%",
					}, {
						title: "Name",
						value: "name",
						align: "text-left",
						width: "20%",
					}, {
						title: "Phone",
						value: "phone",
						align: "text-left",
						width: "15%",
					}, {
						title: "Max Limit",
						value: "limit",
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this supplier ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Supplier',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.supplier}/${id}`)
						.then(res => {
							_.$refs.response.setResponse(res.data.message, 'success');
							_.get()
						})
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
		},
	}
</script>