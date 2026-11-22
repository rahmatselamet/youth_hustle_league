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
        partman() {
      // partman_detail dari backend dikirim sebagai JSON string,
      // jadi perlu di-parse dulu baru bisa diakses propertinya.
      const raw = this.models.partman_detail;
      if (!raw) return {};
      if (typeof raw === 'string') {
        try {
          return JSON.parse(raw);
        } catch (e) {
          return {};
        }
      }
      return raw;
    },
    kasirPhoto() {
      const p = this.partman;
      const photo = p.photo || null;
      if (!photo || photo === 'null' || photo === '') {
        const gender = String(p.gender || '');
        if (gender === 'L' || gender === 'Male') return '/img/avatars/male.jpeg';
        return '/img/avatars/female.jpeg';
      }
      return photo;
    },
    kasirName() {
      return this.partman.name || '-';
    },
    sofCustomer() {
      return this.models.customer_detail || {};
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
    deliveryStatus() {
      return this.models.sales_order && this.models.sales_order.active_delivery_schedule
        ? this.models.sales_order.active_delivery_schedule.status
        : null;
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
        paymentIcon(pm) {
        const map = {
            '01': '/img/icon/money.png',
            '02': '/img/icon/transfer.png',
            '03': '/img/icon/edc.png',
            '04': '/img/icon/credit.png',
            '05': '/img/icon/deposit.png',
            '06': '/img/icon/point.png',
        };
        if (!pm || !pm.code) return '/img/icon/money.png';
        const c = String(pm.code).padStart(2, '0');
        return map[c] || '/img/icon/money.png';
        },
    },
};
