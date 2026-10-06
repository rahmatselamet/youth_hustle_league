<template>
    <b-modal id="VehicleForm" size="l" hide-footer hide-header>
            <form class="form-horizontal" @submit.prevent="save">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5 class="mb-4">{{vars.action  === 'store' ? 'Add' : 'Edit'}} Vehicle</h5>
                    <ResponseAlert ref="response" />
                    <b-row>
                        <b-col md="12" class="mb-2">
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
                            <b-form-group v-if="masters.model_image" label="Image Model">
                                <b-img class="img-transparant" :src="masters.model_image" thumbnail/>
                            </b-form-group>
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('Volume Cylindrical Chamber')}" label="Volume Cylindrical Chamber">
                                <b-form-input readonly v-model="masters.vcc" v-validate="'required'" data-vv-name="Volume Cylindrical Chamber">
                                </b-form-input>
                            </b-form-group>
                            
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('number of cylinder')}" label="Number of Cylinder">
                                <b-form-input readonly v-model="masters.cc" v-validate="'required'" data-vv-name="number of cylinder">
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
                        <button type="button" variant="light" class="btn-action btn-min-width float-right text-muted" @click="hide">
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
    </b-modal>
</template>
<script>
    import api from '@/utils/api.js';
    import ResponseAlert from '@/components/response_alert';
    export default {
        name: 'VehicleModal',
        components: {
            ResponseAlert,
        },
        props: {
            customer_id: {
                type: Number,
            },
        },
        data() {
            return {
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
                    model_image: "",
				},
                vars: {
                    action : 'store',
                    vehicle_id: null,
                },
                
                models: {
					branch_id: this.$cookies.get('branchId'),
					customer_id: this.customer_id,
					vehicle_number: "",
					brand_id: "",
                    type_id: "",
                    model_id: "",
					chassis_number: "",
					engine_number: "",
					transmission: "",
					color_id: "",
					stnk_date: "",
					delivery_date: "",
					year_production: "",
				}
            }
        },
        methods: {
            show() {
                const _ = this;
                _.vehicle_id = null;
                _.vars.action = 'store';
                _.$bvModal.show('VehicleForm');
                _.getBrands();
                _.getColors();
                _.models = {
                    branch_id: this.$cookies.get('branchId'),
					customer_id: this.customer_id,
					vehicle_number: "",
					brand_id: "",
                    type_id: "",
                    model_id: "",
					chassis_number: "",
					engine_number: "",
					transmission: "",
					color_id: "",
					stnk_date: "",
					delivery_date: "",
					year_production: "",
                }
            },
            edit(row) {
                const _ = this;
                _.vars.action = 'edit';
                _.vars.vehicle_id = row.id;
                _.models = JSON.parse(JSON.stringify(row));
                _.getBrands();
                _.getTypes(false);
                _.getModels(false);
                _.getColors();
                _.getDetailModel(row.model_id);
                _.$bvModal.show('VehicleForm');
            },
            hide() {
                this.$bvModal.hide('VehicleForm');
            },
            getBrands() {
				const _ = this;
				_.$axios.get(`brand`)
					.then(res => {
						const { data } = res.data;
                        _.masters.brands = data.data;
					});
			},
            getDetailModel(id) {
				const _ = this;
				_.$axios.get(`model/`+ id)
					.then(res => {
						const { data } = res.data;
                        _.masters.vcc = data.cc;
                        _.masters.cc = data.cylinder;
                        _.masters.model_image = data.image;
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
                        per_page: "All",
					}
				})
				.then(res => {
					if(setValue){
						_.models.model_id = '';
					}
					_.masters.models = res.data.data
				});
			},
            getColors() {
				const _ = this;
				_.$axios.get(`color`, {
                    status: 'active'
                })
					.then(res => {
						const { data } = res.data;
                        _.masters.colors = data.data;
					});
			},
            save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.vars.vehicle_id) {
							request = _.$axios.post(api.vehicle, _.models);
						} else {
							request = _.$axios.patch(`${api.vehicle}/${_.vars.vehicle_id}`, _.models);
						}
						request
							.then(() => {
                                _.hide();
                                _.$emit('reload');
                            })
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
        },
    }
</script>