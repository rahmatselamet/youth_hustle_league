<template>
    <form class="form-horizontal" @submit.prevent="save">
        <div class="animated fadeIn">
            <b-card>
                <div class="display-table full-width mb-2">
                    <strong class="card-title">{{$route.meta.label}}</strong>
                </div>
                <ResponseAlert ref="response" />

                <component
                    :is="activeView"
                    :models="models"
                    :masters="masters"
                    :errors="errors"
                    :is-edit="!!$route.params.id"
                />

                <template #footer>
                    <div v-if="!isMobileView" class="d-flex justify-content-between align-items-center">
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
			<fab-speed-dial v-if="isMobileView" :items="fabItems" />
            <WorkOrderModal ref="work_order" @selectWorkOrder="selectWorkOrder"/>
            <DiscountModal ref="discount_modal" @selectDiscount="selectDiscount"/>
        </div>
    </form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
	import WorkOrderModal from '@/components/modals/work_order/index_v2.vue';
	import DiscountModal from '@/components/modals/discount';
    import FormWofDesktop from './device/form/form2-desktop.vue';
    import FormWofTablet from './device/form/form2-tablet.vue';
    import FormWofMobile from './device/form/form2-mobile.vue';
    import FabSpeedDial from '@/components/fab_speed_dial.vue';
	import moment from 'moment';

	export default {
		name: 'FormPurchaseOrderFacture',
		components: {
			ResponseAlert,
			WorkOrderModal,
			DiscountModal,
            FormWofDesktop,
            FormWofTablet,
            FormWofMobile,
            FabSpeedDial,
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
                    no: "",
                    status: "",
                    status_display: "",
                    kasir_detail: {},
                    total_payment: 0,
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
                    roles: [],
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
				isTabletView: false,
				isMobileView: false,
				viewportQueries: null,
				viewportHandler: null,
			}
		},
		created() {
			let _ = this
			_.getById();
		},
		mounted() {
			this.bindViewport();
		},
		beforeDestroy() {
			this.unbindViewport();
		},
		computed: {
			activeView() {
				if (this.isMobileView) return 'FormWofMobile';
				if (this.isTabletView) return 'FormWofTablet';
				return 'FormWofDesktop';
			},
			fabItems() {
				const _ = this;
				const items = [];
				if (_.models.work_order_id || _.$route.params.id) {
					items.push({
						icon: 'fa fa-save',
						title: 'Save',
						class: 'is-primary',
						click: () => _.save(),
					});
				}
				return items;
			},
		},
		methods: {
			syncViewport() {
				const width = typeof window !== 'undefined' ? window.innerWidth : 999;
				this.isMobileView = width <= 540;
				this.isTabletView = width > 540 && width <= 1032;
			},
			bindViewport() {
				if (typeof window === 'undefined') return;
				this.syncViewport();
				if (window.matchMedia) {
					this.viewportQueries = [
						window.matchMedia('(max-width: 1032px)'),
						window.matchMedia('(max-width: 540px)'),
					];
					this.viewportQueries.forEach((q) => {
						if (q.addEventListener) q.addEventListener('change', this.syncViewport);
						else q.addListener(this.syncViewport);
					});
					return;
				}
				this.viewportHandler = this.syncViewport;
				window.addEventListener('resize', this.viewportHandler);
			},
			unbindViewport() {
				if (this.viewportQueries) {
					this.viewportQueries.forEach((q) => {
						if (q.removeEventListener) q.removeEventListener('change', this.syncViewport);
						else q.removeListener(this.syncViewport);
					});
					this.viewportQueries = null;
				} else if (this.viewportHandler) {
					window.removeEventListener('resize', this.viewportHandler);
					this.viewportHandler = null;
				}
			},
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
            			_.models.no = data.no;
                        _.models.status = data.status;
                        _.models.status_display = data.status_display;
                        _.models.kasir_detail = data.kasir_detail;
                        _.models.total_payment = data.total_payment;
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
<style scoped>
	@media (max-width: 540px) {
		.card-footer { display: none !important; }
	}
</style>