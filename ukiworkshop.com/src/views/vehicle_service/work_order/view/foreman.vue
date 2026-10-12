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
					role="foreman"
					@openUnitChecklist="openUnitChecklist"
					@openFormAssignMechanics="openFormAssignMechanics"
					@completeCheckingComplaint="completeCheckingComplaint"
					@openModalActionProgress="openModalActionProgress"
					@addRequest="addRequest"
					@editRequest="editRequest"
					@deleteRequest="deleteRequest"
					@reOpenMechanic="reOpenMechanic"
					@getById="getById"/>
				<template #footer>
					<div class="d-flex justify-content-between align-items-center wo-view-footer">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div>
							<a v-if="['on_progress','checking_karu','checking_sa'].includes(models.status)" href="javascript:void(0);" @click="openUnitChecklist()" title="Unit Checklist" class="btn btn-success float-right" 
								:disabled="models.status_unit_checklist === 'done'" :style="models.status_unit_checklist === 'done' ? 'pointer-events: none; opacity: 0.6;' : ''">
								<i class="fa fa-file-text mr-2"></i>
								Checklist
							</a>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<b-modal id="assignModal" size="xl" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="assignMechanics">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('assignModal')"></i>
                    <h5 class="mb-4">Assign Mechanic</h5>
					<div  class="mb-4" v-if="masters.selected_service.service_detail">
						<p class="m-0 fw-700">{{ masters.selected_service.service_detail.service_name }}</p>
						Time Service: <b>{{ masters.selected_service.service_detail.service_time }} Hours</b><br>
						Price : <b>{{ masters.selected_service.service_detail.price | currency }}</b><br>
					</div>
					<ResponseAlert ref="response" />
                    <b-row>
                        <b-col md="12" class="mb-2">
							<table class="table b-table table-striped">
								<thead>
									<tr>
										<th width="40%">Mechanic</th>
										<th width="40%">Stall</th>
										<th class="text-center" width="20%">Action</th>
									</tr>
								</thead>
								<tbody>
									<template v-if="masters.selected_service.mechanics.length > 0">
										<tr v-for="(v,k) in masters.selected_service.mechanics" :key="k">
											<td>
												<select v-model="v.mechanic_id" required class="form-control"
													:disabled="v.status && v.status !== 'waiting_queue'">
													<option value="">Select Mechanic</option>
													<option v-for="(v,i) in masters.mechanics" :value="v.id" :key="i">
														{{v.nik}} - {{v.name}} {{v.queue ? ' - Queue: ' + v.queue : ''}}
													</option>
												</select>
											</td>
											<td>
												<select v-model="v.stall_id" class="form-control"
            										:disabled="v.status && v.status !== 'waiting_queue'">
													<option value="">Select Stall</option>
													<option v-for="(v,i) in masters.stalls" :value="v.id" :key="i">
														{{v.name}} {{v.queue ? ' - Queue: ' + v.queue : ''}}
													</option>
												</select>
											</td>
											<td align="center">
												<a class="btn btn-success btn-sm my-1" v-if="(k+1) == masters.selected_service.mechanics.length" href="javascript:void(0)" @click="addMechanic">
													<i class="fa fa-plus"></i>
												</a>
												<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="masters.selected_service.mechanics.splice(k, 1)">
													<i class="fa fa-trash"></i>
												</a>
											</td>
										</tr>
									</template>
									<tr v-else>
										<td colspan="3" align="center">
											<a href="javascript:void(0);" @click="addMechanic" class="btn btn-success btn-sm">
												<i class="fa fa-plus mr-2"></i>
												Mechanic
											</a>
										</td>
									</tr>
								</tbody>
							</table>
							<div class="d-flex justify-content-between align-items-center">
								<div>
									<button type="button" @click="$bvModal.hide('assignModal')" variant="default" class="btn-action text-muted">
										Cancel
									</button>
								</div>
								<div>
									<b-button v-if="masters.selected_service.mechanics.length" type="submit" variant="primary" class="btn-min-width float-right">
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
		<b-modal id="unitChecklistModal" size="xl" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="saveUnitChecklist">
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
										<label class="checkbox-inline no-padding">
											<input type="checkbox" v-model="v.is_need_repair" :true-value="true" :false-value="false">
											Need Repair? 
										</label>
										<textarea class="form-control" required v-model="v.result">
										</textarea>
									</template>
									<b-row v-else>
										<b-col md="4" v-for="(c,ck) in v.childs" :key="ck" >
											<b-form-group :label="c.name">
												<label class="checkbox-inline no-padding">
													<input type="checkbox" v-model="c.is_need_repair" :true-value="true" :false-value="false">
													Need Repair? 
												</label>
												<b-form-input required v-model="c.result">
												</b-form-input>
											</b-form-group>
										</b-col>
									</b-row>
								</b-col>
							</b-row>
							<div v-if="unitChecklistError" class="alert alert-danger mb-2">
                        		{{ unitChecklistError }}
                    		</div>
							
							<div class="d-flex justify-content-between align-items-center">
								<div>
									<button type="button" @click="$bvModal.hide('unitChecklistModal')" variant="default" class="btn-action text-muted">
										Cancel
									</button>
								</div>
								<div>
									<div class="d-flex align-items-center">
										<button type="button" variant="success" class="btn-action text-success float-right mr-2" @click="fillAllChecklistOK">
											<i class="fa fa-check mr-1"></i>
											Is this all good ?
										</button>
										<b-button type="submit" variant="primary" class="btn-min-width float-right">
											<i class="fa fa-save mr-2"></i>
											Save
										</b-button>
									</div>
								</div>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="ChecklistProgressModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="handleSubmit">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('ChecklistProgressModal')"></i>
                    <h5 class="mb-4">Are you sure progress is complete?</h5>
					<b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Add Note to Customer">
								<textarea 
    								class="form-control" 
    								required 
    								rows="4" 
    								v-model="masters.selected_assigment.advice"
    								@input="validateAdvice"
									:placeholder="`tuliskan saran perbaikan / detail perbaikan\ncontoh :\n- yang diganti bearing depan kiri\n- bearing depan kanan sudah gejala`"
									style="resize: none; height: 150px;"
  								></textarea>
  								<small v-if="noteError" class="text-danger">{{ noteError }}</small>
							</b-form-group>
							<div class="d-flex justify-content-between align-items-center">
								<button type="button" @click="$bvModal.hide('ChecklistProgressModal')" variant="default" class="btn-action text-muted">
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
		<b-modal id="editRequestModal" size="md" hide-footer hide-header>
    		<form class="form-horizontal" @submit.prevent="saveEditRequest">
        		<b-card class="position-relative">
            		<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('editRequestModal')"></i>
            		<h5 class="mb-4">Edit Request</h5>
            		<ResponseAlert ref="response" />
            		<b-row>
                		<b-col md="12" class="mb-2">
                    		<b-form-group label="Type">
								<div class="col-sm-12 no-padding">
									<label class="radio-inline no-padding">
										<input type="radio" v-model="wo_request.type" value="Service">
										<span>Service</span>	
									</label>
									<label class="radio-inline">
										<input type="radio" v-model="wo_request.type" value="Part">
										<span>Part</span>
									</label>
								</div>
							</b-form-group>
                    		<b-form-group label="Request">
                        		<textarea class="form-control" style="height: 150px;" v-model="wo_request.request" required></textarea>
                    		</b-form-group>
                    		<b-form-group label="Image">
                        		<input type="file" class="form-control" @change="storeImage"/>
                        		<div v-if="wo_request.image && typeof wo_request.image === 'string'"></div>
                    		</b-form-group>
                    		<div class="d-flex justify-content-between align-items-center">
								<div>
									<button type="button" @click="$bvModal.hide('editRequestModal')" variant="default" class="btn-action text-muted">
										Cancel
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
		<b-modal id="requestModal" size="xl" hide-footer hide-header modal-class="modal-superwide">
    		<form class="form-horizontal" @submit.prevent="saveRequests">
        		<b-card class="position-relative">
            		<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('requestModal')"></i>
            		<h5 class="mb-4">Add Request</h5>
            		<ResponseAlert ref="response" />
            		<b-row>
                		<b-col md="12" class="mb-2">
                    		<div class="table-responsive">
                        		<table class="table b-table table-striped">
                            		<thead>
                                		<tr>
                                    		<th width="12%">Type</th>
                                    		<th width="42%">Request</th>
                                    		<th width="18%">Image</th>
                                    		<th class="text-center" width="8%">Action</th>
                                		</tr>
                            		</thead>
                            		<tbody>
                                		<tr v-for="(row, idx) in requestRows" :key="idx">
                                    		<td>
                                        		<select v-model="row.type" class="form-control" required>
                                            		<option value="Service">Service</option>
                                            		<option value="Part">Part</option>
                                        		</select>
                                    		</td>
                                    		<td>
                                        		<textarea v-model="row.request" class="form-control" required></textarea>
                                    		</td>
                                    		<td>
                                        		<input type="file" class="form-control" @change="onFileChange($event, idx)" />
                                    		</td>
                                    		<td align="center">
												<button
													v-if="idx === requestRows.length - 1"
													type="button"
													class="btn btn-success btn-sm"
													@click="addRow"
												>
													<i class="fa fa-plus"></i>
												</button>
												<button
        											v-if="requestRows.length > 1"
        											type="button"
        											class="btn btn-danger btn-sm"
        											@click="removeRow(idx)"
    											>
        											<i class="fa fa-trash"></i>
    											</button>
											</td>
                                		</tr>
                            		</tbody>
                        		</table>
                    		</div>
                    		<div class="d-flex justify-content-between align-items-center">
								<div>
									<button type="button" @click="$bvModal.hide('requestModal')" variant="default" class="btn-action text-muted">
										Cancel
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
	import api from '@/utils/api.js';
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
					assignments: []
				},
				wo_request: {
					id: 0,
					work_order_id: this.$route.params.id,
					type: "Service",
					request: "",
					image: ""
				},
				masters: {
					selected_service: {
						mechanics: []
					},
					selected_assigment:{
						id: 0,
						advice: ""
					},
					stalls: [],
					mechanics: [],
					unit_checklists: [],
				},
				FormData: new FormData(),
				unitChecklistError: '',
				requestRows: [
            		{ type: "Service", request: "", image: null, imagePreview: null }
        		],
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getStalls();
			_.getMechanics();
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.wo}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data;
							_.models.services.forEach((v) => {
								v.mechanics = v.mechanics ? v.mechanics : [];
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getStalls(){
				const _ = this;
				_.$axios
				.get(`${api.stall}`, {
					params: {
						status: 'active',
						branch_id: this.$cookies.get('branchId'),
						orderby: 'name',
						sort: 'asc',
						include_list_queue: true,
					}
				})
				.then(res => {
        			// Sort stalls by name (natural order)
        			_.masters.stalls = res.data.data.data.sort((a, b) => {
            			// Ambil angka di nama, jika ada
            			const nameA = a.name.match(/\d+/) ? parseInt(a.name.match(/\d+/)[0]) : a.name;
            			const nameB = b.name.match(/\d+/) ? parseInt(b.name.match(/\d+/)[0]) : b.name;
            			// Jika angka, urutkan angka, jika bukan, urutkan string
            			if (typeof nameA === 'number' && typeof nameB === 'number') {
                			return nameA - nameB;
            			}
            			return a.name.localeCompare(b.name, undefined, { numeric: true, sensitivity: 'base' });
        			});
    			});
			},
			getMechanics(){
				const _ = this;
				_.$axios
				.get(`${api.user}`, {
					params: {
						role_id: 7,
						branch_id: this.$cookies.get('branchId'),
						status: "active",
						orderby: 'id',
						sort: 'asc',
						include_list_queue: true,
					}
				})
				.then(res => _.masters.mechanics = res.data.data.data);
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
			openFormAssignMechanics(service){
				const _ = this;
				_.masters.selected_service = JSON.parse(JSON.stringify(service));
				_.$bvModal.show('assignModal');
			},
			saveUnitChecklist() {
				const _ = this;
				_.unitChecklistError = ''; // Reset error
				_.$axios.post(`${api.wo}/unit-checklist/${_.$route.params.id}`, { unit_checklists : _.masters.unit_checklists })
				.then((resp) => {
					_.$refs.response.setResponse(resp.data.data.message, 'success');
					_.getById();
					_.$bvModal.hide('unitChecklistModal');
				})
				.catch((error) => {
					var msg = 'Failed to save checklist';
					if (error.response && error.response.data && error.response.data.message) {
						msg = error.response.data.message;
					}
					_.unitChecklistError = msg; // Set error ke variable
				});
			},
			addMechanic(){
				this.masters.selected_service.mechanics.push({
					id: 0,
					mechanic_id: "",
					stall_id: "",
				});
			},
			assignMechanics() {
				const _ = this;
				// check duplicate mechanics
				let error = '';
				const uniqueMechanics = new Set(_.masters.selected_service.mechanics.map(v => v.mechanic_id));
				if (uniqueMechanics.size < _.masters.selected_service.mechanics.length) {
					error = 'duplicates mechanic';
				}

				if(!error){
					const models = {
						work_order_id: _.$route.params.id,
						assigments: []
					};
					_.masters.selected_service.mechanics.forEach((v) => {
						models.assigments.push({
							"id": v.id,
							"work_order_service_id": _.masters.selected_service.id,
							"mechanic_id": v.mechanic_id,
							"stall_id": v.stall_id
						});
					});
					_.$axios.post(`${api.wo}/assign-mechanics`, models)
					.then((resp) => {
						_.$refs.response.setResponse(resp.data.data.message, 'success');
						_.getById();
						_.$bvModal.hide('assignModal');
					})
				} else {
					_.$refs.response.setResponse(error, 'danger');
				}
			},
			openModalActionProgress(assignment_id){
				const _ = this;
				_.masters.selected_assigment = {
					id: assignment_id,
					advice: ""
				};
				_.$bvModal.show('ChecklistProgressModal');
			},
			completeProgress() {
				const _ = this;
				// let error = '';
				// if(_.models.parts.length > 0 && !_.models.files){
				// 	error = 'You need to upload used part image first';
				// }
				// if(!error){
					const models = {
						work_order_id: _.$route.params.id,
						work_order_assignment_id: _.masters.selected_assigment.id,
						advice: _.masters.selected_assigment.advice
					};
					_.$axios.post(`${api.wo}/complete-progress`, models)
						.then(() => {
							_.getById();
							_.$bvModal.hide('ChecklistProgressModal');
						});
				// } else {
				// 	alert(error);
				// 	window.scrollTo(0,0);
				// }
			},
			validateAdvice() {
    			const _ = this;
    			if (_.masters.selected_assigment.advice.length < 20) {
        			_.noteError = 'must be at least 20 characters';
    			} else {
        			_.noteError = '';
    			}
			},

			handleSubmit() {
    			const _ = this;
    			_.validateAdvice(); // Panggil validasi dulu
    			if (_.noteError) {
        			// Ada error, jangan lanjut
        			return;
    			}
    			_.completeProgress();
			},
			completeCheckingComplaint(complaintId) {
				const _ = this;
				// let error = '';
				// if(_.models.parts.length > 0 && !_.models.files){
				// 	error = 'You need to upload used part image first';
				// }
				// if(!error){
					_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to complete this complaint ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-check"></i> Yes, Complete',
                        okClass: 'btn btn-success',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						const models = {
							work_order_id: _.$route.params.id,
							work_order_complaint_id: complaintId,
						};
						_.$axios.post(`${api.wo}/complete-complaint`, models)
						.then(() => {
							_.getById();
						}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
				// } else {
				// 	alert(error);
				// 	window.scrollTo(0,0);
				// }
			},
			addRequest(){
				this.requestRows = [
            		{ type: "Service", request: "", image: null, imagePreview: null }
        		];
        		this.$bvModal.show('requestModal');
    		},
			addRow() {
        		this.requestRows.push({ type: "Service", request: "", image: null, imagePreview: null });
    		},
    		removeRow(idx) {
        		this.requestRows.splice(idx, 1);
    		},
			onFileChange(event, idx) {
        		const file = event.target.files[0];
        		if (file) {
            		this.$set(this.requestRows[idx], 'image', file);
            		this.$set(this.requestRows[idx], 'imagePreview', URL.createObjectURL(file));
        		}
    		},
			storeImage(event) {
				this.wo_request.image = event.target.files[0];
			},
			editRequest(data){
    			this.wo_request = {
        			id: data.id,
        			work_order_id: this.$route.params.id,
        			type: data.type,
        			request: data.request,
        			image: data.image
    			};
    			this.$bvModal.show('editRequestModal');
			},
			async saveRequests() {
    			// Validasi
    			for (const row of this.requestRows) {
        			if (!row.type || !row.request) {
            			alert('Type and Request are required');
            			return;
        			}
    			}
    			// Kirim FormData array
    			const formData = new FormData();
    			this.requestRows.forEach((row, idx) => {
        			formData.append(`requests[${idx}][work_order_id]`, this.$route.params.id);
        			formData.append(`requests[${idx}][type]`, row.type);
        			formData.append(`requests[${idx}][request]`, row.request);
        			if (row.image) {
            			formData.append(`requests[${idx}][image]`, row.image);
        			}
					// Tambahkan menu dan branch_id
        			formData.append(`requests[${idx}][menu]`, 'wo_request');
        			formData.append(`requests[${idx}][branch_id]`, this.$cookies.get('branchId'));
    			});
    			try {
        			await this.$axios.post(`${api.wo_request}`, formData);
        			this.getById();
        			this.$bvModal.hide('requestModal');
    			} catch (e) {
        			alert('Failed to save requests');
    			}
			},
			async saveEditRequest() {
    			// Validasi
    			if (!this.wo_request.type || !this.wo_request.request) {
        			alert('Type and Request are required');
        			return;
    			}
    			const formData = new FormData();
    			formData.append('work_order_id', this.wo_request.work_order_id);
    			formData.append('type', this.wo_request.type);
    			formData.append('request', this.wo_request.request);
    			if (this.wo_request.image && typeof this.wo_request.image !== 'string') {
        			formData.append('image', this.wo_request.image);
					// Kirim menu dan branch_id
        			formData.append('menu', 'wo_request');
        			formData.append('branch_id', this.$cookies.get('branchId'));
        			// Kirim path file lama jika ada
        			if (typeof this.wo_request.image === 'string' && this.wo_request.image.startsWith('http')) {
            			const oldFile = this.wo_request.image.replace(/^.*\/storage\//, '');
            			formData.append('old_file', oldFile);
        			}
    			}
    			try {
        			await this.$axios.post(`${api.wo_request}/${this.wo_request.id}`, formData);
        			this.getById();
        			this.$bvModal.hide('editRequestModal');
    			} catch (e) {
        			alert('Failed to update request');
    			}
			},
			deleteRequest(id) {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this request ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Yes, Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wo_request}/${id}`)
						.then(() => {
							_.getById();
						});
					});
			},
			reOpenMechanic(assigment_id){
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to reopen this mechanic ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-reply"></i> Yes, Reopen',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.post(`${api.wo}/reopen_mechanic`,{
							assigment_id: assigment_id,
							work_order_id: _.models.id
						})
						.then(() => {
							_.getById();
						});
					});
			},
			fillAllChecklistOK() {
        		// Loop parent
        		this.masters.unit_checklists.forEach((v) => {
					if (v.id === 50 || v.id === 26) return;
            		v.result = "OK";
            		v.is_need_repair = false;
            		// Loop child jika ada
            		if (Array.isArray(v.childs) && v.childs.length) {
                		v.childs.forEach((c) => {
							if (c.id === 50 || v.id === 26) return;
                    		c.result = "OK";
                    		c.is_need_repair = false;
                		});
            		}
        		});
				this.$forceUpdate();
    		},
		},
	}
</script>
