/* =============================================================
   view2-mixin.js — LOGIKA BERSAMA halaman view SALES ORDER
   Dipakai oleh: view2-desktop.vue, view2-tablet.vue, view2-mobile.vue

   P4 CLEANUP :
   - data() lama (customerDeposits / partNotes / returnConsignments /
     hasFacture / hasAvailableItems / returnConsignmentItems) DIHAPUS,
     karena data itu dikirim dari view2.vue lewat props. Deklarasi data
     dengan nama sama dengan props memunculkan warning Vue:
     "The data property ... is already declared as a prop".
   - computed canEditSalesOrder / canCancelSalesOrder /
     showReturnConsignmentButton + semua fetcher-nya DIHAPUS.
     Logika tombol 100% ada di view2.vue (halaman); device hanya
     menampilkan data.
   - import api / ResponseAlert / SalesOrderFactureItemModal dan method
     openPriceHistory DIHAPUS. Device hanya $emit('openPriceHistory'),
     modal price-history dibuka oleh halaman (view2.vue).

   Yang TETAP di sini = helper tampilan yang dipakai ketiga device.
   ============================================================= */

export default {
    name: 'SalesOrderView2Mixin',
    props: {
        models: {
            type: Object,
            default: () => ({ items: [] })
        },
        // dikirim dari view2.vue
        customerDeposits: {
            type: Array,
            default: () => []
        },
        partNotes: {
            type: Array,
            default: () => []
        },
        returnConsignments: {
            type: Array,
            default: () => []
        },
    },
    computed: {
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
