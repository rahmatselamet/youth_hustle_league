<template>
    <div>
        <b-row>
            <b-col md="12" class="mb-2">
                <div class="d-flex align-items-center">
                    <div class="input-group align-items-center">
                        <div class="group-item">
                            <p class="input-title">Date</p>
                            <p class="m-0">{{models.date | formatDate}}</p>
                        </div>
                        <div class="separator">
                            /
                        </div>
                        <div class="group-item">
                            <p class="input-title">Expire Date</p>
                            <p class="m-0">{{models.expired_at | formatDate}}</p>
                        </div>
                        <div v-if="models.rating > 0" class="group-item ml-3">
                            <star-rating v-model="models.rating" :increment="0.5" :read-only="true" :show-rating="false" :star-size="20"></star-rating>
                        </div>
                    </div>
                </div>

            </b-col>
        </b-row>
        <b-row>
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.work_order class="btn-collapse-form w-100 d-inline-block text-center">Work Order Information</a>
				<b-collapse :visible="['service_advisor','foreman','mechanic','partman','admin'].includes(role) ? false : true" id="work_order" class="row-section border-top-0">
					<b-card>
                        <b-row>
                            <b-col md="6">
                                <b-form-group label="Type">
                                    {{models.type}} {{ models.wo_return_number ? ' - Return' : '' }}
                                </b-form-group>
                                <b-form-group v-if="models.wo_return_number" label="Return Number">
                                    <b>{{models.wo_return_number}}</b>
                                </b-form-group>
                                <b-form-group label="Estimator" v-if="models.estimation_created_by">
                                    <span v-if="typeof models.estimation_created_by === 'string'">
                                        {{ JSON.parse(models.estimation_created_by).name }}
                                    </span>
                                    <span v-else-if="models.estimation_created_by.name">
                                        {{ models.estimation_created_by.name }}
                                    </span>
                                </b-form-group>
                            </b-col>
                            <b-col md="6">
                                <b-form-group label="Service Advisor" v-if="models.created_by">
                                    {{models.created_by.name}}
                                </b-form-group>
                                <b-form-group label="Foreman" v-if="models.karu_detail">
                                    {{models.karu_detail.name || "-"}}
                                </b-form-group>
                            </b-col>
                        </b-row>
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row>
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.status class="btn-collapse-form w-100 d-inline-block text-center">Status Information</a>
				<b-collapse :visible="['mechanic','partman','admin'].includes(role) ? false : true"  id="status" class="row-section border-top-0">
					<b-card>
                        <b-row>
                            <b-col md="6">
                                <b-form-group label="Status Work Order">
                                    {{models.status_display}} <i v-if="models.status == 'cancel'"> - {{models.cancel_reason}}</i>
                                </b-form-group>
                                <b-form-group label="Complaint Status ">
                                    {{models.status_complaints_display}}
                                </b-form-group>
                                <b-form-group label="Unit Checklist">
                                    <a class="fw-700 text-underline" @click="$emit('openUnitChecklist')" href="javascript:void(0);">{{models.status_unit_checklist_display}}</a>
                                </b-form-group>
                                <b-form-group label="Mechanic Status ">
                                    {{models.mechanic_status_display}}
                                </b-form-group>
                            </b-col>
                            <b-col md="6">
                                <b-form-group label="Part Status">
                                    {{models.partman_status_display || "-"}}
                                </b-form-group>
                                <b-form-group label="Payment Status ">
                                    {{models.status_payment_display}}
                                </b-form-group>
                                <b-form-group label="Note to customer">
                                    {{models.note || "-"}}
                                </b-form-group>
                                <b-form-group label="Used Part Image">
                                    <template v-if="role === 'foreman'">
                                        <!-- <template v-if="['checking_karu', 'checking_sa', 'close'].includes(models.status)">
                                            <div> -->
                                        <div v-if="models.status === 'checking_karu'">
                                            <input
                                                type="file"
                                                accept="image/png, image/gif, image/jpeg, image/jpg"
                                                v-on:change="uploadSecondPart"
                                            />
                                            <div v-if="models.files" class="mt-1">
                                                <a
                                                    :href="models.files"
                                                    class="fw-700 text-underline d-block"
                                                    target="_blank"
                                                >
                                                    Open File
                                                </a>
                                            </div>
                                        </div>
                                        <div v-else>
                                            <template v-if="models.files">
                                                <a :href="models.files" class="fw-700 text-underline d-block" target="_blank">Open File</a>
                                            </template>
                                            <template v-else>-</template>
                                        </div>
                                    </template>
                                        <!-- <span v-else>-</span> -->
                                    <!-- </template> -->
                                    <template v-else>
                                        <template v-if="models.files">
                                            <a :href="models.files" class="fw-700 text-underline d-block" target="_blank">Open File</a>
                                        </template>
                                        <template v-else>-</template>
                                    </template>
                                </b-form-group>
                            </b-col>
                        </b-row>
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row>
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.Vehicle class="btn-collapse-form w-100 d-inline-block text-center">Vehicle Information</a>
				<b-collapse visible id="Vehicle" class="row-section border-top-0">
					<b-card>
                        <b-row v-if="models.vehicle_detail">
                            <b-col md="4">
                                <b-form-group label="Vehicle Number">
                                    {{ models.vehicle_detail.vehicle_number }}
                                </b-form-group>
                                <b-form-group v-if="models.vehicle_detail.brand_detail" label="Manufacturer">
                                    {{ models.vehicle_detail.brand_detail.name }}
                                </b-form-group>
                                <b-form-group v-if="models.vehicle_detail.type_detail" label="Type">
                                    {{ models.vehicle_detail.type_detail.name }}
                                </b-form-group>
                                <b-form-group v-if="models.vehicle_detail.model_detail" label="Model">
                                    {{ models.vehicle_detail.model_detail.model }}
                                </b-form-group>
                                <b-form-group v-if="models.vehicle_detail.model_detail" label="CC">
                                    {{ models.vehicle_detail.model_detail.cc }}
                                </b-form-group>
                                <b-form-group v-if="models.vehicle_detail.model_detail" label="Engine">
                                    {{ models.vehicle_detail.model_detail.engine_name }}
                                </b-form-group>
                            </b-col>
                            <b-col md="4">
                                <b-form-group v-if="models.vehicle_detail.model_detail" label="Cylinder">
                                    {{ models.vehicle_detail.model_detail.cylinder }}
                                </b-form-group>
                                <b-form-group v-if="models.vehicle_detail" label="Year">
                                    {{ models.vehicle_detail.year_production }}
                                </b-form-group>
                                <b-form-group v-if="models.vehicle_detail.color_detail" label="Color">
                                    {{ models.vehicle_detail.color_detail.name }}
                                </b-form-group>
                                <b-form-group label="Chassis Number">
                                    {{ models.vehicle_detail.chassis_number }}
                                </b-form-group>
                                <b-form-group label="Engine Number">
                                    {{ models.vehicle_detail.engine_number }}
                                </b-form-group>
                                <b-form-group label="Date Vehicle Registration">
									{{ models.vehicle_detail.stnk_date | formatDate }}
								</b-form-group>
                            </b-col>
                            <b-col md="4">
                                <b-form-group label="Transmission">
                                    {{ models.vehicle_detail.transmission }}
                                </b-form-group>
                                <b-form-group label="Current Odometer">
                                    {{models.odometer_in | currency}}
                                </b-form-group>
                                <b-form-group label="Date of Receive Car">
                                    {{models.submission_date | formatDate}}
                                </b-form-group>
                                <b-form-group v-if="models.vehicle_detail.model_detail" label="Image Model">
									<b-img class="img-transparant" v-if="models.vehicle_detail.model_detail.image" :src="models.vehicle_detail.model_detail.image" thumbnail/>
								</b-form-group>
                            </b-col>
                        </b-row>
                        <footer class="d-flex justify-content-end">
                            <b-button class="badge badge-success" size="sm" variant="success" @click="openVehicleHistoryModal">
                                <i class="fa fa-history mr-2"></i>
                                History
                            </b-button>
                        </footer>
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row>
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.Customer class="btn-collapse-form w-100 d-inline-block text-center">Customer Information</a>
				<b-collapse :visible="['foreman','mechanic','partman'].includes(role) ? false : true" id="Customer" class="row-section border-top-0">
					<b-card>
                        <b-row v-if="models.customer_detail">
                            <b-col md="6">
                                <b-form-group label="Name">
                                    {{ models.customer_detail.name }}
                                </b-form-group>
                                <b-form-group label="Address">
                                    {{ models.customer_detail.address }}<br>
                                    <template v-if="models.customer_detail.city && models.customer_detail.province">
                                        {{ models.customer_detail.city.name }} {{ models.customer_detail.province.name }}
                                    </template>
                                </b-form-group>
                                <b-form-group label="Phone">
                                    {{ models.customer_detail.phone }}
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
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row v-if="models.type === 'Stooring'">
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.Stooring class="btn-collapse-form w-100 d-inline-block text-center">Stooring Information</a>
				<b-collapse visible id="Stooring" class="row-section border-top-0">
					<b-card>
                        <b-row>
                            <b-col md="6">
                                <b-form-group label="Visit By">
                                    {{ models.stooring_detail.visit_by ? models.stooring_detail.visit_by.toUpperCase() : '' }}
                                </b-form-group>
                                <b-form-group label="Distance">
                                    {{models.stooring_detail.distance}}
                                </b-form-group>
                            </b-col>
                            <b-col md="6">
                                <b-form-group label="Location">
                                    {{models.stooring_detail.location}}
                                </b-form-group>
                                <b-form-group label="Hour of Departure ">
                                    {{models.stooring_detail.hour_of_departure}}
                                </b-form-group>
                            </b-col>
                        </b-row>
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row v-if="models.type === 'Warranty'">
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.Warranty class="btn-collapse-form w-100 d-inline-block text-center">Warranty Information</a>
				<b-collapse visible id="Warranty" class="row-section border-top-0">
					<b-card>
                        <b-row>
                            <b-col md="4">
                                <b-form-group label="Main Operation">
                                    {{models.main_operation}}
                                </b-form-group>
                                <b-form-group label="OFP">
                                    {{models.ofp}}
                                </b-form-group>
                                <b-form-group label="Service History">
                                    <a v-if="models.service_history" :href="models.service_history" target="_blank">Open File</a>
                                    <span v-else>-</span>
                                </b-form-group>
                            </b-col>
                            <b-col md="4">
                                <b-form-group label="Form Delta">
                                    <a v-if="models.form_delta" :href="models.form_delta" target="_blank">Open File</a>
                                    <span v-else>-</span>
                                </b-form-group>
                                <b-form-group label="PWC">
                                    <a v-if="models.pwc":href="models.pwc" target="_blank">Open File</a>
                                    <span v-else>-</span>
                                </b-form-group>
                                <b-form-group label="File Attachment">
                                    <a v-if="models.file_attacment" :href="models.file_attacment" target="_blank">Open File</a>
                                    <span v-else>-</span>
                                </b-form-group>
                            </b-col>

                            <b-col md="4">
                                <b-form-group label="DPC">
                                    <template v-if="role === 'admin'">
                                        <input type="file" class="form-control" v-on:change="uploadDpc"/>
                                        <a v-if="models.dpc" :href="models.dpc" target="_blank">Open File</a>
                                        <span v-else>-</span>
                                    </template>
                                    <template v-else>
                                        <a v-if="models.dpc" :href="models.dpc" target="_blank">Open File</a>
                                        <span v-else>-</span>
                                    </template>
                                </b-form-group>
                            </b-col>
                        </b-row>
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row>
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.Complaint class="btn-collapse-form w-100 d-inline-block text-center">Issue Information</a>
				<b-collapse :visible="['partman','admin'].includes(role) ? false : true" id="Complaint" class="row-section border-top-0">
					<b-card>
                        <b-row>
                            <b-col md="12">
                                <table class="table b-table table-striped">
                                    <thead>
                                        <tr>
                                            <th width="55%">Issue</th>
                                            <th width="25%">Status</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="models.complaints.length > 0">
                                            <tr v-for="(v,k) in models.complaints" :key="k">
                                                <td>{{v.complaint}}</td>
                                                <td><span :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-danger')">{{ v.status }}</span></td>
                                                <td align="right">
                                                    <template v-if="role === 'foreman' && v.status === 'open' && models.status === 'checking_karu'">
                                                        <b-button href="javascript:void(0)" title="Complete"
                                                            class="btn-success btn btn-sm"
                                                            @click="$emit('completeCheckingComplaint', v.id)">
                                                            <i class="fa fa-check"></i>
                                                        </b-button>
                                                    </template>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-else>
                                            <td colspan="3" align="center">
                                                No Data Available
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </b-col>
                            <b-col md="12">
                                <b-form-group label="Instruction">
                                    {{models.instruction || "-"}}
                                </b-form-group>
                            </b-col>
                        </b-row>
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row>
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.Service class="btn-collapse-form w-100 d-inline-block text-center">Service Information</a>
				<b-collapse :visible="['mechanic','partman'].includes(role) ? false : true" id="Service" class="row-section border-top-0">
					<b-card>
                        <table class="table b-table table-striped">
                            <thead>
                                <tr>
                                    <th width="50%">Service</th>
                                    <th width="35%">Price</th>
                                    <th v-if="models.type === 'Stooring'" class="text-center" width="5%">On Loc</th>
                                    <th :width="models.type === 'Stooring' ? '15%' : '15%'">Status</th>
                                    <th></th>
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
                                                    <div style="font-size:10px;color:#888;">
                                                        {{ v.service_detail.other_name }}
                                                    </div>
                                                    Time Service: <b>{{ v.service_detail.service_time }} Hours</b><br>
                                                    <span v-if="v.outcome_number">
                                                        Outcome No: <b>{{ v.outcome_number }}</b>
                                                    </span>
                                                    <div>
                                                        {{v.service_detail.other_information}}
                                                    </div>
                                                    <span class="text-muted mt-2" v-if="v.reason && v.reason.trim() !== ''">
                                                        <b><br>Reason price under database :</b><br>{{ v.reason }}
                                                    </span>
                                                </template>
                                            </td>
                                            <td>
                                                {{ v.service_price | currency}}
                                                <span>
    											    <template v-if="v.discounts && v.discounts.length > 0 && (v.service_price >= v.service_detail.price)">
      												    <div
        												    v-for="(d, i) in v.discounts"
        												    :key="i"
        												    class="text-success"
        												    style="font-size:12px;"
      												    >
        												    <template v-if="d.discount_type === 'percent'">
          													    {{ d.value | decimalCurrency }} <i class="fa fa-percent mr-1"></i> |
              													Final Price : {{ (v.service_price - (v.service_price * d.value / 100)) | currency }}
            												</template>
            												<template v-else-if="d.discount_type === 'nominal'">
          	    												<i class="fa fa-money mr-1"></i> {{ d.value | currency }} |
          		    											Final Price : {{ (v.service_price - d.value) | currency }}
        			    									</template>
        				    								<template v-else>
          					    								{{ d.value }}
        						    						</template>
                                                            <template v-if="d.terms_cond">
                                                                <div class="text-muted" style="font-size:11px;">
                                                                    <b>Terms:</b> {{ d.terms_cond }}
                                                                </div>
                                                            </template>
      								    				</div>
    									    		</template>
  											    </span>
                                            </td>
                                            <td v-if="models.type === 'Stooring'" align="center">
    											<b-form-checkbox
      												v-model="v.on_loc"
      												switch
                                                    :disabled="!canEditOnLoc"
    											></b-form-checkbox>
  											</td>
                                            <td>
                                                <template v-if="models.status != 'cancel'">
                                                    <span :class="'badge ' + (v.is_done ? 'badge-success' : 'badge-danger')">{{ v.is_done ? 'Done' : 'Open' }}</span>
                                                </template>
                                                <span v-else class="badge badge-danger">cancel</span>
                                            </td>
                                            <td align="right">
                                                <template v-if="models.status != 'cancel'">
                                                    <button v-if="role === 'foreman' && models.status === 'on_progress' && models.status_unit_checklist === 'done' && !v.is_finish" type="button" @click="$emit('openFormAssignMechanics', v)" class="btn btn-success btn-sm" title="Assign Mechanics">
                                                        <i class="fa fa-users"></i>
                                                    </button>
                                                    <button v-if="role === 'service_advisor' && models.status !== 'pending' && models.status !== 'close' && !models.wo_return_number" type="button" @click="$emit('deleteService', v.id)" class="btn btn-danger btn-sm" title="Cancel">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </template>
                                            </td>
                                        </tr>
                                        <tr :key="'note' + k">
                                            <td colspan="4" class="no-border py-0">
                                                <b>Note to Customer</b> : {{v.advice || "-"}}
                                            </td>
                                        </tr>
                                    </template>
                                </template>
                                <tr v-else>
                                    <td colspan="4" align="center">
                                        No Data Available
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row v-if="customerDeposits.length > 0">
            <b-col md="12" class="mb-2">
                <a href="javascript:void(0);" v-b-toggle.CustomerOrderPart class="btn-collapse-form w-100 d-inline-block text-center">Customer Order Part</a>
                <b-collapse visible id="CustomerOrderPart" class="row-section border-top-0">
                    <b-card>
                        <table class="table b-table table-striped">
                            <thead>
                                <tr>
                                    <th width="50%">Part</th>
                                    <th width="20%">Qty</th>
                                    <th width="15%">Price</th>
                                    <th width="20%">Available Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in customerDeposits.flatMap(d => d.items)" :key="item.id">
                                    <td>
                                        <div class="fw-700">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
                                        <div class="size12 text-gray-500">{{ item.part_detail ? item.part_detail.part_name : '-' }}</div>
                                    </td>
                                    <td>{{ item.qty }}</td>
                                    <td>{{ item.price | currency }}</td>
                                    <td>
                                        <span
                                            :class="{
                                                'badge badge-success': item.available_stock === 'ready stock',
                                                'badge badge-warning': item.available_stock === 'limited stock',
                                                'badge badge-danger': item.available_stock === 'out of stock'
                                            }"
                                        >
                                            {{ item.available_stock }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row>
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.Part class="btn-collapse-form w-100 d-inline-block text-center">Part Information</a>
				<b-collapse :visible="role == 'foremane' ? false : true" id="Part" class="row-section border-top-0">
					<b-card>
                        <table class="table b-table table-striped">
                            <thead>
                                <tr>
                                    <th width="30%">Part</th>
                                    <th width="10%">Image</th>
                                    <th class="text-right" width="10%">Qty</th>
                                    <th class="text-right" width="15%">Price</th>
                                    <th class="text-right" width="15%">Total</th>
                                    <th></th>
                                    <th width="10%">Cust. Approve</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="models.parts.length > 0">
                                    <tr v-for="(v,k) in models.parts" :key="k">
                                        <td>
                                            <template v-if="v.part_detail">
                                                <p class="m-0 fw-700">{{ v.part_detail.barcode }}</p>
                                                <p class="m-0">{{ v.part_detail.part_name }}</p>
                                                <p class="mt-1" v-if="v.pickup_by"><b>Pickup By</b>: {{v.pickup_by.name}}</p>
                                            </template>
                                        </td>
                                        <td>
                                            <template v-if="v.part_detail">
                                                <b-img class="img-sm" thumbnail v-if="v.part_detail.photo" :src="v.part_detail.photo" />
                                            </template>
                                        </td>
                                        <td align="right">
                                            {{ v.qty }}
                                        </td>
                                        <td align="right">
                                            {{ v.price | currency }}
                                        </td>
                                        <td align="right">
                                            {{ (v.qty * v.price) | currency }}
                                        </td>
                                        <td>
                                            <template v-if="models.status != 'cancel'">
                                                <button v-if="role === 'service_advisor' && models.status !== 'pending' && models.status !== 'close' && !models.wo_return_number" type="button" @click="$emit('deletePart', v.id)" class="btn btn-danger btn-sm" title="Cancel">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </template>
                                        </td>
                                        <td>
                                            <template v-if="role === 'service_advisor' && models.status !== 'pending' && models.status !== 'close' && !models.wo_return_number">
                                                <b-form-checkbox
                                                    :checked="v.cust_approve"
                                                    @change="toggleCustApprove(v)"
                                                    switch
                                                >
                                                    {{ v.cust_approve ? 'Approved' : 'Hold' }}
                                                </b-form-checkbox>
                                            </template>
                                            <template v-else>
                                                <span :class="v.cust_approve ? 'badge badge-success' : 'badge badge-warning'">
                                                    {{ v.cust_approve ? 'Approved' : 'Hold' }}
                                                </span>
                                            </template>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else>
                                    <td colspan="7" align="center">
                                        No Data Available
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row>
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.Foreman class="btn-collapse-form w-100 d-inline-block text-center">Foreman's Request</a>
				<b-collapse  :visible="['admin'].includes(role) ? false : true"  id="Foreman" class="row-section border-top-0">
					<b-card>
                        <b-row>
                            <div v-if="!models.wo_return_number && role === 'foreman' && ['on_progress','checking_karu','checking_sa'].includes(models.status) && models.status_unit_checklist == 'done'" class="col-sm-8">
                                <button @click="$emit('addRequest')" class="btn btn-success btn-sm w-sm-100 mb-3">
                                    <i class="fa fa-plus mr-2"></i>
                                    Request
                                </button>
                            </div>
                            <b-col md="12">
                                <table class="table b-table table-striped">
                                    <thead>
                                        <tr>
                                            <th width="20%">Type</th>
                                            <th width="30%">Request</th>
                                            <th width="20%">Image</th>
                                            <th width="10%">Status</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="models.requests && models.requests.length > 0">
                                            <tr v-for="(v,k) in models.requests" :key="k">
                                                <td>{{v.type}}</td>
                                                <td>{{v.request}}</td>
                                                <td>
                                                    <a v-if="v.image" :href="v.image" target="_blank">
                                                        <img :src="v.image" width="50" height="50"/>
                                                    </a>
                                                </td>
                                                <td><span :class="'badge ' + (v.status === 'done' ? 'badge-success' : ((v.status === 'reject' || v.status === 'cancel') ? 'badge-danger' : 'badge-warning'))">{{ v.status }}</span></td>
                                                <td align="right">
                                                    <!-- <template v-if="role === 'service_advisor' && v.status === 'open' && models.status != 'cancel'"> 
                                                        <b-button title="Done"
                                                            class="btn-success btn btn-sm"
                                                            @click="$emit('completeRequest', v.id)">
                                                            <i class="fa fa-check"></i>
                                                        </b-button>
                                                        <b-button title="Reject"
                                                            class="btn-danger btn btn-sm"
                                                            @click="$emit('rejectRequest', v.id)">
                                                            <i class="fa fa-times"></i>
                                                        </b-button>
                                                    </template> -->
                                                     <template v-if="role === 'service_advisor' && models.status !== 'cancel' && models.status !== 'close'">
                                                        <b-form-group label="" class="mb-0">
                                                            <div class="d-flex align-items-center">
                                                                <b-button
                                                                    v-if="v.status === 'open'"
                                                                    size="sm"
                                                                    variant="danger"
                                                                    class="mr-2"
                                                                    @click="onRejectRequest(v)"
                                                                    title="Reject"
                                                                >
                                                                    <i class="fa fa-times"></i>
                                                                </b-button>
                                                                <!-- <b-button v-else-if="v.status !== 'done'" size="sm" variant="danger" class="mr-2"><i class="fa fa-times"></i></b-button> -->
                                                                <b-form-checkbox
                                                                    :checked="v.status === 'done'"
                                                                    switch
                                                                    @change="onToggleRequestStatus(v)"
                                                                    :value="true"
                                                                    :unchecked-value="false"
                                                                >
                                                                    <span v-if="v.status === 'done'">
                                                                        <i class="fa fa-check text-success"></i>
                                                                    </span>
                                                                    <span v-else-if="v.status === 'reject'">
                                                                        <i class="fa fa-times text-danger"></i>
                                                                    </span>
                                                                </b-form-checkbox>
                                                            </div>
                                                        </b-form-group>
                                                    </template>
                                                    <template v-if="role === 'foreman' && v.status === 'open' && models.status != 'cancel'"> 
                                                        <b-button title="Edit"
                                                            variant="primary"
                                                            class="btn btn-primary btn-sm"
                                                            @click="$emit('editRequest', v)">
                                                            <i class="fa fa-pencil"></i>
                                                        </b-button>
                                                        <b-button title="Delete"
                                                            variant="danger"
                                                            class="btn btn-danger btn-sm"
                                                            @click="$emit('deleteRequest', v.id)">
                                                            <i class="fa fa-trash"></i>
                                                        </b-button>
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
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row v-if="models.assignments.length > 0">
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.Mechanics class="btn-collapse-form w-100 d-inline-block text-center">Mechanics</a>
				<b-collapse visible id="Mechanics" class="row-section border-top-0">
					<b-card>
                        <table class="table b-table table-striped">
                            <thead>
                                <tr>
                                    <th width="45%">Service</th>
                                    <th width="20%">Mechanic</th>
                                    <th width="20%">Stall</th>
                                    <th width="15%">Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="models.assignments.length > 0">
                                    <template v-for="(v,k) in models.assignments">
                                        <tr :key="k" :class="role == 'mechanic' ? (user_id == v.mechanic_id ? 'enable' : 'disable') : 'enable'">
                                            <template v-if="v.work_order_service">
                                                <td>
                                                    <template v-if="v.work_order_service.service_detail">
                                                        <p class="m-0 fw-700">{{ v.work_order_service.service_detail.service_name }}</p>
                                                        {{ v.work_order_service.note }}
                                                        <div style="font-size:10px;color:#888;">
                                                            {{ v.work_order_service.service_detail.other_name }}
                                                        </div>
                                                    </template>
                                                </td>
                                                <td>
                                                    <template v-if="v.mechanic">
                                                        {{ v.mechanic.nik }} <br> {{ v.mechanic.name }}
                                                    </template>
                                                </td>
                                                <td>
                                                    <template v-if="v.stall">
                                                        {{ v.stall.name }}
                                                    </template>
                                                </td>
                                                <td>
                                                    <span :class="'mb-1 badge ' + (v.status === 'done' ? 'badge-success' : 'badge-danger')">{{ v.status_display }}</span>
                                                    <template v-if="v.status === 'finish' || v.status === 'done'">
                                                        <p v-if="v.start_at" class="m-0">
                                                            <b>Start</b> : {{v.start_at | formatDateTime}}
                                                        </p>
                                                        <p v-if="v.finish_at" class="m-0">
                                                            <b>Finish</b> : {{v.finish_at | formatDateTime}}
                                                        </p>
                                                        <p class="m-0" v-if="v.time_display">
                                                            <b>Time</b> : {{v.time_display}}
                                                        </p>
                                                    </template>
                                                </td>
                                                <td align="right">
                                                    <template v-if="models.status != 'cancel'">
                                                        <b-button
                                                            v-if="role === 'foreman' 
                                                                && models.status === 'checking_karu' 
                                                                && (
                                                                    (models.wo_return_number && models.complaints.length === 0)
                                                                    || models.status_complaints === 'done'
                                                                )
                                                                && v.status === 'finish'"
                                                            title="Complete"
                                                            class="btn-success btn btn-sm"
                                                            @click="$emit('openModalActionProgress', v.id)">
                                                            <i class="fa fa-check"></i>
                                                        </b-button>
                                                        <template v-if="role === 'mechanic' && user_id == v.mechanic_id">
                                                            <b-button v-if="v.status === 'waiting_queue' || v.status === 'pause_progress'" title="Start"
                                                            variant="success"    
                                                            class="btn btn-success btn-sm"
                                                                @click="$emit('startProgress', v.id)">
                                                                <i class="fa fa-play"></i>
                                                            </b-button>
                                                            <b-button v-if="v.status == 'on_progress'" title="Pause"
                                                                variant="warning"
                                                                class="btn btn-warning btn-sm"
                                                                @click="$emit('pauseProgress', v.id)">
                                                                <i class="fa fa-pause"></i>
                                                            </b-button>
                                                            <b-button v-if="v.status == 'on_progress' || v.status == 'pause_progress'" title="Finish"
                                                                variant="danger"
                                                                class="btn btn-danger btn-sm"
                                                                @click="$emit('finishProgress', v.id)">
                                                                <i class="fa fa-stop"></i>
                                                            </b-button>
                                                        </template>
                                                    </template>
                                                    <template v-if="role === 'foreman' && models.status === 'on_progress' && models.wo_return_number">
                                                        <b-button title="Reopen Mechanic"
                                                            variant="warning"
                                                            class="btn btn-warning btn-sm"
                                                            @click="$emit('reOpenMechanic', v.id)">
                                                            <i class="fa fa-undo"></i>
                                                        </b-button>
                                                    </template>
                                                </td>
                                            </template>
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
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-row>
			<b-col md="12" class="mb-2">
				<a href="javascript:void(0);" v-b-toggle.Calculation class="btn-collapse-form w-100 d-inline-block text-center">Calculation</a>
				<b-collapse :visible="role == 'mechanic' ? false : true" id="Calculation" class="row-section border-top-0">
					<b-card>
                        <div class="d-flex">
                            <label class="w-25 fw-700">Estimation Time:</label>
                            <p class="w-75">{{models.estimation_time}} Hour</p>
                        </div>
                        <div v-if="models.type === 'Stooring'" class="d-flex">
                            <label class="w-25 fw-700">Stooring Estimation:</label>
                            <p class="w-75 fw-700">{{models.stooring_detail.estimation_cost | currency}}</p>
                        </div>
                        <div class="d-flex">
                            <label class="w-25 fw-700">Estimation Cost:</label>
                            <p class="w-75">{{models.estimation_cost | currency}}</p>
                        </div>
                        <div class="d-flex">
                            <label class="w-25 fw-700">Estimation Complete:</label>
                            <p class="w-75">{{models.estimation_note || "-"}}</p>
                        </div>
                        <div class="d-flex">
                            <label class="w-25 fw-700">Total Service:</label>
                            <p class="w-75 fw-700">{{models.total_service | currency}}</p>
                        </div>
                        <template>
							<div v-if="hasAnyServiceDiscount">
  								<div
    								v-for="(opt, idx) in serviceDiscountOptions"
									:key="idx"
    								class="d-flex"
									style="font-size:12px;"
  								>
    								<label class="w-25"></label>
    								<p class="w-75 text-success">- w/ disc : {{ opt | currency }}</p>
  								</div>
							</div>
						</template>
                        <div class="d-flex">
                            <label class="w-25 fw-700">Total Part:</label>
                            <p class="w-75 fw-700">{{models.total_part | currency}}</p>
                        </div>
                        <div class="d-flex">
                            <label class="w-25 fw-700">Grand Total:</label>
                            <h4 class="w-75 fw-700">{{models.grand_total | currency}}</h4>
                        </div>
                        <template>
							<div v-if="hasAnyServiceDiscount">
  								<div
    								v-for="(opt, idx) in grandTotalDiscountOptions"
    								:key="idx"
    								class="d-flex"
									style="font-size:12px;"
  								>
									<label class="w-25"></label>
    								<p class="w-75 text-success">- w/ disc : {{ opt | currency }}</p>
  								</div>
							</div>
						</template>
                    </b-card>
                </b-collapse>
            </b-col>
        </b-row>
        <b-modal id="VehicleHistoryModal" size="xl" hide-footer hide-header>
            <b-card class="position-relative">
            <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('VehicleHistoryModal')"></i>
            <h5 class="my-4 form-subtitle">Vehicle History</h5>
            <ReportUnitService
                :vehicleNumber="models.vehicle_detail.vehicle_number"
                :fromViewWo="true"
                @close="closeVehicleHistoryModal"
            />
            <!-- <b-modal-footer>
                <b-button variant="secondary" @click="closeVehicleHistoryModal">Close</b-button>
            </b-modal-footer> -->
            </b-card>
        </b-modal>
    </div>
</template>
<script>
	import api from '@/utils/api.js';
	import StarRating from 'vue-star-rating'
    import ReportUnitService from '@/views/report/unit_service/index.vue';
    export default {
        name: 'ViewWo',
        components: {
			StarRating,
            ReportUnitService
		},
        props: {
            models: {
                type: Object,
            },
            role: {
                type: String,
                default: 'service_advisor'
            },
            user_id: {
                type: Number,
                default: 0
            }
        },
        data() {
            return {
                FormData: '',
                customerDeposits: [],
                vehicleHistoryLink: '',
                serviceDiscounts: [],
            }
        },
        watch: {
            'models.customer_id': {
                immediate: true,
                handler(val) {
                    if (val) {
                        this.fetchCustomerDeposits(val);
                    }
                }
            },
            'models.customer_id': {
                handler() {
                    this.fetchServiceDiscounts();
                },
                immediate: true
            },
            'models.services': {
                handler() {
                    this.tryFetchServiceDiscounts();
                },
                deep: true
            },
            'models.customer_detail.customer_type_id': {
                handler() {
                    this.tryFetchServiceDiscounts();
                },
                immediate: true
            },
        },
        computed: {
			hasAnyServiceDiscount() {
    			// Cek apakah ada minimal satu jasa yang punya diskon dan diskonnya valid untuk ditampilkan
    			return this.models.services.some(s => {
      				const discounts = this.serviceDiscountMap[s.service_id] || [];
      				// Syarat diskon tampil, misal: diskon ada dan harga memenuhi syarat
      				return discounts.length > 0 && Number(s.service_price) >= ((s.service_detail && s.service_detail.price) ? s.service_detail.price : 0);
    			});
  			},
  			// List diskon per jasa, hasilnya: { [service_id]: [ {discount_type, value, name}, ... ] }
  			serviceDiscountMap() {
    			const map = {};
    			this.serviceDiscounts.forEach(item => {
      				map[item.service_id] = item.discounts;
    			});
    			return map;
  			},
  			// Hitung semua kombinasi diskon (misal: opsi a dan b)
  			serviceDiscountOptions() {
  				// Untuk setiap jasa, buat array kemungkinan harga setelah diskon
  				const perServiceOptions = this.models.services.map(s => {
    				const price = Number(s.service_price);
    				const discounts = this.serviceDiscountMap[s.service_id] || [];
    				// Jika ada diskon, buat array harga setelah diskon
    				if (discounts.length > 0 && price >= ((s.service_detail && s.service_detail.price) ? s.service_detail.price : 0)) {
      					return discounts.map(d => {
        					if (d.discount_type === 'percent') {
          						return price - (price * Number(d.value) / 100);
        					} else if (d.discount_type === 'nominal') {
          						return price - Number(d.value);
        					} else {
          						return price;
				        	}
      					});
    				} else {
      				// Jika tidak ada diskon, hanya harga asli
      					return [price];
    				}
  				});
  				// Hitung semua kombinasi (cartesian product)
  				const combos = this.cartesianProduct(perServiceOptions);
  				// Setiap kombinasi adalah array harga per jasa, jumlahkan
  				return combos.map(combo => combo.reduce((a, b) => a + b, 0)).sort((a, b) => a - b);
			},
  			// Grand total diskon (masing-masing opsi)
  			// grandTotalDiscountOptions() {
    		// 	return this.serviceDiscountOptions.map(opt => opt + Number(this.models.total_part || 0));
  			// },
            grandTotalDiscountOptions() {
                const isStooring = this.models.type === 'Stooring';
                const stooringEstimation = isStooring && this.models.stooring_detail && this.models.stooring_detail.estimation_cost
                    ? Number(this.models.stooring_detail.estimation_cost)
                    : 0;
                // sort ascending
                return this.serviceDiscountOptions
                    .map(opt => opt + Number(this.models.total_part || 0) + stooringEstimation)
                    .sort((a, b) => a - b);
            },
		},
        methods: {
			uploadSecondPart(event) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);

                // Menu untuk used part image
                _.FormData.append('menu', 'wo_second_part');

                // Ambil branch_id dari work order
                const branch_id = _.models.branch_id || this.$cookies.get('branchId');
                _.FormData.append('branch_id', branch_id);

                // Path file lama jika ada
                if (_.models.files) {
                    const oldFile = _.models.files.replace(/^.*\/storage\//, '');
                    _.FormData.append('old_file', oldFile);
                }

				_.$axios.post(`${api.wo}/upload-second-part/${_.models.id}`, _.FormData)
				.then(() => {
					_.$emit('getById');
				});
            },
            uploadDpc(event) {
				const _ = this;
                const file = event.target.files[0];
				_.FormData = new FormData();
				_.FormData.append('file', file);

                // Tambahkan menu dan branch_id
                _.FormData.append('menu', 'wo_dpc');
                _.FormData.append('branch_id', _.models.branch_id || this.$cookies.get('branchId'));
                if (_.models.dpc) {
                    const oldFile = _.models.dpc.replace(/^.*\/storage\//, '');
                    _.FormData.append('old_file', oldFile);
                }

				_.$axios.post(`${api.wo}/upload-dpc/${_.models.id}`, _.FormData)
				.then(() => {
					_.$emit('getById');
				});
            },
            async fetchCustomerDeposits(customer_id) {
                const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
                // Ambil array deposit dari res.data.data.data
                const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
                this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
            },
            async toggleCustApprove(part) {
                try {
                    const newValue = !part.cust_approve;
                    await this.$axios.post(`${api.wo}/work-order-part/${part.id}/cust-approve`, {
                        cust_approve: newValue
                    });
                    part.cust_approve = newValue; // update langsung di frontend
                    // Optional: tetap panggil getById jika ingin sync data lain
                    // this.$emit('getById');
                } catch (e) {
                    alert('Failed to update approval');
                }
            },
            openVehicleHistoryModal() {
                this.$bvModal.show('VehicleHistoryModal');
            },
            closeVehicleHistoryModal() {
                this.$bvModal.hide('VehicleHistoryModal');
            },
            async onToggleRequestStatus(request) {
                try {
                    if (request.status === 'done') {
                        // Jika sudah done, ubah ke reject
                        await this.$axios.put(`${api.wo_request}/reject/${request.id}`);
                        request.status = 'reject';
                    } else {
                        // Jika bukan done (open/reject), ubah ke done
                        await this.$axios.put(`${api.wo_request}/done/${request.id}`);
                        request.status = 'done';
                    }
                    // Optional: refresh data
                    // this.$emit('getById');
                } catch (e) {
                    alert('Failed to update request status');
                }
            },
            async onRejectRequest(request) {
                try {
                    await this.$axios.put(`${api.wo_request}/reject/${request.id}`);
                    request.status = 'reject';
                } catch (e) {
                    alert('Failed to update request status');
                }
            },
            async fetchServiceDiscounts() {
  				const serviceIds = this.models.services.map(s => s.service_id);
  				const customerTypeId = this.models.customer_detail && this.models.customer_detail.customer_type_id;
  				if (!serviceIds.length || !customerTypeId) return;

  				const res = await this.$axios.post(
    				`${api.discount_service}/by-services`,
    				{ service_ids: serviceIds, customer_type_id: customerTypeId }
  				);
 				 this.serviceDiscounts = res.data.data || [];

                 // Inject diskon ke masing-masing jasa
                this.models.services.forEach(service => {
                    const found = this.serviceDiscounts.find(d => d.service_id == service.service_id);
                    service.discounts = found ? found.discounts : [];
                });
			},
			cartesianProduct(arr) {
  				return arr.reduce((a, b) => a.flatMap(d => b.map(e => d.concat([e]))), [[]]);
			},
            tryFetchServiceDiscounts() {
                // Pastikan semua data yang dibutuhkan sudah ada
                if (
                    this.models &&
                    this.models.services &&
                    this.models.services.length > 0 &&
                    this.models.customer_detail &&
                    this.models.customer_detail.customer_type_id
                ) {
                    this.fetchServiceDiscounts();
                }
            },
        }
    }
</script>
