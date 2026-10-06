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
									<p class="input-title">Recap Date</p>
									<p>{{models.date | formatDate}}</p>
								</div>
								<div class="separator">
									/
								</div>
								<div class="group-item">
									<p class="input-title">Expire Date</p>
									<p>{{models.expired_date | formatDate}}</p>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Customer Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Name">
									{{ models.name }}
								</b-form-group>
								<b-form-group label="Address">
									{{ models.address }}
								</b-form-group>
								<b-form-group label="Phone">
									{{ models.phone }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="PIC Name">
									{{ models.pic_name }}
								</b-form-group>
								<b-form-group label="PIC Phone">
									{{models.pic_phone}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Payment Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Payment Method">
									{{ models.payment_method_detail.name }}
								</b-form-group>
								<!-- Bank Transfer -->
								<template v-if="models.payment_method_detail.code === '02'">
									<b-form-group label="Bank Name">
										{{models.payment_detail.bank_name}}
									</b-form-group>
								</template>
							</b-col>
							<b-col md="6">
								<!-- Bank Transfer -->
								<template v-if="models.payment_method_detail.code === '02'">
									<b-form-group label="Account Number">
										{{models.payment_detail.account_number}}
									</b-form-group>
									<b-form-group label="Account Name">
										{{models.payment_detail.account_name}}
									</b-form-group>
								</template>
								<template v-if="models.payment_method_detail.code === '03' || models.payment_method_detail.code === '04'">
									<b-form-group label="Card Number">
										{{models.payment_detail.card_number}}
									</b-form-group>
								</template>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Facture Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col sm="12">
								<div class="table-responsive">
									<table class="table b-table table-striped">
										<thead>
											<tr>
												<th>
            										<b-form-checkbox v-model="selectAllFacture" @change="toggleSelectAllFacture"></b-form-checkbox>
        										</th>
												<th>No</th>
												<th>Date</th>
												<th>Vehicle Number</th>
												<th>SPK No</th>
												<th>SPK File</th>
												<th class="text-right">Facture Amount</th>
												<th></th>
											</tr>
										</thead>
										<tbody>
											<template v-if="models.items.length">
												<template v-for="(row, key) in models.items">
													<tr v-if="row.work_order_facture" :key="key">
														<td align="left">
                											<b-form-checkbox v-model="selectedFactureIds" :value="row.work_order_facture.id"></b-form-checkbox>
            											</td>
														<td>
															<b class="no-container">
																<a href="javascript:void(0);" @click="showDocument(row.work_order_facture)">
																	{{row.work_order_facture.no}}
																	<span
        																v-if="splitWarningFactureIds.includes(row.work_order_facture.id)"
																        class="icon-correction-warning"
        																title="There are parts/services that have not been split printed"
      																>
        																<i class="fa fa-exclamation-circle text-danger"></i>
      																</span>
																</a>
															</b>
														</td>
														<td>{{row.date | formatDate}}</td>
														<td>
															<span v-if="row.work_order_facture.work_order_detail.vehicle_detail">
																{{ row.work_order_facture.work_order_detail.vehicle_detail.vehicle_number }}
															</span>
														</td>
														<td>
															{{row.note}}
														</td>
														<td v-if="row.work_order_facture.work_order">
															<a v-if="row.work_order_facture.work_order.spk" :href="row.work_order_facture.work_order.spk" target="_blank" class="d-block mb-1">View</a>
															<span v-else>-</span>
														</td>
														<td align="right">{{row.work_order_facture.payment_remaining | currency}}</td>
														<td align="right">
															<b-dropdown variant="default" class="pull-right btn-sm">
																<template #button-content>
                    												<i class="fa fa-th-list mr-2"></i>
                												</template>
																<b-dropdown-item @click="openModalWo(row.work_order_facture.work_order)">Print Work Order</b-dropdown-item>
																<b-dropdown-item @click="openModalWoFacture(row,row.work_order_facture)">Print Facture</b-dropdown-item>
																<b-dropdown-item @click="openSplitPrintModal(row.work_order_facture)">Split Print Facture</b-dropdown-item>
																<b-dropdown-item v-if="$store.state.permission.update" @click="openFormSPK(row.work_order_facture.work_order_id)">Upload SPK</b-dropdown-item>
															</b-dropdown>
														</td>
														<td align="center">
															<i
      															v-if="row.work_order_facture && row.work_order_facture.split_prints_count > 0 && $store.state.permission.update"
      															class="fa fa-file ml-2"
      															title="Split Print History"
      															@click="openSplitPrintHistory(row.work_order_facture)"
    														></i>
														</td>
													</tr>
												</template>
											</template>
											<tr v-if="!models.items.length">
												<td colspan="6" align="center" class="text-info-dark no-border"> No available data. </td>
											</tr>
										</tbody>
										<tfoot>
											<tr>
												<b-button
													v-if="$store.state.permission.update"
													type="button"
    												variant="info mt-2"
    												class="ml-3"
    												:disabled="selectedFactureIds.length < 2"
    												@click="openMergePrintModal"
													title="Merge Print Facture"
												>
    												<i class="fa fa-print"></i>
												</b-button>
												<td colspan="5" align="right" class="fw-700">Total: </td>
												<td align="right"  class="fw-700">{{models.total | currency}}</td>
											</tr>
										</tfoot>
									</table>
								</div>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<template #footer>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"></i>
								Back
							</button>
						</div>
						<div class="d-flex align-items-center">
							<template v-if="models.status === 'waiting_for_send'">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
								<b-button v-if="$store.state.permission.send" type="button" @click="send" variant="success" class="btn-min-width float-right">
									<i class="fa fa-paper-plane mr-2"></i>
									Send
								</b-button>
							</template>
							<!-- <button
								  type="button"
								  @click="printReceipt"
								  class="btn btn-dark-blue pull-right"
								  :disabled="splitWarningFactureIds.length > 0"
							>
								  Print Receipt
							</button>
							<button
								  type="button"
								  @click="printRecap"
								  class="btn btn-dark-blue pull-right"
								  :disabled="splitWarningFactureIds.length > 0"
							>
								  Print Recap
							</button> -->
							<b-dropdown variant="dark-blue" class="pull-right" :disabled="splitWarningFactureIds.length > 0">
                				<template #button-content>
                    				<i class="fa fa-print mr-2"></i>
                				</template>
								<b-dropdown-item @click="printRecap">
									Print Recap
								</b-dropdown-item>
                				<b-dropdown-item @click="printReceipt">
                    				Print Receipt
                				</b-dropdown-item>
            				</b-dropdown>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<b-modal id="uploadSPK" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="uploadSPK">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('uploadSPK')"></i>
                    <h5 class="mb-4">Upload SPK</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group>
								<input type="file" v-on:change="initFile" class="form-control"/>
							</b-form-group>
							<div class="d-flex justify-content-end">
								<b-button v-if="spk.file" type="submit" variant="primary" class="btn-min-width float-right">
									<i class="fa fa-save mr-2"></i>
									Save
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="printWo" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="printWo">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('printWo')"></i>
                    <h5 class="mb-4">Print Work Order</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Work Order Date">
								<input type="date" v-model="wo.date" class="form-control" required/>
							</b-form-group>
							<b-form-group label="Odometer In">
								<b-form-input type="number" v-model="wo.odometer_in" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer Name">
								<b-form-input type="text" v-model="wo.name" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer Phone">
								<b-form-input type="text" v-model="wo.phone" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer Address">
								<b-form-input type="text" v-model="wo.address" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="PIC Name">
								<b-form-input type="text" v-model="wo.pic_name" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="PIC Phone">
								<b-form-input type="text" v-model="wo.pic_phone" required>
								</b-form-input>
							</b-form-group>
							<div class="d-flex justify-content-end">
								<b-button type="submit" variant="info" class="btn-min-width float-right">
									<i class="fa fa-print mr-2"></i>
									Work Order
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="printWoFacture" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="printWoFacture">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('printWoFacture')"></i>
                    <h5 class="mb-4">Print Work Order Facture</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
							<b-form-group label="Date">
								<input type="date" v-model="wo_facture.date" class="form-control" required/>
							</b-form-group>
							<b-form-group label="Expired Date">
								<input type="date" v-model="wo_facture.expired_at" class="form-control" required/>
							</b-form-group>
							<b-form-group label="Odometer In">
								<b-form-input type="number" v-model="wo_facture.odometer_in" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Next Service">
								<b-form-input type="number" v-model="wo_facture.odometer_out" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer Name">
								<b-form-input type="text" v-model="wo_facture.name" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer Phone">
								<b-form-input type="text" v-model="wo_facture.phone" required>
								</b-form-input>
							</b-form-group>
							<b-form-group label="Customer Address">
								<b-form-input type="text" v-model="wo_facture.address" required>
								</b-form-input>
							</b-form-group>
							<div class="d-flex justify-content-end">
								<b-button type="submit" variant="info" class="btn-min-width float-right">
									<i class="fa fa-print mr-2"></i>
									WO Facture
								</b-button>
							</div>
						</b-col>
					</b-row>
				</b-card>
			</form>
		</b-modal>
		<b-modal id="splitPrintModal" size="lg" hide-footer hide-header>
    		<form class="form-horizontal" @submit.prevent="submitSplitPrint">
        		<b-card class="position-relative">
            		<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('splitPrintModal')"></i>
            		<h5 class="mb-4">Split Print Facture</h5>
            		<b-row>
                		<b-col md="6">
                    		<b-form-group label="Date">
                        		<input type="date" v-model="splitPrint.date" class="form-control" required/>
                    		</b-form-group>
                    		<b-form-group label="Expired Date">
                        		<input type="date" v-model="splitPrint.expired_at" class="form-control" required/>
                    		</b-form-group>
                    		<b-form-group label="Odometer In">
                        		<b-form-input type="number" v-model="splitPrint.odometer_in" required></b-form-input>
                    		</b-form-group>
                    		<b-form-group label="Next Service">
                        		<b-form-input type="number" v-model="splitPrint.odometer_out" required></b-form-input>
                    		</b-form-group>
                		</b-col>
                		<b-col md="6">
                    		<b-form-group label="Customer Name">
                        		<b-form-input type="text" v-model="splitPrint.name" required></b-form-input>
                    		</b-form-group>
                    		<b-form-group label="Customer Phone">
                        		<b-form-input type="text" v-model="splitPrint.phone" required></b-form-input>
                    		</b-form-group>
                    		<b-form-group label="Customer Address">
                        		<b-form-input type="text" v-model="splitPrint.address" required></b-form-input>
                    		</b-form-group>
                		</b-col>
            		</b-row>
            		<b-row>
                		<b-col md="6">
                    		<b-form-group label="Selected Parts">
                        		<div v-if="splitPrint.parts.length">
                            		<b-form-checkbox-group
  										v-model="splitPrint.selectedParts"
  										:options="splitPrint.parts.map(p => ({
    										text: p.part_name + ' (x' + p.qty + ')',
    										value: p.id,
    										disabled: splitPrintUsedPartIds.includes(p.id)
  										}))"
  										stacked
									></b-form-checkbox-group>
                        		</div>
                        		<div v-else class="text-muted">No parts available</div>
                    		</b-form-group>
                		</b-col>
                		<b-col md="6">
                    		<b-form-group label="Selected Services">
                        		<div v-if="splitPrint.services.length">
                            		<b-form-checkbox-group
  										v-model="splitPrint.selectedServices"
  										:options="splitPrint.services.map(s => ({
    										text: s.service_name,
    										value: s.id,
    										disabled: splitPrintUsedServiceIds.includes(s.id)
  										}))"
  										stacked
									></b-form-checkbox-group>
                        		</div>
                        		<div v-else class="text-muted">No services available</div>
                    		</b-form-group>
                		</b-col>
            		</b-row>
            		<div class="d-flex justify-content-end">
                		<b-button type="submit" variant="info" :disabled="splitPrintLoading" class="float-right">
                    		<span v-if="splitPrintLoading"><i class="fa fa-spinner fa-spin"></i> Loading...</span>
                    		<span v-else>
								<i class="fa fa-print mr-2"></i>
								Split Facture
							</span>
                		</b-button>
            		</div>
        		</b-card>
    		</form>
		</b-modal>
		<b-modal id="splitPrintHistoryModal" size="lg" hide-footer hide-header>
  			<b-card>
    			<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('splitPrintHistoryModal')"></i>
    			<h5 class="mb-4">Split Print History</h5>
    			<b-table :items="splitPrintHistory" :fields="splitPrintHistoryFields" small>
					<template #cell(created_at)="data">
    					{{ formatDateOnly(data.item.created_at) }}
  					</template>
      				<template #cell(action)="data">
        				<b-button size="sm" variant="info" @click="printSplitHistory(data.item)">
          					<i class="fa fa-print"></i>
        				</b-button>
						<b-button
      						v-if="$store.state.permission.update"
      						size="sm"
      						variant="danger"
      						class="ml-1"
      						@click="deleteSplitPrint(data.item)"
      						title="Delete Split Print"
    					>
      						<i class="fa fa-trash"></i>
    					</b-button>
      				</template>
    			</b-table>
  			</b-card>
		</b-modal>
		<b-modal id="mergePrintModal" size="md" hide-footer hide-header>
    		<form class="form-horizontal" @submit.prevent="submitMergePrint">
        		<b-card class="position-relative">
            		<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('mergePrintModal')"></i>
            		<h5 class="mb-4">Merge Print Facture</h5>
            		<b-row>
                		<b-col md="12" class="mb-2">
                    		<b-form-group label="Date">
                        		<input type="date" v-model="mergePrintForm.date" class="form-control" required/>
                    		</b-form-group>
                    		<b-form-group label="Expired Date">
                        		<input type="date" v-model="mergePrintForm.expired_at" class="form-control" required/>
                    		</b-form-group>
                    		<b-form-group label="Odometer In">
                        		<b-form-input type="number" v-model="mergePrintForm.odometer_in" required></b-form-input>
                    		</b-form-group>
                    		<b-form-group label="Next Service">
                        		<b-form-input type="number" v-model="mergePrintForm.odometer_out" required></b-form-input>
                    		</b-form-group>
                    		<b-form-group label="Customer Name">
                        		<b-form-input type="text" v-model="mergePrintForm.name" required></b-form-input>
                    		</b-form-group>
                    		<b-form-group label="Customer Phone">
                        		<b-form-input type="text" v-model="mergePrintForm.phone" required></b-form-input>
                    		</b-form-group>
                    		<b-form-group label="Customer Address">
                        		<b-form-input type="text" v-model="mergePrintForm.address" required></b-form-input>
                    		</b-form-group>
                    		<div class="d-flex justify-content-end">
                        		<b-button type="submit" variant="info" class="btn-min-width float-right">
                            		<i class="fa fa-print mr-2"></i>
									Merge Facture
                        		</b-button>
                    		</div>
                		</b-col>
            		</b-row>
        		</b-card>
    		</form>
		</b-modal>
		<b-modal id="mergeRecapOptionModal" size="md" hide-footer hide-header v-model="showMergeRecapModal">
  			<form class="form-horizontal" @submit.prevent="printRecapMerge">
    			<b-card class="position-relative">
      				<i class="fa fa-close btn-close-modal" @click="showMergeRecapModal = false"></i>
      				<h5 class="mb-4">Data Merge Recap</h5>
      				<b-row>
        				<b-col md="12" class="mb-2">
          					<b-form-group label="Invoice Date">
            					<b-form-select v-model="mergeRecapOption.inv_date" :options="mergeRecapFactureOptions('date')" required>
              						<template #first>
                						<b-form-select-option :value="''" disabled>Choose Invoice Date</b-form-select-option>
              						</template>
            					</b-form-select>
          					</b-form-group>
          					<b-form-group label="Vehicle Number">
            					<b-form-select v-model="mergeRecapOption.vehicle_number" :options="mergeRecapFactureOptions('vehicle')" required>
              						<template #first>
                						<b-form-select-option :value="''" disabled>Choose Vehicle Number</b-form-select-option>
              						</template>
            					</b-form-select>
          					</b-form-group>
          					<b-form-group label="SPK No">
            					<b-form-select v-model="mergeRecapOption.spk_no" :options="mergeRecapFactureOptions('spk')" required>
              						<template #first>
                				<b-form-select-option :value="''" disabled>Choose SPK No</b-form-select-option>
              						</template>
            					</b-form-select>
          					</b-form-group>
          					<div class="d-flex justify-content-end">
            					<b-button type="submit" variant="info" class="btn-min-width float-right">
              						<i class="fa fa-print mr-2"></i>
									Recap Merge
            					</b-button>
          					</div>
        				</b-col>
      				</b-row>
    			</b-card>
  			</form>
		</b-modal>
		<b-modal id="viewDocModal" size="xl" hide-footer hide-header>
			<b-card class="position-relative">
        	<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('viewDocModal')"></i>
			<iframe v-if="config.reference_link" :src="config.reference_link" width="100%" height="700"
				frameBorder="0"></iframe>
			</b-card>
		</b-modal>
	</div>
