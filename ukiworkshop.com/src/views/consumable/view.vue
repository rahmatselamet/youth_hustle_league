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
				<b-row>
					<b-col md="12" class="mb-2">
						<div class="d-flex align-items-center">
							<div class="input-group align-items-center">
								<div class="group-item">
									<p class="input-title">Date</p>
									<p>{{models.date | formatDate}}</p>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Employee Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row v-if="models.employee_detail">
							<b-col md="6">
								<b-form-group label="Employee Name">
									{{ models.employee_detail.nik }} - {{ models.employee_detail.name }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Email">
									{{ models.employee_detail.email || '-' }}
								</b-form-group>
							</b-col>
							
							<b-col md="6">
								<b-form-group label="Phone">
									{{ models.employee_detail.phone || '-' }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Address">
									{{ models.employee_detail.address }}<br>
									<template v-if="models.employee_detail.city && models.employee_detail.province">
										{{ models.employee_detail.city.name }} {{ models.employee_detail.province.name }}
									</template>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>

				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Consumable Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group v-if="models.purpose_consumable" label="Purpose Consumable">
									{{ models.purpose_consumable.name }}
								</b-form-group>
								<b-form-group label="Note">
									{{ models.note || '-' }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Partman">
									{{ models.partman ? (models.partman.nik +" - "+ models.partman.name) : "-"}}
								</b-form-group>
								<b-form-group label="Workshop Head">
									{{ models.kabeng.nik ? (models.kabeng.nik +" - "+ models.kabeng.name) : "-"}}
								</b-form-group>
								<b-form-group label="Status">
									{{ models.status_display}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Part Information
					</b-col>
					<b-col md="9" class="py-3">
						<table class="table b-table table-striped">
							<thead>
								<tr>
									<th width="35%">Part</th>
									<th class="text-right" width="15%">Qty</th>
									<th class="text-right" width="15%">Price</th>
									<th class="text-right" width="15%">Total</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.consumable_items.length > 0">
									<tr v-for="(v,k) in models.consumable_items" :key="k">
										<td>
											<template v-if="v.part_detail">
												<p class="m-0 fw-700">{{ v.part_detail.barcode }}</p>
												<p class="m-0">{{ v.part_detail.part_name }}</p>
											</template>
										</td>
										<td align="right">
											{{ v.qty }}
										</td>
										<td align="right">
											<template v-if="v.part_detail">
												{{ v.part_detail.price | currency }}
											</template>
										</td>
										<td align="right">
											<template v-if="v.part_detail">
												{{ (v.part_detail.price * v.qty) | currency}}
											</template>
										</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="4" align="center">
										No Data Available
									</td>
								</tr>
							</tbody>
						</table>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="9" class="py-3">
						<template v-if="models.grand_total">
							<div class="d-flex">
								<label class="w-25 fw-700">Grand Total:</label>
								<p class="w-75 fw-700 m-0">{{models.grand_total | currency}}</p>
							</div>
						</template>
					</b-col>
				</b-row>
				<template #footer>
					<template>
						<div class="d-flex justify-content-between align-items-center">
							<div>
								<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
									<i class="fa fa-arrow-left mr-2"></i>
									Back
								</button>
							</div>
							<div class="d-flex align-items-center">
								<button v-if="$store.state.permission.delete && models.status === 'review_kabeng'" type="button" @click="destroy" class="btn-action text-danger">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="$store.state.permission.approval && models.status === 'approve'" @click="changeStatus('void')" title="Void" class="btn-action text-danger">
									<i class="fa fa-money mr-2"></i>
									Void
								</button>
								<button type="button" v-if="$store.state.permission.approval && models.status === 'review_kabeng'" @click="changeStatus('reject')" class="btn-action text-danger mr-2">
									<i class="fa fa-hand-paper-o mr-2"></i>
									Reject
								</button>
								<router-link v-if="$store.state.permission.update && models.status === 'review_kabeng'" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
								<b-button v-if="$store.state.permission.approval && models.status === 'review_kabeng'" @click="changeStatus('approve')" variant="success" title="Approve" class="btn-min-width float-right">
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
		name: 'ViewConsumable',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					employee_detail: {},
					consumable_items: [],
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
					_.$axios.get(`${api.consumable}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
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
            	        		<div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to approve this consumable ?</div>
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
            	        		<div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to ${status} this consumable?</div>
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
						_.$axios.post(`${api.consumable}/change-status`, {
							consumable_id: _.models.id,
							status: status
						})
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this consumable ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep consumable',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.consumable}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						})).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
			},
		},
	}
</script>