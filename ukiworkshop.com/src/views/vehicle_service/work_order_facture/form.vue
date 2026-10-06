<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-4">
						<div class="d-flex align-items-center">
							<div class="input-group align-items-center">
								<div class="group-item">
									<p class="input-title">Date</p>
									<input type="date" v-model="models.date" @change="setExpiredAt" required data-vv-name="Date"/>
								</div>
								<div class="separator">
									/
								</div>
								<div class="group-item">
									<p class="input-title">Expire Date</p>
									<input type="date" v-model="models.expired_at" required data-vv-name="Expired Date"/>
								</div>
							</div>
						</div>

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
									<a href="javascript:void(0)" class="btn btn-default btn-sm w-100 mb-3" @click="$refs.work_order.show({status: 'close', status_payment: 'waiting_facture'})">
										<i class="fa fa-search mr-2" />Search Work Order
									</a>
								</div>
								<div v-if="errors.has('Work Order')">
									<p class="text-danger text-center">{{ errors.first('Work Order') }}</p>
								</div>
							</b-col>
							<template v-if="models.work_order_id">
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
							</template>
						</b-row>
					</b-col>
				</b-row>
				<template v-if="models.work_order_id">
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
					<b-row v-if="models.work_order_detail.type === 'Warranty'" class="row-section mx-0">
						<b-col md="2" class="py-3 title-section">
							Warranty Detail
						</b-col>
						<b-col md="10" class="py-3">
							<b-row>
								<b-col md="4">
									<b-form-group label="Main Operation">
										{{models.work_order_detail.main_operation}}
									</b-form-group>
									<b-form-group label="OFP">
										{{models.work_order_detail.ofp}}
									</b-form-group>
									<b-form-group label="Service History">
										<a v-if="models.work_order_detail.service_history" :href="models.work_order_detail.service_history" target="_blank">Open File</a>
										<span v-else>-</span>
									</b-form-group>
								</b-col>
								<b-col md="4">
									<b-form-group label="Form Delta">
										<a v-if="models.work_order_detail.form_delta" :href="models.work_order_detail.form_delta" target="_blank">Open File</a>
										<span v-else>-</span>
									</b-form-group>
									<b-form-group label="PWC">
										<a v-if="models.work_order_detail.pwc":href="models.work_order_detail.pwc" target="_blank">Open File</a>
										<span v-else>-</span>
									</b-form-group>
									<b-form-group label="File Attachment">
										<a v-if="models.work_order_detail.file_attacment" :href="models.work_order_detail.file_attacment" target="_blank">Open File</a>
										<span v-else>-</span>
									</b-form-group>
								</b-col>

								<b-col md="4">
									<b-form-group label="DPC">
										<b-form-group label="DPC">
											<a v-if="models.work_order_detail.dpc" :href="models.work_order_detail.dpc" target="_blank">Open File</a>
											<span v-else>-</span>
										</b-form-group>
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
										<th width="35%">Service</th>
										<th width="5%">Reason</th>
										<th width="20%" class="text-right">Price</th>
										<th width="20%" class="text-right">Discount</th>
										<th width="20%" class="text-right">Subtotal</th>
									</tr>
								</thead>
								<tbody>
									<template v-if="models.services.length > 0">
										<template v-for="(v,k) in models.services">
											<tr :key="k">
												<td>
													<template v-if="v.service_detail">
														<p class="m-0 fw-700">{{ v.service_detail.code }}</p>
														<p class="m-0 fw-500">{{ v.service_name }}</p>
														{{ v.service_detail.other_information }}
														<div style="font-size:10px;color:#888;">
                                                        	{{ v.service_detail.other_name }}
                                                    	</div>
														<p
            												v-if="v.service_detail.price !== undefined && Number(v.service_price) <= Number(v.service_detail.price)"
            												class="m-0 text-muted"
        												>
            												Database Price : {{ v.service_detail.price | currency }}
        												</p>
														<p
            												v-if="v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price)"
            												class="m-0 text-danger"
        												><br>
            												Service Advisor,<br/>set the price below the database price.
        												</p>
														<p
    														v-if="v.reason && v.reason.trim() !== ''"
    														class="m-0 text-muted"
														>
    														<b>Reason under database :</b><br>{{ v.reason }}
														</p>
													</template>
												</td>
												<td>
													{{ v.note || "-" }}
												</td>
												<td align="right">
													{{ v.service_price | currency}}
												</td>
												<td align="right">
													<div class="input-group mb-3">
														<money readonly class="form-control text-right" v-model="v.discount"/>
														<div class="input-group-prepend">
															<!-- <span v-if="v.discount === 0" class="input-group-text" @click="$refs.discount_modal.show({models: 'services', key: k}, {type: 'Service', customer_type_id: models.work_order_detail.customer_detail.customer_type_id, selectedServiceId: v.service_id})">
																<i class="fa fa-search"></i>
															</span> -->
															<!-- <span v-if="v.discount === 0" class="input-group-text"
    															@click="$refs.discount_modal.show(
        															{models: 'services', key: k},
        															{
            															type: 'Service',
            															customer_type_id: models.work_order_detail.customer_detail.customer_type_id,
            															selectedServiceId: v.service_id,
            															key: v.service_detail && v.service_detail.code ? v.service_detail.code : ''
        															}
    															)">
    															<i class="fa fa-search"></i>
																<span v-if="discountMap.services.includes(v.service_id)" class="circle green" style="width:8px;height:8px;display:inline-block;"></span>
															</span> -->
															<span
    															v-if="v.discount === 0"
    															class="input-group-text"
    															:class="{ 'disabled': v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price) }"
    															:style="v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price) ? 'pointer-events: none; opacity: 0.5;' : ''"
    															@click="!(v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price)) && $refs.discount_modal.show(
       		 														{models: 'services', key: k},
        															{
            															type: 'Service',
            															customer_type_id: models.work_order_detail.customer_detail.customer_type_id,
            															selectedServiceId: v.service_id,
            															key: v.service_detail && v.service_detail.code ? v.service_detail.code : ''
	        														}
    															)"
															>
    															<i class="fa fa-search"></i>
    															<span v-if="discountMap.services.includes(v.service_id)" class="circle green" style="width:8px;height:8px;display:inline-block;"></span>
															</span>
															<span v-else class="input-group-text" @click="removeDiscount('services', k)">
																<i class="fa fa-close"></i>
															</span>
														</div>
													</div>
												</td>
												<td align="right">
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
										<th width="25%">Part</th>
										<th class="text-right" width="15%">Qty</th>
										<th class="text-right" width="20%">Price</th>
										<th class="text-right" width="20%">Discount</th>
										<th class="text-right" width="20%">Subtotal</th>
									</tr>
								</thead>
								<tbody>
									<template v-if="models.parts.length > 0">
										<tr v-for="(v,k) in models.parts" :key="k">
											<td>
												<template v-if="v.part_detail">
													<p class="m-0 fw-700">{{ v.part_detail.barcode }}</p>
													<p class="m-0">{{ v.part_detail.part_name }}</p>
													<p
            											v-if="v.part_detail.price !== undefined && Number(v.price) <= Number(v.part_detail.price)"
            											class="m-0 text-muted"
        											>
            											Database Price : {{ v.part_detail.price | currency }}
        											</p>
													<p
            											v-if="v.part_detail.price !== undefined && Number(v.price) < Number(v.part_detail.price)"
            											class="m-0 text-danger"
        											>
            											Service Advisor / Partman,<br/>set the price below the database price.
        											</p>
												</template>
											</td>
											<td align="right">
												{{ v.qty }}
											</td>
											<td align="right">
												{{v.price | currency }}
											</td>
											<td align="right">
												<div class="input-group mb-3">
													<money readonly class="form-control text-right" v-model="v.discount"/>
													<div class="input-group-prepend">
														<!-- <span v-if="v.discount === 0" class="input-group-text" @click="$refs.discount_modal.show({models: 'parts', key: k}, {type: 'Part', customer_type_id: models.work_order_detail.customer_detail.customer_type_id, selectedPartId: v.part_id})">
															<i class="fa fa-search"></i>
														</span> -->
														<!-- <span v-if="v.discount === 0" class="input-group-text"
    														@click="$refs.discount_modal.show(
        														{models: 'parts', key: k},
        														{
            														type: 'Part',
            														customer_type_id: models.work_order_detail.customer_detail.customer_type_id,
            														selectedPartId: v.part_id,
            														key: v.part_detail && (v.part_detail.code || v.part_detail.barcode) ? (v.part_detail.code || v.part_detail.barcode) : ''
        														}
    														)">
    														<i class="fa fa-search"></i>
															<span v-if="discountMap.parts.includes(v.part_id)" class="circle green" style="width:8px;height:8px;display:inline-block;"></span>
														</span> -->
														<span
    														v-if="v.discount === 0"
    														class="input-group-text"
    														:class="{ 'disabled': v.part_detail.price !== undefined && Number(v.price) < Number(v.part_detail.price) }"
    														:style="v.part_detail.price !== undefined && Number(v.price) < Number(v.part_detail.price) ? 'pointer-events: none; opacity: 0.5;' : ''"
    														@click="!(v.part_detail.price !== undefined && Number(v.price) < Number(v.part_detail.price)) && $refs.discount_modal.show(
        														{models: 'parts', key: k},
														        {
            														type: 'Part',
            														customer_type_id: models.work_order_detail.customer_detail.customer_type_id,
            														selectedPartId: v.part_id,
            														key: v.part_detail && (v.part_detail.code || v.part_detail.barcode) ? (v.part_detail.code || v.part_detail.barcode) : ''
        														}
    														)"
														>
    														<i class="fa fa-search"></i>
    														<span v-if="discountMap.parts.includes(v.part_id)" class="circle green" style="width:8px;height:8px;display:inline-block;"></span>
														</span>
														<span v-else class="input-group-text" @click="removeDiscount('parts', k)">
															<i class="fa fa-close"></i>
														</span>
													</div>
												</div>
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
					<b-row class="row-section mx-0" v-if="models.subtotal">
						<b-col md="2" class="py-3 title-section">
							Calculation
						</b-col>
						<b-col md="10" class="py-3">
							<template>
								
								<!-- <div class="d-flex my-3 align-items-center">
									<label class="w-25 fw-700">Check Limit:</label>
									<p class="w-75 fw-700 m-0 d-flex align-items-center">
										<input type="checkbox" class="mr-1" :true-value="true" :false-value="false" v-model="models.check_limit"/>
									</p>
								</div> -->
								<div class="d-flex my-3 align-items-center" v-if="showForceLimitToggle">
    								<p class="w-75 fw-700 m-0 d-flex align-items-center">
        								<b-form-checkbox v-model="models.force_limit" switch size="sm">
            								Force Credit Limit
        								</b-form-checkbox>
    								</p>
								</div>
								<div class="d-flex my-3" v-if="branchLimits.length > 0">
    								<div class="w-100">
        								<div class="alert alert-danger p-2 mb-2 text-left">
            								<b>This customer has reached the credit limit at another branch.</b>
            								<ul class="mb-0 pl-3">
                								<li v-for="b in branchLimits" :key="b.branch_id">
                    								{{ b.branch_name }} : {{ b.debit | currency }}
                								</li>
            								</ul>
        								</div>
    								</div>
								</div>
								<div class="d-flex my-3 align-items-center">
									<label class="w-25 fw-700">Note:</label>
									<textarea v-model="models.note" rows="3" class="w-75 form-control"></textarea>
								</div>
								<div class="d-flex my-3 align-items-center">
									<label class="w-25 fw-700">Insurance Item:</label>
									<input type="text" v-model="models.insurance_item" class="w-75 form-control"/>
								</div>
								<div class="d-flex my-3">
									<label class="w-25 fw-700 m-0">Subtotal:</label>
									<p class="w-75 fw-700 m-0">{{models.subtotal | currency}}</p>
								</div>
								<div class="d-flex my-3">
									<label class="w-25 fw-700 m-0">Coupon Service:</label>
									<div class="w-75 fw-700 m-0">
										<div class="input-group mb-3">
											<money readonly v-model="models.coupon_discount" class="form-control"/>
											<div class="input-group-prepend">
												<span v-if="models.coupon_discount === 0" class="input-group-text" @click="$refs.discount_modal.show({models: 'coupon_discount'}, {type: 'Coupon', selectedServiceIds: models.services.map(s => s.service_id), key: couponSearchName})">
													<i class="fa fa-search"></i>
													<span
        												v-if="models.services.some(s => discountMap.coupons.includes(s.service_id))"
        												class="circle green"
        												style="width:8px;height:8px;display:inline-block;"
    												></span>
												</span>
												<span v-else class="input-group-text" @click="removeDiscount('coupon_discount')">
													<i class="fa fa-close"></i>
												</span>
											</div>
										</div>
									</div>
								</div>
								<div class="d-flex my-3">
									<label class="w-25 fw-700 m-0">Voucher:</label>
									<div class="w-75 fw-700 m-0">
										<div class="input-group mb-3">
											<money readonly v-model="models.voucher_discount" class="form-control"/>
											<div class="input-group-prepend">
												<span v-if="models.voucher_discount === 0" class="input-group-text" @click="$refs.discount_modal.show({models: 'voucher_discount'}, {type: 'Voucher'})">
													<i class="fa fa-search"></i>
												</span>
												<span v-else class="input-group-text" @click="removeDiscount('voucher_discount')">
													<i class="fa fa-close"></i>
												</span>
											</div>
										</div>
									</div>
								</div>
								<div class="d-flex my-3">
    								<label class="w-25 fw-700 m-0">Tax ( {{ models.tax_percent }}% ):</label>
    								<p class="w-75 fw-700 m-0 d-flex align-items-center">
        								<input type="checkbox" class="mr-1" :true-value="true" :false-value="false" v-model="models.is_tax"/> {{models.tax | currency}}
    								</p>
								</div>
								<div class="d-flex my-3">
									<label class="w-25 fw-700 m-0">Materai:</label>
									<p class="w-75 fw-700 m-0">
										<money v-model="models.materai" class="form-control"/>
									</p>
								</div>
								<div class="d-flex my-3">
									<label class="w-25 fw-700 m-0">Grand Total:</label>
									<p class="w-75 fw-700 m-0">{{models.grand_total | currency}}</p>
								</div>
							</template>
						</b-col>
					</b-row>
				</template>
				<template #footer>
					<div class="d-flex justify-content-between align-items-center">
                        <div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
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
				</template>
			</b-card>
			<WorkOrderModal ref="work_order" @selectWorkOrder="selectWorkOrder"/>
			<DiscountModal ref="discount_modal" @selectDiscount="selectDiscount"/>
		</div>
	</form>
