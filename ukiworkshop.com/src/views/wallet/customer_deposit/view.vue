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
						Customer Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row v-if="models.customer">
							<b-col md="6">
								<b-form-group label="Name">
									{{ models.customer.name }}
								</b-form-group>
								<b-form-group label="Address">
									{{ models.customer.address }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Phone">
									{{ models.customer.phone }}
								</b-form-group>
								<b-form-group label="Total Deposit">
									{{ models.customer.total_deposit | currency }}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0" v-if="models.customer && models.customer.customer_type_id == 7">
    				<b-col md="3" class="py-3 title-section">
        				Additional Information
    				</b-col>
    				<b-col md="9" class="py-3">
        				<b-row>
            				<b-col md="6">
                				<b-form-group label="Cust. Name">
                    				{{ models.cust_name || '-' }}
                				</b-form-group>
            				</b-col>
            				<b-col md="6">
                				<b-form-group label="Contact">
                    				{{ models.cust_contact || '-' }}
                				</b-form-group>
            				</b-col>
        				</b-row>
    				</b-col>
				</b-row>
				<b-row v-if="models.items && models.items.length" class="row-section mx-0">
  					<b-col md="3" class="py-3 title-section">
    					Order Part Information
  					</b-col>
  					<b-col md="9" class="py-3">
    					<table class="table b-table table-striped">
    						<thead>
        						<tr>
            						<th width="25%">Part</th>
            						<th class="text-right" width="10%">Qty</th>
            						<th class="text-right" width="15%">Price</th>
            						<th class="text-right" width="15%">Total</th>
            						<th class="text-right" width="15%">Available Stock</th> <!-- Tambahkan ini -->
        						</tr>
    						</thead>
    						<tbody>
        						<template v-if="models.items && models.items.length > 0">
    								<tr v-for="(v,k) in models.items" :key="k">
        								<td>
            								<div>
                								<p class="m-0 fw-700">{{ v.part_detail ? v.part_detail.code : '-' }}</p>
                								<p class="m-0">{{ v.part_detail ? v.part_detail.part_name : '-' }}</p>
                								<!-- <p class="m-0">Stock : {{ v.part_detail && v.part_detail.stock !== undefined ? v.part_detail.stock : '-' }}</p> -->
            								</div>
        								</td>
        								<td align="right">{{ v.qty }}</td>
        								<td align="right">{{ v.price | currency }}</td>
        								<td align="right">{{ (v.price * v.qty) | currency }}</td>
        								<td align="right">
            								<span
                								:class="{
                    								'badge badge-success': v.available_stock === 'ready stock',
                    								'badge badge-warning': v.available_stock === 'limited stock',
                    								'badge badge-danger': v.available_stock === 'out of stock'
                								}"
            								>
                								{{ v.available_stock }}
            								</span>
        								</td>
    								</tr>
								</template>
								<tr v-else>
    								<td colspan="5" align="center">No Data Available</td>
								</tr>
    						</tbody>
						</table>
  					</b-col>
				</b-row>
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
								<b-form-group v-if="models.wallet" label="Wallet">
									{{ models.wallet.name || "-" }}
									<template v-if="models.wallet.type === 'cashless'">
										<br> {{models.wallet.bank_name}} {{models.wallet.account_number}} a/n {{models.wallet.account_name}}
									</template>
								</b-form-group>
								<b-form-group label="Amount">
									{{models.amount | currency}}
								</b-form-group>
								<b-form-group label="Used Status">
        							{{models.used_status}}
    							</b-form-group>
    							<b-form-group label="Remaining Amount">
        							{{models.remaining_amount | currency}}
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
				<b-row v-if="models.refunds && models.refunds.length" class="row-section mx-0">
  					<b-col md="3" class="py-3 title-section">
    					Refund History
  					</b-col>
  					<b-col md="9" class="py-3">
    					<table class="table b-table table-striped">
  							<thead>
    							<tr>
      								<th class="text-center" width="10%">Date</th>
      								<th class="text-center" width="10%">Amount</th>
      								<th class="text-left" width="15%">Wallet</th>
      								<th class="text-left" width="20%">Note</th>
	  								<th class="text-center" width="8%">File</th>
      								<th class="text-center" width="10%">Status</th>
      								<th class="text-center" width="25%" v-if="showRefundActionColumn">Action</th>
    							</tr>
  							</thead>
  							<tbody>
    							<tr v-for="r in models.refunds" :key="r.id">
      								<td align="center">{{ r.created_at | formatDate }}</td>
      								<td align="center">{{ r.amount | currency }}</td>
      								<td align="left">{{ r.wallet ? r.wallet.name : '-' }}</td>
      								<td align="left">{{ r.note }}</td>
	  								<td align="center">
        								<a v-if="r.file" :href="getRefundFileUrl(r.file)" target="_blank"><i class="fa fa-file text-muted mr-1"></i>View</a>
      								</td>
      								<td align="center">
        								<span>{{ r.status }}</span>
      								</td>
      								<td align="center" v-if="showRefundActionColumn">
        								<template v-if="$store.state.permission.approval && r.status === 'waiting_approval'">
											<button class="btn-action text-danger" size="sm" variant="danger" @click="rejectRefund(r.id)">
												<i class="fa fa-hand-paper-o mr-2"></i>
												Reject
											</button>
          									<b-button size="sm" variant="success" @click="approveRefund(r.id)">
												<i class="fa fa-check mr-2"></i>
												Approve
											</b-button>
        								</template>
      								</td>
    							</tr>
  							</tbody>
						</table>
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
								<button v-if="$store.state.permission.delete && models.status === 'waiting_approval' && !isTransferDeposit" type="button" @click="destroy" class="btn-action btn-min-width text-danger">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="$store.state.permission.approval && models.status === 'approve' && models.used_status !== 'Completely Used'" @click="changeStatus('void')" type="button" class="btn-action btn-min-width text-danger">
									<i class="fa fa-money mr-2"></i>
									Void
								</button>
								<button v-if="$store.state.permission.approval && models.status === 'waiting_approval'" @click="changeStatus('reject')" type="button" class="btn-action btn-min-width text-danger mr-2">
									<i class="fa fa-hand-paper-o mr-2"></i>
									<span v-if="isTransferDeposit">Reject Transfer</span>
    								<span v-else>Reject</span>
								</button>
								<button
        							v-if="$store.state.permission.update && models.status === 'approve' && models.used_status === 'Partially Used' && models.remaining_amount > 0"
        							class="btn-action btn-min-width text-danger"
        							@click="showRefundModal = true"
      							>
									<i class="fa fa-reply mr-2"></i>
        							Refund
      							</button>
								<button
            						v-if="$store.state.permission.update && models.used_status === 'Unused' && (models.status === 'approve')"
        		    				class="btn-action text-tinfo"
            						@click="showTransferModal = true"
        						>
									<i class="fa fa-exchange mr-2"></i>
            						Transfer
        						</button>
								<router-link v-if="$store.state.permission.update && models.status === 'waiting_approval' && !isTransferDeposit" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
								<b-button v-if="$store.state.permission.approval && models.status === 'waiting_approval'" @click="changeStatus('approve')" type="button" variant="success" class="btn-min-width">
									<i class="fa fa-check mr-2"></i>
									<span v-if="isTransferDeposit">Approve Transfer</span>
    								<span v-else>Approve</span>
								</b-button>
								<button v-if="models.status !== 'reject' && models.status !== 'void'" type="button" @click="printCD" class="btn btn-dark-blue">
									<i class="fa fa-print"></i>
								</button>
							</div>
						</div>
					</template>
				</template>
			</b-card>
			<b-modal v-model="showPartmanModal" title="Assign Task to Partman" hide-footer no-close-on-backdrop>
            	<div>
                	<p>Parts out of stock:</p>
                	<ul>
                    	<li v-for="(p, idx) in outOfStockParts" :key="idx">
                        	<b>{{p.code}}</b> - {{p.name}} (Qty: {{p.qty}})
                    	</li>
                	</ul>
                	<b-form-group label="Select Partman">
  						<b-form-select v-model="selectedPartman">
    						<option value="">-- Select Partman --</option>
    						<option v-for="u in partmanList" :key="u.id" :value="u.id">
      							{{ u.nik ? u.nik + ' - ' : '' }}{{ u.name }}
    						</option>
  						</b-form-select>
					</b-form-group>
					<div class="d-flex justify-content-between align-items-center">
						<button class="btn-action text-muted" @click="showPartmanModal = false">Don't Send</button>
                		<b-button variant="success" @click="sendPersonalTask">
							<i class="fa fa-paper-plane mr-2"></i>
							Send Task
						</b-button>
					</div>
            	</div>
        	</b-modal>
			<b-modal v-model="showTransferModal" title="Transfer Deposit" hide-footer>
    			<div>
        			<b-form-group label="Target Customer">
            			<CustomerModal ref="customer_modal_transfer" @selectCustomer="selectTargetCustomer"/>
            			<div v-if="targetCustomer">
                			<b>{{targetCustomer.name}}</b><br>
                			{{targetCustomer.phone}}
            			</div>
            			<b-button class="mt-2"variant="secondary" @click="$refs.customer_modal_transfer.show('target_customer')"><i class="fa fa-search mr-2" /> Search Customer</b-button>
        			</b-form-group>
        			<b-form-group label="Note">
            			<b-form-textarea v-model="transferNote"></b-form-textarea>
        			</b-form-group>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button class="btn-action text-muted" @click="showTransferModal = false">
								Cancel
							</button>
						</div>
						<div>
							<b-button variant="info" class="btn-min-width" @click="transferDeposit">
								<i class="fa fa-paper-plane mr-2"></i>
								Transfer
							</b-button>
						</div>
					</div>
    			</div>
			</b-modal>
			<b-modal v-model="showRefundModal" title="Refund Deposit" hide-footer>
    			<div>
					<ResponseAlert ref="refundResponse" />
      				<b-form-group label="Refund Amount">
  						<money v-model="refundForm.amount" class="form-control" :max="models.remaining_amount" :min="1" required @input="onAmountInput"></money>
  						<small class="text-muted">Max: {{ models.remaining_amount | currency }}</small>
					</b-form-group>
      				<b-form-group label="From Wallet">
        				<b-form-select v-model="refundForm.wallet_id" :options="walletOptions" required />
      				</b-form-group>
      				<b-form-group label="Reason for Refund">
        				<b-form-textarea v-model="refundForm.note" required />
      				</b-form-group>
      				<b-form-group label="File Refund">
        				<input type="file" @change="onFileChange" required />
      				</b-form-group>
						<div class="d-flex justify-content-between align-items-center">
							<button class="btn-action text-muted" @click="showRefundModal = false">
								Cancel
							</button>
      						<b-button variant="danger" @click="submitRefund">
								<i class="fa fa-paper-plane mr-2"></i>
								Submit Refund
							</b-button>
						</div>
    			</div>
  			</b-modal>
		</div>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import CustomerModal from '@/components/modals/customer';

	export default {
		name: 'ViewCustomerDeposit',
		components: {
			ResponseAlert,
			CustomerModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					customer: {},
					wallet: {},
					kasir: {},
					kabeng: {}
				},
				outOfStockParts: [],
            	showPartmanModal: false,
            	partmanList: [],
            	selectedPartman: null,
				showTransferModal: false,
            	targetCustomer: null,
            	transferNote: '',
				showRefundModal: false,
      			refundForm: {
        			amount: '',
        			wallet_id: '',
        			note: '',
        			file: null,
      			},
      			walletOptions: [],
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getWallets();
		},
		computed: {
  			showRefundActionColumn() {
    			// Kolom action hanya muncul jika ada refund waiting_approval dan user punya permission approval
    			return this.models.refunds && this.models.refunds.some(r => r.status === 'waiting_approval') && this.$store.state.permission.approval;
  			},
			isTransferDeposit() {
        // Deposit transfer jika ada transfer_from_customer_id
        return !!this.models.transfer_from_customer_id;
    }
		},
		methods: {
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.customer_deposit}/${_.$route.params.id}`)
						.then(res => {
							_.models = res.data.data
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this deposit ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Deposit',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.customer_deposit}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						})).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					});
			},
			getDialogOkText(status, isTransfer = false) {
        		if (status === 'approve') {
            		return isTransfer
                		? `<i class="fa fa-check"></i> Yes, Approve Transfer`
                		: `<i class="fa fa-check"></i> Yes, Approve`;
		        }
        		if (status === 'reject' || status === 'void') {
            		return isTransfer
                		? `<i class="fa fa-hand-paper-o"></i> Yes, Reject Transfer`
                		: `<i class="fa fa-hand-paper-o"></i> Yes, ${status.charAt(0).toUpperCase() + status.slice(1)}`;
		        }
        		return 'Yes';
    		},
    		getDialogOkClass(status) {
    			if (status === 'reject' || status === 'void') {
        			return 'btn btn-danger';
    			}
    			return 'btn btn-primary';
			},
			async changeStatus(status) {
            	const _ = this;
				let iconColor = 'text-warning';
    			if (status === 'approve') iconColor = 'text-success';
		    	if (status === 'reject' || status === 'void') iconColor = 'text-danger';

				// Gunakan computed isTransferDeposit
    			const isTransfer = this.isTransferDeposit;

    			_.$dialog.confirm(
        			`
            			<div class="delete-dialog-custom text-center">
                			<i class="fa fa-exclamation ${iconColor} fa-5x mt-2 mb-2"></i>
                			<div class="mb-1 mt-3 font-weight-bold">
                    			Are you sure<br>you want to ${status}${isTransfer ? ' this transfer' : ' this deposit'} ?
                			</div>
            			</div>
        			`,
        			{
            			okText: _.getDialogOkText(status, isTransfer),
        		    	okButtonClass: _.getDialogOkClass(status),
		            	cancelText: 'Cancel',
            			html: true
        			})
            	.then(async () => {
                	const res = await _.$axios.put(`${api.customer_deposit}/change-status`, {
                    	customer_deposit_id: _.models.id,
                    	status: status
                	}).catch((error) => {
                    	_.$refs.response.setResponse(error.response.data.message, 'danger');
                	});
                	if (res && res.data && res.data.data) {
                    	// Jika approve dan ada part out of stock
                    	if (status === 'approve' && res.data.data.out_of_stock_parts && res.data.data.out_of_stock_parts.length) {
                        	_.outOfStockParts = res.data.data.out_of_stock_parts;
                        	// Ambil list partman di branch ini
                        	await _.getPartmanList();
                        	_.showPartmanModal = true;
                        	return; // jangan redirect dulu
                    	} else {
                        	_.$router.push({ name: _.config.uri });
                    	}
                	}
            	});
        	},
        	async getPartmanList() {
            	const _ = this;
            	// Ambil user dengan role_id 3 di branch yang sama
            	const res = await _.$axios.get(`${api.user}`, {
                	params: {
                    	branch_id: _.models.branch_id,
                    	role_id: 3,
                    	status: 'active',
                    	per_page: 'All'
                	}
            	});
            	_.partmanList = res.data.data || [];
        	},
        	async sendPersonalTask() {
            	const _ = this;
            	if (!_.selectedPartman) {
                	_.$refs.response.setResponse('Please select partman!', 'danger');
                	return;
            	}
            	// Compose note
            	let note = `Please make an Purchase Order for :\n\nNo: ${_.models.no}\nParts:\n`;
            	_.outOfStockParts.forEach(p => {
                	note += `${p.code}\n${p.name}\nQty: ${p.qty}\n\n`;
            	});
            	// Deadline +2 hari dari created_at
            	let deadline = _.models.created_at ? new Date(_.models.created_at) : new Date();
            	deadline.setDate(deadline.getDate() + 2);
            	// Kirim ke API personal-task
            	await _.$axios.post(`${api.personal_task}`, {
                	user_id: _.selectedPartman,
                	branch_id: _.models.branch_id,
                	title: 'Customer Deposit Parts',
                	note: note,
                	deadline: deadline.toISOString().slice(0, 10),
                	priority: 'very'
            	}).then(() => {
                	_.showPartmanModal = false;
                	_.$router.push({ name: _.config.uri });
            	}).catch((error) => {
                	_.$refs.response.setResponse(error.response.data.message, 'danger');
            	});
        	},
			printCD() {
				const _ = this
				window.open(_.models.print_url);
			},
			selectTargetCustomer(target, row) {
            	this.targetCustomer = row;
        	},
        	async transferDeposit() {
            	if (!this.targetCustomer) {
                	this.$refs.response.setResponse('Please select target customer!', 'danger');
                	return;
            	}
            	try {
                	const res = await this.$axios.post(`${api.customer_deposit}/transfer`, {
                    	customer_deposit_id: this.models.id,
                    	target_customer_id: this.targetCustomer.id,
                    	note: this.transferNote,
                	});
                	this.$refs.response.setResponse(res.data.message, 'success');
                	this.showTransferModal = false;
                	this.getById(); // refresh data
            	} catch (error) {
                	this.$refs.response.setResponse(error.response.data.message, 'danger');
            	}
        	},
			getWallets() {
      			const _ = this;
      			_.$axios.get(`${api.wallet}`, {
        			params: { branch_id: _.models.branch_id || _.getBranchId(), per_page: 'All' }
      			}).then(res => {
        			_.walletOptions = res.data.data.map(w => ({ value: w.id, text: w.name }));
      			});
    		},
    		onFileChange(e) {
      			this.refundForm.file = e.target.files[0];
    		},
    		async submitRefund() {
      			const _ = this;
      			if (!_.refundForm.amount || !_.refundForm.wallet_id || !_.refundForm.note || !_.refundForm.file) {
        			_.$refs.refundResponse.setResponse('All fields are required !', 'danger');
        			return;
      			}
      			if (_.refundForm.amount < 1 || _.refundForm.amount > _.models.remaining_amount) {
        			_.$refs.refundResponse.setResponse('Refund amount is invalid !', 'danger');
        			return;
      			}
      			let formData = new FormData();
      			formData.append('customer_deposit_id', _.models.id);
      			formData.append('wallet_id', _.refundForm.wallet_id);
      			formData.append('amount', _.refundForm.amount);
      			formData.append('note', _.refundForm.note);
      			formData.append('file', _.refundForm.file);

				// Tambahkan menu dan branch_id agar backend simpan di folder benar
  				formData.append('menu', 'customer_deposit_refund');
  				formData.append('branch_id', _.models.branch_id);

  				// Jika ada file lama, kirim juga agar backend hapus
  				// (ambil dari refund terakhir yang status waiting_approval, jika ada)
  				const lastRefund = _.models.refunds && _.models.refunds.length
    				? _.models.refunds.find(r => r.status === 'waiting_approval')
    				: null;
  				if (lastRefund && lastRefund.file) {
    				formData.append('old_file', lastRefund.file);
				}

      			try {
        			const res = await _.$axios.post(`${api.customer_deposit}/refund`, formData, {
          			headers: { 'Content-Type': 'multipart/form-data' }
        			});
        			_.$refs.response.setResponse(res.data.message, 'success');
        			_.showRefundModal = false;
        			_.getById();
      			} catch (error) {
        			_.$refs.refundResponse.setResponse(error.response.data.message, 'danger');
      			}
    		},
    		getBranchId() {
      			return this.$cookies.get('branchId');
    		},
			onAmountInput(val) {
    			if (val > this.models.remaining_amount) {
     	 			this.refundForm.amount = this.models.remaining_amount;
    			}
    			if (val < 1) {
      				this.refundForm.amount = 1;
    			}
  			},
  			async approveRefund(refund_id) {
    			const _ = this;
    			 _.$dialog.confirm(
					`
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to approve this refund ?</div>
                        </div>
                    `,
					{
            			okText: _.getDialogOkText('approve'),
            			okButtonClass: _.getDialogOkClass('approve'),
            			cancelText: 'Cancel',
            			html: true
    				})
				.then(async () => {
      				try {
        				const res = await _.$axios.put(`${api.customer_deposit}/refund/approve`, {
          					refund_id, status: 'approve'
        				});
        				_.$refs.response.setResponse(res.data.message, 'success');
        				_.getById();
      				} catch (error) {
        				_.$refs.response.setResponse(error.response.data.message, 'danger');
      				}
    			});
  			},
  			async rejectRefund(refund_id) {
    			const _ = this;
    			 _.$dialog.confirm(
					`
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to reject this refund ?</div>
                        </div>
                    `,
					{
            			okText: _.getDialogOkText('reject'),
            			okButtonClass: _.getDialogOkClass('reject'),
			            cancelText: 'Cancel',
            			html: true
    				})
				.then(async () => {
      				try {
        				const res = await _.$axios.put(`${api.customer_deposit}/refund/approve`, {
          					refund_id, status: 'reject'
        				});
        				_.$refs.response.setResponse(res.data.message, 'success');
        				_.getById();
      				} catch (error) {
        				_.$refs.response.setResponse(error.response.data.message, 'danger');
      				}
    			});
  			},
			getRefundFileUrl(file) {
    			// Ambil base URL dari .env frontend, hapus /api/v1 di belakang
    			let baseUrl = process.env.VUE_APP_API;
    			baseUrl = baseUrl.replace(/\/api\/v1$/, '');
    			return baseUrl + '/storage/' + file;
  			},
		},
	}
</script>