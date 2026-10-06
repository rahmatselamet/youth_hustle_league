<!-- <template>
    <div class="animated fadeIn">
        <b-card class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <strong class="card-title">Route Optimizer</strong>
                <div class="text-muted">Selected: {{ routePlanner.selectedIds.length }}</div>
            </div>

            <b-row>
                <b-col md="6">
                    <b-form-group label="Start Point">
                        <div class="input-group group-transparent">
                            <b-form-input
                                v-model="routePlanner.start_point"
                                :readonly="!canEditRouteStartPoint()"
                                placeholder="https://maps.google.com/..."
                            ></b-form-input>
                            <div class="input-group-append">
                                <button
                                    class="input-group-text"
                                    type="button"
                                    @click="openMapsPopup(routePlanner.start_point)"
                                >
                                    <i class="fa fa-map-marker text-danger"></i>
                                </button>
                            </div>
                            <div class="input-group-append">
                                <button
                                    class="input-group-text"
                                    type="button"
                                    :disabled="!canEditRouteStartPoint() || routePlanner.extracting_start_point"
                                    @click="extractRouteStartPointCoordinates"
                                >
                                    <i class="fa fa-crosshairs text-success"></i>
                                    <a class="text-success ml-2">Get Coordinates</a>
                                </button>
                            </div>
                        </div>
                        <small class="text-muted">
                            If the start point comes from a Google Maps short link, click Get Coordinates first before Generate Route.
                        </small>
                    </b-form-group>
                </b-col>
                <b-col md="3">
                    <b-form-group label="Latitude">
                        <b-form-input
                            v-model="routePlanner.start_latitude"
                            type="number"
                            step="any"
                            :readonly="!canEditRouteStartPoint()"
                        />
                    </b-form-group>
                </b-col>
                <b-col md="3">
                    <b-form-group label="Longitude">
                        <b-form-input
                            v-model="routePlanner.start_longitude"
                            type="number"
                            step="any"
                            :readonly="!canEditRouteStartPoint()"
                        />
                    </b-form-group>
                </b-col>
            </b-row>
            <div class="d-flex justify-content-end">
                <button
                    type="button"
                    class="btn btn-default mr-2"
                    @click="resetRouteStartPoint"
                >
                    Use Branch Start Point
                </button>
                <b-button
                    type="button"
                    variant="primary"
                    :disabled="!routePlanner.selectedIds.length || routePlanner.loading"
                    @click="optimizeRoute"
                >
                    <i class="fa fa-random mr-2"></i>
                    Generate Route
                </b-button>
            </div>
        </b-card>
        <b-card class="mb-3" v-if="routePlanner.result.length">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <strong class="card-title">Recommended Route</strong>
                <div class="text-muted">
                    Approx. Total Distance: {{ routePlanner.total_distance_km }} km
                </div>
            </div>
            <div class="table-responsive table-brown">
                <table class="table b-table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Sales Order</th>
                            <th>Customer</th>
                            <th>Note</th>
                            <th>Distance From Previous</th>
                            <th>Maps</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in routePlanner.result" :key="item.delivery_schedule_id">
                            <td>{{ item.sequence }}</td>
                            <td>
                                <template v-if="item.sales_order_id && item.sales_number">
                                    <a href="javascript:void(0);" class="fw-700" @click="openSalesOrder(item)">
                                        {{ item.sales_number }}
                                    </a>
                                </template>
                                <template v-else>-</template>
                            </td>
                            <td>{{ item.customer_name || '-' }}</td>
                            <td>{{ item.note || '-' }}</td>
                            <td>{{ item.distance_from_previous_km }} km</td>
                            <td>
                                <a
                                    v-if="item.maps"
                                    href="javascript:void(0);"
                                    @click="openMapsPopup(item.maps)"
                                >
                                    <i class="fa fa-map-marker text-danger"></i>
                                </a>
                                <span v-else>-</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </b-card>
        <b-card>
            <div class="display-table full-width mb-2">
                <strong class="card-title">{{$route.meta.label}}</strong>
            </div>
            <ResponseAlert ref="response" />
            <b-row>
                <div class="col-sm-12 mb-3">
                    <template v-for="(v,k) in master.status">
                        <button :key="k" :class="'btn btn-status' + (config.search.status == v.id ? ' active':'')" @click="searchByStatus(v.id)" type="button">{{v.name}}</button>
                    </template>
                </div>
                <div class="col-sm-12 mb-3">
                    <b-row>
                        <div class="col-sm-8">
                            <div class="d-flex justify-content-center align-items-center">
                                <div class="input-group group-transparent">
                                    <input
                                        type="text"
                                        placeholder="Search sales order / customer"
                                        v-model="config.search.key"
                                        v-on:keyup.enter="get()"
                                        class="form-control form-control-sm"
                                    />
                                    <div class="input-group-prepend">
                                        <div class="input-group-text" v-on:click="get()">
                                            <i class="fa fa-search"></i>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-default w-50 ml-2" @click="$bvModal.show('searchModal')">Advance Search</button>
                                <button class="btn btn-default w-50 ml-2" @click="reset">Reset Search</button>
                            </div>
                        </div>
                    </b-row>
                </div>
                <b-col sm="12">
                    <div class="table-responsive table-brown">
                        <table class="table b-table table-striped">
                            <thead v-if="config.total_data">
                                <tr>
                                    <th class="text-center">Pick</th>
                                    <th>No Sales Order</th>
                                    <th>Date</th>
                                    <th>Customer</th>
                                    <th>Note</th>
                                    <th class="text-center">On Delivery</th>
                                    <th>Delivery Date</th>
                                    <th class="text-center">Done</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="config.total_data">
                                    <tr v-for="row in config.rows" :key="row.id" :class="{'row-reject-void': row.status === 'cancel'}">
                                        <td class="text-center">
                                            <b-form-checkbox
                                            :checked="routePlanner.selectedIds.includes(row.id)"
                                            :disabled="!isSelectableForRoute(row)"
                                            @change="toggleRouteSelection(row, $event)"
                                        />
                                        </td>
                                        <td>
                                            <template v-if="row.sales_order">
                                                <a href="javascript:void(0);" class="fw-700" @click="openSalesOrder(row.sales_order)">
                                                    {{ row.sales_order.sales_number }}
                                                </a>
                                            </template>
                                            <template v-else>-</template>
                                        </td>
                                        <td>
                                            <template v-if="row.sales_order_date">
                                                {{ row.sales_order_date | formatDate }}
                                            </template>
                                            <template v-else>-</template>
                                        </td>
                                        <td>
                                            <template v-if="row.sales_order && row.sales_order.customer_detail">
                                                <div><b>{{ row.sales_order.customer_detail.name }}</b></div>
                                                <div>{{ row.sales_order.customer_detail.address || '-' }}</div>
                                                <div>
                                                    {{ row.sales_order.customer_detail.phone || '-' }}
                                                    <template v-if="row.sales_order.customer_detail.pic_phone">
                                                        / {{ row.sales_order.customer_detail.pic_phone }}
                                                    </template>
                                                </div>
                                                <div>
                                                    <a
                                                        v-if="row.sales_order.customer_detail.maps"
                                                        href="javascript:void(0);"
                                                        @click="openMapsPopup(row.sales_order.customer_detail.maps)"
                                                    >
                                                        <i class="fa fa-map-marker text-danger"></i>
                                                        Open Maps
                                                    </a>
                                                        <span v-else>-</span>
                                                </div>
                                            </template>
                                            <template v-else>-</template>
                                        </td>
                                        <td>
                                            {{ row.sales_order && row.sales_order.note ? row.sales_order.note : '-' }}
                                        </td>
                                        <td class="text-center">
                                            <b-form-checkbox
                                                :key="'on-delivery-' + row.id + '-' + row.status + '-' + toggleRenderKey"
                                                switch
                                                size="sm"
                                                :checked="isOnDeliveryChecked(row)"
                                                :disabled="isOnDeliveryDisabled(row)"
                                                @change="toggleOnDelivery(row, $event)"
                                            />
                                        </td>
                                        <td>
                                            {{ row.delivery_date ? $options.filters.formatDate(row.delivery_date) : '-' }}
                                        </td>
                                        <td class="text-center">
                                            <b-form-checkbox
                                                :key="'done-' + row.id + '-' + row.status + '-' + toggleRenderKey"
                                                switch
                                                size="sm"
                                                :checked="isDoneChecked(row)"
                                                :disabled="isDoneDisabled(row)"
                                                @change="toggleDone(row, $event)"
                                            />
                                        </td>
                                        <td>
                                            <span :class="getStatusBadge(row.status)">
                                                {{ row.status_display }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button
                                                v-if="showCancelButton(row)"
                                                type="button"
                                                class="btn btn-danger btn-sm"
                                                @click="openCancel(row)"
                                            >
                                                <i class="fa fa-ban mr-2"></i>
                                                Cancel
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-if="!config.total_data">
                                    <td colspan="10" align="center" class="text-info-dark no-border">No available data.</td>
                                </tr>
                            </tbody>
                            <tfoot v-if="config.total_data">
                                <tr>
                                    <td colspan="10" class="no-padding">
                                        <div class="pull-left table-information mt-25">
                                            <p>Showing page {{config.page}} of {{config.total_page}}</p>
                                        </div>
                                        <div class="pull-right pagination mt-25">
                                            <b-pagination
                                                @change="gotoPage"
                                                :total-rows="config.total_data"
                                                v-model="config.page"
                                                :per-page="config.per_page"
                                            />
                                        </div>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </b-col>
            </b-row>
        </b-card> -->

<template>
    <div class="animated fadeIn">
        <ResponseAlert ref="response" />

        <component
            :is="activeView"
            :config="config"
            :route-planner="routePlanner"
            :master="master"
            :toggle-render-key="toggleRenderKey"
            :helpers="viewHelpers"
            :actions="viewActions"
        />
        
        <b-modal id="cancelDeliveryModal" size="md" hide-footer hide-header>
            <form class="form-horizontal" @submit.prevent="submitCancel">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('cancelDeliveryModal')"></i>
                    <h5 class="mb-4">Cancel Delivery</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group label="Reason">
                                <textarea required class="form-control" rows="4" v-model="cancelForm.cancel_reason"></textarea>
                            </b-form-group>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="button" @click="$bvModal.hide('cancelDeliveryModal')" class="btn-action text-muted">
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
                        </b-col>
                    </b-row>
                </b-card>
            </form>
        </b-modal>

        <b-modal id="redeliveryModal" size="md" hide-footer hide-header>
            <form class="form-horizontal" @submit.prevent="submitRedelivery">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('redeliveryModal')"></i>
                    <h5 class="mb-4">Redelivery</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-form-group label="Redelivery Reason">
                                <textarea required class="form-control" rows="4" v-model="redeliveryForm.redelivery_reason"></textarea>
                            </b-form-group>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <button type="button" @click="$bvModal.hide('redeliveryModal')" class="btn-action text-muted">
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
                        </b-col>
                    </b-row>
                </b-card>
            </form>
        </b-modal>

        <b-modal id="searchModal" size="md" hide-footer hide-header>
            <form class="form-horizontal" @submit.prevent="search">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('searchModal')"></i>
                    <h5 class="mb-4">Search Delivery Schedule</h5>
                    <b-row>
                        <b-col md="12" class="mb-2">
                            <b-row>
                                <b-form-group class="col-md-6" label="Start Date">
                                    <b-form-input type="date" v-model="config.search.start_date" />
                                </b-form-group>
                                <b-form-group class="col-md-6" label="End Date">
                                    <b-form-input type="date" v-model="config.search.end_date" />
                                </b-form-group>
                            </b-row>

                            <b-form-group label="Delivery Date">
                                <b-form-input type="date" v-model="config.search.delivery_date" />
                            </b-form-group>

                            <b-form-group label="Sales Number">
                                <b-form-input v-model="config.search.sales_number" />
                            </b-form-group>

                            <b-form-group label="Customer">
                                <div class="form-group-border p-2">
                                    <div class="text-center">
                                        <a href="javascript:void(0)" class="btn btn-default btn-sm w-100" @click="$refs.customer_modal.show('customer_id')">
                                            <i class="fa fa-search mr-2" /> Search Customer
                                        </a>
                                    </div>
                                    <b-form-group class="mt-2" v-if="config.search.customer_id">
                                        Name : {{ config.search.customer.name }} <br>
                                        <p class="m-0" v-if="config.search.customer">
                                            Address :
                                            {{ config.search.customer.address }}<br>
                                            <template v-if="config.search.customer.city && config.search.customer.province">
                                                {{ config.search.customer.city.name }} {{ config.search.customer.province.name }}
                                            </template>
                                        </p>
                                        <p class="m-0" v-if="config.search.customer">
                                            Phone : {{ config.search.customer.phone }}
                                        </p>
                                    </b-form-group>
                                </div>
                            </b-form-group>

                            <b-form-group label="Status">
                                <select class="form-control" v-model="config.search.status">
                                    <option v-for="(v,k) in master.status" :key="k" :value="v.id">{{ v.name }}</option>
                                </select>
                            </b-form-group>

                            <div class="d-flex justify-content-end">
                                <button type="button" @click="reset" class="btn-action text-muted">
                                    <i class="fa fa-refresh mr-2"></i>
                                    Reset
                                </button>
                                <b-button type="submit" variant="primary" class="btn-min-width float-right">
                                    <i class="fa fa-search mr-2"></i>
                                    Search
                                </b-button>
                            </div>
                        </b-col>
                    </b-row>
                </b-card>
            </form>
        </b-modal>

        <b-modal id="viewSalesOrderModal" size="xl" hide-footer hide-header>
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('viewSalesOrderModal')"></i>
                <iframe
                    v-if="config.reference_link"
                    :src="config.reference_link"
                    width="100%"
                    height="800"
                    frameBorder="0"
                ></iframe>
            </b-card>
        </b-modal>

        <CustomerModal ref="customer_modal" @selectCustomer="selectCustomer"/>
    </div>
</template>

<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';
import CustomerModal from '@/components/modals/customer';
import DeliveryScheduleDesktop from './desktop.vue';
import DeliveryScheduleMobile from './mobile.vue';

export default {
    name: 'ListDeliverySchedule',
    components: {
        ResponseAlert,
        CustomerModal,
        DeliveryScheduleDesktop,
        DeliveryScheduleMobile,
    },
    data() {
        return {
            isMobileView: false,
            mobileQuery: null,
            toggleRenderKey: 0,
            extracting_start_point: false,
            config: {
                uri: this.$route.meta.permission.link,
                api: api.delivery_schedule,
                rows: [],
                total_data: 0,
                total_page: 0,
                per_page: 10,
                page: 1,
                orderby: "id",
                sort: "desc",
                reference_link: "",
                search: {
                    branch_id: this.$store.state.user.branch_id,
                    status: '',
                    statuses: [],
                    key: '',
                    start_date: '',
                    end_date: '',
                    delivery_date: '',
                    sales_number: '',
                    customer_id: '',
                    customer: {},
                },
            },
            routePlanner: {
                selectedIds: [],
                start_point: '',
                start_latitude: '',
                start_longitude: '',
                extracting_start_point: false,
                branchDefault: {
                    start_point: '',
                    start_latitude: '',
                    start_longitude: '',
                },
                result: [],
                total_distance_km: 0,
                loading: false,
            },
            master: {
                status: [
                    { id: '', name: 'All' },
                    { id: 'waiting_delivery', name: 'Waiting Delivery' },
                    { id: 'on_delivery', name: 'On Delivery' },
                    { id: 'delivered', name: 'Delivered' },
                    { id: 'cancel', name: 'Cancel' },
                ]
            },
            cancelForm: {
                id: null,
                cancel_reason: '',
            },
            redeliveryForm: {
                id: null,
                redelivery_reason: '',
            }
        }
    },
    computed: {
        activeView() {
            return this.isMobileView ? 'DeliveryScheduleMobile' : 'DeliveryScheduleDesktop';
        },
        viewHelpers() {
            return {
                canEditRouteStartPoint: () => this.canEditRouteStartPoint(),
                isSelectableForRoute: row => this.isSelectableForRoute(row),
                isOnDeliveryChecked: row => this.isOnDeliveryChecked(row),
                isOnDeliveryDisabled: row => this.isOnDeliveryDisabled(row),
                isDoneChecked: row => this.isDoneChecked(row),
                isDoneDisabled: row => this.isDoneDisabled(row),
                showCancelButton: row => this.showCancelButton(row),
                showRedeliveryButton: row => this.showRedeliveryButton(row),
                getStatusBadge: status => this.getStatusBadge(status),
                isRole18: () => this.isRole18(),
            };
        },
        viewActions() {
            return {
                get: () => this.get(),
                gotoPage: page => this.gotoPage(page),
                searchByStatus: status => this.searchByStatus(status),
                reset: () => this.reset(),
                showAllData: () => this.showAllData(),
                openSalesOrder: salesOrder => this.openSalesOrder(salesOrder),
                openMapsPopup: url => this.openMapsPopup(url),
                resetRouteStartPoint: () => this.resetRouteStartPoint(),
                optimizeRoute: () => this.optimizeRoute(),
                extractRouteStartPointCoordinates: () => this.extractRouteStartPointCoordinates(),
                toggleRouteSelection: (row, checked) => this.toggleRouteSelection(row, checked),
                toggleOnDelivery: (row, checked) => this.toggleOnDelivery(row, checked),
                toggleDone: (row, checked) => this.toggleDone(row, checked),
                openCancel: row => this.openCancel(row),
                openRedelivery: row => this.openRedelivery(row),
                showSearchModal: () => this.$bvModal.show('searchModal'),
                formatDate: value => this.$options.filters.formatDate(value),
            };
        },
    },
    created() {
        this.applyDefaultFiltersByRole();
        this.get();
        this.loadBranchStartPoint();
    },
    mounted() {
        this.bindViewport();
    },
    beforeDestroy() {
        this.unbindViewport();
    },
    methods: {
        bindViewport() {
            if (typeof window === 'undefined') {
                return;
            }

            if (window.matchMedia) {
                this.mobileQuery = window.matchMedia('(max-width: 540px)');
                this.isMobileView = this.mobileQuery.matches;

                if (this.mobileQuery.addEventListener) {
                    this.mobileQuery.addEventListener('change', this.handleViewportChange);
                } else {
                    this.mobileQuery.addListener(this.handleViewportChange);
                }

                return;
            }

            this.handleWindowResize();
            window.addEventListener('resize', this.handleWindowResize);
        },
        unbindViewport() {
            if (this.mobileQuery) {
                if (this.mobileQuery.removeEventListener) {
                    this.mobileQuery.removeEventListener('change', this.handleViewportChange);
                } else {
                    this.mobileQuery.removeListener(this.handleViewportChange);
                }
            } else if (typeof window !== 'undefined') {
                window.removeEventListener('resize', this.handleWindowResize);
            }
        },
        handleViewportChange(event) {
            this.isMobileView = event.matches;
        },
        handleWindowResize() {
            this.isMobileView = window.innerWidth <= 540;
        },
        get() {
            table.get(this.config)
        },
        gotoPage(page) {
            table.gotoPage(this.config, page)
        },
        search() {
            this.get();
            this.$bvModal.hide('searchModal');
        },
        selectCustomer(target, row) {
            this.config.search.customer_id = row.id;
            this.config.search.customer = row;
        },
        searchByStatus(status) {
            this.config.search.statuses = [];
            this.config.search.status = status;
            this.get();
        },
        reset() {
            this.config.search = {
                branch_id: this.$store.state.user.branch_id,
                status: '',
                statuses: [],
                key: '',
                start_date: '',
                end_date: '',
                delivery_date: '',
                sales_number: '',
                customer_id: '',
                customer: {},
            };
            this.applyDefaultFiltersByRole();
            this.get();
            this.$bvModal.hide('searchModal');
        },
        getStatusBadge(status) {
            switch ((status || '').toLowerCase()) {
                case 'waiting_delivery':
                    return 'badge badge-muted';
                case 'on_delivery':
                    return 'badge badge-primary';
                case 'delivered':
                    return 'badge badge-success';
                case 'cancel':
                    return 'badge badge-danger';
                default:
                    return '';
            }
        },
        async toggleOnDelivery(row, checked) {
            if (!checked || !this.canDeliveryAction()) {
                this.resetToggleView();
                return;
            }

            const _ = this;

            _.$dialog.confirm(
                `
                    <div class="delete-dialog-custom text-center">
                        <i class="fa fa-truck text-success fa-5x mt-2 mb-2"></i>
                        <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to mark this<br>sales order "as on delivery" ?</div>
                    </div>
                `,
                {
                    okText: '<i class="fa fa-check"></i> Yes',
                    okClass: 'btn btn-primary btn-delete-dialog',
                    cancelText: 'Cancel',
                    html: true
                }
            )
            .then(async () => {
                try {
                    await _.$axios.post(`${api.delivery_schedule}/status/${row.id}`, {
                        status: 'on_delivery'
                    });
                    _.get();
                } catch (error) {
                    _.resetToggleView();
                    _.$refs.response.setResponse(error.response.data.message, 'danger');
                }
            })
            .catch(() => {
                _.resetToggleView();
            });
        },
        async toggleDone(row, checked) {
            if (!checked || !this.canDoneAction()) {
                this.resetToggleView();
                return;
            }

            const _ = this;

            _.$dialog.confirm(
                `
                    <div class="delete-dialog-custom text-center">
                        <i class="fa fa-check-circle text-success fa-5x mt-2 mb-2"></i>
                        <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to mark this sales order as delivered?</div>
                    </div>
                `,
                {
                    okText: '<i class="fa fa-check"></i> Yes',
                    okClass: 'btn btn-success btn-delete-dialog',
                    cancelText: 'Cancel',
                    html: true
                }
            )
            .then(async () => {
                try {
                    await _.$axios.post(`${api.delivery_schedule}/status/${row.id}`, {
                        status: 'delivered'
                    });
                    _.get();
                } catch (error) {
                    _.resetToggleView();
                    _.$refs.response.setResponse(error.response.data.message, 'danger');
                }
            })
            .catch(() => {
                _.resetToggleView();
            });
        },
        // showCancelButton(row) {
        //     if (row.status === 'cancel') {
        //         return false;
        //     }
        //     if (row.status === 'delivered') {
        //         return Number(this.$store.state.user.role_id) === 1 || this.$store.state.permission.cancel;
        //     }
        //     return Number(this.$store.state.user.role_id) === 1 || this.$store.state.permission.cancel;
        // },
        showCancelButton(row) {
            if (row.status === 'cancel') {
                return false;
            }

            const isAdmin = Number(this.$store.state.user.role_id) === 1;
            const hasCancelPermission = !!this.$store.state.permission.cancel;

            if (isAdmin) {
                return true;
            }

            // return hasCancelPermission && row.status === 'on_delivery';
            return hasCancelPermission && ['waiting_delivery', 'on_delivery'].includes(row.status);
        },
        openCancel(row) {
            const isAdmin = Number(this.$store.state.user.role_id) === 1;
            const soStatus = row.sales_order ? row.sales_order.status : null;

            if (row.status === 'delivered' && !isAdmin) {
                this.$refs.response.setResponse(
                    'Delivered delivery can only be cancelled by privileged user.',
                    'danger'
                );
                return;
            }

            if (
                row.status === 'on_delivery' &&
                ['waiting_payment', 'partial_payment', 'paid'].includes(soStatus)
            ) {
                this.$refs.response.setResponse(
                    'Delivery schedule can`t be cancelled, because Sales Order will be charged',
                    'danger'
                );
                return;
            }

            this.cancelForm.id = row.id;
            this.cancelForm.cancel_reason = '';
            this.$bvModal.show('cancelDeliveryModal');
        },
        async submitCancel() {
            try {
                await this.$axios.post(`${api.delivery_schedule}/status/${this.cancelForm.id}`, {
                    status: 'cancel',
                    cancel_reason: this.cancelForm.cancel_reason
                });
                this.$bvModal.hide('cancelDeliveryModal');
                this.get();
            } catch (error) {
                this.$refs.response.setResponse(error.response.data.message, 'danger');
            }
        },
        showRedeliveryButton(row) {
            if (row.status === 'waiting_delivery') {
                return false;
            }
            return this.showCancelButton(row);
        },
        openRedelivery(row) {
            this.redeliveryForm.id = row.id;
            this.redeliveryForm.redelivery_reason = '';
            this.$bvModal.show('redeliveryModal');
        },
        async submitRedelivery() {
            try {
                await this.$axios.post(`${api.delivery_schedule}/status/${this.redeliveryForm.id}`, {
                    status: 'waiting_delivery',
                    redelivery_reason: this.redeliveryForm.redelivery_reason
                });
                this.$bvModal.hide('redeliveryModal');
                this.get();
            } catch (error) {
                this.$refs.response.setResponse(error.response.data.message, 'danger');
            }
        },
        resetToggleView() {
            this.toggleRenderKey += 1;
        },
        isOnDeliveryChecked(row) {
            return row.status === 'on_delivery' || row.status === 'delivered';
        },
        isOnDeliveryDisabled(row) {
            return !this.canDeliveryAction()
                || row.status === 'on_delivery'
                || row.status === 'delivered'
                || row.status === 'cancel';
        },
        isDoneChecked(row) {
            return row.status === 'delivered';
        },
        isDoneDisabled(row) {
            return !this.canDoneAction() || row.status !== 'on_delivery';
        },
        canDeliveryAction() {
            return Number(this.$store.state.user.role_id) === 1 || this.$store.state.permission.delivery;
        },
        canDoneAction() {
            return Number(this.$store.state.user.role_id) === 1 || this.$store.state.permission.done;
        },
        // openSalesOrder(salesOrder) {
        //     if (!salesOrder || !salesOrder.detail_link) {
        //         return;
        //     }

        //     this.config.reference_link = salesOrder.detail_link;
        //     this.$bvModal.show('viewSalesOrderModal');
        // },
        openSalesOrder(salesOrder) {
            if (!salesOrder) {
                return;
            }

            const detailLink = salesOrder.detail_link
                || (
                    salesOrder.sales_order_id
                        ? `${process.env.VUE_APP_URL}/#/sales-order/view/${salesOrder.sales_order_id}?format=lite`
                        : null
                )
                || (
                    salesOrder.id && salesOrder.sales_number
                        ? `${process.env.VUE_APP_URL}/#/sales-order/view/${salesOrder.id}?format=lite`
                        : null
                );

            if (!detailLink) {
                return;
            }

            this.config.reference_link = detailLink;
            this.$bvModal.show('viewSalesOrderModal');
        },
        openMapsPopup(rawUrl) {
            const urlValue = (rawUrl || '').trim();
            const url = urlValue
                ? (/^https?:\/\//i.test(urlValue) ? urlValue : `https://${urlValue}`)
                : 'https://www.google.com/maps';

            const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini|Mobile|Tablet/i.test(
                navigator.userAgent
            );

            if (isMobile) {
                window.location.href = url;
                return;
            }

            const width = 1000;
            const height = 600;
            const left = window.screenX + Math.max(0, (window.outerWidth - width) / 2);
            const top = window.screenY + Math.max(0, (window.outerHeight - height) / 2);

            window.open(
                url,
                'CustomerMapsPopup',
                `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`
            );
        },
        async loadBranchStartPoint() {
            try {
                const branchId = this.$store.state.user.branch_id;
                const res = await this.$axios.get(`${api.branch}/${branchId}`);
                const branch = res.data.data || {};

                this.routePlanner.branchDefault = {
                    start_point: branch.map_point || '',
                    start_latitude: branch.latitude || '',
                    start_longitude: branch.longitude || '',
                };

                this.resetRouteStartPoint();

                if (
                    this.routePlanner.start_point &&
                    !this.routePlanner.start_latitude &&
                    !this.routePlanner.start_longitude
                ) {
                    this.extractRouteStartPointCoordinates();
                }

            } catch (error) {
                this.$refs.response.setResponse('Failed to load branch start point.', 'danger');
            }
        },

        resetRouteStartPoint() {
            this.routePlanner.start_point = this.routePlanner.branchDefault.start_point;
            this.routePlanner.start_latitude = this.routePlanner.branchDefault.start_latitude;
            this.routePlanner.start_longitude = this.routePlanner.branchDefault.start_longitude;
        },

        canEditRouteStartPoint() {
            return this.canDeliveryAction() || this.canDoneAction();
        },

        isSelectableForRoute(row) {
            return row.status === 'waiting_delivery';
        },

        toggleRouteSelection(row, checked) {
            if (!this.isSelectableForRoute(row)) {
                return;
            }

            if (checked) {
                if (!this.routePlanner.selectedIds.includes(row.id)) {
                    this.routePlanner.selectedIds.push(row.id);
                }
                return;
            }

            this.routePlanner.selectedIds = this.routePlanner.selectedIds.filter(id => id !== row.id);
        },

        async optimizeRoute() {
            if (!this.routePlanner.selectedIds.length) {
                this.$refs.response.setResponse('Please select delivery schedule first.', 'danger');
                return;
            }

            this.routePlanner.loading = true;

            try {
                const payload = {
                    delivery_schedule_ids: this.routePlanner.selectedIds,
                    start_point: this.routePlanner.start_point,
                    start_latitude: this.routePlanner.start_latitude,
                    start_longitude: this.routePlanner.start_longitude,
                };

                const res = await this.$axios.post(`${api.delivery_schedule}/optimize-route`, payload);
                const result = res.data.data || {};

                this.routePlanner.result = result.deliveries || [];
                this.routePlanner.total_distance_km = result.total_distance_km || 0;
            } catch (error) {
                this.routePlanner.result = [];
                this.routePlanner.total_distance_km = 0;
                this.$refs.response.setResponse(error.response.data.message, 'danger');
            } finally {
                this.routePlanner.loading = false;
            }
        },
        async extractRouteStartPointCoordinates() {
            const rawUrl = (this.routePlanner.start_point || '').trim();

            if (!rawUrl) {
                this.$refs.response.setResponse('Please fill start point Maps URL first.', 'danger');
                return;
            }

            this.routePlanner.extracting_start_point = true;

            try {
                const res = await this.$axios.post(`${api.maps}/extract-coordinate`, {
                    url: rawUrl,
                });

                const data = res.data.data || {};

                this.routePlanner.start_point = data.resolved_url || this.routePlanner.start_point;
                this.routePlanner.start_latitude = data.latitude;
                this.routePlanner.start_longitude = data.longitude;

                this.$bvToast.toast('Start point coordinates loaded successfully.', {
                    title: 'Success',
                    variant: 'success',
                });
            } catch (error) {
                const message = error && error.response && error.response.data && error.response.data.message
                    ? error.response.data.message
                    : 'Failed to extract start point coordinates.';
                this.$refs.response.setResponse(message, 'danger');
            } finally {
                this.routePlanner.extracting_start_point = false;
            }
        },
        isRole18() {
            return Number(this.$store.state.user.role_id) === 18;
        },
        getTodayDate() {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        },
        applyDefaultFiltersByRole() {
            if (!this.isRole18()) {
                return;
            }

            const today = this.getTodayDate();

            this.config.search.status = '';
            this.config.search.statuses = ['waiting_delivery', 'on_delivery'];
            this.config.search.start_date = today;
            this.config.search.end_date = today;
        },
        showAllData() {
            this.config.search = {
                branch_id: this.$store.state.user.branch_id,
                status: '',
                statuses: [],
                key: '',
                start_date: '',
                end_date: '',
                delivery_date: '',
                sales_number: '',
                customer_id: '',
                customer: {},
            };

            this.get();
            this.$bvModal.hide('searchModal');
        },
    }
}
</script>