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
				<ViewWo :models="models"
					:user_id="config.user_id"
					role="mechanic"
					@startProgress="startProgress"
					@pauseProgress="pauseProgress"
					@finishProgress="finishProgress"/>
				<template #footer>
					<button type="button" variant="light" class="btn-action text-muted float-left wo-view-footer" @click="$router.go(-1)">
						<i class="fa fa-arrow-left mr-2"></i>
						Back
					</button>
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
					user_id: 0,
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
			_.getUser();
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.wo}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
							_.models.services.forEach((v) => {
								v.mechanic_id =  0;
								v.stall_id = 0;
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getUser() {
				const _ = this;
				_.$axios.get('/auth/me')
					.then(res => {
						const { data } = res.data;
						_.config.user_id = data.id;
					});
			},
			startProgress(assignmentId) {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to start progress ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-play mr-2"></i>Yes, Start',
                        okClass: 'btn btn-success',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						const models = {
							work_order_id: _.$route.params.id,
							work_order_assignment_id: assignmentId,
						};
						_.$axios.post(`${api.wo}/start-progress`, models)
						.then(() => {
							_.getById();
						}).catch((error) => alert(error.response.data.message));
					});
			},
			pauseProgress(assignmentId) {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to pause progress ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-pause mr-2"></i>Yes, Pause',
                        okClass: 'btn btn-danger',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						const models = {
							work_order_id: _.$route.params.id,
							work_order_assignment_id: assignmentId,
						};
						_.$axios.post(`${api.wo}/pause-progress`, models)
						.then(() => {
							_.getById();
						}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'))
					});
			},
			finishProgress(assignmentId) {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to finish progress ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-stop mr-2"></i>Yes, Finish',
                        okClass: 'btn btn-danger',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.post(`${api.wo}/finish-progress`, {
							work_order_id: _.$route.params.id,
							work_order_assignment_id: assignmentId,
						})
						.then(() => {
							_.getById();
						}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
                    });
			},
		},
	}
</script>
