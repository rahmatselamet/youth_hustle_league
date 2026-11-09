/* =============================================================
   view2-mixin.js — "OTAK" BERSAMA halaman view SALES ORDER
   Dipakai oleh: view2-desktop.vue, view2-tablet.vue, view2-mobile.vue
   ============================================================= */
import api from '@/utils/api.js';
import ResponseAlert from '@/components/response_alert';
import SalesOrderFactureItemModal from '@/components/modals/sales_order_facture_item';

export default {
    name: 'SalesOrderView2Mixin',
    components: {
        ResponseAlert,
        SalesOrderFactureItemModal,
    },
    props: {
        models: { type: Object, default: () => ({ items: [] }) },
    },
    data() {
        return {
            customerDeposits: [],
            hasFacture: false,
            returnConsignmentItems: [],
            hasAvailableItems: false,
            returnConsignments: [],
            partNotes: [],
        };
    },
    computed: {
        isDeliveryLocked() {
            return this.models.active_delivery_schedule
                && ['on_delivery', 'delivered'].includes(this.models.active_delivery_schedule.status);
        },
        canEditSalesOrder() {
            return this.$store.state.permission.update && !this.hasFacture && !this.isDeliveryLocked;
        },
        canCancelSalesOrder() {
            if (!this.$store.state.permission.create || !this.$store.state.permission.update) {
                return false;
            }
            if (this.hasFacture) return false;
            if (!this.models.delivery) return true;
            return this.models.latest_delivery_schedule
                && this.models.latest_delivery_schedule.status === 'cancel';
        },
        showReturnConsignmentButton() {
            return (
                this.models.consignment &&
                this.models.status === 'waiting_facture' &&
                this.hasFacture &&
                this.hasAvailableItems
            );
        },
        cloudBackground() {
            const hour = new Date().getHours();
            if (hour >= 5 && hour < 10) {
                return '/img/cloud/morning.png';   // jam 5 pagi - jam 10
            } else if (hour >= 10 && hour < 15) {
                return '/img/cloud/noon.png';      // jam 10 - jam 15
            } else if (hour >= 15 && hour < 18) {
                return '/img/cloud/evening.png';   // jam 15 - jam 18
            } else {
                return '/img/cloud/night.png';     // jam 18 - jam 5 pagi
            }
        },
        weatherIcon() {
            const hour = new Date().getHours();
            if (hour >= 5 && hour < 10) {
                return '/img/icon/cloud.png';          // jam 5 pagi - jam 10
            } else if (hour >= 10 && hour < 17) {
                return '/img/icon/day_mode.png';       // jam 10 pagi - jam 5 sore
            } else {
                return '/img/icon/cloudy_night.png';   // jam 5 sore - jam 5 pagi
            }
        },
    },
    methods: {
        async fetchCustomerDeposits(customer_id) {
            if (!customer_id) { this.customerDeposits = []; return; }
            const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
            const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
            this.customerDeposits = deposits.filter(d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0);
        },
        async checkFacture(salesOrderId) {
            const res = await this.$axios.get(`${api.sales_order}/${salesOrderId}/has-facture`);
            this.hasFacture = res.data.data.has_facture;
            this.checkAvailableItems(salesOrderId);
        },
        async fetchReturnConsignments(salesOrderId) {
            const res = await this.$axios.get(`/sales-order/${salesOrderId}/return-consignments`);
            this.returnConsignments = res.data.data || [];
        },
        async checkAvailableItems(salesOrderId) {
            const res = await this.$axios.get(`/sales-order/${salesOrderId}/available-items`);
            this.hasAvailableItems = (res.data.data || []).length > 0;
        },
        async fetchPartNotes(salesOrderId) {
            const res = await this.$axios.get(`/sales-order-part-notes/${salesOrderId}`);
            this.partNotes = res.data.data || [];
        },
        openPriceHistory(partId) {
            const customerName = this.models.customer_detail && this.models.customer_detail.name
                ? this.models.customer_detail.name : '';
            if (this.$refs && this.$refs.so_facture_item) {
                this.$refs.so_facture_item.show(partId, customerName);
            }
        },
        getDeliveryStatusClass(status) {
            switch ((status || '').toLowerCase()) {
                case 'waiting_delivery': return 'badge badge-muted';
                case 'on_delivery': return 'badge badge-primary';
                case 'delivered': return 'badge badge-success';
                case 'cancel': return 'badge badge-danger';
                default: return 'badge badge-info';
            }
        },
        getDeliveryStatusLabel(status) {
            switch ((status || '').toLowerCase()) {
                case 'waiting_delivery': return 'Waiting Delivery';
                case 'on_delivery': return 'On Delivery';
                case 'delivered': return 'Delivered';
                case 'cancel': return 'Cancel';
                default: return 'Delivery';
            }
        },
        refreshFromParent() {
            if (this.$parent && typeof this.$parent.getById === 'function') {
                this.$parent.getById();
            }
        },
    },
};