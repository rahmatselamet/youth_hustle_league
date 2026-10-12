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
   					role="service_advisor"
    				@openUnitChecklist="openUnitChecklist"
    				@deleteService="deleteService"
    				@deletePart="deletePart"
    				@completeRequest="completeRequest"
    				@rejectRequest="rejectRequest"
    				@deleteWo="destroy"
    				@sendToForeman="sendtoKaru"
    				@openCloseWoModal="beforeShowCloseWoModal"
    				@openCancelModal="$bvModal.show('cancelModal')"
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
        						class="btn-min-width float-right text-white mr-2">
								<i class="fa fa-rotate-left mr-2"></i>
        						Vehicle Return
    						</b-button>
    						<button
								type="button"
								variant="danger"
       					 		v-if="models.status === 'close' && models.status_payment === 'waiting_facture' && $store.state.permission.reopen"
        						@click="reOpenWo"
		        				title="Reopen"
        						class="btn-action text-danger float-right mr-2">
								<i class="fa fa-reply mr-2"></i>
        						Reopen Work Order
    						</button>
							<button v-if="['on_progress','checking_karu','checking_sa'].includes(models.status) && models.status_payment == 'waiting_facture'" @click="$bvModal.show('cancelModal')" title="Cancel" variant="danger" class="btn-action text-danger mr-2">
								<i class="fa fa-ban mr-2"></i>
								Cancel
							</button>
							<button v-if="models.status === 'pending'" type="button" @click="destroy" variant="danger" class="btn-action text-danger mr-2">
								<i class="fa fa-trash mr-2"></i>
								Delete
							</button>
							<router-link v-if="['pending','on_progress','checking_karu','checking_sa'].includes(models.status) && !models.wo_return_number" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
								<i class="fa fa-pencil mr-2"></i>
								Edit
							</router-link>
							<b-button
		    					type="button"
    							v-if="models.status === 'checking_sa' || (models.status === 'on_progress' && models.wo_return_number)"
    							@click="beforeShowCloseWoModal"
    							variant="success"
    							class="btn-min-width float-right text-white"
							>
								<i class="fa fa-flag-checkered mr-2"></i>
    							Close Work Order
							</b-button>
							<b-button type="button" v-if="models.status === 'pending'"  @click="sendtoKaru" variant="success" class="btn-min-width float-right text-white">
								<i class="fa fa-paper-plane mr-2"></i>
								Foreman
							</b-button>
							<!-- <button v-if="models.status !== 'cancel'" @click="printWorkOrder" class="btn btn-dark-blue pull-right">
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
		<b-modal id="CloseWoModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="handleSubmit">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('CloseWoModal')"></i>
                    <h5 class="mb-4">Are you sure want to close this work order?</h5>
					<ResponseAlert ref="response" />
					<b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Current Odometer">
								{{models.odometer_in | currency}}
							</b-form-group>
							<b-form-group label="Next Odometer">
								<money class="form-control" required v-model="models.odometer_out"></money>
							</b-form-group>
							<b-form-group label="Advice from The Foreman">
    							<ul class="pl-3 mb-0">
        							<li v-for="(adv, idx) in adviceList" :key="idx">{{ adv }}</li><br>
									<li
  										v-for="(req, rIdx) in models.requests"
  										:key="'reject-'+rIdx"
  										v-if="req.status === 'reject'"
  										class="text-danger"
									>
  										<i class="fa fa-times-circle mr-1"></i>
  										<span>
    										{{ req.type }} | {{ req.request }}
  										</span>
									</li>
    							</ul>
							</b-form-group>
							<b-form-group label="Add Note to Customer">
								<textarea 
    								class="form-control" 
    								required 
    								style="height: 150px; white-space: pre-line;"
    								v-model="models.note"
    								@input="validateNote"
									:placeholder="`tuliskan saran perbaikan\ncontoh :\n- bearing depan kanan sudah gejala\n- berikutnya service berkala 70.000 km`"
  								></textarea>
  								<small v-if="noteError" class="text-danger">{{ noteError }}</small>
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center">
								<button type="button" @click="$bvModal.hide('CloseWoModal')" variant="default" class="btn-action text-muted">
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
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancelWo">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this work order?</h5>
					<b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Reason">
								<textarea required="required" class="form-control" rows="4" v-model="models.cancel_reason"></textarea>
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center">
								<button type="button" @click="$bvModal.hide('cancelModal')" variant="default" class="btn-action text-muted">
									<i class="fa fa-arrow-left mr-2"></i>
									Back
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
				FormData: new FormData(),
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
				masters: {
					unit_checklists: []
				},
				adviceList: [],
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
							_.models.odometer_out = Number(_.models.odometer_in) + 5000;

							// Tambahkan mapping selectedOutcome di setiap service OPL
							if (_.models.services && _.models.services.length) {
								_.models.services.forEach((v) => {
									if (v.outcome_number) {
										v.selectedOutcome = { no: v.outcome_number };
									} else {
										v.selectedOutcome = null;
									}
								});
							}

							// Ambil advice dari semua service, filter kosong, dan hilangkan duplikat
                        	const advices = (_.models.services || [])
                            	.map(s => s.advice && s.advice.trim() ? s.advice.trim() : null)
                            	.filter(a => a); // hanya yang tidak kosong
                        	_.adviceList = Array.from(new Set(advices)); // hilangkan duplikat
							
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this work order ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Work Order',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wo}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						})).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
			},
			sendtoKaru() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to send work order to foreman ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-paper-plane"></i> Send to Foreman',
                        okClass: 'btn btn-success',
                        cancelText: 'Keep WO',
                        html: true
                    })
					.then(async () => {
        				// Set approve semua part setelah klik Yes
        				if (_.models.parts && _.models.parts.length > 0) {
            				for (const part of _.models.parts) {
                				if (!part.cust_approve) {
                    				await _.$axios.post(`${api.wo}/work-order-part/${part.id}/cust-approve`, {
                        				cust_approve: true
                    				});
                    				part.cust_approve = true; // update di frontend juga
                				}
            				}
        				}
						// Lanjut kirim status ke foreman
						_.$axios.post(`${api.wo}/change-status/${_.models.id}`, {
							status: 'on_progress'
						})
						.then(() => _.$router.push({
							name: _.config.uri
						})).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
			},
			closeWo() {
				const _ = this;
				_.$axios.post(`${api.wo}/change-status/${_.models.id}`, {
					status: 'close',
					odometer_out: _.models.odometer_out,
					note: _.models.note,
					file: _.models.files
				})
				.then(() => {
					_.getById();
					_.$bvModal.hide('CloseWoModal');
				}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			validateNote() {
    			const _ = this;
    			if (_.models.note.length < 20) {
        			_.noteError = 'must be at least 20 characters';
    			} else {
        			_.noteError = '';
    			}
			},

			async handleSubmit() {
    			const _ = this;
    			_.validateNote(); // Panggil validasi dulu
    			if (_.noteError) {
        			// Ada error, jangan lanjut
        			return;
    			}
				const valid = await _.validateAllOutcomeSelected();
				if (!valid) return; // Batalkan proses close jika outcome belum lengkap
    			_.closeWo();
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
			deleteService(id){
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this service ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Service',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wo}/service/${id}`)
						.then(() => _.getById())
						.catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
			},
			deletePart(id){
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this part ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Part',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wo}/part/${id}`)
						.then(() => _.getById())
						.catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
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
			completeRequest(id) {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to approve this request ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-check"></i> Yes, Approve',
                        okClass: 'btn btn-success mr-3',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.put(`${api.wo_request}/done/${id}`)
						.then(() => {
							_.getById();
						});
					});
			},
			rejectRequest(id) {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to reject this request ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-hand-paper-o"></i> Yes, Reject',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.put(`${api.wo_request}/reject/${id}`)
						.then(() => {
							_.getById();
						});
					});
			},
			cancelWo(){
				const _ = this;
				_.$axios.post(`${api.wo}/cancel/${_.models.id}`,{
					cancel_reason: _.models.cancel_reason
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				});
			},
			reOpenWo() {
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
			async validateAllOutcomeSelected() {
    			const woNumber = this.models.no;
    			const allowedStatus = [
        			'waiting_approve', 'waiting_facture', 'waiting_payment', 'partial_payment', 'paid'
    			];
    			// 1. Ambil semua outcome dari API
    			const res = await this.$axios.get('/outcome', {
        			params: {
            			wo_number: woNumber,
            			per_page: 'All'
        			}
    			});
    			const allOutcomes = (res.data.data.data || res.data.data || []).filter(o => allowedStatus.includes(o.status));
    			// 2. Ambil outcome yang sudah dipilih di service OPL
    			const selectedNos = this.models.services
        			.filter(v => v.service.division_id == 201 && v.selectedOutcome && v.selectedOutcome.no)
        			.map(v => String(v.selectedOutcome.no));

    			// 3. Cari outcome yang belum dipilih
    			const missed = allOutcomes
        			.filter(o => o.outcome_purpose_id !== 11)
        			.filter(o => !selectedNos.includes(String(o.no)));
    			if (missed.length > 0) {
        			const missedList = missed.map(o => `${o.no} - ${o.note}`).join(', ');
        			this.$bvToast.toast(`Please create OPL service for : ${missedList}`, {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return false;
    			}
    			return true;
			},
			// async beforeShowCloseWoModal() {
    		// 	// Validasi OPL wajib ada outcome
    		// 	const oplServiceWithoutOutcome = this.models.services.find(
        	// 		v => v.service.division_id == 201 && (!v.selectedOutcome || !v.selectedOutcome.no)
    		// 	);
   			// 	if (oplServiceWithoutOutcome) {
        	// 		this.$bvToast.toast('Please create an outcome for OPL services.', {
           	// 			title: 'Warning',
            // 			variant: 'danger',
            // 			solid: true
        	// 		});
        	// 		return;
    		// 	}
    		// 	// Validasi lain (outcome harus sudah dipilih semua, jika ada)
    		// 	const valid = await this.validateAllOutcomeSelected();
    		// 	if (valid) {
        	// 		this.$bvModal.show('CloseWoModal');
    		// 	}
    		// 	// Jika tidak valid, warning sudah muncul dari validateAllOutcomeSelected
			// },
			async beforeShowCloseWoModal() {
    			const _ = this;
    			// Cek OPL wajib ada outcome
    			const oplServiceWithoutOutcome = _.models.services.find(
        			v => v.service.division_id == 201 && (!v.selectedOutcome || !v.selectedOutcome.no)
    			);
    			if (oplServiceWithoutOutcome) {
        			this.$bvToast.toast('Please create an outcome for OPL services.', {
            			title: 'Warning',
            			variant: 'danger',
            			solid: true
        			});
        			return;
    			}

    			// Cek Reason muncul (service harga < default_price, selain OPL)
    			// const hasReason = _.models.services.some(
    			// 	v =>
        		// 		v.service.division_id != 201 &&
        		// 		(
				//             (Number(v.service.price) < Number(v.service.default_price)) ||
            	// 			(v.reason && v.reason.trim().length > 0)
        		// 		)
				// );
				const hasReason = _.models.services.some(
    				v =>
        				v.service &&
        				v.service.division_id != 201 &&
        				(
            				Number(v.service_price || 0) < Number(v.service.price || 0) ||
            				(v.reason && v.reason.trim().length > 0)
        				)
				);
				
    			if (hasReason) {
					_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Data services are<br>listed under the database price.<br><br>Are you sure,<br>proceed to the next step ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-flag-checkered"></i> Yes, Close WO',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
        			.then(() => {
            			// lanjut validasi outcome, lalu buka modal
            				validateOutcomeAndShowModal();
        			}).catch(() => {
            			// batal, tidak buka modal
        			});
    			} else {
        			// lanjut validasi outcome, lalu buka modal
        			validateOutcomeAndShowModal();
    			}

    			// Fungsi validasi outcome dan buka modal
    			async function validateOutcomeAndShowModal() {
        			const valid = await _.validateAllOutcomeSelected();
        			if (valid) {
            			_.$bvModal.show('CloseWoModal');
        			}
        			// Jika tidak valid, warning sudah muncul dari validateAllOutcomeSelected
    			}
			},
		},
	}
</script>
