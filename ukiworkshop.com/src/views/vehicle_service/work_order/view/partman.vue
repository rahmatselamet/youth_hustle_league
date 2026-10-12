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
				<ViewWo :models="models" role="partman" @openApproveModal="openApproveModal"/>
				<template #footer>
					<div class="d-flex justify-content-between align-items-center wo-view-footer">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.push({name: 'work-order'})">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div>
							<div class="d-flex align-items-center">
								<template v-if="models.partman_status === 'open'">
									<router-link  :to='`/purchase-order/add?wo_id=${models.id}`' title="Purchase Parts" class="btn float-right btn-action text-tinfo mr-2">
										<i class="fa fa-truck mr-1"></i>
										Purchase Parts
									</router-link>
									<router-link :to='`/${config.uri}/edit/${models.id}`' title="Edit Parts" class="btn float-right btn-primary">
										<i class="fa fa-pencil mr-2"></i>
										Edit Parts
									</router-link>
									<a href="javascript:void(0);" title="Approve Parts" @click="openApproveModal" class="btn float-right btn-success">
										<i class="fa fa-check mr-2"></i>
										Approve Parts
									</a>
								</template>
							</div>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<b-modal id="approveModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="approvePart">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('approveModal')"></i>
                    <h5 class="mb-4">Pickup By ?</h5>
					<b-row>
                        <b-col md="12" class="mb-2">
							<!-- <div v-for="(v,k) in models.parts" :key="k"> -->
							<div v-for="(v,k) in models.parts.filter(p => p.partman_status != 2)" :key="k">
								<b-form-group :label="'Part ' + (k + 1) + ' - ' +v.part_name">
									<select v-model="v.pickup_by" @change="savePickupBy(v)" required class="form-control">
										<option value="">Select Employee</option>
										<option v-for="(v,i) in employees" :value="v" :key="i">
											{{v.nik}} - {{v.name}}
										</option>
									</select>
								</b-form-group>
							</div>
							<div class="d-flex justify-content-between align-items-center">
								<button type="button" @click="$bvModal.hide('approveModal')" variant="default" class="btn-action text-muted">
									Cancel
								</button>
								<b-button type="submit" variant="primary" class="btn-min-width float-right">
									<i class="fa fa-save mr-2"></i>
									Save
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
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
			ViewWo,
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
					odometer_out: "",
					assignments: [],
					note: "",
				},
				employees: [],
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
							_.models.parts.forEach((v) => {
								v.pickup_by = v.pickup_by ? v.pickup_by : "";
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getEmployees(){
				const _ = this;
				_.$axios
				.get(`${api.user}`, {
					params: {
						branch_id: this.$cookies.get('branchId'),
						status: "active",
						orderby: 'name',
						sort: 'asc',
					}
				})
				.then(res => _.employees = res.data.data.data);
			},
			openApproveModal(){
				const _ = this;
				_.getEmployees();
				_.$bvModal.show('approveModal');
			},
			async approvePart() {
				const _ = this;
				// Fetch ulang data WO sebelum submit
        		await _.getById();
        		// Cek semua part sudah diisi pickup_by
        		const incomplete = _.models.parts.find(v => !v.pickup_by);
        		if (incomplete) {
            		_.$refs.response.setResponse('All parts must have "Pickup By" filled.', 'danger');
            		return;
        		}
				_.$axios.post(`${api.wo}/change-status-partman/${_.models.id}`, {
					partman_status: 'done',
					parts: _.models.parts
				})
				.then(() => _.$router.push({
					name: _.config.uri
				})).catch((error) => {
					_.$bvModal.hide('approveModal');
					setTimeout(() => {
						_.$refs.response.setResponse(error.response.data.message, 'danger');
						window.scrollTo(0, 0);
					}, 500);
				});
			},
			savePickupBy(row){
				const _ = this;
				_.$axios.post(`${api.wo}/update-part/${row.id}`, {
					pickup_by: row.pickup_by,
				});
			}
		},
	}
</script>
