/* =============================================================
   view2-mixin.js — "OTAK" BERSAMA halaman view SALES ORDER FACTURE
   Dipakai oleh: view2-desktop.vue, view2-tablet.vue, view2-mobile.vue
   ============================================================= */
import api from '@/utils/api.js';
import ResponseAlert from '@/components/response_alert';
import SalesOrderFactureItemModal from '@/components/modals/sales_order_facture_item';

export default {
    name: 'SalesOrderFactureView2Mixin',
    components: {
        ResponseAlert,
        SalesOrderFactureItemModal,
    },
    props: {
        models: {
            type: Object,
            default: () => ({ items: [] })
        },
    },
    computed: {
        isSalesOrderDeliveryLocked() {
            const delivery = this.models.sales_order && this.models.sales_order.active_delivery_schedule;
            return !!(
                this.models.sales_order &&
                this.models.sales_order.delivery &&
                delivery &&
                ['on_delivery', 'delivered'].includes(delivery.status)
            );
        },
        statusDisplay() {
            const map = {
                waiting_payment: 'Waiting Payment',
                partial_payment: 'Partial Payment',
                paid: 'Paid',
                cancel: 'Cancel',
            };
            if (this.models && this.models.status && map[this.models.status]) return map[this.models.status];
            return (this.models && this.models.status_display) || '-';
        },
        paymentPercent() {
            const total = Number(this.models.grand_total) || 0;
            const paid = Number(this.models.total_payment) || 0;
            if (total <= 0) return 0;
            return Math.min(100, Math.max(0, Math.round((paid / total) * 100)));
        },
        arcLength() {
            return Math.PI * 90;
        },
    },
    methods: {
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
    },
};
