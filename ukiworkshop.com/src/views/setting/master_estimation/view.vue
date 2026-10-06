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
						<b-form-group label="Name">
							{{ models.name }}
						</b-form-group>
						<b-form-group label="Model">
							<p v-for="v in models.models">
								{{v.brand ? v.brand.name : ''}} {{v.type ? v.type.name : ''}} {{v.model}} {{v.engine_name}} {{v.cc}} CC {{v.cylinder}} CYL {{v.year}} - {{v.year_end}}
							</p>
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
									</tr>
								</thead>
								<tbody>
									<template v-if="models.services.length > 0">
										<tr v-for="(v,k) in models.services" :key="k">
											<td>
												<div class="form-group-border">
													<div v-if="v.service" class="my-1">
														<p class="m-0 fw-700">{{v.service.service_name}}</p>
														<template v-if="v.service.id">
															Time Service: <b>{{v.service.service_time}} Hours</b><br>
															Price: <b>{{v.service.price | currency}}</b>
														</template>
													</div>
												</div>
											</td>
										</tr>
									</template>
								</tbody>
							</table>

							<table v-if="tab === 'part'" class="table">
								<thead>
									<tr>
										<th width="35%">Part</th>
										<th class="text-right" width="15%">Qty</th>
										<th class="text-right" width="15%">Price</th>
										<th class="text-right" width="15%">Total</th>
									</tr>
								</thead>
								<tbody>
									<template v-if="models.parts.length > 0">
										<tr v-for="(v,k) in models.parts" :key="k">
											<td>
												<div class="form-group-border">
													<div v-if="v.part" class="my-1">
														<p class="m-0 fw-700">{{v.part.barcode}}</p>
														<p class="m-0">{{v.part.part_name}}</p>
													</div>
												</div>
											</td>
											<td align="right">
												{{  v.qty }}
											</td>
											<td align="right">
												{{v.price | currency}}
											</td>
											<td align="right">
												{{(v.qty * v.price) | currency}}
											</td>
										</tr>
									</template>
								</tbody>
							</table>
						</div>
					</b-col>
				</b-row>
				<template #footer>
					<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
						<i class="fa fa-arrow-left mr-2"></i>
						Back
					</button>
				</template>
			</b-card>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'ViewMasterEstimation',
		components: {
			ResponseAlert,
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
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
		},
	}
</script>