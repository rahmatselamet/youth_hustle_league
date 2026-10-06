<template>
    <div class="delivery-schedule-mobile">
        <b-card class="mb-3">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <strong class="card-title mb-0">Route Optimizer</strong>
                <span class="badge badge-primary">Selected: {{ routePlanner.selectedIds.length }}</span>
            </div>

            <!-- <b-form-group label="Start Point">
                <b-form-input
                    v-model="routePlanner.start_point"
                    :readonly="!helpers.canEditRouteStartPoint()"
                    placeholder="https://maps.google.com/..."
                />
            </b-form-group> -->

            <!-- <div class="mobile-button-grid mb-3">
                <button
                    class="btn btn-default"
                    type="button"
                    @click="actions.openMapsPopup(routePlanner.start_point)"
                >
                    <i class="fa fa-map-marker mr-2 text-danger"></i>
                    <span class="text-success">Open Maps</span>
                </button>

                <button
                    class="btn btn-default"
                    type="button"
                    :disabled="!helpers.canEditRouteStartPoint() || routePlanner.extracting_start_point"
                    @click="actions.extractRouteStartPointCoordinates()"
                >
                    <i class="fa fa-crosshairs mr-2 text-success"></i>
                    <span class="text-success">Get Coordinates</span>
                </button>
            </div>

            <b-row>
                <b-col cols="6">
                    <b-form-group label="Latitude">
                        <b-form-input
                            v-model="routePlanner.start_latitude"
                            type="number"
                            step="any"
                            :readonly="!helpers.canEditRouteStartPoint()"
                        />
                    </b-form-group>
                </b-col>
                <b-col cols="6">
                    <b-form-group label="Longitude">
                        <b-form-input
                            v-model="routePlanner.start_longitude"
                            type="number"
                            step="any"
                            :readonly="!helpers.canEditRouteStartPoint()"
                        />
                    </b-form-group>
                </b-col>
            </b-row>

            <small class="text-muted d-block mb-3">
                If the start point comes from a Google Maps short link, click Get Coordinates first before Generate Route.
            </small> -->

            <div class="mobile-action-stack">
                <!-- <button
                    type="button"
                    class="btn btn-default"
                    @click="actions.resetRouteStartPoint()"
                >
                    Use Branch Start Point
                </button> -->

                <b-button
                    type="button"
                    variant="primary"
                    :disabled="!routePlanner.selectedIds.length || routePlanner.loading"
                    @click="actions.optimizeRoute()"
                >
                    <i class="fa fa-random mr-2"></i>
                    Generate Route
                </b-button>
            </div>
        </b-card>

        <b-card class="mb-3 recommended-route-card" v-if="routePlanner.result.length">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <strong class="card-title mb-0">Recommended Route</strong>
                <span class="badge badge-brown">{{ routePlanner.total_distance_km }} km</span>
            </div>

            <div class="mobile-card-list">
                <div
                    v-for="item in routePlanner.result"
                    :key="item.delivery_schedule_id"
                    class="mobile-delivery-card"
                >
                    <div class="mobile-card-head">
                        <span class="mobile-sequence">#{{ item.sequence }}</span>
                        <a
                            v-if="item.sales_order_id && item.sales_number"
                            href="javascript:void(0);"
                            class="fw-700"
                            @click="actions.openSalesOrder(item)"
                        >
                            {{ item.sales_number }}
                        </a>
                        <span v-else>-</span>
                    </div>

                    <div class="mobile-info-row">
                        <small>Customer</small>
                        <div>{{ item.customer_name || '-' }}</div>
                    </div>

                    <div class="mobile-info-row">
                        <small>Note</small>
                        <div>{{ item.note || '-' }}</div>
                    </div>

                    <!-- <div class="mobile-info-row">
                        <small>Distance From Previous</small>
                        <div>{{ item.distance_from_previous_km }} km</div>
                    </div> -->

                    <button
                        v-if="item.maps"
                        type="button"
                        class="btn btn-default btn-sm w-100 mt-2"
                        @click="actions.openMapsPopup(item.maps)"
                    >
                        <i class="fa fa-map-marker mr-2 text-danger"></i>
                        <span class="text-success">Open Maps</span>
                    </button>
                </div>
            </div>
        </b-card>

        <b-card>
            <div class="display-table full-width mb-2">
                <strong class="card-title">{{ $route.meta.label }}</strong>
            </div>

            <div class="mobile-status-list mb-3">
                <button
                    v-for="(v, k) in master.status"
                    :key="k"
                    :class="'btn btn-status' + (config.search.status == v.id ? ' active' : '')"
                    @click="actions.searchByStatus(v.id)"
                    type="button"
                >
                    {{ v.name }}
                </button>
            </div>

            <div class="mobile-search-panel mb-3">
                <input
                    type="text"
                    placeholder="Search customer"
                    v-model="config.search.key"
                    @keyup.enter="actions.get()"
                    class="form-control form-control-sm mb-2"
                />

                <div class="mobile-button-grid">
                    <!-- <button class="btn btn-default" @click="actions.showSearchModal()">
                        Advance Search
                    </button>
                    <button class="btn btn-default" @click="actions.reset()">
                        Reset Search
                    </button> -->
                    <button v-if="helpers.isRole18()" class="btn btn-default" @click="actions.showAllData()">Show All</button>
                </div>
            </div>

            <div v-if="config.total_data" class="mobile-card-list">
                <div
                    v-for="row in config.rows"
                    :key="row.id"
                    :class="['mobile-delivery-card', { 'row-reject-void': row.status === 'cancel' }]"
                >
                    <div class="mobile-card-head mb-2">
                        <!-- <b-form-checkbox
                            :checked="routePlanner.selectedIds.includes(row.id)"
                            :disabled="!helpers.isSelectableForRoute(row)"
                            @change="actions.toggleRouteSelection(row, $event)"
                        /> -->
                        <a
                            v-if="row.sales_order.customer_detail.maps"
                            href="javascript:void(0);"
                            @click="actions.openMapsPopup(row.sales_order.customer_detail.maps)"
                        >
                            <i class="fa fa-map-marker text-danger"></i>
                            <span class="text-success ml-1">Open Maps</span>
                        </a>
                        <span :class="helpers.getStatusBadge(row.status)">
                            {{ row.status_display }}
                        </span>
                    </div>

                    <small class="text-muted fw-600">{{ row.sales_order_date ? actions.formatDate(row.sales_order_date) : '-' }}</small>

                    <div class="mobile-so-title">
                        <a
                            v-if="row.sales_order"
                            href="javascript:void(0);"
                            class="fw-700"
                            @click="actions.openSalesOrder(row.sales_order)"
                        >
                            {{ row.sales_order.sales_number }}
                        </a>
                        <span v-else>-</span>
                        <b-form-checkbox
                            :checked="routePlanner.selectedIds.includes(row.id)"
                            :disabled="!helpers.isSelectableForRoute(row)"
                            @change="actions.toggleRouteSelection(row, $event)"
                        />
                    </div>

                    <!-- <div class="mobile-meta-grid">
                        <div>
                            <small>Sales Date</small>
                            <div>{{ row.sales_order_date ? actions.formatDate(row.sales_order_date) : '-' }}</div>
                        </div>
                        <div>
                            <small>Delivery Date</small>
                            <div>{{ row.delivery_date ? actions.formatDate(row.delivery_date) : '-' }}</div>
                        </div>
                    </div> -->
                    <!-- <div class="mobile-meta-grid compact-grid">
                        <div class="mobile-compact-box">
                            <small>Sales Date</small>
                            <div class="mobile-compact-value">
                                {{ row.sales_order_date ? actions.formatDate(row.sales_order_date) : '-' }}
                            </div>
                        </div>
                        <div class="mobile-compact-box">
                            <small>Delivery Date</small>
                            <div class="mobile-compact-value">
                                {{ row.delivery_date ? actions.formatDate(row.delivery_date) : '-' }}
                            </div>
                        </div>
                    </div> -->

                    <div class="mobile-info-row mt-2">
                        <small>Customer</small>
                        <div v-if="row.sales_order && row.sales_order.customer_detail">
                            <div><b>{{ row.sales_order.customer_detail.name }}</b></div>
                            <div>{{ row.sales_order.customer_detail.address || '-' }}</div>
                            <div>
                                {{ row.sales_order.customer_detail.phone || '-' }}
                                <template v-if="row.sales_order.customer_detail.pic_phone">
                                    / {{ row.sales_order.customer_detail.pic_phone }}
                                </template>
                            </div>

                            <!-- <button
                                v-if="row.sales_order.customer_detail.maps"
                                type="button"
                                class="btn btn-default btn-sm mt-2"
                                @click="actions.openMapsPopup(row.sales_order.customer_detail.maps)"
                            >
                                <i class="fa fa-map-marker mr-2 text-danger"></i>
                                <span class="text-success">Open Maps</span>
                            </button> -->
                        </div>
                        <div v-else>-</div>
                    </div>

                    <div class="mobile-info-row">
                        <small>Note</small>
                        <div>{{ row.sales_order && row.sales_order.note ? row.sales_order.note : '-' }}</div>
                    </div>

                    <div class="mobile-info-row" v-if="row.redelivery_reason">
                        <small>Redelivery Reason</small>
                        <div>{{ row.redelivery_reason }}</div>
                    </div>

                    <!-- <div class="mobile-toggle-grid">
                        <div class="mobile-toggle-item">
                            <span>On Delivery</span>
                            <b-form-checkbox
                                :key="'on-delivery-mobile-' + row.id + '-' + row.status + '-' + toggleRenderKey"
                                switch
                                size="sm"
                                :checked="helpers.isOnDeliveryChecked(row)"
                                :disabled="helpers.isOnDeliveryDisabled(row)"
                                @change="actions.toggleOnDelivery(row, $event)"
                            />
                        </div>

                        <div class="mobile-toggle-item">
                            <span>Done</span>
                            <b-form-checkbox
                                :key="'done-mobile-' + row.id + '-' + row.status + '-' + toggleRenderKey"
                                switch
                                size="sm"
                                :checked="helpers.isDoneChecked(row)"
                                :disabled="helpers.isDoneDisabled(row)"
                                @change="actions.toggleDone(row, $event)"
                            />
                        </div>
                    </div> -->
                    <div class="mobile-toggle-grid compact-grid">
                        <div class="mobile-toggle-item compact-toggle-item">
                            <span class="text-tinfo">On Delivery</span>
                            <b-form-checkbox
                                :key="'on-delivery-mobile-' + row.id + '-' + row.status + '-' + toggleRenderKey"
                                switch
                                size="sm"
                                :checked="helpers.isOnDeliveryChecked(row)"
                                :disabled="helpers.isOnDeliveryDisabled(row)"
                                @change="actions.toggleOnDelivery(row, $event)"
                            />
                        </div>

                        <div class="mobile-toggle-item compact-toggle-item">
                            <span class="text-success">Done</span>
                            <b-form-checkbox
                                :key="'done-mobile-' + row.id + '-' + row.status + '-' + toggleRenderKey"
                                switch
                                size="sm"
                                :checked="helpers.isDoneChecked(row)"
                                :disabled="helpers.isDoneDisabled(row)"
                                @change="actions.toggleDone(row, $event)"
                            />
                        </div>
                    </div>

                    <button
                        v-if="helpers.showRedeliveryButton(row)"
                        type="button"
                        class="btn btn-info btn-sm w-100 mt-1"
                        @click="actions.openRedelivery(row)"
                    >
                        <i class="fa fa-refresh mr-2"></i>
                        Redelivery
                    </button>
                    <button
                        v-if="helpers.showCancelButton(row)"
                        type="button"
                        class="btn btn-danger btn-sm w-100 mt-1"
                        @click="actions.openCancel(row)"
                    >
                        <i class="fa fa-ban mr-2"></i>
                        Cancel
                    </button>
                </div>
            </div>

            <div v-else class="text-center text-info-dark no-border py-3">
                No available data.
            </div>

            <div v-if="config.total_data" class="mobile-pagination-wrap">
                <p class="mb-2">Showing page {{ config.page }} of {{ config.total_page }}</p>
                <b-pagination
                    @change="actions.gotoPage"
                    :total-rows="config.total_data"
                    v-model="config.page"
                    :per-page="config.per_page"
                />
            </div>
        </b-card>
    </div>
