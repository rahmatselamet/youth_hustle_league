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
						<div class="col-md-8">
							<div class="d-flex align-items-center">
								<b-form-group class="col-md-4 m-0 pl-0">
									<div class="input-group group-transparent">
										<input type="text" placeholder="Search..." v-model="config.search.key" v-on:keyup.enter="get()"
											class="form-control" />
										<div class="input-group-prepend">
											<div class="input-group-text" v-on:click="get()">
												<i class="fa fa-search"></i>
											</div>
										</div>
									</div>
								</b-form-group>
								<b-form-group class="col-md-4 m-0">
									<select v-model="config.search.brand_id" class="form-control" @change="getModels">
										<option value="">All Brand</option>
										<option v-for="(v,i) in masters.brands" :value="v.id" :key="i">
											{{v.name}}
										</option>
									</select>
								</b-form-group>
								<b-form-group v-if="config.search.brand_id" class="col-md-4 m-0 p-0">
									<multiselect v-model="config.search.model" 
										:options="masters.models" 
										:preserve-search="true" 
										placeholder="All Model" 
										label="model" 
										track-by="key" 
										:custom-label="customLabel" 
										:show-labels="false"
										@input="modelChanged">
										<template #option="{ option }">
											<div>
												{{option.id}} | {{option.brand ? option.brand.name : ''}} {{option.type ? option.type.name : ''}} {{option.model}} {{option.engine_name}} {{option.cc}} CC {{option.cylinder}} CYL {{option.year}} - {{option.year_end}}
											</div>
										</template>
									</multiselect>
								</b-form-group>
							</div>
						</div>
						<div class="col-sm-4 d-flex align-items-center justify-content-end">
							<router-link :to="'/'+config.uri+'/add'" v-if="$store.state.permission.create" 
								class="btn btn-success pull-right w-sm-100">
								<i class="fa fa-plus mr-2"/>
								Service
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
											{{row.code}}
										</td>
										<td>
											{{row.division ? row.division.name : "-"}}
										</td>
										<td>
											{{row.sub_division ? row.sub_division.name : "-"}}
										</td>
										<td>
											{{row.service_name}}
											<div style="font-size:10px;color:#888;">
												{{row.other_name}}
											</div>
										</td>
										<td>
											{{row.service_time}} Hour
										</td>
										<td>
											{{row.price | currency}}
										</td>
										<td align="center">
    										<div class="d-flex align-items-center justify-content-center">
        										<router-link
            										:to="`/${config.uri}/edit/${row.id}`"
										            title="Edit"
            										v-if="$store.state.permission.update"
            										class="btn-action text-brown"
        										>
            										<i class="fa fa-pencil"></i>
        										</router-link>
        										<button
            										@click="destroy(row.id)"
            										v-if="$store.state.permission.delete"
            										title="Delete"
            										class="btn-action text-danger"
        										>
            										<i class="fa fa-trash"></i>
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
	import Multiselect from 'vue-multiselect';
	export default {
		name: 'ListService',
		components: {
			ResponseAlert,
			Multiselect
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.service,
					rows: [],
					total_data: 0,
					total_page: 0,
					per_page: 10,
					page: 1,
					orderby: "id",
					sort: "desc",
					search: {
						branch_id: this.$cookies.get('branchId'),
						brand_id: "",
						model: "",
						model_id: "",
						key: ""
					},
					headers: [{
						title: "Code",
						value: "code",
						align: "text-left",
						width: "10%",
					}, {
						title: "Divisi",
						value: "division_id",
						align: "text-left",
						width: "15%",
					}, {
						title: "Sub Divisi",
						value: "sub_division_id",
						align: "text-left",
						width: "15%",
					}, {
						title: "Name",
						value: "service_name",
						align: "text-left",
						width: "20%",
					}, {
						title: "Service Time",
						value: "service_time",
						align: "text-left",
						width: "20%",
					}, {
						title: "Price",
						value: "price",
						align: "text-left",
						width: "20%",
					}, {
						title: "Action",
						value: false,
						class: "text-center",
						width: "15%",
					}],
				},
				masters: {
					brands: [],
					models: [],
				}
			}
		},
		created() {
			const _ = this;
			_.get();
			_.getBrands();
		},
		methods: {
			get() {
				// Ambil role_id user dari store
				const roleId = this.$store.state.user.role_id; // sesuaikan dengan store kamu
				if (roleId == 1) {
					// Jika superadmin, hapus filter branch_id
					this.config.search.branch_id = "";
				} else {
					// Jika bukan superadmin, tetap pakai branch_id dari cookie
					this.config.search.branch_id = this.$cookies.get('branchId');
				}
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this service ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Service',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.service}/${id}`)
						.then(res => {
							_.$refs.response.setResponse(res.data.message, 'success');
							_.get()
						})
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			getBrands() {
				const _ = this;
				_.$axios.get('brand',{
					params: {
						per_page: "All"
					}
				})
				.then(res => {
					const { data } = res.data;
					_.masters.brands = data;
				});
			},
			getModels(){
				const _ = this;
				_.config.search.model = "";
				_.config.search.model_id = "";
				_.$axios.get('model',{
					params: {
						per_page: "All",
						brand_id: _.config.search.brand_id
					}
				})
				.then(res => {
					const { data } = res.data;
					_.masters.models = data;
				});
				_.get();
			},
			customLabel ({brand, type, model, engine_name, cc, cylinder, year, year_end}) {
				return ( brand ? brand.name : '') + ' ' + (type ? type.name : '') +' '+ model + ' ' + engine_name +' ' + cc + ' CC ' + cylinder + ' CYL ' + year + '-' + year_end;
			},
			modelChanged(){
				this.config.search.model_id = this.config.search.model ? this.config.search.model.id : "";
				this.get();
			}
		},
	}
</script>