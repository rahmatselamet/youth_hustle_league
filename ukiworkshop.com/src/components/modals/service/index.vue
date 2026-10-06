<template>
    <b-modal id="ServiceList" size="lg" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Service</h5>
                <b-row class="mb-3">
                    <b-col md="6">
                        <div class="input-group">
                            <input type="text" placeholder="Search..." v-model="config.search.key"
                                v-on:keyup.enter="get()" class="form-control" />
                            <div class="input-group-prepend">
                                <div class="input-group-text" v-on:click="get()">
                                    <i class="fa fa-search"></i>
                                </div>
                            </div>
                        </div>
                    </b-col>
                    <b-col md="6">
                        <select v-model="config.search.brand_id" class="form-control" @change="getModelsByBrand">
							<option value="">All Brand</option>
							<option v-for="(v,i) in masters.brands" :value="v.id" :key="i">
								{{v.name}}
							</option>
						</select>
                    </b-col>
                    <b-col md="12" class="mt-3">
                        <b-form-group v-if="config.search.brand_id">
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
                    </b-col>
                    <!-- <b-col md="6">
						<a href="javascript:void(0)" @click="store" class="btn btn-primary pull-right w-sm-100">
							<i class="fa fa-plus"/> Add New
						</a>
					</b-col> -->
                    <b-col sm="12">
                        <div class="table-responsive my-4">
                            <table class="table b-table table-striped">
                                <tbody>
                                    <template v-if="config.total_data">
                                        <tr v-for="(row, key) in config.rows" :key="key">
                                            <td align="center" class="p-0">
                                                <div :class="getStatusColor(row)"></div>
                                            </td>
                                            <td>
                                                <b>{{row.code}}</b><br>
                                                {{row.service_name}}<br>
                                                <div style="font-size:10px;color:#888;">
                                                    {{row.other_name}}
                                                </div>
                                                Service Time : {{row.service_time}}<br>
                                                Price : {{row.price | currency}}<br>
                                                {{row.other_information}}
                                            </td>
                                            <td align="right">
                                                 <a href="javascript:void(0)" @click="view(row)"
                                                    class="mr-2 text-muted">
                                                    <i class="fa fa-eye mr-2"></i>
                                                </a>
                                                <a href="javascript:void(0)" @click="choose(row)" title="Edit"
                                                    class="badge badge-primary">
                                                    <i class="fa fa-mouse-pointer mr-2"></i>
                                                     Select
                                                </a>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr v-if="!config.total_data">
                                        <td :colspan="config.headers.length" align="center" class="text-info-dark no-border"> Tidak ada data tersedia. </td>
                                    </tr>
                                </tbody>
                                <tfoot v-if="config.total_data">
                                    <tr>
                                        <td :colspan="config.headers.length" class="no-padding text-center">
                                            <div class="mx-auto d-inline-flex pagination mt-25">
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
        </template>
        <template v-if="vars.page === 'store' || vars.page === 'edit'">
            <form class="form-horizontal" @submit.prevent="save">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5 class="mb-4">{{vars.page  === 'store' ? 'Add New' : 'Edit'}} Service</h5>
                    <ResponseAlert ref="response" />
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Division Service')}" label="Division">
                                <select v-model="models.division_id" @change="getSubDivisions(true)" v-validate="'required'" data-vv-name="Division Service" class="form-control">
                                    <option value="">Select Division</option>
                                    <option v-for="(v,i) in data.divisionOptions" :value="v.id" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                                <div v-if="errors.has('Division Service')">
                                    <p class="text-danger">{{ errors.first('Division Service') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group label="Sub Division">
                                <select v-model="models.sub_division_id" v-validate="'required'" data-vv-name="Division Service" class="form-control">
                                    <option :value="0">Select Sub Division</option>
                                    <option v-for="(v,i) in data.subDivisionOptions" :value="v.id" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('service_name')}" label="Service Name">
                                <b-form-input v-model="models.service_name" v-validate="'required'" data-vv-name="service_name">
                                </b-form-input>
                                <div v-if="errors.has('service_name')">
                                    <p class="text-danger">{{ errors.first('service_name') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('code')}" label="Code">
                                <b-form-input v-model="models.code" v-validate="'required'" data-vv-name="code">
                                </b-form-input>
                                <div v-if="errors.has('code')">
                                    <p class="text-danger">{{ errors.first('code') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Service Time')}" label="Service Time (Hour)">
                                <b-form-input   type="number" step="any" v-model="models.service_time" @keyup="models.price = models.service_time * data.flat_rate" v-validate="'required'" data-vv-name="Service Time">
                                </b-form-input>
                                <div v-if="errors.has('Service Time')">
                                    <p class="text-danger">{{ errors.first('Service Time') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Price')}">
                                <label class="fw-500">Price (Flat Rate : {{ data.flat_rate | currency }}) </label>
                                <money v-model="models.price" class="form-control"></money>
                                <input type="hidden" v-model="models.price" v-validate="'required'" data-vv-name="Price"/>
                                <div v-if="errors.has('Price')">
                                    <p class="text-danger">{{ errors.first('Price') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group label="Model">
                                <multiselect v-model="models.models" :options="data.modelOptions" :multiple="true" :close-on-select="false" :clear-on-select="false"
                                    :preserve-search="true" placeholder="Select Model" 
                                    label="model" track-by="key" :custom-label="customLabel" :show-labels="false" :preselect-first="true">
                                    <template #option="{ option }">
                                        <div>
                                            {{option.brand ? option.brand.name : ''}} {{option.type ? option.type.name : ''}} {{option.model}} {{option.engine_name}} {{option.cc}} CC {{option.cylinder}} CYL {{option.year}} - {{option.year_end}}
                                        </div>
                                    </template>
                                </multiselect>
                            </b-form-group>
                            <b-form-group label="Other Information">
                                <b-form-input v-model="models.other_information">
                                </b-form-input>
                            </b-form-group>
                        </b-col>
                    </b-row>
                    <template #footer>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="button" variant="light" class="btn-action text-muted" @click="vars.page = 'list'">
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
            </form>
        </template>
        <template v-if="vars.page === 'view'">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5 class="mb-4">Service</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group label="Service Name">
                                {{ models.service_name }}
                            </b-form-group>
                            <b-form-group label="Division">
                                {{ models.division ? models.division.name : "-" }}
                            </b-form-group>
                            <b-form-group label="Sub Division">
                                {{ models.sub_division ? models.sub_division.name : "-" }}
                            </b-form-group>
                            <b-form-group label="Service Time">
                                {{ models.service_time }} Hour
                            </b-form-group>
                            <b-form-group label="Price">
                                {{ models.price | currency }}
                            </b-form-group>
                            <b-form-group label="Other Information">
                                {{ models.other_information }}
                            </b-form-group>
                            <b-form-group label="Model">
                                <p v-for="(v,k) in models.models" :key="k">
                                    <template v-if="v.model_detail">
                                        {{v.model_detail.brand ? v.model_detail.brand.name : ''}} {{v.model_detail.type ? v.model_detail.type.name : ''}} {{v.model_detail.model}} {{v.model_detail.engine_name}}{{v.model_detail.cc}} CC {{v.model_detail.cylinder}} CYL {{v.model_detail.year}} - {{v.model_detail.year_end}} 
                                    </template>
                                </p>
                            </b-form-group>
                        </b-col>
                    </b-row>
                    <template #footer>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="button" variant="light" class="btn-action text-muted" @click="vars.page = 'list'">
                                    <i class="fa fa-arrow-left mr-2"></i>
                                    Back
                                </button>
                            </div>
                            <div class="d-flex align-items-center">
                                <button type="button" @click="edit(models.id)" variant="primary" class="btn-action btn-min-width float-right">
                                    <i class="fa fa-pencil mr-2"></i>
                                    Edit
                                </button>
                                <b-button type="button" @click="choose(models)" variant="info" class="btn-min-width float-right">
                                    <i class="fa fa-mouse-pointer mr-2"></i>
                                    Select
                                </b-button>
                            </div>
                        </div>
                    </template>
                </b-card>    
        </template>
    </b-modal>
</template>
<style>
.circle{
    width: 35px;
    height: 35px;
    border-radius: 50px;
}
.circle.green{
    background: #05ae3a;
}
.circle.yellow{
    background: #e8e003;
}
.circle.grey{
    background: #aeaeae;
}
</style>
<script>
    import api from '@/utils/api.js';
    import table from '@/utils/table.js';
    import ResponseAlert from '@/components/response_alert';
	import Multiselect from 'vue-multiselect'

    export default {
        name: 'ServiceModal',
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
						key: "",
                        brand_id: "",
						model: "",
						model_id: "",
                        branch_id: this.$cookies.get('branchId'),
					},
					headers: [{
						title: "Status",
					},{
						title: "Data Service",
					}, {
						title: "Action",
					}],
                    model_id: ''
				},
                vars: {
                    page: "list",
                    target: "",
                    selected_id: 0,
                },
                data: {
                    divisionOptions: [],
					subDivisionOptions: [],
					modelOptions: [],
					flat_rate: 0,
                },
                models: {
					branch_id: this.$cookies.get('branchId'),
					division_id: "",
					sub_division_id: 0,
					service_name: "",
					service_time: "",
					price: null,
					models: [],
                    other_information: "",
				},
                masters: {
                    brands: [],
					models: [],
                },
            }
        },
        methods: {
            show(target, model_id = '', brand_id = '') {
                const _ = this;
                _.vars.target = target;
                _.vars.page = 'list';
                _.$bvModal.show('ServiceList');
                _.config.model_id = model_id;
                // Selalu ambil list brand
                _.getBrands();
                if (brand_id) {
                    _.config.search.brand_id = brand_id;
                    // Ambil list model sesuai brand
                    _.$axios.get('model', {
                        params: {
                            status: 'active',
                            per_page: "All",
                            brand_id: brand_id
                        }
                    }).then(res => {
                        const { data } = res.data;
                        _.masters.models = data;
                        // Set default model jika model_id ada
                        if (model_id) {
                            const foundModel = data.find(m => m.id == model_id);
                            if (foundModel) {
                                _.config.search.model = foundModel;
                                _.config.search.model_id = foundModel.id;
                            }
                        }
                        _.get();
                    });
                } else {
                    _.get();
                }
            },
            hide() {
                this.$bvModal.hide('ServiceList');
            },
            store(){
                const _ = this;
                _.vars.page = 'store';
                _.models = {
					branch_id: this.$cookies.get('branchId'),
					division_id: "",
					sub_division_id: 0,
					service_name: "",
					service_time: "",
					price: null,
					models: [],
                    other_information: "",
				};
                _.getDivisions();
                _.getModels();
                _.getBranch();
            },
            edit(id){
                const _ = this;
                _.vars.page = 'edit';
                _.vars.selected_id = id;
                _.getById();
                _.getDivisions();
                _.getModels();
                _.getBranch();
            },
            view(row){
                const _ = this;
                _.vars.page = 'view';
                _.models = row;
            },
            get() {
                const _ = this;
                table.get(_.config)
            },
            getStatusColor(service){
                let model_id = this.config.model_id;
                let check_model = false;
                service.models.forEach( v => {
                    if(Array.isArray(model_id)){
                        if(model_id.includes(v.model_id)){
                            check_model = true;
                        }
                    } else {
                        if(v.model_id == model_id){
                            check_model = true;
                        }
                    }
                });
                return check_model ? 'circle green' : 'circle grey';
            },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            getById() {
				const _ = this;
				if (_.vars.selected_id) {
					_.$axios.get(`${api.service}/${_.vars.selected_id}`)
						.then(res => {
							const { data } = res.data;
							_.models.service_name = data.service_name;
							_.models.service_time = data.service_time;
							_.models.branch_id = data.branch_id;
							_.models.price = data.price;
							_.models.division_id = data.division_id;
							_.models.sub_division_id = data.sub_division_id;
                            _.models.other_information = data.other_information;

							let model = [];
							data.models.forEach((val) => {
								model.push(val.model_detail)
							});

							_.models.models = model;
							_.getSubDivisions(false);
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
            getDivisions() {
				const _ = this;
				_.$axios.get('division', {
					params: {
						branch_id: this.$cookies.get('branchId'),
						status:'active',
						type: 'service',
						parent_id: 0
					}
				}).then(res => {
					const { data } = res.data;
					_.data.divisionOptions = data.data;
				});
			},
			getSubDivisions(setValue) {
				const _ = this;
				_.data.subDivisionOptions = [];
				_.$axios.get('division', {
					params: {
						branch_id: this.$cookies.get('branchId'),
						status:'active',
						type: 'service',
						parent_id: _.models.division_id
					}
				}).then(res => {
					const { data } = res.data;
					_.data.subDivisionOptions = data.data;
					if(setValue){
						_.models.sub_division_id = 0;
					}
				});
			},
            getBranch() {
				const _ = this;
				_.$axios.get(`${api.branch}/${_.$cookies.get('branchId')}`)
				.then(res => {
					const { data } = res.data;
					_.data.flat_rate = Number(data.flat_rate);
				});
			},
			getModels() {
				const _ = this;
				_.$axios.get('model',{
					params: {
						status:'active',
						per_page:"All",
					}
				})
					.then(res => {
						const { data } = res.data;
						_.data.modelOptions = data;
					}).catch(() => _.$router.push({
						name: 'page404'
					}));
			},
            customLabel ({brand, type, model, engine_name, cc, cylinder, year, year_end}) {
				return ( brand ? brand.name : '') + ' ' + (type ? type.name : '') +' '+ model + ' ' + engine_name +' ' + cc + ' CC ' + cylinder + ' CYL ' + year + '-' + year_end;
			},
            save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {

						let request = "";
						if (_.vars.selected_id === 0) {
							request = _.$axios.post(api.service, _.models);
						} else {
                            request = _.$axios.patch(`${api.service}/${_.vars.selected_id}`, _.models);
						}
						request
							.then((resp) => {
                                _.choose(resp.data.data.service);
                            })
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
            choose(row){
                this.$emit('selectService', this.vars.target, row);
                this.hide();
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
			getModelsByBrand(){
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
			modelChanged(){
				this.config.search.model_id = this.config.search.model ? this.config.search.model.id : "";
				this.get();
			}
        },
    }
</script>