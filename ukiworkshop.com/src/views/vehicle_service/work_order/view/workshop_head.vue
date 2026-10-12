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
    				role="kabeng"
    				@openUnitChecklist="openUnitChecklist"
    				@returnWo="returnWo"
    				@reOpenWo="reOpenWo"
    				@printWorkOrder="printWorkOrder"
    				@printWorkOrderImage="printWorkOrderImage" />
				<template #footer>
					<div class="d-flex justify-content-between align-items-center wo-view-footer">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div class="d-flex align-items-center">
							<b-button
								type="button"
								v-if="models.status === 'close' && models.status_payment !== 'waiting_facture' && $store.state.permission.return"
								@click="returnWo"
								variant="warning"
								class="btn-min-width float-right text-white">
								<i class="fa fa-rotate-left mr-2"></i>
								Vehicle Return
							</b-button>
							<button
       					 		v-if="models.status === 'close' && models.status_payment === 'waiting_facture' && $store.state.permission.reopen"
								@click="reOpenWo"
								title="Reopen"
								class="btn-action text-danger float-right mr-2">
								<i class="fa fa-reply mr-2"></i>
								Reopen Work Order
							</button>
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
		<b-modal id="unitChecklistModal" size="xl" hide-footer hide-header>
			<form class="form-horizontal">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('unitChecklistModal')"></i>
                    <h5 class="mb-4">Unit Checklist</h5>
					<b-row>
                        <b-col md="12" class="mb-2">
							<b-row v-for="(v,k) in masters.unit_checklists" :key="k" class="row-section mx-0">
								<b-col md="2" class="py-3 title-section">
									{{v.name}}
								</b-col>
								<b-col md="9" class="p-4">
									<template v-if="!v.childs.length">
										<div :class="'badge ' + (v.is_need_repair ? 'badge-danger' : 'badge-success')">{{v.result}}</div>
									</template>
									<b-row v-else>
										<b-col md="4" v-for="(c,ck) in v.childs" :key="ck" >
											<b-form-group :label="c.name">
												<div :class="'badge ' + (c.is_need_repair ? 'badge-danger' : 'badge-success')">{{c.result}}</div>
											</b-form-group>
										</b-col>
									</b-row>
								</b-col>
							</b-row>
							
							<!-- <div class="d-flex justify-content-end">
								<b-button type="button" @click="$bvModal.hide('unitChecklistModal')" variant="default" class="btn-min-width float-right">
									Close
								</b-button>
							</div> -->
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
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
					unit_checklists: []
					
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
			reOpenWo(){
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to reopen this work order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-reply"></i> Yes, Reopen WO',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.post(`${api.wo}/change-status/${_.models.id}`, {
							status: 'checking_sa'
						})
						.then(() => {
							_.getById();
						});
					});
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
			returnWo() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to return this work order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-rotate-left"></i> Yes, Return WO',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.post(`${api.wo}/return/${_.models.id}`)
						.then(() => {
							_.getById();
						});
					});
			},
			getUnitChecklists(){
				const _ = this;
				_.$axios
				.get(`${api.unit_checklist}`)
				.then(res => {
					_.masters.unit_checklists = res.data.data;
					_.masters.unit_checklists.forEach((v) => {
						const result = _.setUnitChecklistResult(v.id);
						v.result = result.result;
						v.is_need_repair = result.is_need_repair;
						v.childs.forEach((c) => {
							const resultChild = _.setUnitChecklistResult(c.id);
							c.result = resultChild.result;
							c.is_need_repair = resultChild.is_need_repair;
						});
					});
				});
			},
			setUnitChecklistResult(unit_checklist_id){
				const _ = this;
				let result = {};
				if(_.models.unit_checklists.length){
					_.models.unit_checklists.forEach((v) => {
						if(v.unit_checklist_id == unit_checklist_id){
							result.result = v.result;
							result.is_need_repair = v.is_need_repair;
						}
					});
				}
				return result;
			},
			openUnitChecklist(){
				const _ = this;
				_.getUnitChecklists();
				_.$bvModal.show('unitChecklistModal');
			},
		},
	}
</script>
