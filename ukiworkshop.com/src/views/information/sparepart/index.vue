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
						<div class="col-md-6">
							<div class="d-flex align-items-center">
								<b-form-group class="m-0 pl-0" style="min-width:260px;max-width:400px;width:100%;">
									<div class="input-group group-transparent" style="width:100%;">
										<input type="text" placeholder="Search..." v-model="config.search.key" v-on:keyup.enter="get()"
											class="form-control" style="min-width:180px;" />
										<div class="input-group-prepend">
											<div class="input-group-text" v-on:click="get()" style="cursor:pointer;">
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
												{{option.brand ? option.brand.name : ''}} {{option.type ? option.type.name : ''}} {{option.model}} {{option.engine_name}} {{option.cc}} CC {{option.cylinder}} CYL {{option.year}} - {{option.year_end}}
											</div>
										</template>
									</multiselect>
								</b-form-group>
							</div>
						</div>
						<div class="col-md-6">
							<div class="d-flex align-items-center justify-content-end">
								<button @click="$bvModal.show('importModal')" v-if="$store.state.permission.import"  class="btn-action text-tinfo">
									<i class="fa fa-upload"/>
									Update
								</button>
								<button @click="$bvModal.show('exportModal')" class="btn-action text-success">
									<i class="fa fa-download"/>
									Export
								</button>
								<router-link :to="'/'+config.uri+'/add'" v-if="$store.state.permission.create" 
									class="btn btn-success w-sm-100">
									<i class="fa fa-plus mr-2"/>
									Sparepart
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
										<td>
											{{row.code}}
										</td>
										<td>
											{{row.sub_division ? row.sub_division.name : "-"}}
										</td>
										<td>
  											{{row.part_name}}
  											<div v-if="row.unique_parts && row.unique_parts.length && row.unique_parts[0].other_name" style="font-size:10px;color:#888;">
    											{{ row.unique_parts[0].other_name }}
  											</div>
										</td>
										<td>
											{{row.stock | decimalCurrency}}
											<span
  												v-if="$store.state.permission.read && row.has_other_branch_stock"
  												class="ml-2 cursor-pointer"
  												@click="openStockModal(row)"
											>
  												<i class="fa fa-dropbox" title="on hand other branch" style="font-size:16px;"></i>
											</span>
										</td>
										<td>
											{{row.price | currency}}
										</td>
										<td>
											{{row.merk}}
										</td>
										<td align="center">
											<router-link :to='`/${config.uri}/view/${row.id}`' title="View" v-if="$store.state.permission.read" 
												class="btn-action">
												<i class="fa fa-eye text-muted"></i>
											</router-link>
												<router-link
  												:to="{ path: `/${config.uri}/edit/${row.id}`, query: { unlock_name: 1 } }"
  												title="Edit"
  												v-if="$store.state.permission.update"
  												class="btn-action"
											>
  												<i class="fa fa-pencil text-brown"></i>
											</router-link>
											<button @click="destroy(row.id)" v-if="$store.state.permission.delete"  title="Delete" class="btn-action">
												<i class="fa fa-trash text-danger"></i>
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
		<b-modal id="exportModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="exportToExcel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('exportModal')"></i>
                    <h5 class="mb-4">Export Part</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<b-row>
								<b-form-group class="col-md-6" label="Total Data">
									{{config.total_data | currency}}
								</b-form-group>
								<b-form-group class="col-md-6" label="Limit">
									{{models.limit | currency}}
								</b-form-group>
								<b-form-group class="col-md-6" label="Total Page">
									{{ (config.total_data > 0 ? Math.ceil(config.total_data / models.limit) : 0 ) | currency}}
								</b-form-group>
								<b-form-group class="col-md-6" label="Page">
									<b-form-input type="number" v-model="models.page">
									</b-form-input>
								</b-form-group>
							</b-row>
							<div class="d-flex justify-content-end">
								<b-button type="submit" variant="success" class="btn-min-width float-right">
									<i class="fa fa-download mr-2"/>
									Export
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
                    <h5 class="mb-4">Update by Excel</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<input type="file" 
                                accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                v-on:change="setFile"/>
							<div class="d-flex justify-content-end">
								<b-button v-if="models.file" type="submit" variant="info" class="btn-min-width float-right">
									<i class="fa fa-upload mr-2"/>
									Update
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="deleteConfirmModal" size="md" hide-footer hide-header>
    		<b-card>
        		<i class="fa fa-close btn-close-modal" @click="closeDeleteModal"></i>
        		<h5 class="mb-4 text-center text-danger">Delete Confirmation</h5>
        		<div v-if="deleteModal.inventoryExists">
            		<div class="text-danger mb-4 text-center">
						<i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i><br>
                		Be careful !!! <br><br>Previous data and history will be lost.<br>Please contact your manager.
            		</div>
            		<b-form-group label="Verify Password">
                		<b-input-group>
                    		<b-form-input
                        		v-model="deleteModal.password"
                        		type="password"
                        		placeholder="Enter Verification Password"
                        		@keyup.enter="verifyDeletePassword"
								@keydown.enter.prevent
                    		/>
                    		<b-input-group-append>
                        		<b-button
                            		variant="primary"
                            		:disabled="deleteModal.verifying"
                            		@click="verifyDeletePassword"
                        		>Verify</b-button>
                    		</b-input-group-append>
                		</b-input-group>
                		<div v-if="deleteModal.verifyError" class="text-danger mt-1">{{ deleteModal.verifyError }}</div>
                		<div v-if="deleteModal.isVerified" class="text-success mt-2">
                    		Password is correct, you can delete this part.
                		</div>
            		</b-form-group>
            		<div class="d-flex justify-content-between align-items-center mt-4">
						<button variant="light" class="btn-action text-muted" @click="closeDeleteModal">Cancel</button>
                		<b-button
                    		variant="danger"
                    		:disabled="!deleteModal.isVerified"
                    		@click="confirmDeletePart"
                		>
							<i class="fa fa-trash mr-2"></i>
							Delete
						</b-button>
            		</div>
        		</div>
        		<div v-else class="text-center">
					<i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i><br>
            		<div class="text-danger mb-5">Are you sure want to delete this part ?</div>
            		<div class="d-flex justify-content-between align-items-center">
						<button variant="light" class="btn-action text-muted" @click="closeDeleteModal">Cancel</button>
                		<b-button variant="danger" @click="confirmDeletePart">
							<i class="fa fa-trash mr-2"></i>
							Delete
						</b-button>
            		</div>
        		</div>
    		</b-card>
		</b-modal>
		<b-modal id="stockBranchModal" v-model="showStockModal" title="On Hand - All Branches" hide-footer>
    		<div v-if="stockLoading" class="text-center py-3">
        		<i class="fa fa-spinner fa-spin"></i> Loading...
    		</div>
    		<div v-else>
        		<h5 class="mb-3">
    				{{ stockPartName }}
    				<br v-if="stockPartCode" class="text-muted" style="font-size:13px;">{{ stockPartCode }}</br>
				</h5>
        		<table class="table">
            		<thead>
                		<tr>
                    		<th>Branch</th>
                    		<th>On Hand</th>
                		</tr>
            		</thead>
            		<tbody>
                		<tr v-for="b in stockBranches" :key="b.branch_id">
                    		<td>{{ b.branch_name }}</td>
                    		<td>{{ b.stock | decimalCurrency }}</td>
                		</tr>
            		</tbody>
        		</table>
    		</div>
		</b-modal>
	</div>
