<template>
	<form class="form-horizontal">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">
                        {{$route.meta.label}}
                        <span class="badge badge-primary">{{models.code}}</span>
                    </strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col md="12" class="mb-2 mx-auto">
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Is New Customer</label>
                            <div class="col-md-10">
                                {{models.is_new_customer == true ? 'Yes' : 'No'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Customer Type</label>
                            <div class="col-md-10">
                                {{models.customer_type ? models.customer_type.name : "-"}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Customer Name</label>
                            <div class="col-md-10">
                                {{models.name}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Address</label>
                            <div class="col-md-10">
                                {{models.address}} , {{models.city ? models.city.name : "-"}} {{models.province ? models.province.name : "-"}}
                                <button
                                    v-if="models.maps"
                                    type="button"
                                    class="btn btn-sm btn-success ml-2"
                                    @click="openMapsPopup"
                                >
                                    <i class="fa fa-map-marker mr-2"></i>
                                    Open Maps
                                </button>
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Latitude</label>
                            <div class="col-md-10">
                                {{ models.latitude || '-' }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Longitude</label>
                            <div class="col-md-10">
                                {{ models.longitude || '-' }}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Phone</label>
                            <div class="col-md-10">
                                {{models.phone}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Phone Alternative</label>
                            <div class="col-md-10">
                                {{models.phone_alternative || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Email</label>
                            <div class="col-md-10">
                                {{models.email}}
                            </div>
                        </div>

                        <h5 class="my-4 form-subtitle">PIC Admin Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Name</label>
                            <div class="col-md-10">
                                {{models.pic_admin || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Phone</label>
                            <div class="col-md-10">
                                {{models.pic_admin_phone || '-'}}
                            </div>
                        </div>

						<h5 class="my-4 form-subtitle">PIC Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Name</label>
                            <div class="col-md-10">
                                {{models.pic_name || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Phone</label>
                            <div class="col-md-10">
                                {{models.pic_phone || '-'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Notes</label>
                            <div class="col-md-10">
                                {{models.pic_notes || '-'}}
                            </div>
                        </div>
						<h5 class="my-4 form-subtitle">Limit Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Max Due Date</label>
                            <div class="col-md-10">
                                {{models.top | currency}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Max Limit</label>
                            <div class="col-md-10">
                                {{models.limit | currency}}
                            </div>
                        </div>
                        <div v-if="models.contract_number" class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Contract Number</label>
                            <div class="col-md-10">
                                {{models.contract_number || "-"}}
                            </div>
                        </div>
						<h5 class="my-4 form-subtitle">Member Information</h5>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Is Member</label>
                            <div class="col-md-10">
                                {{models.is_member == 1 ? 'Yes' : 'No'}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Card Number</label>
                            <div class="col-md-10">
                                {{models.card_number || '-'}}
                            </div>
                        </div>

                        <div v-if="models.is_member === 1" class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Member Active From</label>
                            <div class="col-md-10">
                                {{models.member_start_at | formatDate}}
                            </div>
                        </div>
                        <div v-if="models.is_member === 1" class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Member Valid Until</label>
                            <div class="col-md-10">
                                {{models.member_expired_at | formatDate}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Used Deposit</label>
                            <div class="col-md-10">
                                {{models.used_deposit | currency}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Remaining Deposit</label>
                            <div class="col-md-10">
                                {{models.total_deposit | currency}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Points Earned</label>
                            <div class="col-md-10">
                                {{models.point | currency}}
                            </div>
                        </div>
                        <div class="form-group row mb-1">
                            <label class="col-md-2 col-form-label pb-0">Status</label>
                            <div class="col-md-10">
                                {{models.status}}
                            </div>
                        </div>
						<h5 class="my-4 form-subtitle">Vehicle Information</h5>
                        <VehicleList :customer_id="Number($route.params.id)" />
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
                            <button v-if="$store.state.permission.delete" type="button" @click="destroy()" title="Delete" class="btn-action mr-2 text-danger">
                                <i class="fa fa-trash mr-2 text-danger"></i>
                                Delete
                            </button>
                            <router-link v-if="$store.state.permission.update" :to='`/${config.uri}/edit/${models.id}`' title="Edit" class="btn btn-primary">
                                <i class="fa fa-pencil mr-2"></i>
                                Edit
                            </router-link>
                            <!-- <button v-if="$store.state.permission.delete" type="button" @click="destroy()" title="Delete" class="btn btn-danger">
                                <i class="fa fa-trash"></i>
                            </button> -->
                        </div>
                    </div>
                </template>
			</b-card>
		</div>
	</form>
</template>
<script>
	import api from '@/utils/api.js'
	import ResponseAlert from '@/components/response_alert';
    import VehicleList from './vehicle/index'

	export default {
		name: 'ViewCustomer',
		components: {
			ResponseAlert,
            VehicleList,
		},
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
					_.$axios.get(`${api.customer}/${_.$route.params.id}`)
						.then(res => {
							const { data } = res.data;
							_.models = data;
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
                            <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this customer ?</div>
                        </div>
                    `,
                    {
                        okText: '<i class="fa fa-trash"></i> Delete',
                        okClass: 'btn btn-danger btn-delete-dialog',
                        cancelText: 'Keep Customer',
                        html: true
                    })
				.then(() => {
					_.$axios.delete(`${api.customer}/${_.models.id}`)
					.then(res => {
						_.$refs.response.setResponse(res.data.message, 'success');
						_.$router.push({
							name: _.config.uri
						})
					})
				}).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			},
            openMapsPopup() {
                const rawUrl = (this.models.maps || '').trim();
                const url = rawUrl
                    ? (/^https?:\/\//i.test(rawUrl) ? rawUrl : `https://${rawUrl}`)
                    : 'https://www.google.com/maps';

                const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(
                    navigator.userAgent
                );

                if (isMobile) {
                    window.location.href = url;
                    return;
                }

                const width = 1200;
                const height = 600;
                const left = window.screenX + Math.max(0, (window.outerWidth - width) / 2);
                const top = window.screenY + Math.max(0, (window.outerHeight - height) / 2);

                window.open(
                    url,
                    'CustomerMapsPopup',
                    `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`
                );
            },
		}
	}
</script>