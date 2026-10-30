<template>
    <div class="view-wof-2 form-mode form-tablet">
        <!-- ============================================================
             STEP 1 : SEARCH WORK ORDER (ADD mode - belum dipilih)
        ============================================================ -->
        <div v-if="!isEdit && !models.work_order_id" class="wo-vehicle-picker">
            <div class="area-box area-box-search-vehicle">
                <div class="search-vehicle-content">
                    <p>Search to start {{ $route.meta.label }}</p>
                    <button type="button" class="btn btn-light btn-lg" @click="$parent.$refs.work_order.show({status: 'close', status_payment: 'waiting_facture'})">
                        <img class="search-vehicle-icon mr-2" src="/img/icon/search.png" alt="Search Work Order" />
                        Search Work Order
                    </button>
                </div>
            </div>
        </div>

        <!-- ============================================================
             STEP 2 : FULL FORM (edit, atau add setelah WO dipilih)
        ============================================================ -->
        <template v-else>
            <input type="hidden" v-validate="'required'" v-model="models.work_order_id" data-vv-name="Work Order" />
            <div v-if="errors && errors.has('Work Order')" class="text-danger text-center mb-2">
                {{ errors.first('Work Order') }}
            </div>

            <!-- ==================== KOLOM KIRI : FULL WIDTH ==================== -->
                <div class="wof2-col-left wof2-col-full">
                    <!-- ===== 2 AREA BERDAMPINGAN ===== -->
                    <div class="wof2-subcols">
                        <!-- AREA KIRI : FACTURE INFORMATION -->
                        <div class="wof2-subcol wof2-subcol-l">
                            <div class="area-box wof2-area">
                                <!-- BARIS 1 : No facture | No WO + tipe WO -->
                                <div class="wof2-row">
                                    <div class="wof2-cell-l">
                                        <span class="badge badge-primary wof2-no">{{ models.no || '-' }}</span>
                                    </div>
                                    <div class="wof2-cell-r">
                                        <p class="wof2-wo-no">{{ (models.work_order_detail && models.work_order_detail.no) || '-' }}</p>
                                        <p v-if="models.work_order_detail && models.work_order_detail.wo_return_number" class="text-danger mb-0" style="font-size: 8px;">
                                            Return : {{ models.work_order_detail.wo_return_number }}
                                        </p>
                                        <p class="wof2-wo-type">{{ (models.work_order_detail && models.work_order_detail.type) || '-' }}</p>
                                    </div>
                                </div>

                                <!-- BARIS 2 : Date | Expired Date (input) -->
                                <div class="wof2-row">
                                    <div class="wof2-cell-l wof2-date wof2-date-col">
                                        <span class="wof2-date-label">Date :</span>
                                        <input type="date" class="form-control wo-date-input" v-model="models.date" @change="$parent.setExpiredAt()" required />
                                    </div>
                                    <div class="wof2-cell-r wof2-date wof2-date-col wof2-date-col-r">
                                        <span class="wof2-date-label">Expired Date :</span>
                                        <input type="date" class="form-control wo-date-input" v-model="models.expired_at" required />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- AREA KANAN : PROGRESS + FOTO KASIR -->
                        <div class="wof2-subcol wof2-subcol-r">
                            <div class="area-box wof2-area wof2-area-progress">
                                <div class="wof2-row wof2-row3">
                                    <!-- KIRI : ARC -->
                                    <div class="wof2-cell-l wof2-cell-arc">
                                        <div class="wof2-arc-block">
                                            <div class="wof2-arc">
                                                <svg class="wof2-arc-svg" viewBox="0 0 200 110">
                                                    <defs>
                                                        <linearGradient id="wofArcGradForm" x1="0%" y1="0%" x2="100%" y2="0%">
                                                            <stop offset="0%" stop-color="#006400" />
                                                            <stop offset="50%" stop-color="#32cd32" />
                                                            <stop offset="100%" stop-color="#a8ff78" />
                                                        </linearGradient>
                                                    </defs>
                                                    <path class="wof2-arc-track" d="M 10 100 A 90 90 0 0 1 190 100" />
                                                    <path
                                                        class="wof2-arc-fill"
                                                        d="M 10 100 A 90 90 0 0 1 190 100"
                                                        :style="{
                                                            strokeDasharray: arcLength,
                                                            strokeDashoffset: arcLength * (100 - paymentPercent) / 100
                                                        }"
                                                    />
                                                </svg>
                                                <div class="wof2-arc-pct">{{ paymentPercent }}%</div>
                                                <div class="wof2-arc-status">{{ models.status_display || '-' }}</div>
                                            </div>
                                            <div v-if="models.status === 'cancel' && models.cancel_reason" class="wof2-arc-cancel">
                                                {{ models.cancel_reason }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- KANAN : FOTO KASIR -->
                                    <div class="wof2-cell-r">
                                        <div class="wof2-kasir">
                                            <div class="wof2-kasir-avatar">
                                                <img :src="kasirPhoto" :alt="kasirName" @error="kasirPhotoError = true" />
                                            </div>
                                            <div class="wof2-kasir-info">
                                                <span class="wof2-kasir-role">{{ kasirRoleName }}</span>
                                                <span class="wof2-kasir-name">{{ kasirName }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== SERVICE ADVISOR & FOREMAN ===== -->
                    <div class="wof2-row-users">
                        <div class="wof2-user-block">
                            <div class="wof2-user-avatar">
                                <img :src="serviceAdvisorPhoto" :alt="serviceAdvisorName" />
                            </div>
                            <div class="wof2-user-info">
                                <span class="wof2-user-role">{{ serviceAdvisorRoleName }}</span>
                                <span class="wof2-user-name">{{ serviceAdvisorName }}</span>
                            </div>
                        </div>

                        <div class="wof2-user-block">
                            <div class="wof2-user-avatar">
                                <img :src="foremanPhoto" :alt="foremanName" />
                            </div>
                            <div class="wof2-user-info">
                                <span class="wof2-user-role">{{ foremanRoleName }}</span>
                                <span class="wof2-user-name">{{ foremanName }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- ===== BARIS VEHICLE + CUSTOMER/PIC ===== -->
                    <div class="wo-row-up wof2-row-veh">
                        <vehicle-pic :models="vehiclePicModels" @open-history="openVehicleHistoryModal" />

                        <div class="wo-info wof2-wo-info">
                            <div class="info-5 wof2-info5">
                                <div class="area-box area-box-info-5" :style="{ backgroundImage: 'url(' + cloudBackground + ')' }">
                                    <div class="wo-info5-weather">
                                        <img :src="weatherIcon" alt="Weather" />
                                    </div>
                                    <div class="wo-info5-overlay"></div>
                                    <div class="wo-info5-content" v-if="factureCustomer && factureCustomer.name">
                                        <div class="wo-info5-customer">
                                            <div class="wo-info5-avatar">
                                                <img src="/img/user.png" alt="Customer" />
                                            </div>
                                            <div class="wo-info5-nama">
                                                <p class="wo-info5-name">{{ factureCustomer.name }}</p>
                                                <p class="wo-info5-line"><i class="fa fa-phone text-success"></i> Phone : {{ factureCustomer.phone }}</p>
                                                <p class="wo-info5-line" style="white-space: wrap;"><i class="fa fa-user text-muted"></i> PIC : {{ picName }} | {{ picPhone }}</p>
                                            </div>
                                        </div>
                                        <div class="wo-info5-address">
                                            <i class="fa fa-map-marker text-danger"></i>
                                            <span>
                                                {{ factureCustomer.address }}<br>
                                                <!-- <template v-if="factureCustomer.city && factureCustomer.province">
                                                    {{ factureCustomer.city.name }} - {{ factureCustomer.province.name }}
                                                </template> -->
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="wof2-note-block">
                                <div class="wof2-note-row">
                                    <label class="wof2-note-label" title="Note">
                                        <img src="/img/icon/sticky_notes.png" alt="Note" class="wof2-note-icon" />
                                    </label>
                                    <textarea v-model="models.note" rows="1" class="form-control wof2-note-value-input" placeholder="Note"></textarea>
                                </div>
                                <div class="wof2-note-row">
                                    <label class="wof2-note-label" title="Insurance Item">
                                        <img src="/img/icon/box.png" alt="Insurance Item" class="wof2-note-icon" />
                                    </label>
                                    <input type="text" v-model="models.insurance_item" class="form-control wof2-note-value-input" placeholder="Insurance Item" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== ISSUE INFORMATION ===== -->
                    <div class="wof2-row-issue">
                        <div class="area-box wof2-area-issue">
                            <h6 class="area-title">Issue Information</h6>
                            <div class="wof2-issue-scroll">
                                <table class="table b-table table-striped wof2-issue-table">
                                    <thead>
                                        <tr>
                                            <th width="65%">Issue</th>
                                            <th width="35%">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="models.work_order_detail && models.work_order_detail.complaints && models.work_order_detail.complaints.length > 0">
                                            <tr v-for="(v, k) in models.work_order_detail.complaints" :key="k">
                                                <td>{{ v.complaint }}</td>
                                                <td>
                                                    <span :class="'badge ' + (v.status === 'done' ? 'badge-success' : 'badge-info')">
                                                        {{ v.status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-else>
                                            <td colspan="2" align="center">No Data Available</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="wof2-issue-instruction" v-if="models.work_order_detail.instruction">
                                <h6 class="area-title">Instruction</h6>
                                <div class="wof2-issue-instr-text">{{ models.work_order_detail.instruction || "-" }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== STOORING INFORMATION ===== -->
                    <div class="wof2-row-stooring" v-if="models.work_order_detail && models.work_order_detail.type === 'Stooring' && models.work_order_detail.stooring_detail">
                        <div class="area-box wof2-area-stooring">
                            <h6 class="area-title">Stooring Information</h6>

                            <div class="wof2-st-top">
                                <div class="wof2-st-distance">
                                    {{ models.work_order_detail.stooring_detail.distance }} Km
                                </div>

                                <div class="wof2-st-track">
                                    <span class="wof2-st-node"></span>
                                    <div class="wof2-st-bar">
                                        <div class="wof2-st-bar-fill"></div>
                                    </div>
                                    <span class="fa fa-map-marker text-danger wof2-st-pin" :class="{ 'is-empty': !(models.work_order_detail.stooring_detail.maps) }" @click="openStooringMaps"></span>
                                </div>

                                <div class="wof2-st-labels">
                                    <span class="wof2-st-label-time" title="Hour of Departure">
                                        <i class="fa fa-clock-o"></i> start : {{ models.work_order_detail.stooring_detail.hour_of_departure }}
                                    </span>
                                    <span class="wof2-st-label-loc" title="Location">
                                        {{ models.work_order_detail.stooring_detail.location }}
                                    </span>
                                </div>
                            </div>

                            <div class="wof2-st-bottom">
                                <div class="wof2-st-item">
                                    <div class="wof2-st-icon">
                                        <img v-if="stooringVisitIcon" :src="stooringVisitIcon" alt="Visit By" />
                                        <i v-else class="fa fa-truck"></i>
                                    </div>
                                    <div class="wof2-st-info">
                                        <p class="wof2-st-title">Visit By</p>
                                        <p class="wof2-st-value">{{ models.work_order_detail.stooring_detail.visit_by }}</p>
                                    </div>
                                </div>

                                <div class="wof2-st-cost">
                                    <i class="fa fa-money mr-1"></i>
                                    <span>Stooring Est.</span>
                                    <strong>{{ models.work_order_detail.stooring_detail.estimation_cost | currency }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== SERVICE INFORMATION ===== -->
                    <div class="wof2-row-service">
                        <div class="area-box wof2-area-service">
                            <h6 class="area-title">Service Information</h6>
                            <div class="wof2-service-scroll">
                                <table class="table b-table table-striped wof2-service-table">
                                    <thead>
                                        <tr>
                                            <th width="30%">Service</th>
                                            <th class="text-right" width="20%">Price</th>
                                            <th class="text-right" width="25%">Discount</th>
                                            <th class="text-right" width="15%">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="(models.services || []).length > 0">
                                            <tr v-for="(v, k) in models.services" :key="k">
                                                <td>
                                                    <template v-if="v.service_detail">
                                                        <p class="m-0 fw-700">{{ v.service_detail.code }}</p>
                                                        <p class="m-0 fw-500">{{ v.service_detail.service_name }}</p>
                                                        {{ v.service_detail.other_information }}
                                                        <div class="wof2-muted-small">{{ v.service_detail.other_name }}</div>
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
                                                <td class="text-right">{{ v.service_price | currency }}</td>
                                                <td class="text-right">
                                                    <div class="input-group mb-2">
                                                        <money readonly class="form-control text-right" v-model="v.discount" />
                                                        <div class="input-group-prepend">
                                                            <span
    															v-if="v.discount === 0"
    															class="input-group-text"
    															:class="{ 'disabled': v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price) }"
    															:style="v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price) ? 'pointer-events: none; opacity: 0.5;' : ''"
    															@click="!(v.service_detail.price !== undefined && Number(v.service_price) < Number(v.service_detail.price)) && $parent.$refs.discount_modal.show(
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
                                                                <span v-if="$parent.discountMap.services.includes(v.service_id)" class="circle green" style="width:8px;height:8px;display:inline-block;"></span>
                                                            </span>
                                                            <span v-else class="input-group-text" @click="$parent.removeDiscount('services', k)">
                                                                <i class="fa fa-close"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-right">{{ v.subtotal | currency }}</td>
                                            </tr>
                                        </template>
                                        <tr v-else>
                                            <td colspan="4" align="center">No Data Available</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="wof2-service-footer">
                                <div class="wof2-service-footer-right">
                                    <div class="wof2-service-total">Total Service : <strong>{{ totalService | currency }}</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== PARTS INFORMATION ===== -->
                    <div class="wof2-row-parts">
                        <div class="area-box wof2-area-parts">
                            <h6 class="area-title">Parts Information</h6>
                            <div class="wof2-parts-scroll">
                                <table class="table b-table table-striped wof2-parts-table">
                                    <thead>
                                        <tr>
                                            <th class="text-left" width="30%">Part</th>
                                            <th class="text-right" width="9%">Qty</th>
                                            <th class="text-right" width="13%">Price</th>
                                            <th class="text-right" width="25%">Discount</th>
                                            <th class="text-right" width="13%">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="(models.parts || []).length > 0">
                                            <tr v-for="(v, k) in models.parts" :key="k">
                                                <td>
                                                    <div class="wof2-part-cell">
                                                        <img v-if="v.part_detail && v.part_detail.photo" class="wof2-part-thumb" :src="v.part_detail.photo" alt="Part" />
                                                        <div class="wof2-part-info">
                                                            <p class="m-0 fw-700">{{ v.part_detail ? v.part_detail.barcode : '-' }}</p>
                                                            <p class="m-0">{{ v.part_detail ? v.part_detail.part_name : '-' }}</p>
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
                                                        </div>
                                                    </div>
                                                </td>
                                                <td align="right">{{ v.qty }}</td>
                                                <td align="right">{{ v.price | currency }}</td>
                                                <td align="right">
                                                    <div class="input-group mb-2">
                                                        <money readonly class="form-control text-right" v-model="v.discount" />
                                                        <div class="input-group-prepend">
                                                            <span
        														v-if="v.discount === 0"
        														class="input-group-text"
    	    													:class="{ 'disabled': v.part_detail.price !== undefined && Number(v.price) < Number(v.part_detail.price) }"
    		    												:style="v.part_detail.price !== undefined && Number(v.price) < Number(v.part_detail.price) ? 'pointer-events: none; opacity: 0.5;' : ''"
    			    											@click="!(v.part_detail.price !== undefined && Number(v.price) < Number(v.part_detail.price)) && $parent.$refs.discount_modal.show(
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
                                                                <span v-if="$parent.discountMap.parts.includes(v.part_id)" class="circle green" style="width:8px;height:8px;display:inline-block;"></span>
                                                            </span>
                                                            <span v-else class="input-group-text" @click="$parent.removeDiscount('parts', k)">
                                                                <i class="fa fa-close"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td align="right">{{ v.subtotal | currency }}</td>
                                            </tr>
                                        </template>
                                        <tr v-else>
                                            <td colspan="5" align="center">No Data Available</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="wof2-parts-footer">
                                <div class="wof2-parts-footer-right">
                                    Total Parts : <strong>{{ totalParts | currency }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                <!-- Akhir wof2-col-left -->

                <!-- ==================== KOLOM KANAN : 45% ==================== -->
                <div class="wof2-col-right">

                    <!-- ===== AREA CALCULATION ===== -->
                    <div class="area-box wof2-area wof2-area-payment">
                        <span class="wof2-payment-title">Calculation</span>

                        <div class="d-flex align-items-center" v-if="$parent.showForceLimitToggle">
                            <p class="w-75 fw-700 m-0 d-flex align-items-center">
                                <b-form-checkbox v-model="models.force_limit" switch size="sm">
                                    Force Credit Limit
                                </b-form-checkbox>
                            </p>
                        </div>

                        <div class="d-flex mt-2" v-if="$parent.branchLimits.length > 0">
                            <div class="w-100">
                                <div class="alert alert-danger p-2 mb-2 text-left">
                                    <b>This customer has reached the credit limit at another branch.</b>
                                    <ul class="mb-0 pl-3">
                                        <li v-for="b in $parent.branchLimits" :key="b.branch_id">
                                            {{ b.branch_name }} : {{ b.debit | currency }}
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== AREA RINGKASAN TAGIHAN ===== -->
                    <div class="area-box wof2-area wof2-area-summary">
                        <h6 class="area-title">Subtotal</h6>

                        <div class="wof2-summary-row" v-if="models.work_order_detail && models.work_order_detail.type === 'Stooring' && models.work_order_detail.stooring_detail">
                            <span class="wof2-summary-label">Stooring</span>
                            <span class="wof2-summary-value text-right">{{ models.work_order_detail.stooring_detail.estimation_cost | currency }}</span>
                        </div>

                        <div class="wof2-summary-row">
                            <span class="wof2-summary-label">Total Service</span>
                            <span class="wof2-summary-value text-right">{{ totalService | currency }}</span>
                        </div>

                        <div class="wof2-summary-row">
                            <span class="wof2-summary-label">Total Parts</span>
                            <span class="wof2-summary-value text-right">{{ totalParts | currency }}</span>
                        </div>

                        <div class="wof2-summary-row wof2-summary-subtotal">
                            <span class="wof2-summary-label">Subtotal</span>
                            <span class="wof2-summary-value text-right">{{ models.subtotal | currency }}</span>
                        </div>
                    </div>

                    <!-- ===== AREA DISCOUNT (Coupon & Voucher) ===== -->
                    <div class="area-box wof2-area wof2-area-discount">
                        <h6 class="area-title">Discount</h6>

                        <div class="wof2-disc-row">
                            <span class="wof2-disc-label">Coupon Service</span>
                            <div class="wof2-disc-input-wrap">
                                <money disabled v-model="models.coupon_discount" class="form-control text-right wof2-disc-input" />
                                <div class="ml-1 d-flex align-items-center">
                                    <span
                                        v-if="models.coupon_discount === 0"
                                        class="input-group-text"
                                        @click="$parent.$refs.discount_modal.show({models: 'coupon_discount'}, {type: 'Coupon', selectedServiceIds: models.services.map(s => s.service_id), key: $parent.couponSearchName})"
                                    >
                                        <i class="fa fa-search"></i>
                                        <span
                                            v-if="models.services.some(s => $parent.discountMap.coupons.includes(s.service_id))"
                                            class="circle green"
                                            style="width:8px;height:8px;display:inline-block;"
                                        ></span>
                                    </span>
                                    <span v-else class="input-group-text" @click="$parent.removeDiscount('coupon_discount')">
                                        <i class="fa fa-close"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="wof2-disc-row">
                            <span class="wof2-disc-label">Voucher</span>
                            <div class="wof2-disc-input-wrap">
                                <money disabled v-model="models.voucher_discount" class="form-control text-right wof2-disc-input" />
                                <div class="ml-1 d-flex align-items-center">
                                    <span
                                        v-if="models.voucher_discount === 0"
                                        class="input-group-text"
                                        @click="$parent.$refs.discount_modal.show({models: 'voucher_discount'}, {type: 'Voucher'})"
                                    >
                                        <i class="fa fa-search"></i>
                                    </span>
                                    <span v-else class="input-group-text" @click="$parent.removeDiscount('voucher_discount')">
                                        <i class="fa fa-close"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== AREA TAX ===== -->
                    <div class="area-box wof2-area wof2-area-tax">
                        <h6 class="area-title">Tax</h6>

                        <div class="wof2-disc-row">
                            <span class="wof2-disc-label">Tax ({{ models.tax_percent }}%)</span>
                            <div class="wof2-disc-input-wrap">
                                <input
                                    type="checkbox"
                                    class="mr-1"
                                    :true-value="true"
                                    :false-value="false"
                                    v-model="models.is_tax"
                                />
                                <span class="wof2-disc-value">{{ models.tax | currency }}</span>
                            </div>
                        </div>

                        <div class="wof2-disc-row">
                            <span class="wof2-disc-label">Materai</span>
                            <money v-model="models.materai" class="form-control text-right wof2-disc-input" />
                        </div>
                    </div>

                    <!-- ===== AREA GRAND TOTAL ===== -->
                    <div class="area-box wof2-area wof2-area-grand-total" style="background: var(--uki-brand);">
                        <div class="wof2-grand-total-row">
                            <span class="wof2-grand-total-label">Grand Total</span>
                            <span class="wof2-grand-total-value text-right">{{ models.grand_total | currency }}</span>
                        </div>
                    </div>

                </div>
                <!-- /kanan 45% -->

            </div>
        </template>

        <!-- MODAL : Vehicle History -->
        <b-modal id="WofVehicleHistoryModal" size="xl" hide-footer hide-header>
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('WofVehicleHistoryModal')"></i>
                <h5 class="my-4 form-subtitle">Vehicle History</h5>
                <ReportUnitService v-if="vehicleNumber" :vehicleNumber="vehicleNumber" :fromViewWo="true" @close="$bvModal.hide('WofVehicleHistoryModal')" />
            </b-card>
        </b-modal>
    </div>
</template>

<script>
import wofForm2 from './form2-mixin.js';

export default {
    name: 'FormWofTablet',
    mixins: [wofForm2],
};
</script>

<style scoped>
/* search work order picker (mirip sa2-desktop) */
.wo-vehicle-picker {
    width: 100%;
    min-height: 460px;
    box-sizing: border-box;
    display: flex;
    justify-content: center;
    align-items: center;
}
.area-box-search-vehicle {
    width: 100%;
    min-height: 460px;
    border-radius: 16px;
    box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.10);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
    padding: 40px;
}
.search-vehicle-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 18px;
    text-align: center;
    box-sizing: border-box;
}
.search-vehicle-content .search-vehicle-icon {
    width: 52px;
    height: 52px;
    object-fit: contain;
    vertical-align: middle;
    display: inline-block;
}
.search-vehicle-content p { font-size: 14px; color: #777; margin: 0; }
.search-vehicle-content .btn-lg { font-size: 14px; padding: 10px 22px; }

/* knob vehicle-pic sama dengan view2-desktop */
.view-wof-2 .vehicle-pic {
    --veh-img-h: 140px;
    --veh-img-out: 0.54;
    --veh-card-h: 300px;
    --veh-plate-min-w: 45%;
}

/* input kecil pada date di arc/info */
.form-mode .wo-date-input {
    font-size: 11px;
    padding: 1px 4px;
    height: 22px;
    width: 110px;
}

.circle.green {
    background: #05ae3a;
    border-radius: 50%;
}

/* samakan lebar vehicle-pic & wo-info dengan view2-desktop */
.view-wof-2.form-mode {
    --wof2-veh-w: 45%;
    --wof2-info-w: 55%;
    --wof2-row-veh-gap: 0px;

    /* samakan wof2-info5 dengan view2-desktop */
    --wof2-info5-pct: 73;
    --wof2-info5-min: 220px;
    --wof2-info5-avatar: 65px;
    --wof2-info5-name-size: 16px;
    --wof2-info5-line-size: 12px;
    --wof2-info5-address-size: 12px;
    --wof2-info5-weather-size: 45px;
    --wof2-info5-content-gap: 12px;
    --wof2-info5-customer-gap: 12px;
    --wof2-info5-address-gap: 8px;

    --wof2-user-avatar: 36px;
    --wof2-user-gap: 10px;
    --wof2-users-gap: 12px;
    --wof2-user-role-size: 11px;
    --wof2-user-name-size: 14px;
}

/* Date / Expired Date: label di atas input */
.view-wof-2.form-mode .wof2-date-col {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 4px;
}

.view-wof-2.form-mode .wof2-date-col-r {
    align-items: flex-end;
}

.view-wof-2.form-mode .wof2-date-label {
    font-size: 14px;
    font-weight: 600;
    white-space: nowrap;
}

/* Service Advisor & Foreman row (independen) */
.view-wof-2.form-mode .wof2-row-users {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    gap: var(--wof2-users-gap, 12px);
    margin-top: var(--wof2-area-gap, 12px);
}

.view-wof-2.form-mode .wof2-user-block {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    gap: var(--wof2-user-gap, 10px);
    flex: 1 1 0;
    min-width: 0;
}

.view-wof-2.form-mode .wof2-user-avatar img {
    width: var(--wof2-user-avatar, 56px);
    height: var(--wof2-user-avatar, 56px);
    border-radius: 50%;
    object-fit: cover;
    display: block;
    background: rgba(255, 255, 255, 0.6);
    border: 2px solid #ffffff;
    box-shadow: 0 2px 8px 0 rgba(31, 38, 135, 0.15);
}

.view-wof-2.form-mode .wof2-user-info {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    min-width: 0;
    text-align: left;
}

.view-wof-2.form-mode .wof2-user-role {
    font-size: var(--wof2-user-role-size, 11px);
    font-weight: 500;
    color: #888;
    line-height: 1.2;
}

.view-wof-2.form-mode .wof2-user-name {
    font-size: var(--wof2-user-name-size, 14px);
    font-weight: 700;
    line-height: 1.3;
    overflow-wrap: break-word;
    word-break: break-word;
}

/* Tablet: col-left dan col-right full width, tersusun vertikal */
.view-wof-2.form-mode.form-tablet .wof2-col-full {
    width: 100%;
    max-width: 100%;
    position: static;
    top: auto;
}

.view-wof-2.form-mode.form-tablet .wof2-col-left,
.view-wof-2.form-mode.form-tablet .wof2-col-right {
    align-self: stretch;
    width: 100%;
    margin-top: var(--wof2-area-gap, 12px);
}

.view-wof-2.form-mode.form-tablet {
  /* --- subcols --- */
  --wof2-subcol-gap: 10px;
  --wof2-subcols-wrap: nowrap;
  --wof2-subcol-l-grow: 1;
  --wof2-subcol-r-grow: 1;

  /* --- subcol kanan (ARC + kasir) --- */
  --wof2-subcol-r-font: inherit;
  --wof2-subcol-r-cell-l-font: inherit;
  --wof2-subcol-r-cell-r-font: inherit;
  --wof2-arc-pct-size: 24px;
  --wof2-arc-status-size: 12px;
  --wof2-arc-cancel-size: 11px;
  --wof2-kasir-avatar: 48px;
  --wof2-kasir-role-size: 11px;
  --wof2-kasir-name-size: 14px;
  --wof2-subcol-r-gap: 12px;
  --wof2-subcol-r-area-pad: 12px 14px;
  --wof2-subcol-r-cell-gap: 12px;
  --wof2-subcol-r-cell-l-grow: 1;
  --wof2-subcol-r-cell-l-pad: 0px;
  --wof2-subcol-r-cell-r-pad: 0px;
  --wof2-subcol-r-cell-l-justify: center;
  --wof2-subcol-r-row-gap: 4px;
  --wof2-kasir-gap: 6px;
  --wof2-kasir-align: center;
}

/* subcols: gap & wrap */
.view-wof-2.form-mode.form-tablet .wof2-subcols {
  gap: var(--wof2-subcol-gap, 10px);
  flex-wrap: var(--wof2-subcols-wrap, nowrap);
}

/* subcol grows */
.view-wof-2.form-mode.form-tablet .wof2-subcol-l {
  flex: var(--wof2-subcol-l-grow, 1) 1 0;
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r {
  flex: var(--wof2-subcol-r-grow, 1) 1 0;
}

/* subcol kanan: gap & posisi cell (arc <-> kasir) */
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-row {
  gap: var(--wof2-subcol-r-cell-gap, 12px);
  row-gap: var(--wof2-subcol-r-row-gap, 4px);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-row3 .wof2-cell-l {
  flex: var(--wof2-subcol-r-cell-l-grow, 1) 1 0;
  padding: var(--wof2-subcol-r-cell-l-pad, 0px);
  justify-content: var(--wof2-subcol-r-cell-l-justify, center);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-cell-r {
  padding: var(--wof2-subcol-r-cell-r-pad, 0px);
  align-items: var(--wof2-kasir-align, center);
}

/* kasir vertikal (avatar / role / nama) */
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-kasir {
  flex-direction: column;
  align-items: var(--wof2-kasir-align, center);
  gap: var(--wof2-kasir-gap, 6px);
  text-align: center;
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-kasir-info {
  align-items: var(--wof2-kasir-align, center);
  text-align: center;
}

/* subcol kanan: font & ukuran */
.view-wof-2.form-mode.form-tablet .wof2-subcol-r {
  font-size: var(--wof2-subcol-r-font, inherit);
  gap: var(--wof2-subcol-r-gap, 12px);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-area {
  padding: var(--wof2-subcol-r-area-pad, 12px 14px);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-cell-l {
  font-size: var(--wof2-subcol-r-cell-l-font, inherit);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-cell-r {
  font-size: var(--wof2-subcol-r-cell-r-font, inherit);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-arc-pct {
  font-size: var(--wof2-arc-pct-size, 24px);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-arc-status {
  font-size: var(--wof2-arc-status-size, 12px);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-arc-cancel {
  font-size: var(--wof2-arc-cancel-size, 11px);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-kasir-avatar img {
  width: var(--wof2-kasir-avatar, 48px);
  height: var(--wof2-kasir-avatar, 48px);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-kasir-role {
  font-size: var(--wof2-kasir-role-size, 11px);
}
.view-wof-2.form-mode.form-tablet .wof2-subcol-r .wof2-kasir-name {
  font-size: var(--wof2-kasir-name-size, 14px);
}
</style>
