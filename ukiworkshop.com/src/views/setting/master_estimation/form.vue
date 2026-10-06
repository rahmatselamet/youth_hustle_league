<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-2">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Name')}" label="Name">
							<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="Name">
							</b-form-input>
							<div v-if="errors.has('Name')">
								<p class="text-danger">{{ errors.first('Name') }}</p>
							</div>
						</b-form-group>
						<b-form-group label="Model">
							<multiselect v-model="models.models" :options="masters.models" :multiple="true" :close-on-select="false" :clear-on-select="false"
								:preserve-search="true" placeholder="Select Model" 
								label="model" track-by="key" :custom-label="customLabel" :show-labels="false" :preselect-first="true" @input="setModelIds">
								<template #option="{ option }">
									<div>
										{{option.brand ? option.brand.name : ''}} {{option.type ? option.type.name : ''}} {{option.model}} {{option.engine_name}} {{option.cc}} CC {{option.cylinder}} CYL {{option.year}} - {{option.year_end}}
									</div>
								</template>
							</multiselect>
						</b-form-group>
					</b-col>
					<b-col md="12">
						<div class="d-flex">
							<ul class="nav nav-tabs">
								<li class="nav-item">
									<a :class="'fw-600 nav-link ' + (tab === 'service' ? 'active' : '')" @click="tab='service'" href="javascript:void(0);">
										<i class="fa fa-wrench mr-2"></i>
										Service
									</a>
								</li>
								<li class="nav-item">
									<a :class="'fw-600 nav-link ' + (tab === 'part' ? 'active' : '')" @click="tab='part'" href="javascript:void(0);">
										<i class="fa fa-cogs mr-2"></i>
										Part
									</a>
								</li>
							</ul>
						</div>
						<div class="body-tab">
							<table v-if="tab === 'service'" class="table">
								<thead>
									<tr>
										<th width="40%">Service</th>
										<!-- <th width="30%">Reason</th> -->
										<th class="text-center" width="15%"></th>
									</tr>
								</thead>
								<tbody>
									<template v-if="models.services.length > 0">
										<tr v-for="(v,k) in models.services" :key="k">
											<td>
												<div class="form-group-border">
													<div v-if="!v.service.id" class="text-center">
														<a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="$refs.service.show(k, masters.modelIds)">
															<i class="fa fa-search mr-2" />Search Service
														</a>
													</div>
													<div v-else class="my-1 cursor-pointer" @click="$refs.service.show(k, masters.modelIds)">
														<p class="m-0 fw-700">{{v.service.service_name}}</p>
														<template v-if="v.service.id">
															Time Service: <b>{{v.service.service_time}} Hours</b><br>
															Price: <b>{{v.service.price | currency}}</b>
														</template>
													</div>
												</div>
											</td>
											<td align="center">
												<a class="btn btn-success btn-sm" v-if="(k+1) == models.services.length" href="javascript:void(0)" @click="addServices">
													<i class="fa fa-plus"></i>
												</a>
												<a class="btn btn-danger btn-sm" href="javascript:void(0)" @click="models.services.splice(k, 1)">
													<i class="fa fa-trash"></i>
												</a>
											</td>
										</tr>
									</template>
									<tr v-else>
										<td colspan="2" align="center">
											<a href="javascript:void(0);" @click="addServices" class="btn btn-success">
												<i class="fa fa-plus mr-2"></i>
												Service
											</a>
										</td>
									</tr>
								</tbody>
							</table>

							<table v-if="tab === 'part'" class="table">
								<thead>
									<tr>
										<th width="35%">Part</th>
										<th class="text-right" width="15%">Qty</th>
										<th class="text-right" width="15%">Price</th>
										<th class="text-right" width="15%">Total</th>
										<th class="text-center" width="15%"></th>
									</tr>
								</thead>
								<tbody>
									<template v-if="models.parts.length > 0">
										<tr v-for="(v,k) in models.parts" :key="k">
											<td>
												<div class="form-group-border">
													<div v-if="!v.part.id" class="text-center">
														<a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="$refs.part.show(k, masters.modelIds)">
															<i class="fa fa-search mr-2" />Search Part
														</a>
													</div>
													<div v-else class="my-1 cursor-pointer" @click="$refs.part.show(k, masters.modelIds)">
														<p class="m-0 fw-700">{{v.part.barcode}}</p>
														<p class="m-0">{{v.part.part_name}}</p>
													</div>
												</div>
											</td>
											<td>
												<input type="number" min="0" class="form-control text-right" v-model="v.qty" step="any" />
											</td>
											<td align="right">
												{{v.price | currency}}
											</td>
											<td align="right">
												{{(v.qty * v.price) | currency}}
											</td>
											<td align="center">
												<a class="btn btn-success btn-sm" v-if="(k+1) == models.parts.length" href="javascript:void(0)" @click="addParts">
													<i class="fa fa-plus"></i>
												</a>
												<a class="btn btn-danger btn-sm" href="javascript:void(0)" @click="models.parts.splice(k, 1)">
													<i class="fa fa-trash"></i>
												</a>
											</td>
										</tr>
									</template>
									<tr v-else>
										<td colspan="6" align="center">
											<a href="javascript:void(0);" @click="addParts" class="btn btn-success">
												<i class="fa fa-plus mr-2"></i>
												Part
											</a>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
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
			<PartModal ref="part" @selectPart="selectPart"/>
			<ServiceModal ref="service" @selectService="selectService"/>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import PartModal from '@/components/modals/part';
	import ServiceModal from '@/components/modals/service';
	import Multiselect from 'vue-multiselect'

	export default {
		name: 'FormMasterEstimation',
		components: {
			ResponseAlert,
			PartModal,
			ServiceModal,
			Multiselect
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					name: "",
					models: [],
					parts: [],
					services: [],
				},
				masters: {
					models: [],
					modelIds: [],
				},
				tab: "service"
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getModels();
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.estimation}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.name = data.name;
							_.models.services = data.services;
							_.models.parts = data.parts;

							let model = [];
							data.models.forEach((val) => {
								model.push(val.model_detail)
							});

							_.models.models = model;
							_.setModelIds();
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			addParts(){
				this.models.parts.push({
					id: 0,
					part: {},
					price: 0,
					qty: 1,
					sa_status: 2
				});
			},
			selectPart(target, row){
				const _ = this;
				_.models.parts[target].part = row;
				_.models.parts[target].price = row.price;
			},
			addServices(){
				this.models.services.push({
					id: 0,
					service: {},
					note: "",
					status: 2
				});
			},
			selectService(target, row){
				const _ = this;
				_.models.services[target].service = row;
			},
			calculate(){
				const _ = this;
				_.models.estimation_time = 0;
				_.models.grand_total = 0;
				_.models.services.forEach((v) => {
					if(v.service){
						_.models.estimation_time += Number(v.service.service_time);
						_.models.grand_total += Number(v.service.price);
					}
				});

				_.models.parts.forEach((v) => {
					if(v.part){
						_.models.grand_total += Number(v.price) * Number(v.qty);
					}
				});
			},
			getModels() {
				const _ = this;
				_.$axios.get('model',{
					params: {
						status:'active',
						per_page:"All",
					}
				}).then(res => {
					const { data } = res.data;
					_.masters.models = data;
				});
			},
			customLabel ({brand, type, model, cc, cylinder, year, year_end, engine_name}) {
				return ( brand ? brand.name : '') + ' ' + (type ? type.name : '') +' '+ model + ' ' + engine_name + ' ' + cc + ' CC ' + cylinder + ' CYL ' + year + '-' + year_end;
			},
			setModelIds(){
				const _ = this;
				_.masters.modelIds = [];
				_.models.models.forEach((v) => {
					_.masters.modelIds.push(v.id);
				});
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.estimation, _.models);
						} else {
							request = _.$axios.post(`${api.estimation}/${_.$route.params.id}`, _.models);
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
		},
		watch:{
			'models.services': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.parts': {
				handler(){
					this.calculate()
				},
				deep: true
			},
		}
	}
</script>