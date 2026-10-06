<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">
						{{$route.meta.label}}
					</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-4">
						<div class="d-flex align-items-center">
							<div class="input-group align-items-center">
								<div class="group-item">
									<p class="input-title">Date</p>
									<input type="date" v-model="models.date" v-validate="'required'" data-vv-name="Estimation Date"/>
								</div>
							</div>
						</div>

					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Employee Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-row>
							<b-col md="12">
								<b-form-group label="Employee">
									<div class="form-group-border p-2">
										<div class="text-center">
											<input type="hidden" v-validate="'required'" v-model="models.employee_id" data-vv-name="Employee">
											<a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.employee_modal.show('employee_id')">
												<i class="fa fa-search mr-2" /> Search Employee
											</a>
										</div>
										<b-form-group class="mt-2" v-if="models.employee_detail.id">
											Name : {{ models.employee_detail.name }} <br>
											<p class="m-0" v-if="models.employee_detail">
												Address : {{ models.employee_detail.address }}<br>
												<template v-if="models.employee_detail.city && models.employee_detail.province">
													{{ models.employee_detail.city.name }} {{ models.employee_detail.province.name }}
												</template>
											</p>
											<p class="m-0" v-if="models.employee_detail">Phone : {{ models.employee_detail.phone }}</p>
										</b-form-group>
									</div>
								</b-form-group>
							</b-col>
						</b-row>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Purpose Information
					</b-col>
					<b-col md="9" class="py-3">
						<b-col md="12">
							<b-form-group label="Purpose Consumable" v-bind:class="{'is-invalid': errors.has('Purpose Consumable')}">
								<select v-model="models.purpose_consumable_id" class="form-control" v-validate="'required'" data-vv-name="Purpose Consumable">
									<option value="">Select Purpose</option>
									<option v-for="(v,i) in masters.purpose_consumables" :value="v.id" :key="i">
										{{ v.name }}
									</option>
								</select>
								<div v-if="errors.has('Purpose Consumable')">
									<p class="text-danger">{{ errors.first('Purpose Consumable') }}</p>
								</div>
								<b-form-input v-if="models.purpose_consumable_id === 4" class="form-control mt-2" type="text" v-model="models.note" v-validate="'required'" data-vv-name="Note" placeholder="Input Other Purpose"> </b-form-input>
							</b-form-group>
							<b-form-group label="Note">
								<textarea class="form-control mt-2" rows="3" v-model="models.note"> </textarea>
							</b-form-group>
						</b-col>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0">
					<b-col md="3" class="py-3 title-section">
						Part Information
					</b-col>
					<b-col md="9" class="py-3">
						<table class="table b-table table-striped">
							<thead>
								<tr>
									<th width="35%">Part</th>
									<th class="text-right" width="15%">Qty</th>
									<th class="text-right" width="15%">Price</th>
									<th class="text-right" width="15%">Total</th>
									<th class="text-center" width="15%"></th>
								</tr>
							</thead>
							<tbody>
								<template v-if="models.items.length > 0">
									<tr v-for="(v,k) in models.items" :key="k">
										<td>
											<div class="form-group-border">
												<div v-if="!v.part.id" class="text-center">
													<a href="javascript:void(0)" class="btn btn-transparent btn-sm text-brown" @click="$refs.part.show(k)">
														<i class="fa fa-search mr-2" />Search Part
													</a>
												</div>
												<div v-else class="my-1 cursor-pointer" @click="$refs.part.show(k)">
													<p class="m-0 fw-700">{{v.part.barcode}}</p>
													<p class="m-0">{{v.part.part_name}}</p>
												</div>
											</div>
										</td>
										<td>
											<input type="number" min="0" class="form-control text-right" v-model="v.qty" step="0.001"/>
										</td>
										<td align="right">
											<template v-if="v.part">
												{{v.part.price | currency}}
											</template>
										</td>
										<td align="right">
											<template v-if="v.part">
												{{(v.qty * v.part.price) | currency}}
											</template>
										</td>
										<td align="center">
											<a class="btn btn-success btn-sm my-1" v-if="(k+1) == models.items.length" href="javascript:void(0)" @click="addParts">
												<i class="fa fa-plus"></i>
											</a>
											<a class="btn btn-danger btn-sm my-1" href="javascript:void(0)" @click="models.items.splice(k, 1)">
												<i class="fa fa-trash"></i>
											</a>
										</td>
									</tr>
								</template>
								<tr v-else>
									<td colspan="5" align="center">
										<a href="javascript:void(0);" @click="addParts" class="btn btn-success btn-sm">
											<i class="fa fa-plus mr-2"></i>
											Part
										</a>
									</td>
								</tr>
							</tbody>
						</table>
					</b-col>
				</b-row>
				<b-row class="row-section mx-0" v-if="models.grand_total">
					<b-col md="3" class="py-3 title-section">
						Calculation
					</b-col>
					<b-col md="9" class="py-3">
						<template>
							<div class="d-flex">
								<label class="w-25 fw-700">Grand Total:</label>
								<p class="w-75 fw-700 m-0">{{models.grand_total | currency}}</p>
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
						<div>
							<b-button type="submit" variant="primary" class="btn-min-width float-right">
								<i class="fa fa-save mr-2"></i>
								Save
							</b-button>
						</div>
					</div>
				</template>
			</b-card>
			<PartModal ref="part" @selectPart="selectPart"/>
			<EmployeeModal ref="employee_modal" @selectEmployee="selectEmployee"/>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import PartModal from '@/components/modals/part';
	import EmployeeModal from '@/components/modals/employee';
	import moment from 'moment';

	export default {
		name: 'FormConsumable',
		components: {
			ResponseAlert,
			PartModal,
			EmployeeModal
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					date: moment().format('YYYY-MM-DD'),
					employee_id: "",
					employee_detail: {},
					purpose_consumable_id: "",
					note: "",
					subtotal: 0,
					grand_total: 0,
					status: "review_kabeng",
					items: [],
				},
				masters: {
					employes: [],
					purpose_consumables: []
				},
			}
		},
		created() {
			let _ = this
			_.getById();
			_.getPurposeConsumable();
		},
		methods: {
			selectEmployee(target, row){
				const _ = this;
				_.models.employee_id = row.id;	
				_.models.employee_detail = row;
			},
			getById() {
				const _ = this;
				if (_.$route.params.id) {
					_.$axios.get(`${api.consumable}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.date = moment(data.date, 'YYYY-MM-DD HH:mm:ss').format('YYYY-MM-DD');;
							_.models.employee_id = data.employee_id;
							_.models.employee_detail = data.employee_detail;
							_.models.note = data.note;
							_.models.subtotal = data.subtotal;
							_.models.grand_total = data.grand_total;
							_.models.purpose_consumable_id = data.purpose_consumable_id;
							_.models.items = [];
							data.consumable_items.forEach((v) => {
								v.part = v.part_detail
								// delete v.part_detail;
								v.part.stock = Number(v.part_detail.stock) || 0;
								_.models.items.push(v);
							});
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
			getPurposeConsumable() {
				const _ = this
				_.$axios.get(api.purpose_consumable, {
					params: {
						orderby: 'id',
						sort: 'asc',
					}
				}).then(res => _.masters.purpose_consumables = res.data.data);
			},
			addParts(){
				this.models.items.push({
					part: {},
					qty: 1,
				});
			},
			selectPart(target, row){
				const _ = this;
				_.models.items[target].part = row;
				_.models.items[target].part_id = row.id;
				_.models.items[target].part.stock = Number(row.stock) || 0;
			},
			calculate(){
				const _ = this;
				_.models.grand_total = 0;
				_.models.items.forEach((v) => {
					if(v.part){
						_.models.grand_total += Number(v.part.price) * Number(v.qty);
					}
				});
				_.models.subtotal = _.models.grand_total;
			},
			save() {
				const _ = this;
				// Kumpulkan semua part yang stoknya kurang
    			let outOfStockParts = [];
    			for (let item of _.models.items) {
        			if (item.part && item.qty > item.part.stock) {
            			outOfStockParts.push(item.part.barcode);
        			}
    			}
    			if (outOfStockParts.length > 0) {
        			outOfStockParts.forEach(barcode => {
            			_.$bvToast.toast(`Sorry can't process part ${barcode}. Stock is not enough.`, {
                			title: 'Warning',
                			variant: 'danger',
                			solid: true,
                			autoHideDelay: 4000
            			});
        			});
        			return;
    			}
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";

						if (!_.$route.params.id) {
							request = _.$axios.post(api.consumable, _.models);
						} else {
							request = _.$axios.put(`${api.consumable}/${_.$route.params.id}`, _.models);
						}
						request
							.then(() => _.$router.push({
								name: _.config.uri
							}))
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			}
		},
		watch:{
			'models.items': {
				handler(){
					this.calculate()
				},
				deep: true
			},
		}
	}
</script>