</template>
<script>
	import table from '@/utils/table.js'
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import { getClassStatus } from '@/utils/helpers';
	import Multiselect from 'vue-multiselect';

	export default {
		name: 'ListPart',
		components: {
			ResponseAlert,
			Multiselect,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					api: api.part,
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
						width: "15%",
					}, {
						title: "Sub Division",
						value: "sub_division_id",
						align: "text-left",
						width: "15%",
					}, {
						title: "Name",
						value: "part_name",
						align: "text-left",
						width: "17%",
					}, {
						title: "On Hand",
						value: false,
						align: "text-left",
						width: "12%",
					}, {
						title: "Price",
						value: "price",
						align: "text-left",
						width: "12%",
					}, {
						title: "Merk",
						value: "merk",
						align: "text-left",
						width: "15%",
					}, {
						title: "Action",
						value: false,
						class: "text-center",
						width: "15%",
					}],
				},
				models: {
					page: 1,
					limit: 5000,
					file: ""
				},
				masters: {
					brands: [],
					models: [],
				},
				deleteModal: {
					partId: null,
					inventoryExists: false,
					password: '',
					verifying: false,
					isVerified: false,
					verifyError: '',
				},
				showStockModal: false,
        		stockBranches: [],
        		stockLoading: false,
        		stockPartName: '',
				stockPartCode: '',
			}
		},
		created() {
			const _ = this;
			_.get();
			_.getBrands();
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
			async destroy(id) {
				// Cari data part yang mau dihapus
				const part = this.config.rows.find(row => row.id === id);
				if (part && part.stock !== 0) {
					this.$bvToast.toast('Stock is still available. Data cannot be deleted.', {
						title: 'Delete Failed',
						variant: 'danger',
						solid: true,
						autoHideDelay: 4000
					});
					return; // Stop proses hapus
				}
				// Cek dulu ke backend apakah part pernah dipakai di inventory
				const res = await this.$axios.post(`${api.part}/check-inventory`, { part_id: id });
				this.deleteModal.partId = id;
				this.deleteModal.inventoryExists = res.data.exists;
				this.deleteModal.password = '';
				this.deleteModal.isVerified = false;
				this.deleteModal.verifyError = '';
				this.$bvModal.show('deleteConfirmModal');
			},
			closeDeleteModal() {
				this.deleteModal.partId = null;
				this.deleteModal.inventoryExists = false;
				this.deleteModal.password = '';
				this.deleteModal.isVerified = false;
				this.deleteModal.verifyError = '';
				this.$bvModal.hide('deleteConfirmModal');
			},
			async verifyDeletePassword() {
				this.deleteModal.verifying = true;
				this.deleteModal.verifyError = '';
				try {
					// Ganti branch_id sesuai kebutuhan, misal dari cookies atau user
					const branchId = this.$cookies.get('branchId');
					const res = await this.$axios.post('branch/verify-password', {
						branch_id: branchId,
						password: this.deleteModal.password,
					});
					if (res.data && res.data.success) {
						this.deleteModal.isVerified = true;
						this.deleteModal.verifyError = '';
					} else {
						this.deleteModal.isVerified = false;
						this.deleteModal.verifyError = res.data.message || 'Please contact management';
					}
				} catch (e) {
					this.deleteModal.isVerified = false;
					this.deleteModal.verifyError = (e.response && e.response.data && e.response.data.message) || 'Please contact management';
				}
				this.deleteModal.verifying = false;
			},
			async confirmDeletePart() {
				const _ = this;
				_.$axios.delete(`${api.part}/${_.deleteModal.partId}`)
					.then(res => {
						_.$refs.response.setResponse(res.data.message, 'success');
						_.get();
						_.closeDeleteModal();
					})
					.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			exportToExcel() {
				const _ = this;	
				_.models.branch_id = _.config.search.branch_id;
				_.$axios
					.post(`/export-parts`, _.models, { responseType: 'blob' })
					.then((res) => {
						const blob = new Blob([res.data], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
						const url = window.URL.createObjectURL(blob);
						const a = document.createElement("a");
						a.href = url;
						const filename = `parts.xlsx`;
						a.setAttribute('download', filename);
						document.body.appendChild(a);
						a.click();
						a.remove();
						window.URL.revokeObjectURL(url);
						_.$bvModal.hide('exportModal');
					})
					.catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			setFile(event){
                const file = event.target.files[0];
				this.models.file = file;
			},
			importExcel(){
				const _ = this;
				_.FormData = new FormData();
				_.FormData.append('file', _.models.file);
				_.$axios.post(`${api.part}/update-by-excel`, _.FormData)
				.then(() => {
					_.models.file = '';
					_.get();
					_.$bvModal.hide('importModal');
				});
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
			},
			async openStockModal(row) {
        		this.showStockModal = true;
        		this.stockLoading = true;
        		this.stockPartName = row.part_name;
				this.stockPartCode = row.code;
        		try {
            		const res = await this.$axios.get(`part/${row.id}/stock-by-branch`);
            		this.stockBranches = res.data.data;
        		} catch (e) {
            		this.stockBranches = [];
            		this.$bvToast.toast('Failed to retrieve branch stock data.', { variant: 'danger' });
        		}
        		this.stockLoading = false;
    		},
		},
	}
</script>