</template>
<style scoped>
.circle.green {
    background: #05ae3a;
    border-radius: 50%;
}
</style>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import WorkOrderModal from '@/components/modals/work_order/index_v2.vue';
	import DiscountModal from '@/components/modals/discount';
	import moment from 'moment';

	export default {
		name: 'FormPurchaseOrderFacture',
		components: {
			ResponseAlert,
			WorkOrderModal,
			DiscountModal,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					work_order_id: "",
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
					date: moment().format('YYYY-MM-DD'),
					expired_at: moment().format('YYYY-MM-DD'),
					subtotal: 0,
					check_limit: true,
					force_limit: false,
					is_tax: false,
					tax: 0,
					tax_percent: 0,
					materai: 0,
					coupon_discount: 0,
					coupon_detail: {},
					voucher_discount: 0,
					special_discount: 0,
					grand_total: 0,
					note: "",
					insurance_item: "",
					parts: [],
					services: [],
				},
				masters: {
					
				},
				discountMap: {
            		parts: [],
            		services: [],
					coupons: [],
        		},
				couponSearchName: "",
				showForceLimitToggle: false,
				branchLimits: [],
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
			// 		_.$axios.get(`${api.wo_facture}/${_.$route.params.id}`)
			// 			.then(res => {
			// 				const { data } = res.data;
			// 				_.models.work_order_id = data.work_order_id;
			// 				_.models.work_order_detail = data.work_order_detail;
			// 				_.models.date = data.date;
			// 				_.models.expired_at = data.expired_at;
			// 				_.models.subtotal = data.subtotal;
			// 				_.models.tax = data.tax;
			// 				_.models.materai = data.materai;
			// 				_.models.coupon_discount = data.coupon_discount;
			// 				_.models.coupon_detail = data.coupon_detail;
			// 				_.models.voucher_discount = data.voucher_discount;
			// 				_.models.special_discount = data.special_discount;
			// 				_.models.grand_total = data.grand_total;
			// 				_.models.note = data.note;
			// 				_.models.insurance_item = data.insurance_item;
			// 				_.models.status = data.status;
			// 				_.models.parts = data.parts;
			// 				_.models.services = data.services;
			// 				// Pastikan service_detail selalu object
            //     			_.models.services = data.services.map(s => {
            //         			if (typeof s.service_detail === 'string') {
            //             			try {
            //                 			s.service_detail = JSON.parse(s.service_detail);
            //             			} catch (e) {
            //                 			s.service_detail = {};
            //             			}
            //         			}
			// 					// Jika hasil parsing masih punya property service_detail, flatten
    		// 					if (s.service_detail && s.service_detail.service_detail) {
        	// 						s.service_detail = s.service_detail.service_detail;
			// 					}
            //         			return s;
            //     			});
			// 				// Ambil tax percent dari branch (saat edit)
            //     			if (data.work_order_detail && data.work_order_detail.branch_id) {
            //         			_.$axios.get(`${api.branch}/${data.work_order_detail.branch_id}`)
            //             			.then(branchRes => {
            //                 			_.models.tax_percent = branchRes.data.data.tax || 0;
            //                 			_.models.is_tax = _.models.tax > 0 ? true : false;
            //                 			_.calculate();
            //              			});
            //     			} else {
            //         			_.models.is_tax = _.models.tax > 0 ? true : false;
            //         			_.calculate();
            //     			}
			// 				_.fetchDiscountMap();
            // 			})
            // 			.catch(() => _.$router.push({
            //     			name: 'page404'
            // 			}));
			// 	}
			// },
			async getById() {
    			const _ = this;
    			if (_.$route.params.id) {
        			try {
            			const res = await _.$axios.get(`${api.wo_facture}/${_.$route.params.id}`);
            			const { data } = res.data;
            			_.models.work_order_id = data.work_order_id;
            			_.models.work_order_detail = data.work_order_detail;
            			_.models.date = data.date;
            			_.models.expired_at = data.expired_at;
            			_.models.subtotal = data.subtotal;
            			_.models.tax = data.tax;
            			_.models.materai = data.materai;
            			_.models.coupon_discount = data.coupon_discount;
            			_.models.coupon_detail = data.coupon_detail;
            			_.models.voucher_discount = data.voucher_discount;
            			_.models.special_discount = data.special_discount;
            			_.models.grand_total = data.grand_total;
            			_.models.note = data.note;
            			_.models.insurance_item = data.insurance_item;
            			_.models.status = data.status;
            			_.models.parts = data.parts;
            			_.models.services = data.services;
            			// Pastikan service_detail selalu object
            			_.models.services = data.services.map(s => {
                			if (typeof s.service_detail === 'string') {
                    			try {
                        			s.service_detail = JSON.parse(s.service_detail);
                    			} catch (e) {
                        			s.service_detail = {};
                    			}
                			}
                			// Jika hasil parsing masih punya property service_detail, flatten
                			if (s.service_detail && s.service_detail.service_detail) {
                    			s.service_detail = s.service_detail.service_detail;
                			}
                			return s;
            			});
            			// Ambil tax percent dari branch (saat edit)
            			if (data.work_order_detail && data.work_order_detail.branch_id) {
                			try {
                    			const branchRes = await _.$axios.get(`${api.branch}/${data.work_order_detail.branch_id}`);
                    			_.models.tax_percent = branchRes.data.data.tax || 0;
                    			_.models.is_tax = _.models.tax > 0 ? true : false;
                    			_.calculate();
                			} catch (e) {
                    			_.models.is_tax = _.models.tax > 0 ? true : false;
                    			_.calculate();
                			}
            			} else {
                			_.models.is_tax = _.models.tax > 0 ? true : false;
                			_.calculate();
            			}
            			// Ambil info hutang cabang lain saat edit
            			if (data.work_order_detail && data.work_order_detail.customer_detail && data.work_order_detail.branch_id) {
                			const customerId = data.work_order_detail.customer_detail.id;
                			const branchId = data.work_order_detail.branch_id;
                			try {
                    			const resCredit = await _.$axios.get(`/customer/${customerId}/credit-status?branch_id=${branchId}`);
                    			_.branchLimits = resCredit.data.data.branch_limits || [];
                			} catch (e) {
                    			_.branchLimits = [];
                			}
            			}
            			_.fetchDiscountMap();
        			} catch (e) {
            			_.$router.push({
                			name: 'page404'
            			});
        			}
    			}
			},
			async selectWorkOrder(row){
				const _ = this;
				_.models.work_order_id = row.id;
				_.models.work_order_detail = row;
				_.models.parts = [];
				_.models.services = [];
				// Ambil tax percent dari branch
    			_.$axios.get(`${api.branch}/${row.branch_id}`)
        			.then(res => {
            			_.models.tax_percent = res.data.data.tax || 0;
            			_.calculate();
        			});
				row.services.forEach((v) => {
					_.models.services.push({
						service_id: v.service_id,
						service_name: v.service_name,
						service_price: v.service_price,
						service_detail: v.service_detail,
						reason: v.reason,
						discount: 0,
						subtotal: v.service_price
					});
				});

				row.parts.forEach((v) => {
					_.models.parts.push({
						part_id: v.part_id,
						part_name: v.part_name,
						part_detail: v.part_detail,
						qty: v.qty,
						price: v.price,
						discount: 0,
						subtotal: v.qty * v.price
					});
				});

				const customerId = row.customer_detail.id;
    			const branchId = row.branch_id;
    			try {
        			const resCredit = await _.$axios.get(`/customer/${customerId}/credit-status?branch_id=${branchId}`);
        			_.branchLimits = resCredit.data.data.branch_limits || [];
    			} catch (e) {
        			_.branchLimits = [];
    			}

				_.calculate();
				_.setExpiredAt();
				_.fetchDiscountMap();
			},
			async fetchDiscountMap() {
    			const _ = this;
    			const partIds = _.models.parts.map(p => p.part_id);
    			const serviceIds = _.models.services.map(s => s.service_id);
    			const customerTypeId = _.models.work_order_detail.customer_detail.customer_type_id;

    			// Ambil diskon part
    			let partDiscounts = [];
    			if (partIds.length) {
        			const res = await _.$axios.get(`${api.discount}?type=Part&part_ids=${partIds.join(',')}&active_period=true`);
        			partDiscounts = res.data.data.data || [];
    			}
    			// Ambil diskon service
    			let serviceDiscounts = [];
    			if (serviceIds.length) {
        			const res = await _.$axios.get(`${api.discount}?type=Service&service_ids=${serviceIds.join(',')}&active_period=true`);
        			serviceDiscounts = res.data.data.data || [];
    			}
    			// Ambil diskon coupon
    			let couponDiscounts = [];
    			if (serviceIds.length) {
        			const res = await _.$axios.get(`${api.discount}?type=Coupon&service_ids=${serviceIds.join(',')}&active_period=true`);
        			couponDiscounts = res.data.data.data || [];
    			}

    			// Filter diskon sesuai customer_type_id
    			const filterByCustomerType = d =>
        			d.customer_type_id == customerTypeId || d.customer_type_id === 'all';

    			// Simpan id yang punya diskon dan customer_type_id sesuai
    			_.discountMap.parts = [];
    			partDiscounts.filter(filterByCustomerType).forEach(d => {
        			d.parts.forEach(p => {
            			if (!_.discountMap.parts.includes(p.part_id)) {
                			_.discountMap.parts.push(p.part_id);
            			}
        			});
    			});
    			_.discountMap.services = [];
    			serviceDiscounts.filter(filterByCustomerType).forEach(d => {
        			d.services.forEach(s => {
            			if (!_.discountMap.services.includes(s.service_id)) {
                			_.discountMap.services.push(s.service_id);
            			}
        			});
    			});
    			_.discountMap.coupons = [];
    			couponDiscounts.filter(filterByCustomerType).forEach(d => {
        			if (d.services && d.services.length) {
            			d.services.forEach(s => {
                			if (serviceIds.includes(s.service_id) && !_.discountMap.coupons.includes(s.service_id)) {
                    			_.discountMap.coupons.push(s.service_id);
                			}
            			});
        			}
    			});

    			// Ambil nama diskon coupon yang cocok (ambil yang pertama saja)
    			_.couponSearchName = "";
    			for (let d of couponDiscounts.filter(filterByCustomerType)) {
        			if (d.services && d.services.some(s => serviceIds.includes(s.service_id))) {
            			_.couponSearchName = d.name;
            			break;
        			}
    			}
			},
			selectDiscount(target, row){
				const _ = this;

				if(target.models === 'parts' || target.models === 'services'){
					let discount = 0;
					let subtotal = 0;
					if(target.models === 'parts'){

						const max_discount_percent = Number(_.models.parts[target.key].part_detail.maximum_discount);
						const price = _.models.parts[target.key].price;
						let discount = row.discount_type === 'percent' ? Number(row.value) / 100 * (_.models.parts[target.key].price * _.models.parts[target.key].qty) : row.value;
						const max_discount = row.discount_type === 'percent' ? max_discount_percent : max_discount_percent / 100 * price;
						if(max_discount >= Number(row.value) || max_discount == 0){
							subtotal = Number(_.models.parts[target.key].price) * Number(_.models.parts[target.key].qty)
							discount = row.discount_type === 'percent' ? row.value / 100 * subtotal : row.value;
							subtotal = subtotal - discount;
							_.models[target.models][target.key].discount = discount;
							_.models[target.models][target.key].subtotal = subtotal;
							_.models[target.models][target.key].discount_id = row.id; // <-- Tambah discount_id

						} else {
							alert("Discount is more than maximal discount of sparepart");
						}
					}

					if(target.models === 'services'){
						discount = row.discount_type === 'percent' ? row.value / 100 * Number(_.models.services[target.key].service_price) : row.value;
						subtotal = Number(_.models.services[target.key].service_price) - discount;
						_.models[target.models][target.key].discount = discount;
						_.models[target.models][target.key].subtotal = subtotal;
						_.models[target.models][target.key].discount_id = row.id; // <-- Tambah discount_id
					}
				}
				if(target.models === 'coupon_discount' ){
					_.models.coupon_discount = row.discount_type === 'percent' ? row.value / 100 * _.models.subtotal : row.value;
					_.models.coupon_detail = row;
				}
				if(target.models === 'voucher_discount' ){
					_.models.voucher_discount = row.discount_type === 'percent' ? row.value / 100 * _.models.subtotal : row.value;
				}
			},
			removeDiscount(models, key){
				const _ = this;
				if(models === 'parts'){
					_.models[models][key].discount = 0;
					_.models[models][key].subtotal = Number(_.models.parts[key].price) * Number(_.models.parts[key].qty);
					_.models[models][key].discount_id = null; // <-- Hapus discount_id
				}
				if(models === 'services'){
					_.models[models][key].discount = 0;
					_.models[models][key].subtotal = _.models.services[key].service_price;
					_.models[models][key].discount_id = null; // <-- Hapus discount_id
				}
				// if(models === 'services'){
				// 	_.models[models][key].subtotal = _.models.services[key].service_price;
				// }
				if(models === 'coupon_discount' || models === 'voucher_discount'){
					_.models[models] = 0;
				}
				
			},
			calculate(){
				const _ = this;
				_.models.grand_total = 0;
				_.models.subtotal = 0;
				if(_.models.work_order_detail.type === 'Stooring'){
					_.models.subtotal = _.models.work_order_detail.stooring_detail.estimation_cost;
				}
				_.models.services.forEach((v) => {
					_.models.subtotal += Number(v.subtotal);
				});

				_.models.parts.forEach((v) => {
					_.models.subtotal += Number(v.subtotal);
				});
				_.models.tax = (_.models.is_tax === true) ? (_.models.tax_percent / 100 * _.models.subtotal).toFixed(0) : 0;
				_.models.grand_total = _.models.subtotal + Number(_.models.tax) + Number(_.models.materai) - Number(_.models.special_discount) - Number(_.models.voucher_discount) - Number(_.models.coupon_discount);
			},
			setExpiredAt(){
				const _ = this;
				let top = 0;
				if(_.models.work_order_detail && _.models.work_order_detail.customer_detail){
					top = _.models.work_order_detail.customer_detail.customer_type ?  _.models.work_order_detail.customer_detail.customer_type.top : 0;
				}
				_.models.expired_at = moment(_.models.date).add(top, 'days').format('YYYY-MM-DD');
			},
			save() {
				const _ = this;
				_.$validator.validate().then(valid => {
					if (valid) {

						// --- VALIDASI HARGA PART ---
            			let priceError = "";
            			if (_.models.work_order_detail.type !== 'Warranty') {
            				_.models.parts.forEach((v, idx) => {
                				if (v.part_detail && v.price !== undefined && v.discount !== undefined) {
                    				const sellPrice = Number(v.part_detail.price);
                    				const maxDiscount = Number(v.part_detail.maximum_discount);
                    				const minPrice = sellPrice - (sellPrice * maxDiscount / 100);
                    				const userPrice = Number(v.price) - (Number(v.discount) / Number(v.qty));
	                    			if (userPrice < minPrice) {
    	                    			priceError = `${v.part_detail.code || v.part_detail.barcode} hit the minimum price.`;
        	            			}
            	    			}
            				});
						}
            			if (priceError) {
                			_.$refs.response.setResponse(priceError, 'danger');
                			window.scrollTo(0, 0);
                			return;
            			}
						
						_.models.check_limit = !_.models.force_limit;

						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.wo_facture, _.models);
						} else {
							request = _.$axios.post(`${api.wo_facture}/${_.$route.params.id}`, _.models);
						}
						request
							.then((resp) => {
								_.showForceLimitToggle = false;
								_.$router.push({
									name: "viewWorkOrderFacture",
									params: {
										id: resp.data.data.work_order_facture.id
									}
								})
							})
							.catch(error => {
    							// cek error dari backend
    							var msg = (error.response && error.response.data && error.response.data.message) ? error.response.data.message : "";
    							_.$refs.response.setResponse(msg, 'danger');
    							// tampilkan toggle hanya jika error limit
    							if (msg.toLowerCase().includes('credit limit')) {
        							_.showForceLimitToggle = true;
    							}
    							window.scrollTo(0, 0);
							});
					} else {
						window.scrollTo(0, 0);
					}
				});
			}
		},
		watch:{
			'models.is_tax': {
				handler(){
					this.calculate()
				},
			},
			'models.materai': {
				handler(){
					this.calculate()
				},
			},
			'models.special_discount': {
				handler(){
					this.calculate()
				},
			},
			'models.coupon_discount': {
				handler(){
					this.calculate()
				},
			},
			'models.voucher_discount': {
				handler(){
					this.calculate()
				},
			},
			'models.services': {
				handler(){
					this.calculate()
				},
				deep: true
			},
			'models.parts': {
				handler(){
					this.calculate()
				},
				deep: true
			},
		}
	}
</script>
