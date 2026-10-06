<template>
    <b-modal id="VehicleList" size="lg" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Vehicle</h5>
                <b-row class="mb-3">
                    <b-col md="8">
                        <div class="input-group">
                            <input type="text" placeholder="Search Police Number..." v-model="config.search.key"
                                v-on:keyup.enter="get()" class="form-control form-control-sm" />
                            <div class="input-group-prepend">
                                <div class="input-group-text" v-on:click="get()">
                                    <i class="fa fa-search"></i>
                                </div>
                            </div>
                        </div>
                    </b-col>
                    <b-col md="4">
						<a href="javascript:void(0)" @click="store" class="btn btn-success pull-right w-sm-100">
							<i class="fa fa-plus mr-2"/>
                            Vehicle
						</a>
					</b-col>
                    <b-col sm="12">
                        <div class="table-responsive my-4">
                            <table class="table b-table table-striped">
                                <tbody>
                                    <template v-if="config.total_data">
                                        <tr v-for="(row, key) in config.rows" :key="key">
                                            <td>
                                                <b>{{row.vehicle_number}}</b> <br>
                                                {{row.brand_detail ? row.brand_detail.name : ""}} {{row.type_detail ? row.type_detail.name : ""}} - {{row.model_detail ? row.model_detail.model : ""}} <br>
                                                Color {{row.color_detail ?  row.color_detail.name : "-"}}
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
        <template v-if="vars.page === 'store'">
            <form class="form-horizontal" @submit.prevent="save">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5 class="mb-4">{{vars.page  === 'store' ? 'Add' : 'Edit'}} Vehicle</h5>
                    <ResponseAlert ref="response" />
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Customer')}" label="Customer">
                                <input type="hidden" v-validate="'required'" v-model="models.customer_id" data-vv-name="Customer">
                                <div class="form-group-border">
                                    <div v-if="!models.customer_detail.code" class="text-center">
                                        <a href="javascript:void(0)" class="btn btn-transparent btn-sm text-dark" @click="$refs.customer.show('customer_detail')">
                                            <i class="fa fa-search mr-2" />Search Customer
                                        </a>
                                    </div>
                                    <div class="my-1 cursor-pointer" v-if="models.customer_detail.code" @click="$refs.customer.show('customer_detail')">
                                        <p class="m-0 fw-700">{{models.customer_detail.name}}</p>
                                        <p class="m-0">{{models.customer_detail.phone}}</p>
                                        <p class="m-0">{{models.customer_detail.address}} <br>{{models.customer_detail.city.name}} {{models.customer_detail.province.name}}</p>
                                    </div>
                                </div>
                                <div v-if="errors.has('Customer')">
                                    <p class="text-danger">{{ errors.first('Customer') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Police Number')}" label="Police Number">
                                <b-form-input v-model="models.vehicle_number" v-validate="'required'" data-vv-name="Police Number">
                                </b-form-input>
                                <div v-if="errors.has('Police Number')">
                                    <p class="text-danger">{{ errors.first('Police Number') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Brand')}" label="Brand">
                                <select v-model="models.brand_id" @change="getTypes(true)" v-validate="'required'" data-vv-name="Brand"
                                    class="form-control">
                                    <option value="">Select Brand</option>
                                    <option v-for="(v,i) in masters.brands" :value="v.id" :key="i">
                                        {{ v.name }}
                                    </option>
                                </select>
                                <div v-if="errors.has('Brand')">
                                    <p class="text-danger">{{ errors.first('Brand') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Type')}" label="Type">
                                <select v-model="models.type_id" @change="getModels(true)" v-validate="'required'" data-vv-name="Type" class="form-control">
                                    <option value="">Select Type</option>
                                    <option v-for="(v,i) in masters.types" :value="v.id" :key="i">
                                        {{v.name}}
                                    </option>
                                </select>
                                <div v-if="errors.has('Type')">
                                    <p class="text-danger">{{ errors.first('Type') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Model')}" label="Model">
                                <select v-model="models.model_id" v-validate="'required'" data-vv-name="Model" class="form-control" @change="getDetailModel(models.model_id)">
                                    <option value="">Select Model</option>
                                    <option v-for="(v,i) in masters.models" :value="v.id" :key="i">
                                        {{v.brand ? v.brand.name : ''}} {{v.type ? v.type.name : ''}} {{v.model}} {{v.engine_name}} {{v.cc}} CC {{v.cylinder}} CYL {{v.year}} - {{v.year_end}}
                                    </option>
                                </select>
                                <div v-if="errors.has('Model')">
                                    <p class="text-danger">{{ errors.first('Model') }}</p>
                                </div>
                            </b-form-group>

                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Volume Cylindrical Chamber')}" label="Volume Cylindrical Chamber">
                                <b-form-input readonly v-model="masters.vcc" v-validate="" data-vv-name="Volume Cylindrical Chamber">
                                </b-form-input>
                            </b-form-group>
                            
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('number of cylinder')}" label="Number of Cylinder">
                                <b-form-input readonly v-model="masters.cc" v-validate="" data-vv-name="number of cylinder">
                                </b-form-input>
                            </b-form-group>

                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Chassis Number')}" label="Chassis Number">
                                <b-form-input v-model="models.chassis_number" v-validate="'required|min:17|max:17'" data-vv-name="Chassis Number">
                                </b-form-input>
                                <div v-if="errors.has('Chassis Number')">
                                    <p class="text-danger">{{ errors.first('Chassis Number') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Engine Number')}" label="Engine Number">
                                <b-form-input v-model="models.engine_number" v-validate="'required'" data-vv-name="Engine Number">
                                </b-form-input>
                                <div v-if="errors.has('Engine Number')">
                                    <p class="text-danger">{{ errors.first('Engine Number') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Transmission')}" label="Transmission">
                                <select v-model="models.transmission" v-validate="'required'" data-vv-name="Transmission"
                                    class="form-control">
                                    <option value="">Select Transmission</option>
                                    <option v-for="(v,i) in masters.transmissions" :value="v.value" :key="i">
                                        {{v.text}}
                                    </option>
                                </select>
                                <div v-if="errors.has('Transmission')">
                                    <p class="text-danger">{{ errors.first('Transmission') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('color')}" label="Color">
                                <select v-model="models.color_id" v-validate="'required'" data-vv-name="color"
                                    class="form-control">
                                    <option value="">Select Color</option>
                                    <option v-for="(v,i) in masters.colors" :value="v.id" :key="i">
                                        {{ v.name }}
                                    </option>
                                </select>
                                <div v-if="errors.has('color')">
                                    <p class="text-danger">{{ errors.first('color') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('stnk date')}" label="Date Vehicle Registration">
                                <b-form-input type="date" v-model="models.stnk_date" v-validate="'required'" data-vv-name="stnk date">
                                </b-form-input>
                                <div v-if="errors.has('stnk date')">
                                    <p class="text-danger">{{ errors.first('stnk date') }}</p>
                                </div>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Year Production')}" label="Year Production">
                                <b-form-input type="text" v-model="models.year_production" v-validate="" data-vv-name="Year Production">
                                </b-form-input>
                                <div v-if="errors.has('Year Production')">
                                    <p class="text-danger">{{ errors.first('Year Production') }}</p>
                                </div>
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
                <h5 class="mb-4">Vehicle <span class="badge badge-primary">{{ models.vehicle_number }}</span></h5>
                <b-row>
                    <b-col md="12" class="mb-2">
                        <b-form-group label="Customer">
                            <div class="my-1 cursor-pointer" v-if="models.customer_detail">
                                <p class="m-0 fw-700">{{ models.customer_detail.name }}</p>
                                <p class="m-0">{{ models.customer_detail.phone }}</p>
                                <p class="m-0">{{ models.customer_detail.address }} <br>{{ models.customer_detail.city.name }}
                                    {{ models.customer_detail.province.name }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group label="Brand">
                            {{ models.brand_detail.name }}
                        </b-form-group>
                        <b-form-group label="Type">
                            {{ models.type_detail.name }}
                        </b-form-group>
                        <b-form-group label="Model">
                            {{ models.model_detail.model }} <br>
                            CC: {{ models.model_detail.model }}<br>
                            Cylinder: {{ models.model_detail.cylinder }}<br>
                            Year: {{ models.model_detail.year }}
                        </b-form-group>
                        <b-form-group label="Chassis Number">
                            {{ models.chassis_number }}
                        </b-form-group>
                        <b-form-group label="Engine Number">
                            {{ models.engine_number }}
                        </b-form-group>
                        <b-form-group label="Transmission">
                            {{ models.transmission }}
                        </b-form-group>
                        <b-form-group label="Color">
                            {{ models.color_detail.name }}
                        </b-form-group>
                        <b-form-group label="Date Vehicle Registration">
                            {{ models.stnk_date | formatDate }}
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
                            <b-button type="button" @click="choose(models)" variant="info" class="btn-min-width float-right">
                                <i class="fa fa-mouse-pointer mr-2"></i>
                                Select
                            </b-button>
                        </div>
                    </div>
                </template>
            </b-card>
        </template>
        <CustomerModal ref="customer" @selectCustomer="selectCustomer"/>
    </b-modal>
</template>
<script>
    import api from '@/utils/api.js';
    import table from '@/utils/table.js';
    import ResponseAlert from '@/components/response_alert';
	import CustomerModal from '@/components/modals/customer';
    export default {
        name: 'VehicleModal',
        components: {
            ResponseAlert,
            CustomerModal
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
					},
					headers: [{
						title: "Vehicle Info",
						value: false,
						align: "text-left",
						width: "85%",
					}, {
						title: "Aksi",
						value: false,
						class: "text-center",
						width: "15%",
					}],
				},
                vars: {
                    page: "list",
                    target: "",
                    selected_id: 0,
                },
                masters: {
                    brands: [],
					types: [],
                    models: [],
                    colors: [],
					transmissions: [
						{text: 'Manual Transmission', value: "MT"},
						{text: 'Automatic Transmission', value: "AT"},
						{text: 'Continuously Variable Transmission', value: "CVT"},
						{text: 'Dual Clutch Transmission', value: "DCT"},
						{text: 'Automated Manual Transmission', value: "AMT"},
					],
                    vcc:null,
                    cc:null,
				},
                models: {
					branch_id: this.$cookies.get('branchId'),
					customer_id: "",
                    customer_detail: {},
					vehicle_number: "",
					brand_id: "",
					brand_detail: "",
                    type_id: "",
					type_detail: "",
                    model_id: "",
                    model_detail: "",
					chassis_number: "",
					engine_number: "",
					transmission: "",
					color_id: "",
					color_detail: "",
					stnk_date: "",
				}
            }
        },
        methods: {
            resetModel(){
                this.models = {
					branch_id: this.$cookies.get('branchId'),
					customer_id: "",
                    customer_detail: {},
					vehicle_number: "",
					brand_id: "",
					brand_detail: "",
                    type_id: "",
					type_detail: "",
                    model_id: "",
                    model_detail: "",
					chassis_number: "",
					engine_number: "",
					transmission: "",
					color_id: "",
					color_detail: "",
					stnk_date: "",
				}
            },
            show(target) {
                const _ = this;
                _.vars.target = target;
                _.vars.page = 'list';
                _.$bvModal.show('VehicleList');
                _.get();
            },
            hide() {
                this.$bvModal.hide('VehicleList');
            },
            store(){
                const _ = this;
                _.vars.page = 'store';
                _.resetModel();
                _.getBrands();
                _.getColors();
                _.$forceUpdate();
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
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            getById() {
				const _ = this;
				if (_.vars.selected_id) {
					_.$axios.get(`${api.customer}/${_.vars.selected_id}`)
						.then(res => {
							const { data } = res.data;
							Object.keys(_.models).forEach(v => {
								_.models[v] =  data[v];
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
            getBrands() {
				const _ = this;
				_.$axios.get(`brand`)
					.then(res => {
						const { data } = res.data;
                        _.masters.brands = data.data;
					});
			},
            getTypes(setValue){
				const _ = this;
				_.masters.types = [];
				_.masters.models = [];
				_.$axios
				.get(`${api.types}`, {
					params: {
						brand_id: _.models.brand_id,
                        per_page: "All",
                        page: 1,
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => {
					if(setValue){
						_.models.type_id = '';
						_.models.model_id = '';
					}
					_.masters.types = res.data.data
				});
			},
            getModels(setValue){
				const _ = this;
				_.masters.models = [];
				_.$axios
				.get(`${api.model}`, {
					params: {
						brand_id: _.models.brand_id,
						type_id: _.models.type_id,
						status: 'active',
						orderby: 'model',
						sort: 'asc',
					}
				})
				.then(res => {
					if(setValue){
						_.models.model_id = '';
					}
					_.masters.models = res.data.data.data
				});
			},
            getColors() {
				const _ = this;
				_.$axios.get(`color`, {
                    status: 'active'
                }).then(res => {
					const { data } = res.data;
                    _.masters.colors = data.data;
				});
			},
            getDetailModel(id) {
				const _ = this;
				_.$axios.get(`model/`+ id)
					.then(res => {
						const { data } = res.data;
                        _.masters.vcc = data.cc;
                        _.masters.cc = data.cylinder;
					});
			},
            save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.vars.selected_id) {
							request = _.$axios.post(api.vehicle, _.models);
						} else {
							request = _.$axios.patch(`${api.vehicle}/${_.vars.selected_id}`, _.models);
						}
						request
							.then((resp) => {
                                _.choose(resp.data.data.vehicle);
                            })
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			selectCustomer(target, row){
				const _ = this;
				_.models.customer_detail = row;
				_.models.customer_id = row.id;
			},
            choose(row){
                this.$emit('selectVehicle', this.vars.target, row);
                this.hide();
            }
        },
    }
</script>