</template>

<script>
export default {
    name: 'DeliveryScheduleMobile',
    props: {
        config: { type: Object, required: true },
        routePlanner: { type: Object, required: true },
        master: { type: Object, required: true },
        toggleRenderKey: { type: Number, required: true },
        helpers: { type: Object, required: true },
        actions: { type: Object, required: true },
    },
}
</script>

<style scoped>
.delivery-schedule-mobile .card-title {
    float: none;
    display: block;
}

.mobile-action-stack {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.mobile-button-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.mobile-card-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.mobile-delivery-card {
    background: rgba(255,255,255,0.28);
    border: 1px solid rgba(255,255,255,0.35);
    border-radius: 14px;
    padding: 14px;
    box-shadow: 0 6px 12px rgba(31,38,135,0.08);
}

.mobile-card-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

.mobile-sequence {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    height: 38px;
    border-radius: 999px;
    background: var(--uki-brand-tint, rgba(185, 77, 31, 0.12));
    color: var(--uki-brand-strong, #8e360b);
    font-weight: 700;
}

.mobile-so-title {
    font-size: 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
}

/* .mobile-meta-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-bottom: 12px;
} */
.mobile-meta-grid,
.mobile-toggle-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
}

.mobile-info-row {
    margin-bottom: 12px;
}

.mobile-info-row small,
.mobile-meta-grid small {
    display: block;
    margin-bottom: 4px;
    color: #6f6f6f;
    font-weight: 600;
}

/* .mobile-toggle-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 6px;
} */

.mobile-compact-box {
    padding: 8px 0px;
    border-radius: 10px;
    background: rgba(255,255,255,0.24);
}

.mobile-compact-box small {
    display: block;
    margin-bottom: 2px;
    font-size: 11px;
    color: #6f6f6f;
    font-weight: 600;
}

.mobile-compact-value {
    font-size: 13px;
    font-weight: 700;
    line-height: 1.2;
}

.compact-toggle-item {
    padding: 8px 10px;
    min-height: 44px;
}

.compact-toggle-item span {
    font-size: 12px;
    font-weight: 700;
    line-height: 1.2;
}

.mobile-toggle-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 12px;
    border-radius: 10px;
    background: rgba(255,255,255,0.32);
}

.mobile-status-list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.mobile-search-panel {
    padding: 12px;
    border-radius: 14px;
    background: rgba(255,255,255,0.22);
}

.mobile-pagination-wrap {
    margin-top: 16px;
}

/* @media (max-width: 420px) {
    .mobile-button-grid,
    .mobile-meta-grid,
    .mobile-toggle-grid {
        grid-template-columns: 1fr;
    }
} */

.recommended-route-card {
    background: rgba(25, 105, 171, 0.18);
    border: 1px solid rgba(25, 105, 171, 0.35);
    box-shadow: 0 6px 16px rgba(25, 110, 171, 0.12);
}

@media (max-width: 420px) {
    .mobile-button-grid {
        grid-template-columns: 1fr;
    }
}
</style>