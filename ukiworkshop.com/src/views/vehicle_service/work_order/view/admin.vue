<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<!-- <div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}
						<span class="badge badge-primary">{{models.no}}</span>
					</strong>
				</div> -->
				<ResponseAlert ref="response" />
				<ViewWo :models="models" role="admin" @getById="getById"
  					@printWorkOrder="printWorkOrder"
  					@printWorkOrderImage="printWorkOrderImage"/>
				<template #footer>
					<div class="d-flex justify-content-between align-items-center wo-view-footer">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div>
							<!-- <button v-if="models.status !== 'cancel'" @click="printWorkOrder" class="btn btn-warning pull-right w-sm-100" style="margin-right: 10px;">
								Print
							</button> -->
							<b-dropdown v-if="models.status !== 'cancel'" variant="dark-blue" class="pull-right">
								<template #button-content>
        							<i class="fa fa-print mr-2"></i>
    							</template>
        						<b-dropdown-item @click="printWorkOrder">Work Order (PDF)</b-dropdown-item>
        						<b-dropdown-item @click="printWorkOrderImage">Work Order (Image)</b-dropdown-item>
    						</b-dropdown>
						</div>
					</div>
				</template>
			</b-card>
		</div>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import ViewWo from '@/components/work_order/view2';

	export default {
		name: 'ViewWorkOrder',
		components: {
			ResponseAlert,
			ViewWo
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					vehicle_detail: {},
					customer_detail: {},
					parts: [],
					services: [],
					complaints: [],
					submission_date: "",
					odometer_in: "",
					assignments: []
				},
				masters: {
					
				},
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
					_.$axios.get(`${api.wo}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			printWorkOrder() {
				const _ = this
				window.open(_.models.print_url);
			},
			printWorkOrderImage() {
        		const _ = this;
        		// Ganti '/print/' jadi '/print-image/' pada url
        		let url = _.models.print_url.replace('/print/', '/print-image/');
        		window.open(url);
    		},
		},
	}
</script>
