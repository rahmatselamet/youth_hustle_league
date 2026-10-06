<template>
    <div>
        <b-modal id="VehicleView" size="l" hide-footer hide-header>
                <form class="form-horizontal">
                    <b-card class="position-relative">
                        <i class="fa fa-close btn-close-modal" @click="hide"></i>
                        <h5 class="mb-4">View Vehicle</h5>
                        <b-row>
                            <b-col md="12" class="mb-2">
                                <b-form-group label="Police Number">
                                    {{models.vehicle_number}}
                                </b-form-group>
                                <b-form-group label="Brand">
                                    {{models.brand_detail.name}}
                                </b-form-group>
                                <b-form-group label="Type">
                                    {{models.type_detail.name}}
                                </b-form-group>
                                <b-form-group label="Model">
                                    {{models.model_detail.model}} <br>
                                    CC: {{models.model_detail.cc}}<br>
                                    Cylinder: {{models.model_detail.cylinder}}<br>
                                    <!-- Year: {{models.model_detail.year}} -->
                                    Year: {{models.year_production}}
                                </b-form-group>
                                <b-form-group v-if="models.model_detail.image" label="Image Model">
                                    <b-img class="img-transparant" :src="models.model_detail.image" thumbnail/>
                                </b-form-group>
                                <b-form-group label="Chassis Number">
                                    {{models.chassis_number}}
                                </b-form-group>
                                <b-form-group label="Engine Number">
                                    {{models.engine_number}}
                                </b-form-group>
                                <b-form-group label="Transmission">
                                    {{models.transmission}}
                                </b-form-group>
                                <b-form-group label="Color">
                                    {{models.color_detail.name}}
                                </b-form-group>
                                <b-form-group label="Date Vehicle Registration">
                                    {{models.stnk_date | formatDate}}
                                </b-form-group>
                            </b-col>
                        </b-row>
                        <template #footer>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="button" variant="light" class="btn-action btn-min-width float-left" @click="hide">
                                        <i class="fa fa-arrow-left mr-2"></i>
                                        Back
                                    </button>
                                </div>
                                <div>
                                    <b-button type="button" @click="onMoveTo" variant="success" class="btn-min-width float-right">
                                        <i class="fa fa-arrow-right mr-2"></i>
                                        Move to
                                    </b-button>
                                </div>
                            </div>
                        </template>
                    </b-card>
                </form>
        </b-modal>
        <!-- Modal Verifikasi Password -->
        <b-modal v-model="showVerifyModal" title="Verifikasi Password" hide-header hide-footer>
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Password Branch</h5>
                <b-form @submit.prevent="verifyPassword">
                    <b-form-group>
                        <b-form-input type="password" v-model="verificationPassword" required placeholder="Enter Verification Password"></b-form-input>
                    </b-form-group>
                    <div class="text-danger" v-if="verifyError">{{ verifyError }}</div>
                    <b-button type="submit" class="mt-2" variant="primary" :disabled="verifying">
                        {{ verifying ? 'Verifying...' : 'Verification' }}
                    </b-button>
                </b-form>
            </b-card>
        </b-modal>
        <!-- Modal Pilih Customer Baru -->
        <b-modal v-model="showCustomerModal" title="Pilih Customer Baru" hide-header hide-footer>
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="mb-3">Move to</h5>
            <div class="text-center mb-2">
                <b-button variant="primary" @click="openCustomerModal" class="w-100">
                    <i class="fa fa-search mr-2" /> Search Customer
                </b-button>
            </div>
            <b-form-group class="mt-2" v-if="selectedCustomer">
                <b>Name</b> : {{ selectedCustomer.name }} <br>
                <p class="m-0" v-if="selectedCustomer">
                    <b>Address</b> : {{ selectedCustomer.address }}
                    <template v-if="selectedCustomer.city && selectedCustomer.province">
                        {{ selectedCustomer.city.name }} {{ selectedCustomer.province.name }}
                    </template>
                </p>
                <p class="m-0" v-if="selectedCustomer"><b>Phone</b> : {{ selectedCustomer.phone }}</p>
            </b-form-group>
            <template #footer>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <button type="button" variant="danger" class="btn-action text-danger mr-2" @click="showCustomerModal = false">
                                    <i class="fa fa-ban mr-2"></i>
                                    Cancel
                                </button>
                            </div>
                            <div>
                                <b-button type="button" @click="saveMoveCustomer" variant="success" :disabled="!selectedCustomer || moveLoading" class="btn-min-width float-right">
                                    <i class="fa fa-cogs mr-2"></i>
                                    Proceed
                                </b-button>
                            </div>
                        </div>
                    </template>
            <CustomerModal ref="customer_modal" @selectCustomer="onCustomerSelected" />
            </b-card>
        </b-modal>
    </div>
</template>
<script>
import CustomerModal from '@/components/modals/customer/index.vue';

export default {
    name: 'VehicleViewModal',
    components: {
        CustomerModal
    },
    data() {
        return {
            models: {
                brand_detail: {},
                type_detail: {},
                model_detail: {},
                color_detail: {},
            },
            showVerifyModal: false,
            verificationPassword: '',
            verifyError: '',
            verifying: false,
            showCustomerModal: false,
            selectedCustomer: null,
            moveLoading: false,
        }
    },
    methods: {
        show(models) {
            this.$bvModal.show('VehicleView');
            this.models = JSON.parse(JSON.stringify(models));
        },
        hide() {
            this.$bvModal.hide('VehicleView');
        },
        onMoveTo() {
            this.verificationPassword = '';
            this.verifyError = '';
            this.showVerifyModal = true;
        },
        async verifyPassword() {
            this.verifying = true;
            this.verifyError = '';
            try {
                const res = await this.$axios.post('branch/verify-password', {
                    branch_id: this.models.branch_id,
                    password: this.verificationPassword
                });
                if (res.data.success) {
                    this.showVerifyModal = false;
                    this.showCustomerModal = true;
                    this.selectedCustomer = null;
                } else {
                    this.verifyError = res.data.message || 'Please contact management';
                }
            } catch (e) {
                this.verifyError = 'Please contact management';
            }
            this.verifying = false;
        },
        openCustomerModal() {
            this.$refs.customer_modal.show('move_customer');
        },
        onCustomerSelected(target, customer) {
            // target arg is not used here, but matches CustomerModal signature
            this.selectedCustomer = customer;
        },
        async saveMoveCustomer() {
            if (!this.selectedCustomer) return;
            this.moveLoading = true;
            try {
                await this.$axios.post(`vehicle/${this.models.id}/move-customer`, {
                    customer_id: this.selectedCustomer.id
                });
                this.showCustomerModal = false;
                this.$bvModal.hide('VehicleView');
                // Emit event ke parent agar parent refresh data dan tutup modal
                this.$emit('refresh');
                // Jika parent pakai reload, bisa juga pakai location.reload() atau panggil method parent
                // this.$root.$emit('reloadVehicleList'); // contoh lain jika pakai event bus
                this.$bvToast.toast('Successfully transferred vehicle to new customer', { variant: 'success' });
            } catch (e) {
                this.$bvToast.toast('Failed to move vehicle', { variant: 'danger' });
            }
            this.moveLoading = false;
        },
    },
}
</script>