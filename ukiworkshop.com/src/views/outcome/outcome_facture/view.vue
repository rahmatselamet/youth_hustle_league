<template>
	<div class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}
						<span class="badge badge-primary">{{models.no }}</span>
					</strong>
				</div>
				<ResponseAlert ref="response" />

				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Employee Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.employee_detail">
							<b-col md="6">
								<b-form-group label="Name">
									{{ models.employee_detail.nik }} - {{ models.employee_detail.name }}
								</b-form-group>
								<b-form-group label="Address">
									{{ models.employee_detail.address }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Phone">
									{{ models.employee_detail.phone }}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Outcome Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.outcomes">
							<b-col md="6">
								<b-form-group label="Outcome No">
									{{ models.outcomes.no || '-'}}
								</b-form-group>
								<b-form-group label="Date">
									{{ models.outcomes.created_at | formatDate }}
								</b-form-group>
								<b-form-group label="Status">
									{{ models.outcomes.status_display || '-' }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Outcome Purpose">
									{{models.outcomes.outcome_purpose ? models.outcomes.outcome_purpose.name : "-"}}
								</b-form-group>
								<b-form-group v-if="[11,12,13].includes(models.outcomes.outcome_purpose_id)" label="WO Number / PO Number">
  									<span v-if="models.outcomes.wo_number">{{ models.outcomes.wo_number }}</span>
  									<span v-if="[12,13].includes(models.outcomes.outcome_purpose_id) && models.outcomes.po_number">
    									/ {{ models.outcomes.po_number }}
  									</span>
  									<span v-if="!models.outcomes.wo_number && !models.outcomes.po_number">-</span>
								</b-form-group>
								<b-form-group label="Note">
									{{ models.outcomes.note || '-' }}
								</b-form-group>
							</b-col>
						</b-row>
						<div v-if="errors.has('Outcome')">
							<p class="text-danger text-center">{{ errors.first('Outcome') }}</p>
						</div>
					</b-col>
				</b-row>

				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Facture Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.outcomes">
							<b-col md="6">
								<b-form-group label="No">
									{{ models.no || '-'}}
								</b-form-group>
								<b-form-group label="Date">
									{{ models.date | formatDate }}
								</b-form-group>
								<b-form-group label="Expired At">
									{{ models.expired_at | formatDate }}
								</b-form-group>
								<b-form-group label="Status">
									{{ models.status_display || '-'}} <i v-if="models.status == 'cancel'"> - {{models.cancel_reason}}</i>
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Request Amount">
									{{ models.request_amount | currency}}
								</b-form-group>
								<b-form-group v-if="models.supplier" label="Supplier">
									{{ models.supplier.name }}
								</b-form-group>
								<b-form-group v-if="models.vendor" label="Vendor">
									{{ models.vendor.name }}
								</b-form-group>
								<b-form-group label="Note">
									{{ models.note || '-' }}
								</b-form-group>
								<b-form-group label="File">
									<p v-if="models.file" class="help-text m-0">
										<a :href="models.file" target="_blank">View File</a>
									</p>
								</b-form-group>
							</b-col>
						</b-row>
						<div v-if="errors.has('Outcome')">
							<p class="text-danger text-center">{{ errors.first('Outcome') }}</p>
						</div>
					</b-col>
				</b-row>
				
				<b-row v-if="$store.state.permission.payment || $store.state.permission.void" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Payment Information
					</b-col>
					<b-col md="10" class="py-3">
						<div v-if=models.id>
							<OutcomeFacturePayment 
								:outcome_id="models.outcome_id" 
								:outcome_facture_id="models.id"
								:status_facture="models.status"
								:request_amount="Number(models.request_amount)"
								@getById="getById" />
						</div>
					</b-col>
				</b-row>
				<template #footer v-if="$route.query.format !== 'lite'">
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div class="d-flex align-items-center">
							<template v-if="models.status === 'waiting_payment'">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="$store.state.permission.update" type="button" @click="$bvModal.show('cancelModal')" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-ban mr-2"></i>
									Cancel
								</button>
								<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
							</template>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this outcome facture?</h5>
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
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import OutcomeFacturePayment from './payment';

	export default {
		name: 'ViewOutcomeFacture',
		components: {
			ResponseAlert,
			OutcomeFacturePayment
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					outcome: {},
					employee_detail: {},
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
					_.$axios.get(`${api.outcome_facture}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this outcome facture ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Outcome Facture',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.outcome_facture}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.outcome_facture}/cancel/${_.models.id}`, {
					cancel_reason: _.models.cancel_reason,
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				});
			},
		},
	}
</script>
