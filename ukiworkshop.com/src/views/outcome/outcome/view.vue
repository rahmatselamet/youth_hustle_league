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
						Outcome Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Date">
									{{models.created_at | formatDate}}
								</b-form-group>
								<b-form-group label="Outcome Purpose">
									{{models.outcome_purpose.name}}
								</b-form-group>
								<b-form-group v-if="['011', '012', '013'].includes(models.outcome_purpose.code)" label="WO Number">
									<span v-if="models.wo_number">
        								<button class="btn btn-primary btn-sm" @click="showWOModal(models.wo_number)">
            								{{ models.wo_number }}
        								</button>
    								</span>
    								<span v-else>-</span>
								</b-form-group>
								<!-- Fuel Consumption Calculation Info -->
								<div v-if="showFuelConsumptionInfo" class="mb-2">
    								<div class="text-muted" style="font-size:0.95em">
        								<b>Fuel Consumption Calculation :</b><br>
        								Distance : {{ fuelConsumptionInfo.distance }} km<br>
        								Visit By : {{ fuelConsumptionInfo.visitBy }}<br>
        								<span class="text-danger">Fuel Costs : {{ fuelConsumptionInfo.fuelCosts | currency }}</span>
    								</div>
								</div>
								<b-form-group v-if="['012', '013'].includes(models.outcome_purpose.code) && models.po_number" label="PO Number">
									<span v-if="models.po_number">
        								<button class="btn btn-primary btn-sm" @click="showPOModal(models.po_number)">
            								{{ models.po_number }}
        								</button>
    								</span>
    								<span v-else>-</span>
								</b-form-group>
								<template v-if="models.outcome_purpose.code === '020'">
									<b-form-group label="Tenor">
										{{models.tenor}} x Payment
									</b-form-group>
									<b-form-group label="Installment">
										{{models.installment}} | {{ models.payment_per_installment | currency }}
									</b-form-group>
									<b-form-group label="Total Payment">
										{{models.total_payment | currency}}
									</b-form-group>
								</template>
							</b-col>
							<b-col md="6">
								<b-form-group label="Note">
									{{models.note || "-"}}
								</b-form-group>
								<b-form-group label="Request Amount">
									{{models.request_amount | currency}}
									<div v-if="models.overtime_fee && models.overtime_fee > 0" class="text-muted" style="font-size:0.85em;">
      									<span>Overtime Fee :</span> {{ models.overtime_fee | currency }}
    								</div>
								</b-form-group>
								<b-form-group label="Status">
									{{models.status_display}} <i v-if="models.status == 'cancel'"> - {{models.cancel_reason}}</i>
								</b-form-group>
								<b-form-group v-if="models.outcome_purpose && models.outcome_purpose.code === '020' && models.loan_repayments && models.loan_repayments.length" label="Loan Repayment">
  									<div>
    									<div v-for="(row, idx) in models.loan_repayments" :key="row.id">
      										{{ row.date | formatDate }} | 
      										<a :href="'/#/wallet-transaction/view/' + row.id" target="_blank">
        										{{ row.no }}
      										</a> | 
      										{{ row.amount | currency }}
    									</div>
  									</div>
								</b-form-group>
							</b-col>

						</b-row>
					</b-col>
				</b-row>
				
				<b-row v-if="models.payslips && models.payslips.length" class="row-section mx-0">
  					<b-col md="3" class="py-3 title-section">
    					Payslip Information
  					</b-col>
  					<b-col md="9" class="py-3">
    					<table class="table b-table table-striped">
      						<thead>
        						<tr>
          							<th>No.</th>
          							<th>Generate At</th>
          							<th>Period</th>
          							<th>Employee</th>
          							<th>Take Home Pay</th>
        						</tr>
      						</thead>
      						<tbody>
        						<tr v-for="(row, idx) in models.payslips" :key="row.id">
          							<td>{{ row.payslip ? row.payslip.no : '-' }}</td>
          							<td>{{ row.generate_at | formatDate }}</td>
          							<td>{{ row.start_date | formatDate }} - {{ row.end_date | formatDate }}</td>
          							<td>
            							<span v-if="row.payslip && row.payslip.employee_detail">
              								{{ row.payslip.employee_detail.name }}<br>
              								{{ row.payslip.employee_detail.phone }}
            							</span>
            							<span v-else-if="row.employee">
              								{{ row.employee.name }}<br>
              								{{ row.employee.phone }}
            							</span>
          							</td>
          							<td>{{ row.take_home_pay | currency }}</td>
        						</tr>
      						</tbody>
							<tfoot v-if="models.payslips && models.payslips.length">
    							<tr>
      								<td colspan="4" class="text-right"><strong>Total</strong></td>
      								<td><strong>{{ totalTakeHomePay | currency }}</strong></td>
    							</tr>
  							</tfoot>
    					</table>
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
								<button v-if="$store.state.permission.delete && models.status == 'waiting_approve'" type="button" @click="destroy" variant="danger" class="btn-action text-danger">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="$store.state.permission.create && ['waiting_approve','reject','waiting_facture'].includes(models.status)" type="button" @click="$bvModal.show('cancelModal')" class="btn-action text-danger">
									<i class="fa fa-ban mr-2"></i>
									Cancel
								</button>
								<button v-if="$store.state.permission.approval && models.status == 'waiting_approve'" @click="changeStatus('reject')"  class="btn-action text-danger mr-2">
									<i class="fa fa-hand-paper-o mr-2"></i>
									Reject
								</button>
								<router-link v-if="$store.state.permission.update && models.status == 'waiting_approve'" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
								<b-button v-if="$store.state.permission.approval && models.status == 'waiting_approve'" type="button" @click="changeStatus('approve')"  variant="success" class="btn-min-width float-right">
									<i class="fa fa-check mr-2"></i>
									Approve
								</b-button>
								<button v-if="models.status != 'cancel' && models.status != 'reject'" type="button" @click="printOT" class="btn btn-dark-blue pull-right">
									<i class="fa fa-print"></i>
								</button>
							</div>
						</div>
					</template>
				</template>
			</b-card>
		</div>
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this outcome?</h5>
					<b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Reason">
								<textarea required="required" class="form-control" rows="4" v-model="models.cancel_reason"></textarea>
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center">
								<div>
									<button type="button" @click="$bvModal.hide('cancelModal')" variant="default" class="btn-action text-muted">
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
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="WOModal" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
			<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('WOModal')"></i>
    		<h5 class="my-4 form-subtitle">Work Order</h5>
    		<iframe v-if="wo_link" :src="wo_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>
		<b-modal id="POModal" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
			<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('POModal')"></i>
    		<h5 class="my-4 form-subtitle">Purchase Order</h5>
    		<iframe v-if="po_link" :src="po_link" width="100%" height="700" frameBorder="0"></iframe>
			</b-card>
		</b-modal>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'ViewOutcome',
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
				},
				wo_link: '',
        		po_link: '',
				fuelConsumptionInfo: null,
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		computed: {
  			totalTakeHomePay() {
    			if (!this.models.payslips) return 0;
    			return this.models.payslips.reduce((sum, row) => sum + (parseFloat(row.take_home_pay) || 0), 0);
  			},
			showFuelConsumptionInfo() {
        		return (
            		this.models &&
            		this.models.outcome_purpose &&
            		this.models.outcome_purpose.code === '011' &&
            		this.models.wo_number &&
            		this.fuelConsumptionInfo
        		);
    		},
		},
		methods: {
			printOT() {
				const _ = this
				window.open(_.models.print_url);
			},
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.outcome}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
							// Setelah data outcome didapat, cek fuel consumption jika perlu
                    		if (
                        		_.models &&
                        		_.models.outcome_purpose &&
                        		_.models.outcome_purpose.code === '011' &&
                        		_.models.wo_number
                    		) {
                        		_.fetchFuelConsumptionInfo(_.models.wo_number);
                    		} else {
                        		_.fuelConsumptionInfo = null;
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this outcome ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Outcome',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.outcome}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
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
            	        		<div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to approve this outcome ?</div>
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
            	        		<div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to ${status} this outcome ?</div>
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
						_.$axios.post(`${api.outcome}/change-status`, {
							outcome_id: _.models.id,
							status: status === 'approve'? 'waiting_facture': 'reject'
						})
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.outcome}/change-status`,{
					cancel_reason: _.models.cancel_reason,
					outcome_id: _.models.id,
					status: 'cancel'
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				});
			},
			showWOModal(woNumber) {
        		this.wo_link = `${process.env.VUE_APP_URL}/#/work-order/view/${woNumber}?format=lite`;
        		this.$bvModal.show('WOModal');
    		},
    		showPOModal(poNumber) {
        		this.po_link = `${process.env.VUE_APP_URL}/#/purchase-order/view/${poNumber}?format=lite`;
        		this.$bvModal.show('POModal');
    		},
			async fetchFuelConsumptionInfo(woNumber) {
        		try {
            		const res = await this.$axios.get(`/work-order/${woNumber}`);
            		const wo = res.data.data;
            		let stooring = wo.stooring_detail;
            		if (typeof stooring === 'string') {
                		try { stooring = JSON.parse(stooring); } catch {}
		            }
            		if (!stooring) {
                		this.fuelConsumptionInfo = null;
                		return;
		            }
        		    const distance = stooring.distance ? parseFloat(stooring.distance) : 0;
            		const branch = wo.branch || (wo.branch_detail || null);
            		const visitBy = stooring.visit_by || (branch && branch.visit_by) || 'motorcycle';
            		const fuelConsumptionMap = { motorcycle: 35, car: 10, towing: 6 };
            		const fuelConsumption = fuelConsumptionMap[visitBy] || 35;
            		const fuelCosts = ((distance * 2) / fuelConsumption) * 10000;
            		this.fuelConsumptionInfo = {
                		distance,
                		visitBy,
                		fuelConsumption,
                		fuelCosts
            		};
		        } catch (e) {
            		this.fuelConsumptionInfo = null;
		        }
    		},
		},
	}
</script>