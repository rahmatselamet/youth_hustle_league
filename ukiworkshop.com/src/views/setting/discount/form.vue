<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="6" class="mb-2 mx-auto">

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('name')}" label="Name">
							<b-form-input type="text" v-model="models.name" v-validate="'required'" data-vv-name="name">
							</b-form-input>
							<div v-if="errors.has('name')">
								<p class="text-danger">{{ errors.first('name') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('customer type')}" label="Customer Type">
							<select v-model="models.customer_type_id" v-validate="'required'" data-vv-name="customer type" class="form-control">
								<option value="">Select Customer Type</option>
								<option value="all">All</option>
								<option v-for="(v,i) in data.customerTypeOptions" :value="v.id" :key="i">
									{{v.name}}
								</option>
							</select>
							<div v-if="errors.has('customer type')">
								<p class="text-danger">{{ errors.first('customer type') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('type')}" label="Type">
							<select v-model="models.type" v-validate="'required'" data-vv-name="type" class="form-control">
								<option value="">Select Type</option>
								<option v-for="(v,i) in data.typeOptions" :value="v.value" :key="i">
									{{v.text}}
								</option>
							</select>
							<div v-if="errors.has('type')">
								<p class="text-danger">{{ errors.first('type') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-if="models.type === 'Service' || models.type === 'Coupon'" label="Service">
    						<b-button variant="success" size="sm" class="p-1 px-2 mb-2" @click="openServiceModal">
        						<i class="fa fa-plus"></i>
    						</b-button>
    						<div class="selected-list mb-2">
        						<span v-for="(srv, idx) in selectedServices" :key="srv.id" class="mr-2 mb-2 d-inline-flex align-items-center">
            						{{ srv.service && srv.service.code || srv.code || '-' }} | {{ srv.service && srv.service.service_name || srv.service_name || '-' }} | FR : {{ srv.service && srv.service.service_time || srv.service_time || '-' }}
            						<b-button size="sm" variant="link" class="ml-2 p-0 btn-action" @click="removeService(idx)">
                						<i class="fa fa-times"></i>
            						</b-button>
        						</span>
        						<span v-if="selectedServices.length === 0" class="text-muted size13">No Available Service Data</span>
    						</div>
						</b-form-group>
						<b-form-group v-if="models.type === 'Part'" label="Part">
    						<b-button variant="success" size="sm" class="p-1 px-2 mb-2" @click="openPartModal">
        						<i class="fa fa-plus"></i>
    						</b-button>
    						<div class="selected-list mb-2">
        						<span v-for="(prt, idx) in selectedParts" :key="prt.id" class="mr-2 mb-2 d-inline-flex align-items-center">
            						{{ prt.part && prt.part.part_name || prt.part_name || '-' }} | {{ prt.part && prt.part.code || prt.code || '-' }}
            						<b-button size="sm" variant="link" class="ml-2 p-0 btn-action" @click="removePart(idx)">
                						<i class="fa fa-times"></i>
            						</b-button>
        						</span>
        						<span v-if="selectedParts.length === 0" class="text-muted size13">No Available Part Data</span>
    						</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('discount_type')}" label="Discount Type">
							<select v-model="models.discount_type" v-validate="'required'" data-vv-name="discount_type" class="form-control">
								<option value="">Select Type</option>
								<option v-for="(v,i) in data.discountTypeOptions" :value="v.value" :key="i">
									{{v.text}}
								</option>
							</select>
							<div v-if="errors.has('discount_type')">
								<p class="text-danger">{{ errors.first('discount_type') }}</p>
							</div>
						</b-form-group>
						
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('value')}" label="Value">
							<b-form-input type="number" step="any" v-model="models.value" v-validate="'required'" data-vv-name="value">
							</b-form-input>
							<div v-if="errors.has('value')">
								<p class="text-danger">{{ errors.first('value') }}</p>
							</div>
						</b-form-group>

						<b-form-group label="Terms & Conditions">
    						<b-form-textarea
        						v-model="models.terms_cond"
        						rows="3"
        						placeholder="Sample : Follow Our Social Media Accounts">
    						</b-form-textarea>
						</b-form-group>

						<b-form-group v-bind:class="{ 'is-invalid': errors.has('period')}" label="Start Period">
							<b-form-input type="date" v-model="models.period" data-vv-name="period">
							</b-form-input>
							<div v-if="errors.has('period')">
								<p class="text-danger">{{ errors.first('period') }}</p>
							</div>
						</b-form-group>
						
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('End Period')}" label="End Period">
							<b-form-input type="date" v-model="models.end_priod" data-vv-name="End Period">
							</b-form-input>
							<div v-if="errors.has('End Period')">
								<p class="text-danger">{{ errors.first('End Period') }}</p>
							</div>
						</b-form-group>
					</b-col>
				</b-row>
				<template #footer>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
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
			<ServiceModal ref="serviceModal" @selectService="addService"/>
			<PartModal ref="partModal" @selectPart="addPart"/>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import ServiceModal from '@/components/modals/service/index.vue'
	import PartModal from '@/components/modals/part/index.vue'

	export default {
		name: 'FormDiscount',
		components: {
			ResponseAlert,
			ServiceModal,
    		PartModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					branch_id: this.$cookies.get('branchId'),
					customer_type_id: "",
					type: "",
					discount_type: "",
					value: "",
					period: "",
					end_priod: "",
					terms_cond: "",
				},
				data: {
					customerTypeOptions: [],
					typeOptions: [
						{value: 'Part', text: 'Part'},
						{value: 'Service', text: 'Service'},
						{value: 'Voucher', text: 'Voucher'},
						{value: 'Coupon', text: 'Coupon'},
					],
					discountTypeOptions: [
						{value: 'percent', text: 'Percent'},
						{value: 'nominal', text: 'Nominal'}
					]
				},
				selectedServices: [],
        		selectedParts: [],
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getCustomerTypes();
		},
		methods: {
			getById() {
                const _ = this;
                if (_.$route.params.id) {
                    _.$axios.get(`${api.discount}/${_.$route.params.id}`)
                        .then(res => {
                            const { data } = res.data;
                            _.models = data;
                            _.selectedServices = data.services ? data.services.map(s => ({
                                id: s.service_id || s.id,
                                service_name: s.service_name || (s.service && s.service.service_name),
                                code: s.code || (s.service && s.service.code),
                                service: s.service || null
                            })) : [];
                            _.selectedParts = data.parts ? data.parts.map(p => ({
                                id: p.part_id || p.id,
                                part_name: p.part_name || (p.part && p.part.part_name),
                                code: p.code || (p.part && p.part.code),
                                part: p.part || null
                            })) : [];
                        }).catch(() => _.$router.push({
                            name: 'page404'
                        }));
                }
            },
			getCustomerTypes() {
				const _ = this;
				_.$axios.get('customer-type', {
					params: {
						status: 'active',
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => {
					const { data } = res.data.data;
					_.data.customerTypeOptions = data;
				}).catch(() => _.$router.push({
					name: 'page404'
				}));
			},
			openServiceModal() {
        		this.$refs.serviceModal.show('discount', '', '', true, '', false, this.selectedServices.map(s => s.id));
    		},
    		openPartModal() {
        		this.$refs.partModal.show('discount', '', '', true, '', false, this.selectedParts.map(p => p.id));
    		},
    		addService(target, service) {
        		if (!this.selectedServices.find(s => s.id === service.id)) {
            		this.selectedServices.push(service);
        		}
    		},
    		addPart(target, part) {
        		if (!this.selectedParts.find(p => p.id === part.id)) {
            		this.selectedParts.push(part);
        		}
    		},
    		removeService(idx) {
        		this.selectedServices.splice(idx, 1);
    		},
    		removePart(idx) {
        		this.selectedParts.splice(idx, 1);
    		},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let requestData = {
                			..._.models,
                			service_ids: _.selectedServices.map(s => s.id),
                			part_ids: _.selectedParts.map(p => p.id),
            			};
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.discount, requestData);
						} else {
							request = _.$axios.patch(`${api.discount}/${_.$route.params.id}`, requestData);
						}
						request
							.then(() => _.$router.push({
								name: _.config.uri
							}))
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			}
		}
	}
</script>