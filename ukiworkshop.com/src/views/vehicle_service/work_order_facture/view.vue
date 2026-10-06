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
					<b-col md="2" class="py-3 title-section">
						Facture Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="No">
									{{ models.no }}
								</b-form-group>
								<b-form-group v-if="models.kasir_detail" label="Admin">
									{{ models.kasir_detail.nik}} - {{ models.kasir_detail.name}}
								</b-form-group>
								<b-form-group label="Date">
									{{ models.date | formatDate }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Expired At">
									{{ models.expired_at | formatDate }}
								</b-form-group>
								<b-form-group label="Status">
									{{ models.status_display }} <i v-if="models.status == 'cancel'"> - {{models.cancel_reason}}</i>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Work Order Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="12" class="py-3">
								<input type="hidden" v-validate="'required'" v-model="models.work_order_id" data-vv-name="Work Order"/>
								<div v-if="!$route.params.id" class="text-center">
									<a href="javascript:void(0)" class="btn btn-default btn-sm w-100 mb-3" @click="$refs.work_order.show()">
										<i class="fa fa-search mr-2" />Search Work Order
									</a>
								</div>
								<div v-if="errors.has('Work Order')">
									<p class="text-danger text-center">{{ errors.first('Work Order') }}</p>
								</div>
							</b-col>
							<b-col md="6">
								<b-form-group label="No">
									{{models.work_order_detail.no}}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Type">
									{{models.work_order_detail.type}}
								</b-form-group>
								<b-form-group v-if="models.work_order_detail.wo_return_number" label="Return Number">
									<b>{{models.work_order_detail.wo_return_number}}</b>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Vehicle Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.work_order_detail.vehicle_detail">
							<b-col md="4">
								<b-form-group label="Vehicle Number">
									{{ models.work_order_detail.vehicle_detail.vehicle_number }}
								</b-form-group>
								<b-form-group v-if="models.work_order_detail.vehicle_detail.brand_detail" label="Manufacturer">
									{{ models.work_order_detail.vehicle_detail.brand_detail.name }}
								</b-form-group>
								<b-form-group v-if="models.work_order_detail.vehicle_detail.type_detail" label="Type">
									{{ models.work_order_detail.vehicle_detail.type_detail.name }}
								</b-form-group>
								<b-form-group v-if="models.work_order_detail.vehicle_detail.model_detail" label="Model">
									{{ models.work_order_detail.vehicle_detail.model_detail.model }}
								</b-form-group>
								<b-form-group v-if="models.work_order_detail.vehicle_detail.model_detail" label="CC">
									{{ models.work_order_detail.vehicle_detail.model_detail.cc }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group v-if="models.work_order_detail.vehicle_detail.model_detail" label="Cylinder">
									{{ models.work_order_detail.vehicle_detail.model_detail.cylinder }}
								</b-form-group>
								<b-form-group v-if="models.work_order_detail.vehicle_detail" label="Year">
									{{ models.work_order_detail.vehicle_detail.year_production }}
								</b-form-group>
								<b-form-group v-if="models.work_order_detail.vehicle_detail.color_detail" label="Color">
									{{ models.work_order_detail.vehicle_detail.color_detail.name }}
								</b-form-group>
								<b-form-group label="Chassis Number">
									{{ models.work_order_detail.vehicle_detail.chassis_number }}
								</b-form-group>
								<b-form-group label="Engine Number">
									{{ models.work_order_detail.vehicle_detail.engine_number }}
								</b-form-group>
							</b-col>
							<b-col md="4">
								<b-form-group label="Transmission">
									{{ models.work_order_detail.vehicle_detail.transmission }}
								</b-form-group>
								<b-form-group label="Current Odometer">
									{{models.work_order_detail.odometer_in | currency}}
								</b-form-group>
								<b-form-group label="Date of Receive Car">
									{{models.work_order_detail.submission_date | formatDate}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Customer Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row v-if="models.work_order_detail.customer_detail">
							<b-col md="6">
								<b-form-group label="Name">
									{{ models.work_order_detail.customer_detail.name }}
								</b-form-group>
								<b-form-group label="Address">
									{{ models.work_order_detail.customer_detail.address }}<br>
									<template v-if="models.work_order_detail.customer_detail.city && models.work_order_detail.customer_detail.province">
										{{ models.work_order_detail.customer_detail.city.name }} {{ models.work_order_detail.customer_detail.province.name }}
									</template>
								</b-form-group>
								<b-form-group label="Phone">
									{{ models.work_order_detail.customer_detail.phone }}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="PIC Name">
									{{ models.work_order_detail.pic_name }}
								</b-form-group>
								<b-form-group label="PIC Phone">
									{{models.work_order_detail.pic_phone}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row v-if="models.work_order_detail.type === 'Stooring'" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Stooring Detail
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="6">
								<b-form-group label="Visit By">
									{{ models.work_order_detail.stooring_detail.visit_by ? models.work_order_detail.stooring_detail.visit_by.toUpperCase() : '' }}
								</b-form-group>
								<b-form-group label="Distance">
									{{models.work_order_detail.stooring_detail.distance}}
								</b-form-group>
							</b-col>
							<b-col md="6">
								<b-form-group label="Location">
									{{models.work_order_detail.stooring_detail.location}}
								</b-form-group>
								<b-form-group label="Hour of Departure ">
									{{models.work_order_detail.stooring_detail.hour_of_departure}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Issue Information
					</b-col>
					<b-col md="10" class="py-3">
						<b-row>
							<b-col md="12">
								<table class="table b-table table-striped">
									<thead>
										<tr>
											<th width="55%">Issue</th>
										</tr>
									</thead>
									<tbody>
										<template v-if="models.work_order_detail.complaints.length > 0">
											<tr v-for="(v,k) in models.work_order_detail.complaints" :key="k">
												<td>
													{{v.complaint}}
												</td>
											</tr>
										</template>
										<tr v-else>
											<td colspan="1" align="center">
												No Data Available
											</td>
										</tr>
									</tbody>
								</table>
							</b-col>
							<b-col md="12">
								<b-form-group label="Instruction">
									{{models.work_order_detail.instruction || "-"}}
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Service Information
					</b-col>
					<b-col md="10" class="py-3">
						<table class="table b-table table-striped">
							<thead>
								<tr>
									<th width="25%">Service</th>
									<th width="20%">Reason</th>
									<th class="text-right" width="20%">Price</th>
									<th v-if="models.services.some(s => s.discount && s.discount != 0)" class="text-right" width="20%">Discount</th>
									<th class="text-right" width="20%">Subtotal</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.services.length > 0">
									<template v-for="(v,k) in models.services">
										<tr :key="k">
											<td>
												<template v-if="v.service_detail">
                                                    <p class="m-0 fw-700">{{ v.service_detail.code }}</p>
                                                    <p class="m-0 fw-500">{{ v.service_detail.service_name }}</p>
                                                    {{ v.service_detail.other_information }}
													<div style="font-size:10px;color:#888;">
                                                        {{ v.service_detail.other_name }}
                                                    </div>
												</template>
											</td>
											<td>
												{{ v.note || "-" }}
											</td>
											<td class="text-right">
												{{ v.service_price | currency}}
											</td>
											<td v-if="models.services.some(s => s.discount && s.discount != 0)" class="text-right">
												{{ v.discount | currency}}
												<span v-if="v.discount_id" style="cursor:pointer;color:#e67e22;margin-left:4px;"
        											@click="showDiscountDetail(v.discount_id)">
    												<i class="fa fa-exclamation-circle"></i>
  												</span>
											</td>
											<td class="text-right">
												{{ v.subtotal | currency}}
											</td>
										</tr>
									</template>
								</template>
								<tr v-else>
									<td colspan="5" align="center">
										No Data Available
									</td>
								</tr>
							</tbody>
						</table>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Part Information
					</b-col>
					<b-col md="10" class="py-3">
						<table class="table b-table table-striped">
							<thead>
								<tr>
									<th width="35%">Part</th>
									<th class="text-right" width="15%">Qty</th>
									<th class="text-right" width="15%">Price</th>
									<th v-if="models.parts.some(p => p.discount && p.discount != 0)" class="text-right" width="15%">Discount</th>
									<th class="text-right" width="15%">Subtotal</th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.parts.length > 0">
									<tr v-for="(v,k) in models.parts" :key="k">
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
											{{ v.price | currency }}
										</td>
										<td v-if="models.parts.some(p => p.discount && p.discount != 0)" align="right">
											{{ v.discount | currency }}
											<span v-if="v.discount_id" style="cursor:pointer;color:#e67e22;margin-left:4px;"
        										@click="showDiscountDetail(v.discount_id)">
    											<i class="fa fa-exclamation-circle"></i>
  											</span>
										</td>
										<td align="right">
											<template>
												{{ v.subtotal | currency }}
											</template>
										</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="5" align="center">
										No Data Available
									</td>
								</tr>
							</tbody>
						</table>
					</b-col>
				</b-row>
				<b-row v-if="$store.state.permission.payment || $store.state.permission.void" class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Payment Information
					</b-col>
					<b-col md="10" class="py-3">
						<template v-if="showDepositInfo">
            				<div class="alert alert-info py-2 mb-2">
                				This customer has a deposits<span v-if="depositCustName"> ({{ depositCustName }})</span>
            				</div>
        				</template>
						<Payment 
							:work_order_id="models.work_order_id" 
							:work_order_facture_id="Number(models.id) || Number($route.params.id) || null"
							:status_facture="models.status"
							:payment_remaining="models.payment_remaining"
							:customer="models.customer" 
							@getById="getById" />
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Note
					</b-col>
					<b-col md="10" class="py-3">
						<template v-if="models.grand_total">
							<div class="d-flex">
								<label class="w-25 fw-70">Note:</label>
								<p class="w-75">{{models.note || "-"}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-70">Insurance Item:</label>
								<div v-if="$store.state.permission.payment && models.status !== 'paid'" class="w-25 fw-700 m-0">
									<input type="text" v-model="models.insurance_item" @blur="updateNote" class="form-control  mb-2"/>
								</div>
								<p v-else class="w-75 fw-500">{{models.insurance_item}}</p>
							</div>
						</template>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="2" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="10" class="py-3">
						<template v-if="models.grand_total">
							<div class="d-flex">
								<label class="w-25 fw-500">Subtotal:</label>
								<p class="w-25 fw-500 text-right">{{models.subtotal | currency}}</p>
							</div>
							<!-- <div class="d-flex">
								<label class="w-25 fw-500 m-0">Special Discount:</label>
								<div v-if="$store.state.permission.payment && models.status === 'waiting_payment'" class="w-25 fw-700 m-0">
									<money v-model="models.special_discount" @blur.native="updateSpecialDiscount" class="form-control text-right mb-2"/>
								</div>
								<p v-else class="w-25 fw-500 text-right">{{models.special_discount | currency}}</p>
							</div> -->
							<div class="d-flex">
                				<label class="w-25 fw-500 m-0">
                    				Special Discount:
                				</label>
                				<div v-if="$store.state.permission.payment && models.status === 'waiting_payment'" class="w-25 fw-700 m-0">
    								<money
      									v-model="models.special_discount"
      									@blur.native="updateSpecialDiscount"
      									class="form-control text-right mb-2"
      									:readonly="!specialDiscountUnlocked"
      									:disabled="!specialDiscountUnlocked"
    								/>
  								</div>
  								<p v-else class="w-25 fw-500 text-right">{{models.special_discount | currency}}</p>
  								<div class="ml-2 d-flex align-items-center" style="min-width:180px;">
    								<b-button
      									v-if="!specialDiscountUnlocked && !loadingSpecialDiscount && $store.state.permission.payment && models.status === 'waiting_payment'"
      									size="sm"
      									variant="link"
      									class="p-0"
      									@click="startSpecialDiscountLoading"
    								>
      									<i class="fa fa-paper-plane"></i>
    								</b-button>
    								<span v-if="loadingSpecialDiscount" class="d-flex align-items-center">
      									<i class="fa fa-spinner fa-spin mr-2"></i>
      									<span style="font-size:13px;">{{ specialDiscountLoadingMessage }}</span>
    								</span>
  								</div>
            				</div>
							<!-- jika ingin tau special discountnya dari mana, bisa liat di bawah ini -->
							<!-- <div v-if="specialDiscountInfo.freq !== null" class="mt-2" style="font-size:13px;">
  								<div>Frekuensi Faktur Vehicle: <b>{{ specialDiscountInfo.freq }}</b></div>
  								<div>Gross Profit: <b>{{ specialDiscountInfo.gross_profit | currency }}</b></div>
  								<div>Persentase Diskon: <b>{{ (specialDiscountInfo.percent * 100).toFixed(2) }}%</b></div>
							</div> -->
							<div class="d-flex" v-if="models.voucher_discount && models.voucher_discount != 0">
								<label class="w-25 fw-500">Voucher Discount:</label>
								<p class="w-25 fw-500 text-right">{{models.voucher_discount | currency}}</p>
							</div>
							<div class="d-flex" v-if="models.coupon_discount && models.coupon_discount != 0">
								<label class="w-25 fw-500">Coupon Discount:</label>
								<p class="w-25 fw-500 text-right">{{models.coupon_discount | currency}}</p>
							</div>
							<!-- <div class="d-flex mt-2" v-if="[2,3,4,8,9].includes(Number(models.customer_type_id || (models.customer && models.customer.customer_type_id)))"> -->
							<div class="d-flex mt-2">
    							<span style="font-size:13px; min-width:180px;">
        							{{ (models.branch && models.branch.service_note) ? models.branch.service_note : '-' }}
    							</span>
								<p class="text-right">
    								<b-form-checkbox
        								v-model="showServiceDiscountRow"
        								switch
        								class=""
        								:disabled="models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
    								>
    								</b-form-checkbox>
								</p>
							</div>
							<div
    							v-if="showServiceDiscountRow"
    							class="d-flex align-items-center"
							>
    							<label class="w-25 fw-500 m-0">
        							Service Discount:
    							</label>
    							<div class="w-25 fw-700 m-0 d-flex align-items-center">
        							<b-form-checkbox
            							v-model="serviceDiscountSwitch"
							            switch
            							@change="onToggleServiceDiscount"
            							:disabled="!showServiceDiscountRow || models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
            							class="ml-2"
        							/>
        							<money
            							v-model="serviceDiscountValue"
            							:readonly="!serviceDiscountSwitch || models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
            							:disabled="!serviceDiscountSwitch || models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
										@input="onInputServiceDiscount"
            							@blur.native="onManualServiceDiscountInput(serviceDiscountValue)"
            							class="form-control text-right mb-2"
        							/>
    							</div>
							</div>
							<div class="d-flex align-items-center" v-if="[2,3,4,8,9].includes(Number(models.customer_type_id || (models.customer && models.customer.customer_type_id)))">
    							<label class="w-25 fw-500 m-0">
        							PPh 21:
    							</label>
    							<div class="w-25 fw-700 m-0 d-flex align-items-center">
									<b-form-checkbox
            							v-model="pph21Switch"
            							switch
            							@change="onTogglePph21"
            							:disabled="models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
            							class="ml-2"
        							/>
        							<money
            							v-model="pph21Value"
            							:readonly="!pph21Switch || models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
            							:disabled="!pph21Switch || models.status !== 'waiting_payment' || !($store.state.permission.create && $store.state.permission.update)"
            							@blur.native="onManualPph21Input(pph21Value)"
            							class="form-control text-right mb-2"
        							/>
    							</div>
    							<small v-if="models.pph21 && models.pph21 != 0" class="text-danger ml-2">always check the results</small>
							</div>
							<div class="d-flex" v-if="models.tax && models.tax != 0">
								<label class="w-25 fw-500">Tax:</label>
								<p class="w-25 fw-500 text-right">{{models.tax | currency}}</p>
							</div>
							<div class="d-flex" v-if="models.materai && models.materai != 0">
								<label class="w-25 fw-500">Materai:</label>
								<p class="w-25 fw-500 text-right">{{models.materai | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Grand Total:</label>
								<p class="w-25 fw-700 text-right">{{models.grand_total | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Total Payment:</label>
								<p class="w-25 fw-700 text-right">{{models.total_payment | currency}}</p>
							</div>
							<div class="d-flex">
								<label class="w-25 fw-700">Payment Remaining:</label>
								<p class="w-25 fw-700 text-right">{{models.payment_remaining | currency}}</p>
							</div>
						</template>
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
							<template v-if="models.status === 'waiting_payment'">
								<button v-if="$store.state.permission.delete" type="button" @click="destroy" variant="danger" class="btn-action text-danger mr-2">
									<i class="fa fa-trash mr-2"></i>
									Delete
								</button>
								<button v-if="$store.state.permission.create && $store.state.permission.update" type="button" @click="checkCancelFacture" variant="danger" class="btn-action text-danger">
									<i class="fa fa-ban mr-2"></i>
									Cancel
								</button>
								<router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn float-right btn-primary">
									<i class="fa fa-pencil mr-2"></i>
									Edit
								</router-link>
							</template>
							<template v-if="models.status !== 'cancel'">
								<b-button type="button" v-if="$store.state.permission.payment && models.is_close === false" @click="$bvModal.show('CustomerSatisfactionModal')" variant="success" class="btn-min-width float-right text-white">
									<i class="fa fa-star mr-2"></i>
									Satisfaction
								</b-button>
								<b-dropdown variant="dark-blue" class="pull-right">
									<template #button-content>
        								<i class="fa fa-print mr-2"></i>
    								</template>
									<b-dropdown-item @click="printFactureImage">Invoice (Image)</b-dropdown-item>
									<b-dropdown-item @click="printFacture">Invoice (PDF)</b-dropdown-item>
									<b-dropdown-item @click="printDeliveryNote">Delivery Note</b-dropdown-item>
								</b-dropdown>
							</template>
						</div>
					</div>
				</template>
			</b-card>
		</div>
		<b-modal
    			id="CustomerSatisfactionModal"
    			size="md"
    			hide-footer
    			hide-header
    			centered
    			content-class="csat-modal-content"
			>
    		<form class="form-horizontal" @submit.prevent="rateWo">
        		<b-card class="position-relative csat-modal-card">
            		<i class="fa fa-close btn-close-modal" @click="$bvModal.hide('CustomerSatisfactionModal')"></i>
            		<h5 class="mb-4 text-center csat-title">Please give us your star?</h5>
            		<div class="m-4 d-flex align-items-center justify-content-center">
                		<star-rating
                    		v-model="models.star"
                    		:increment="1"
                    		:show-rating="false"
                    		@rating-selected="onStarChange"
                    		:star-size="50"
                		></star-rating>
            		</div>
            		<div class="d-flex justify-content-center mb-3" style="font-size:3rem;">
                		<span v-if="models.star > 0">
                    		<span v-if="models.star <= 1">😭</span>
                    		<span v-else-if="models.star <= 2">🙏</span>
                    		<span v-else-if="models.star <= 3">😊</span>
                    		<span v-else-if="models.star <= 4">😍</span>
                    		<span v-else>❤️ 😍 ❤️</span>
                		</span>
            		</div>
            		<p class="text-center font-italic csat-feedback">{{ feedbackMessage }}</p>
            		<div class="d-flex justify-content-center mt-5">
						<button type="button" @click="$bvModal.hide('CustomerSatisfactionModal')" class="btn-action text-muted csat-btn">
							Cancel
						</button>
                		<b-button type="submit" variant="primary" class="btn-min-width float-right csat-btn">
                    		<i class="fa fa-save mr-2"></i>
							Save
                		</b-button>
            		</div>
        		</b-card>
    		</form>
		</b-modal>
		<b-modal id="cancelModal" size="md" hide-footer hide-header>
			<form class="form-horizontal" @submit.prevent="cancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelModal')"></i>
                    <h5 class="mb-4">Are you sure want to cancel this work order facture?</h5>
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
		<b-modal v-model="showDiscountInfo" hide-footer hide-header>
			<b-card class="position-relative">
				<i class="fa fa-close btn-close-modal" @click="showDiscountInfo = false"></i>
				<h5 class="mb-4">Discount Info</h5>
  				<div v-if="selectedDiscount">
  					<div><b>Name :</b> <span class="text-muted ml-2">{{ selectedDiscount.name }}</span></div>
  					<div><b>Discount Type :</b> <span class="text-muted ml-2">{{ selectedDiscount.discount_type }}</span></div>
  					<div><b>Value :</b> <span class="text-muted ml-2">{{ selectedDiscount.value }}</span></div>
					<div><b>Terms :</b> <span class="text-muted ml-2">{{ selectedDiscount.terms_cond }}</span></div>
				</div>
  				<div v-else>
    				<i>No Data Available</i>
  				</div>
  			</b-card>
		</b-modal>
	</div>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import Payment from './payment';
	import StarRating from 'vue-star-rating'

	export default {
		name: 'ViewWorkOrderFacture',
		components: {
			ResponseAlert,
			Payment,
			StarRating
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					work_order_detail: {
						vehicle_detail: {},
						customer_detail: {},
						parts: [],
						services: [],
						complaints: [],
						stooring_detail: {
							estimation_cost: 0,
						}
					},
					parts: {},
					services: {},
					star: 0
				},
				feedbackMessage: '',
				showDepositInfo: false,      // <--- Tambah ini
        		depositCustName: '',         // <--- Tambah ini
				specialDiscountUnlocked: false,
				loadingSpecialDiscount: false,
    			specialDiscountLoadingMessage: '',
    			maxSpecialDiscount: 0,
				specialDiscountInfo: { // untuk tahu info hitungan special discount
      				freq: null,
      				gross_profit: null,
      				percent: null,
    			},
				pph21Switch: false,
        		pph21Manual: false,
        		pph21Value: 0,
				serviceDiscountSwitch: false,
        		serviceDiscountValue: 0,
        		serviceDiscountNote: '',
				showServiceDiscountRow: false,
				discountDetailsMap: {}, // {id: {name, discount_type, value, ...}}
        		showDiscountInfo: false,
        		selectedDiscount: null,
			}
		},
		created() {
			let _ = this
			_.getById();
			this.showServiceDiscountRow = !!this.models.service_discount_active;
		},
		watch: {
    		'models.customer': {
        		handler(val) {
            		if (val && val.id) {
                		this.fetchCustomerDeposits(val.id);
            		}
        		},
        		immediate: true
    		},
    		'models.status': {
        		handler() {
            		if (this.models.customer && this.models.customer.id) {
                		this.fetchCustomerDeposits(this.models.customer.id);
            		}
        		}
    		},
			'models.special_discount': {
    			handler(val) {
        			// Jika special_discount diubah ke 0, kunci lagi kolom dan munculkan plane
        			if (Number(val) === 0) {
            			this.specialDiscountUnlocked = false;
        			}
        			// Batasi agar tidak melebihi maxSpecialDiscount
        			if (this.maxSpecialDiscount && Number(val) > Number(this.maxSpecialDiscount)) {
            			this.models.special_discount = this.maxSpecialDiscount;
        			}
    			}
			},
			'models.pph21_active': {
        		handler(val) {
            		this.pph21Switch = !!val;
            		if (val) {
                		this.pph21Value = this.models.pph21;
            		} else {
                		this.pph21Value = 0;
            		}
        		},
        		immediate: true
    		},
			'models.service_discount_active': {
        		handler(val) {
					this.showServiceDiscountRow = !!val;
            		this.serviceDiscountSwitch = !!val;
            		if (val) {
                		this.serviceDiscountValue = this.models.service_discount;
            		} else {
                		this.serviceDiscountValue = 0;
		            }
        		},
        		immediate: true
    		},
			showServiceDiscountRow(val) {
        		if (!val) {
		            this.serviceDiscountSwitch = false;
        		    this.serviceDiscountValue = 0;
            		this.updateServiceDiscount(); // update ke backend
		        }
    		},
			serviceDiscountValue(val) {
        		const max = this.getMaxServiceDiscount();
        		if (Number(val) > max) {
            		this.serviceDiscountValue = max;
		        }
    		},
		},
		mounted(){
			setTimeout(() => {
				window.scrollTo(0, document.body.scrollHeight);
			},500);
		},
		methods: {
			// getById() {
			// 	const _ = this;
			// 	if (_.$route.params.id) {
			// 		_.$axios.get(`${api.wo_facture}/${_.$route.params.id}`)
			// 			.then(res => {
			// 				_.models = res.data.data;
			// 			}).catch(() => _.$router.push({
			// 				name: 'page404'
			// 			}));
			// 	}				
			// },
			async getById() {
    			const _ = this;
    			if (_.$route.params.id) {
        			try {
            			const res = await _.$axios.get(`${api.wo_facture}/${_.$route.params.id}`);
            			_.models = res.data.data;
        			} catch {
            			_.$router.push({ name: 'page404' });
            			return;
			        }
			    }
    			await this.fetchAllDiscountDetails();
			},
			async fetchCustomerDeposits(customerId) {
        		const _ = this;
        		// hanya tampilkan jika status bukan cancel/paid
        		if (_.models.status === 'cancel' || _.models.status === 'paid') {
            		_.showDepositInfo = false;
            		return;
        		}
        		try {
            		const res = await _.$axios.get('/customer-deposit/available', {
                		params: { customer_id: customerId }
            		});
            		const deposits = res.data.data || [];
            		const available = deposits.find(d => d.status === 'approve' && d.remaining_amount > 0);
            		if (available) {
                		_.showDepositInfo = true;
                		_.depositCustName = available.cust_name || '';
            		} else {
                		_.showDepositInfo = false;
                		_.depositCustName = '';
            		}
        		} catch {
            		_.showDepositInfo = false;
            		_.depositCustName = '';
        		}
    		},
			destroy() {
				const _ = this;
				_.$dialog.confirm(
                    `
                        <div class="delete-dialog-custom text-center">
                            <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this work order facture ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Wo Facture',
                        html: true
                    })
					.then(() => {
						_.$axios.delete(`${api.wo_facture}/${_.models.id}`)
						.then(() => _.$router.push({
							name: _.config.uri
						}))
					}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
			updateSpecialDiscount(){
				const _ = this;
				_.$axios.post(`${api.wo_facture}/special_discount/${_.$route.params.id}`, {
					special_discount: _.models.special_discount,
				})
				.then(() => {
					_.getById();
				});
			},
			updateNote(){
				const _ = this;
				_.$axios.post(`${api.wo_facture}/update_note/${_.$route.params.id}`, {
					insurance_item: _.models.insurance_item,
				})
				.then(() => {
					_.getById();
				});
			},
			rateWo(){
				const _ = this;
				_.$axios.post(`${api.wo}/rate/${_.models.work_order_id}`, {
					star: _.models.star,
				})
				.then(() => {
					_.getById();
					_.$bvModal.hide('CustomerSatisfactionModal');
				});
			},
			printFacture() {
				const _ = this
				window.open(_.models.print_url);
			},
			printFactureImage() {
    			const _ = this
    			// Ganti url ke endpoint image
    			let url = _.models.print_url.replace('/print/', '/print-image/');
    			window.open(url);
			},
			printDeliveryNote() {
				const _ = this
				window.open(_.models.delivery_note_url);
			},
			checkCancelFacture() {
   		 		const _ = this;
    			_.$axios.get(`${api.wo_facture}/check-cancel/${_.models.id}`)
    			.then(() => {
        			_.$bvModal.show('cancelModal');
    			})
    			.catch(err => {
        			let msg = err.response && err.response.data && err.response.data.message
            			? err.response.data.message
            			: 'Cannot cancel this facture.';
        			_.$refs.response.setResponse(msg, 'danger');
    			});
			},
			cancel() {
				const _ = this;
				_.$axios.post(`${api.wo_facture}/cancel/${_.models.id}`,{
					cancel_reason: _.models.cancel_reason
				}).then(() => {
					_.getById();
					_.$bvModal.hide('cancelModal');
				});
			},
			onStarChange(star) {
				this.models.star = star;
				if (star <= 1) {
					this.feedbackMessage = '" We apologize for the bad experience you had. We hope you will not be discouraged from coming again. "';
				} else if (star <= 2) {
					this.feedbackMessage = '" Thank you for the stars. We apologize if there are many shortcomings. We will try to improve our services. "';
				} else if (star <= 3) {
					this.feedbackMessage = '" It is an honor that you have a good experience with us. We will strive to be better. "';
				} else if (star <= 4) {
					this.feedbackMessage = '" Happy to hear that you are satisfied with our service ! We hope you will fall in love with our service in the future. "';
				} else {
					this.feedbackMessage = '" Wow !!! We are very happy to receive such a high ranking. May you always be healthy and continue to be blessed with good fortune. Thank you ! "';
				}
			},
			async startSpecialDiscountLoading() {
    			const _ = this;
    				_.loadingSpecialDiscount = true;
    				_.specialDiscountLoadingMessage = "ask to management programs.";
    				// Step 1
    				setTimeout(() => {
      					_.specialDiscountLoadingMessage = "system trying to calculate this facture.";
      						// Step 2
      						setTimeout(() => {
        						_.specialDiscountLoadingMessage = "looking into the possibility of giving a discount.";
        						// Step 3
        						setTimeout(() => {
          							_.specialDiscountLoadingMessage = "waiting for calculate discount.";
          							// Step 4
          							setTimeout(async () => {
            							// Selesai loading, jalankan kalkulasi
            							await _.unlockAndCalculateSpecialDiscount();
            							_.loadingSpecialDiscount = false;
            							_.specialDiscountLoadingMessage = '';
          							}, 5000);
        						}, 3000);
      						}, 3000);
    				}, 4000);
  			},
  			async unlockAndCalculateSpecialDiscount() {
    			const _ = this;
    			try {
      				const res = await _.$axios.post(`${api.wo_facture}/calculate-special-discount/${_.$route.params.id}`);
      				const maxDiscount = res.data.data.special_discount;
      				_.models.special_discount = maxDiscount;
      				_.specialDiscountUnlocked = true;
      				_.maxSpecialDiscount = maxDiscount;
					// Simpan info kalkulasi ( utk tau hasil hitungan special discount)
    				_.specialDiscountInfo.freq = res.data.data.freq;
    				_.specialDiscountInfo.gross_profit = res.data.data.gross_profit;
    				_.specialDiscountInfo.percent = res.data.data.percent;
      				// Langsung simpan ke backend
      				await _.$axios.post(`${api.wo_facture}/special_discount/${_.$route.params.id}`, {
        				special_discount: maxDiscount,
      				});
      				_.getById(); // refresh data dari backend
    			} catch (e) {
      				_.$refs.response.setResponse('Failed to calculate special discount', 'danger');
    			}
  			},
    		updateSpecialDiscount() {
    			const _ = this;
    			// Batasi input user tidak boleh melebihi maxSpecialDiscount
    			if (_.maxSpecialDiscount && Number(_.models.special_discount) > Number(_.maxSpecialDiscount)) {
        			_.models.special_discount = _.maxSpecialDiscount;
    			}
    			// Jika user hapus jadi 0, kunci lagi kolom
    			if (_.models.special_discount == 0) {
        			_.specialDiscountUnlocked = false;
    			}
    			_.$axios.post(`${api.wo_facture}/special_discount/${_.$route.params.id}`, {
        			special_discount: _.models.special_discount,
    			})
    			.then(() => {
        			_.getById();
    			});
			},
			async updatePph21() {
        		const _ = this;
        		await _.$axios.post(`${api.wo_facture}/update-pph21/${_.$route.params.id}`, {
            		pph21: _.pph21Value,
            		pph21_active: _.pph21Switch,
        		});
        		_.getById();
    		},
    		onTogglePph21(val) {
    			this.pph21Switch = val;
    			if (val) {
        			// Hitung subtotal service
        			const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        			const coupon = Number(this.models.coupon_discount || 0);
        			this.pph21Value = Math.round(0.025 * (subtotalService - coupon));
    			} else {
        			this.pph21Value = 0;
    			}
    			this.updatePph21();
			},
    		onManualPph21Input(val) {
        		this.pph21Value = val;
        		this.updatePph21();
    		},
			async updateServiceDiscount() {
        		const _ = this;
		        await _.$axios.post(`${api.wo_facture}/update-service-discount/${_.$route.params.id}`, {
        		    service_discount: _.serviceDiscountValue,
            		service_discount_active: _.serviceDiscountSwitch,
        		});
        		_.getById();
    		},
    		// onToggleServiceDiscount(val) {
    		// 	this.serviceDiscountSwitch = val;
    		// 	if (val) {
        	// 		// Hitung subtotal service
        	// 		const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        	// 		const coupon = Number(this.models.coupon_discount || 0);
			//         // Ganti optional chaining dengan pengecekan manual
        	// 		const percentage = this.models.branch && this.models.branch.service_discount_percentage
            // 			? Number(this.models.branch.service_discount_percentage)
            // 			: 0;
        	// 		this.serviceDiscountValue = Math.round(percentage / 100 * (subtotalService - coupon));
			//     } else {
        	// 		this.serviceDiscountValue = 0;
			//     }
    		// 	this.updateServiceDiscount();
			// },
			// jika di bawah 200rb, diskon service tetap 5rb
			onToggleServiceDiscount(val) {
    			this.serviceDiscountSwitch = val;
    			if (val) {
        			// Hitung subtotal service
        			const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        			const coupon = Number(this.models.coupon_discount || 0);
        			const afterCoupon = subtotalService - coupon;
        			const percentage = this.models.branch && this.models.branch.service_discount_percentage
            			? Number(this.models.branch.service_discount_percentage)
            			: 0;
        			if (afterCoupon < 200000) {
            			this.serviceDiscountValue = 5000;
        			} else {
            			this.serviceDiscountValue = Math.round(percentage / 100 * afterCoupon);
			        }
    			} else {
        			this.serviceDiscountValue = 0;
			    }
    			this.updateServiceDiscount();
			},
    		onManualServiceDiscountInput(val) {
    			const max = this.getMaxServiceDiscount();
    			if (Number(val) > max) {
        			this.serviceDiscountValue = max;
    			} else {
        			this.serviceDiscountValue = val;
			    }
    			this.updateServiceDiscount();
			},
			getMaxServiceDiscount() {
        		const subtotalService = (this.models.services || []).reduce((sum, svc) => sum + Number(svc.subtotal || 0), 0);
        		const coupon = Number(this.models.coupon_discount || 0);
        		const afterCoupon = subtotalService - coupon;
        		const percentage = this.models.branch && this.models.branch.service_discount_percentage
            		? Number(this.models.branch.service_discount_percentage)
            		: 0;
        		if (afterCoupon < 200000) {
            		return 5000;
        		} else {
		            return Math.round(percentage / 100 * afterCoupon);
		        }
    		},
			onInputServiceDiscount(val) {
		        const max = this.getMaxServiceDiscount();
        		if (Number(val) > max) {
            		this.serviceDiscountValue = max;
        		} else {
            		this.serviceDiscountValue = val;
		        }
    		},
			async fetchAllDiscountDetails() {
  				const ids = new Set();
  				(this.models.services || []).forEach(s => { if (s.discount_id) ids.add(s.discount_id); });
  				(this.models.parts || []).forEach(p => { if (p.discount_id) ids.add(p.discount_id); });

  				if (ids.size === 0) {
    				this.discountDetailsMap = {};
    				return;
				}

  				const map = {};
  				await Promise.all(Array.from(ids).map(async id => {
    				try {
      					const res = await this.$axios.get(`${api.discount}/${id}`);
      					if (res.data && res.data.data) {
        					map[id] = res.data.data;
      					}
    				} catch (e) {}
  				}));
  				this.discountDetailsMap = { ...map };
			},
    		showDiscountDetail(id) {
        		this.selectedDiscount = this.discountDetailsMap[id] || null;
        		this.showDiscountInfo = true;
    		},
		},
	}
</script>
<style scoped>
.csat-modal-content {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 60vh;
    background: #f8fafc;
}

.csat-modal-card {
    padding: 2.5rem 2rem;
    font-size: 1.25rem;
    border-radius: 1.5rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
}

.csat-title {
    font-size: 2rem;
    font-weight: 700;
}

.csat-feedback {
    font-size: 1.2rem;
    min-height: 2.5rem;
}

.csat-btn {
    font-size: 1.2rem;
    padding: 0.75rem 2.5rem;
    margin: 0 0.5rem;
    border-radius: 0.75rem;
}
</style>
