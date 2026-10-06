<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}
						<span class="badge badge-primary">{{models.no}}</span>
					</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Transaction Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Date">
									{{models.date | formatDate}}
								</b-form-group>
								<b-form-group label="Type">
									{{models.type_display}}
								</b-form-group>
								<b-form-group v-if="models.coupon_service_recap_no" label="Coupon Service Recap No.">
    								<a
        								:href="'/#/coupon-service-recap/view/' + models.coupon_service_recap_no"
        								target="_blank"
        								class="fw-700"
    								>
        								{{ models.coupon_service_recap_no }}
    								</a>
								</b-form-group>
								<b-form-group v-if="models.wallet" label="Wallet">
									{{ models.wallet.name || "-" }}
									<template v-if="models.wallet.type === 'cashless'">
										<br> {{models.wallet.bank_name}} {{models.wallet.account_number}} a/n {{models.wallet.account_name}}
									</template>
								</b-form-group>
								<b-form-group v-if="models.type === 'T' && models.wallet_destination " label="Transfer to">
									{{ models.wallet_destination.name || "-" }}
									<template v-if="models.wallet_destination.type === 'cashless'">
										<br> {{models.wallet_destination.bank_name}} {{models.wallet_destination.account_number}} a/n {{models.wallet_destination.account_name}}
									</template>
								</b-form-group>
								<b-form-group
  									v-if="models.employee_loan_outcome_id && models.employee_loan_outcome && models.employee_loan_outcome.no"
  									label="Outcome No.">
  									<a :href="'/#/outcome/view/' + models.employee_loan_outcome_id" target="_blank" class="fw-700">
    									{{ models.employee_loan_outcome.no }}
  									</a>
								</b-form-group>
								<b-form-group label="Amount">
									{{models.amount | currency}}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Note">
									{{models.note || ''}}
								</b-form-group>
								<b-form-group label="Receipt">
									<p v-if="models.file" class="help-text m-0">
										<a :href="models.file" target="_blank">View Receipt</a>
									</p>
								</b-form-group>
								<b-form-group label="Status">
									{{models.status_display}}
								</b-form-group>
								<b-form-group label="Created By">
									{{models.kasir.nik}} - {{models.kasir.name}}
								</b-form-group>
								<b-form-group label="Approved By">
									{{models.kabeng.nik ? models.kabeng.nik + " - " + models.kabeng.name : "-"}} 
								</b-form-group>
							</b-col>

						</b-row>
					</b-col>
				</b-row>
				
				<template #footer v-if="$route.query.format !== 'lite'">
					<template>
						<div class="d-flex justify-content-between align-items-center">
							<div>
								<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
									<i class="fa fa-arrow-left mr-2"></i>
									Back
								</button>
							</div>
							<div class="d-flex align-items-center">
								<button v-if="$store.state.permission.delete && models.status === 'waiting_approval'" type="button" @click="destroy" variant="danger" class="btn-action text-danger">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="$store.state.permission.approval && models.status === 'approve'" @click="changeStatus('void')" type="button" variant="danger" class="btn-action text-danger">
									<i class="fa fa-money mr-2"></i>
									Void
								</button>
								<button v-if="$store.state.permission.approval && models.status === 'waiting_approval'" @click="changeStatus('reject')" type="button" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-hand-paper-o mr-2"></i>
									Reject
								</button>
								<router-link v-if="$store.state.permission.update && models.status === 'waiting_approval'" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
								<b-button v-if="$store.state.permission.approval && models.status === 'waiting_approval'" @click="changeStatus('approve')" type="button" variant="success" class="btn-min-width float-right">
									<i class="fa fa-check mr-2"></i>
									Approve
								</b-button>
							</div>
						</div>
					</template>
				</template>
			</b-card>
		</div>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'ViewWalletTransaction',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					wallet: {},
					kasir: {},
					kabeng: {}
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
					_.$axios.get(`${api.wallet_transaction}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
							// Ambil data outcome jika ada employee_loan_outcome_id
                    		if (_.models.employee_loan_outcome_id) {
                    			_.$axios.get(`${api.outcome}/${_.models.employee_loan_outcome_id}`)
                        			.then(outcomeRes => {
                            			// Gunakan Vue.set agar reactive
                            			_.models = {
                                			..._.models,
                                			employee_loan_outcome: outcomeRes.data.data
                            			};
                        			});
                			}
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this<br>wallet transaction ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Wallet Transaction',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wallet_transaction}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						})).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
			},
            
			changeStatus(status) {
				const _ = this;
				let dialogContent = '';
        		let okText = 'Yes';
        		let okClass = 'btn btn-primary';

        			if (status === 'approve') {
            			// Dialog khusus untuk approve
		            	dialogContent = `
        		    	    <div class="delete-dialog-custom text-center">
                			    <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
            	        		<div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to approve this<br>wallet transaction ?</div>
        	        		</div>
    	        		`;
	            		okText = '<i class="fa fa-check"></i> Yes, Approve';
            			okClass = 'btn btn-success';
        			} else {
            			// Dialog untuk reject dan void (sama)
            			const icon = status === 'reject' ? 'fa-exclamation' : 'fa-exclamation';
            			const color = 'text-danger';
		            	dialogContent = `
        		    	    <div class="delete-dialog-custom text-center">
                			    <i class="fa ${icon} ${color} fa-5x mt-2 mb-2"></i>
            	        		<div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to ${status} this<br>wallet transaction ?</div>
        	        		</div>
    	        		`;
			            okText = status === 'reject'
        		        	? '<i class="fa fa-hand-paper-o"></i> Yes, Reject'
                			: '<i class="fa fa-hand-paper-o"></i> Yes, Void';
            			okClass = 'btn btn-danger';
        			}

        			_.$dialog.confirm(dialogContent, {
            			okText: okText,
            			okClass: okClass,
            			cancelText: 'Cancel',
            			html: true
        			})
					.then(() => {
						_.$axios.put(`${api.wallet_transaction}/change-status`, {
							wallet_transaction_id: _.models.id,
							status: status
						})
						.then(() => _.$router.push({
							name: _.config.uri
						})).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
			},
		},
	}
</script>
