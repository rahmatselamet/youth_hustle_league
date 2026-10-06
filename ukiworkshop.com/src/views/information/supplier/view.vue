<template>
	<form class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}
                        <span class="badge badge-primary">{{models.code}}</span>
                    </strong>
				</div>
				<b-row>
					<b-col md="12" class="mb-2 mx-auto">
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Supplier Type</label>
                            <div class="col-md-10">
                                {{models.supplier_type}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Name</label>
                            <div class="col-md-10">
                                {{models.name}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Address</label>
                            <div class="col-md-10">
                                {{models.address}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Phone</label>
                            <div class="col-md-10">
                                {{models.phone}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Email</label>
                            <div class="col-md-10">
                                {{models.email || "-"}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Suplier Type</label>
                            <div class="col-md-10">
                                {{models.supplier_type || "-"}}
                            </div>
                        </div>
						<h5 class="my-4 form-subtitle">Sales Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Name</label>
                            <div class="col-md-10">
                                {{models.sales_name || "-"}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Phone</label>
                            <div class="col-md-10">
                                {{models.sales_phone || "-"}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Email</label>
                            <div class="col-md-10">
                                {{models.sales_email || "-"}}
                            </div>
                        </div>
						<h5 class="my-4 form-subtitle">PIC Admin Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Name</label>
                            <div class="col-md-10">
                                {{models.pic_admin_name || "-"}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Phone</label>
                            <div class="col-md-10">
                                {{models.pic_admin_phone || "-"}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Email</label>
                            <div class="col-md-10">
                                {{models.pic_admin_email || "-"}}
                            </div>
                        </div>
						<h5 class="my-4 form-subtitle">Limit Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Max Due Date</label>
                            <div class="col-md-10">
                                {{models.top}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Max Limit</label>
                            <div class="col-md-10">
                                {{models.limit | currency}}
                            </div>
                        </div>
						<h5 class="my-4 form-subtitle">Payment Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Payment Method</label>
                            <div class="col-md-10">
                                {{models.payment_method || "-"}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Account Number</label>
                            <div class="col-md-10">
                                {{models.no_account || "-"}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label">Status</label>
                            <div class="col-md-10">
                                {{models.status}}
                            </div>
                        </div>
					</b-col>
				</b-row>
				<template #footer>
					<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
						<i class="fa fa-arrow-left mr-2"></i>
                        Back
					</button>
				</template>
			</b-card>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'

	export default {
		name: 'ViewSupplier',
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {},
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
					_.$axios.get(`${api.supplier}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models = data;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
		}
	}
</script>