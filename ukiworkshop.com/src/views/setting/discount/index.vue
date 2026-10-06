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
						<div class="col-sm-4">
							<div class="input-group group-transparent">
								<input type="text" placeholder="Search..." v-model="config.search.key" v-on:keyup.enter="get()"
									class="form-control form-control-sm" />
								<div class="input-group-prepend">
									<div class="input-group-text" v-on:click="get()">
										<i class="fa fa-search"></i>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-8">
							<router-link v-if="$store.state.permission.create" :to="'/'+config.uri+'/add'" 
								class="btn btn-success pull-right w-sm-100">
								<i class="fa fa-plus mr-2"/>
								Discount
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
										<td>
											{{row.name}}
										</td>
										<td>
											{{ row.customer_type_id === 'all' ? 'All' : (row.customer_type ? row.customer_type.name : '-')  }}
										</td>
										<td>
											{{row.type}}
										</td>
										<td>
											{{row.discount_type}}
										</td>
										<td>
											{{row.value | decimalCurrency}}
											{{row.discount_type === 'percent' ? '%' : ''}}
										</td>
										<td>
											{{row.period | formatDate}} - {{row.end_priod | formatDate}}
										</td>
										<td>
											{{row.terms_cond}}
										</td>
										<td align="center">
											<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${row.id}`' title="Edit"
												class="btn-action text-brown">
												<i class="fa fa-pencil"></i>
											</router-link>
											<button v-if="$store.state.permission.delete" @click="destroy(row.id)" title="Delete" class="btn-action text-danger">
												<i class="fa fa-trash"></i>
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
	</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import { getClassStatus } from '@/utils/helpers';
	export default {
		name: 'ListDiscount',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.discount,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						key: ""
					},
					headers: [{
						title: "Name",
						value: "name",
						align: "text-left",
						width: "25%",
					},{
						title: "Customer Type",
						value: "customer_type_id",
						align: "text-left",
						width: "8%",
					}, {
						title: "Type",
						value: "type",
						align: "text-left",
						width: "8%",
					}, {
						title: "Discount Type",
						value: "discount_type",
						align: "text-left",
						width: "8%",
					}, {
						title: "Discount Value",
						value: "discount_value",
						align: "text-left",
						width: "8%",
					}, {
						title: "Period",
						value: "period",
						align: "text-left",
						width: "15%",
					}, {
						title: "Terms",
						value: "terms_cond",
						align: "text-left",
						width: "23%",
					},{
						title: "Action",
						value: false,
						class: "text-center",
						width: "15%",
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this discount ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Discount',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.discount}/${id}`)
						.then(res => {
							_.$refs.response.setResponse(res.data.message, 'success');
							_.get()
						})
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
		},
	}
</script>