</template>
<style scoped>
	.icon-correction-warning {
  		position: absolute;
		top: -0.3em;
  		right: -1em;
		font-size: 13px;
  		z-index: 2;
  		pointer-events: none;
	}
	.no-container {
  		position: relative;
  		display: inline-block;
	}
</style>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';

	export default {
		name: 'ViewWorkOrderFactureRecap',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
					reference_link: ""
				},
				models: {
					date: "",
					expired_date: "",
					start_date: "",
					end_date: "",
					customer_id: "",
					name: "",
					address: "",
					phone: "",
					pic_name: "",
					pic_phone: "",
					payment_method_id: "",
					payment_method: {},
					payment_detail: {},
					total: "",
					items: [],
				},
				spk: {
					work_order_id: 0,
					file: ""
				},
				wo: {
					id: "",
					print_url: "",
					date: "",
					odometer_in: "",
					odometer_out: "",
					name: "",
					phone: "",
					address: "",
					pic_phone: "",
					pic_name: "",
				},
				wo_facture: {
					id: "",
					print_url: "",
					date: "",
					expired_at: "",
					odometer_in: "",
					odometer_out: "",
					name: "",
					phone: "",
					address: "",
				},
				FormData: '',
				splitPrint: {
    				id: "",
    				date: "",
    				expired_at: "",
    				odometer_in: "",
    				odometer_out: "",
    				name: "",
    				phone: "",
    				address: "",
    				parts: [],
    				services: [],
    				selectedParts: [],
    				selectedServices: [],
				},
				splitPrintLoading: false,
				splitPrintUsedPartIds: [],
				splitPrintUsedServiceIds: [],
				splitPrintHistory: [],
    			splitPrintHistoryFields: [
      				{ key: 'split_number', label: 'Split No' },
      				{ key: 'created_at', label: 'Date' },
      				{ key: 'user.name', label: 'User' },
      				{ key: 'action', label: 'Action' }
    			],
				splitWarningFactureIds: [],
				selectedFactureIds: [],
        		selectAllFacture: false,
				mergePrintForm: {
    				date: "",
    				expired_at: "",
    				odometer_in: "",
    				odometer_out: "",
    				name: "",
    				phone: "",
    				address: "",
				},
				showMergeRecapModal: false,
    			mergeRecapOption: {
      				inv_date: '',
      				vehicle_number: '',
      				spk_no: '',
    			},
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		methods: {
			// getById() {
			// 	const _ = this;
			// 	if (_.$route.params.id) {
			// 		_.$axios.get(`${api.wo_facture_recap}/${_.$route.params.id}`)
			// 			.then(res => {
			// 				_.models = res.data.data;
			// 				// Tambahkan ambil count split print
			// 				if (_.models.items && _.models.items.length) {
  			// 					_.models.items.forEach(async (item, idx) => {
    		// 						if (item.work_order_facture) {
      		// 							const res = await _.$axios.get(`/work-order-facture/split-print/history/${item.work_order_facture.id}`);
      		// 							_.$set(item.work_order_facture, 'split_prints_count', res.data.data.length);
    		// 						}
  			// 					});
			// 				}

			// 			}).catch(() => _.$router.push({
			// 				name: 'page404'
			// 			}));
			// 	}
			// },
			getById() {
  				const _ = this;
  				if (_.$route.params.id) {
    				_.$axios.get(`${api.wo_facture_recap}/${_.$route.params.id}`)
      					.then(res => {
        					_.models = res.data.data;
        					_.splitWarningFactureIds = [];
        					if (_.models.items && _.models.items.length) {
          						_.models.items.forEach(async (item, idx) => {
            						if (item.work_order_facture) {
              						// 1. Ambil data split print history
              						const resSplit = await _.$axios.get(`/work-order-facture/split-print/history/${item.work_order_facture.id}`);
              						const splits = resSplit.data.data;
              						_.$set(item.work_order_facture, 'split_prints_count', splits.length);

              						// 2. Ambil data parts & services dari detail facture
              						const resDetail = await _.$axios.get(`/work-order-facture/${item.work_order_facture.id}`);
              						const factureDetail = resDetail.data.data;
              						const allPartIds = (factureDetail.parts || []).map(p => p.id);
              						const allServiceIds = (factureDetail.services || []).map(s => s.id);

              						// 3. Kumpulkan semua part/service id yang sudah pernah di split
              						let usedPartIds = [];
              						let usedServiceIds = [];
              						splits.forEach(h => {
                						if (Array.isArray(h.parts)) usedPartIds = usedPartIds.concat(h.parts);
                						if (Array.isArray(h.services)) usedServiceIds = usedServiceIds.concat(h.services);
              						});

              						// 4. Cek apakah masih ada part/service yang belum pernah di split
              						const hasUnsplitPart = allPartIds.some(id => !usedPartIds.includes(id));
              						const hasUnsplitService = allServiceIds.some(id => !usedServiceIds.includes(id));
              						if (splits.length > 0 && (hasUnsplitPart || hasUnsplitService)) {
                						_.splitWarningFactureIds.push(item.work_order_facture.id);
              						}
            					}
          					});
        				}
      				}).catch(() => _.$router.push({ name: 'page404' }));
  				}
			},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this<br>WO Facture Recap ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep WO Facture Recap',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wo_facture_recap}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			send() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-success fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to send this WO Facture Recap ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-paper-plane mr-2"></i>Send',
                        okClass: 'btn btn-success btn-delete-dialog',
                        cancelText: 'Cancel',
                        html: true
                    })
					.then(() => {
						_.$axios.post(`${api.wo_facture_recap}/send/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			openFormSPK(work_order_id){
				const _ = this;
				_.spk.work_order_id = work_order_id;
				_.spk.file = '';

				// Cari file lama dari models.items
    			const item = _.models.items.find(i => i.work_order_facture && i.work_order_facture.work_order_id === work_order_id);
    			if (item && item.work_order_facture && item.work_order_facture.work_order && item.work_order_facture.work_order.spk) {
        			_.spk.old_file = item.work_order_facture.work_order.spk;
			    } else {
        			_.spk.old_file = '';
			    }

				_.$bvModal.show('uploadSPK');
			},
			initFile(event){
				const _ = this;
				_.spk.file = event.target.files[0];
			},
			uploadSPK() {
				const _ = this;
				_.FormData = new FormData();
				_.FormData.append('file', _.spk.file);

				// Tambahkan menu dan branch_id
    			_.FormData.append('menu', 'wo_facture_recap_spk');
    			_.FormData.append('branch_id', this.$cookies.get('branchId'));

				// Jika ada file lama, kirim ke backend
    			if (_.spk.old_file) {
        			const oldFileName = _.spk.old_file.replace(/^.*\/storage\//, '');
        			_.FormData.append('old_file', oldFileName);
    			}
				
				_.$axios.post(`${api.wo_facture_recap}/upload-spk/${_.spk.work_order_id}`, _.FormData)
				.then(() => {
					_.getById();
					_.$bvModal.hide('uploadSPK');
				});
            },
			openModalWo(wo){
				const _ = this;
				_.wo.id = wo.id;
				_.wo.print_url = wo.print_url;
				_.wo.date = wo.date;
				_.wo.odometer_in = wo.odometer_in;
				_.wo.odometer_out = wo.odometer_out;
				_.wo.name = wo.customer_detail.name;
				_.wo.address = wo.customer_detail.address;
				_.wo.phone = wo.customer_detail.phone;
				_.wo.pic_name = wo.pic_name;
				_.wo.pic_phone = wo.pic_phone;
				_.$bvModal.show('printWo');
			},
			openModalWoFacture(recap, wo_facture){
				const _ = this;
				_.wo_facture.id = wo_facture.id;
				_.wo_facture.print_url = wo_facture.print_url;
				_.wo_facture.date = recap.date;
				_.wo_facture.expired_at = wo_facture.expired_at;
				_.wo_facture.odometer_in = wo_facture.work_order.odometer_in;
				_.wo_facture.odometer_out = wo_facture.work_order.odometer_out;
				_.wo_facture.name = wo_facture.work_order.customer_detail.name;
				_.wo_facture.address = wo_facture.work_order.customer_detail.address;
				_.wo_facture.phone = wo_facture.work_order.customer_detail.phone;
				_.$bvModal.show('printWoFacture');
			},
			printWo(){
				const params = new URLSearchParams(this.wo).toString();
				window.open(this.wo.print_url + '?' + params);
			},
			printWoFacture(){
				const params = new URLSearchParams(this.wo_facture).toString();
				window.open(this.wo_facture.print_url + '?' + params);
			},
			// printRecap() {
			// 	const _ = this
			// 	window.open(_.models.print_url);
			// },
			async printRecap() {
  				if (this.selectedFactureIds.length > 1) {
    				// Tampilkan modal pilihan merge
    				this.showMergeRecapModal = true;
    				// Modal akan submit ke method printRecapMerge()
  				} else {
    				window.open(this.models.print_url);
  				}
			},
			async printRecapMerge() {
  				const payload = {
    				recap_id: this.models.id,
    				merge_facture_ids: this.selectedFactureIds,
    				merge_option: this.mergeRecapOption
  				};
  				const res = await this.$axios.post('/work-order-facture-recap/print-merge', payload, { responseType: 'blob' });
  				const file = window.URL.createObjectURL(new Blob([res.data], { type: 'application/pdf' }));
  				window.open(file);
  				this.showMergeRecapModal = false;
			},
			printReceipt(){
				const _ = this
				window.open(_.models.receipt_url);
			},
			showDocument(row) {
				const _ = this;
				_.config.reference_link = row.detail_link;
				_.$bvModal.show('viewDocModal');
			},
			// openSplitPrintModal(wo_facture) {
    		// 	const _ = this;
    		// 	_.splitPrintLoading = true;
    		// 	_.$axios.get(`/work-order-facture/${wo_facture.id}`)
        	// 		.then(res => {
            // 			const data = res.data.data;
            // 			_.splitPrint.id = data.id;
            // 			_.splitPrint.date = data.date;
            // 			_.splitPrint.expired_at = data.expired_at;
            // 			_.splitPrint.odometer_in = data.work_order_detail.odometer_in;
            // 			_.splitPrint.odometer_out = data.work_order_detail.odometer_out;
            // 			_.splitPrint.name = data.work_order_detail.customer_detail.name;
            // 			_.splitPrint.phone = data.work_order_detail.customer_detail.phone;
            // 			_.splitPrint.address = data.work_order_detail.customer_detail.address;
            // 			_.splitPrint.parts = data.parts || [];
            // 			_.splitPrint.services = data.services || [];
            // 			_.splitPrint.selectedParts = data.parts.map(p => p.id); // default: semua terpilih
            // 			_.splitPrint.selectedServices = data.services.map(s => s.id);
            // 			_.splitPrintLoading = false;
            // 			_.$bvModal.show('splitPrintModal');
        	// 		})
        	// 		.catch(() => {
            // 			_.splitPrintLoading = false;
            // 			_.$refs.response.setResponse('Failed to get facture', 'danger');
        	// 		});
			// },
			async openSplitPrintModal(wo_facture) {
    			const _ = this;
    			_.splitPrintLoading = true;
    			try {
      				// 1. Ambil data facture
      				const res = await _.$axios.get(`/work-order-facture/${wo_facture.id}`);
      				const data = res.data.data;
      				_.splitPrint.id = data.id;
      				_.splitPrint.date = data.date;
      				_.splitPrint.expired_at = data.expired_at;
      				_.splitPrint.odometer_in = data.work_order_detail.odometer_in;
      				_.splitPrint.odometer_out = data.work_order_detail.odometer_out;
      				_.splitPrint.name = data.work_order_detail.customer_detail.name;
      				_.splitPrint.phone = data.work_order_detail.customer_detail.phone;
      				_.splitPrint.address = data.work_order_detail.customer_detail.address;
      				_.splitPrint.parts = data.parts || [];
      				_.splitPrint.services = data.services || [];

      				// 2. Ambil history split print
      				const historyRes = await _.$axios.get(`/work-order-facture/split-print/history/${wo_facture.id}`);
      				const history = historyRes.data.data || [];

      				// 3. Kumpulkan semua part/service id yang sudah pernah di split
      				let usedPartIds = [];
      				let usedServiceIds = [];
      				history.forEach(h => {
        				if (Array.isArray(h.parts)) usedPartIds = usedPartIds.concat(h.parts);
        				if (Array.isArray(h.services)) usedServiceIds = usedServiceIds.concat(h.services);
      				});
      				_.splitPrintUsedPartIds = usedPartIds;
      				_.splitPrintUsedServiceIds = usedServiceIds;

      				// 4. Default: hanya pilih part/service yang belum pernah di split
      				_.splitPrint.selectedParts = data.parts.filter(p => !usedPartIds.includes(p.id)).map(p => p.id);
      				_.splitPrint.selectedServices = data.services.filter(s => !usedServiceIds.includes(s.id)).map(s => s.id);

      				_.splitPrintLoading = false;
      				_.$bvModal.show('splitPrintModal');
    			} catch (e) {
      				_.splitPrintLoading = false;
      				_.$refs.response.setResponse('Failed to get facture', 'danger');
    			}
  			},
			submitSplitPrint() {
    			const _ = this;
				// Cek apakah semua part/service sudah pernah di split
  				const allPartsDisabled = _.splitPrint.parts.length && _.splitPrint.parts.every(p => _.splitPrintUsedPartIds.includes(p.id));
  				const allServicesDisabled = _.splitPrint.services.length && _.splitPrint.services.every(s => _.splitPrintUsedServiceIds.includes(s.id));
  				if (allPartsDisabled && allServicesDisabled) {
    				_.$refs.response.setResponse('All parts and services have been split printed. They cannot be split printed again.', 'danger');
    				return;
  				}
    			if (!_.splitPrint.selectedParts.length && !_.splitPrint.selectedServices.length) {
        			_.$refs.response.setResponse('Select at least 1 part or service', 'danger');
        			return;
    			}
    			_.splitPrintLoading = true;
    			const payload = {
        			date: _.splitPrint.date,
        			expired_at: _.splitPrint.expired_at,
        			odometer_in: _.splitPrint.odometer_in,
        			odometer_out: _.splitPrint.odometer_out,
        			name: _.splitPrint.name,
        			phone: _.splitPrint.phone,
        			address: _.splitPrint.address,
        			parts: _.splitPrint.selectedParts,
        			services: _.splitPrint.selectedServices,
    			};
    			_.$axios.post(`/work-order-facture/split-print/${_.splitPrint.id}`, payload, { responseType: 'blob' })
        			.then(res => {
            			_.splitPrintLoading = false;
            			const file = window.URL.createObjectURL(new Blob([res.data], { type: 'application/pdf' }));
            			window.open(file);
            			_.$bvModal.hide('splitPrintModal');
        			})
        			.catch(() => {
            			_.splitPrintLoading = false;
            			_.$refs.response.setResponse('Failed to split print', 'danger');
        			});
			},
			async deleteSplitPrint(item) {
    			const _ = this;
    			_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this split print ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Split Print',
                        html: true
                    })
    			.then(async () => {
      				try {
        				await _.$axios.delete(`/work-order-facture/split-print/${item.id}`);
        				// Refresh data history
        				_.openSplitPrintHistory({ id: item.work_order_facture_id });
        				_.$refs.response.setResponse('Successfully deleted split print', 'success');
      				} catch (e) {
        				_.$refs.response.setResponse('Failed to delete split print', 'danger');
      				}
    			});
  			},
			async openSplitPrintHistory(wo_facture) {
    			const res = await this.$axios.get(`/work-order-facture/split-print/history/${wo_facture.id}`);
    			this.splitPrintHistory = res.data.data;
    			this.$bvModal.show('splitPrintHistoryModal');
  			},
  			async printSplitHistory(item) {
  				const apiBase = process.env.VUE_APP_API.replace(/\/$/, '');
  				const url = `${apiBase}/work-order-facture/split-print/print/${item.id}`;
  				try {	
    				const res = await this.$axios.get(url, { responseType: 'blob' });
    				const file = window.URL.createObjectURL(new Blob([res.data], { type: 'application/pdf' }));
    				window.open(file);
  				} catch (e) {
    				this.$refs.response.setResponse('Failed to print split', 'danger');
  				}
			},
			formatDateOnly(date) {
  				if (!date) return '';
  				const d = new Date(date);
  				const day = String(d.getDate()).padStart(2, '0');
  				const month = String(d.getMonth() + 1).padStart(2, '0');
  				const year = d.getFullYear();
  				return `${day}/${month}/${year}`;
			},
			async openMergePrintModal() {
    			// Ambil data facture pertama untuk default form
    			const firstId = this.selectedFactureIds[0];
    			const res = await this.$axios.get(`/work-order-facture/${firstId}`);
    			const data = res.data.data;
    			this.mergePrintForm = {
        			date: data.date,
        			expired_at: data.expired_at,
        			odometer_in: data.work_order_detail.odometer_in,
        			odometer_out: data.work_order_detail.odometer_out,
        			name: data.work_order_detail.customer_detail.name,
        			phone: data.work_order_detail.customer_detail.phone,
        			address: data.work_order_detail.customer_detail.address,
    			};
    			this.$bvModal.show('mergePrintModal');
			},
			mergeRecapFactureOptions(type) {
    			// type: 'date' | 'vehicle' | 'spk'
    			return this.models.items
      			.filter(row => row.work_order_facture && this.selectedFactureIds.includes(row.work_order_facture.id))
      			.map(row => {
        			let label = '';
        			if (type === 'date') label = `${row.work_order_facture.no} - ${this.$options.filters.formatDate(row.date)}`;
        			if (type === 'vehicle') label = `${row.work_order_facture.no} - ${(row.work_order_facture.work_order_detail.vehicle_detail && row.work_order_facture.work_order_detail.vehicle_detail.vehicle_number) || '-'}`;
        			if (type === 'spk') label = `${row.work_order_facture.no} - ${row.note || '-'}`;
        			return { value: row.work_order_facture.id, text: label };
      			});
  			},
			async submitMergePrint() {
    			const payload = {
        			facture_ids: this.selectedFactureIds,
        			...this.mergePrintForm,
    			};
    			try {
        			const res = await this.$axios.post('/work-order-facture/merge-print', payload, { responseType: 'blob' });
        			const file = window.URL.createObjectURL(new Blob([res.data], { type: 'application/pdf' }));
        			window.open(file);
        			this.$bvModal.hide('mergePrintModal');
    			} catch (e) {
        			this.$refs.response.setResponse('Failed to merge print', 'danger');
			    }
			},
			toggleSelectAllFacture() {
        		if (this.selectAllFacture) {
            		this.selectedFactureIds = this.models.items
                		.filter(row => row.work_order_facture)
                		.map(row => row.work_order_facture.id);
        		} else {
            		this.selectedFactureIds = [];
		        }
    		},
		},
	}
</script>
