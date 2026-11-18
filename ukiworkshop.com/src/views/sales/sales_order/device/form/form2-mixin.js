/* =============================================================
   form2-mixin.js — HELPER BERSAMA halaman form SALES ORDER
   Dipakai oleh: form2-desktop.vue, form2-tablet.vue, form2-mobile.vue
   ============================================================= */

export default {
    name: 'FormSalesOrder2Mixin',
    props: {
        models: {
            type: Object,
            default: () => ({ items: [], customer_detail: {} })
        },
        isEdit: {
            type: Boolean,
            default: false
        },
        showConsignmentToggle: {
            type: Boolean,
            default: false
        }
    },
    computed: {
        statusDisplay() {
            const map = {
                waiting_facture: 'Waiting Facture',
                waiting_payment: 'Waiting Payment',
                partial_payment: 'Partial Payment',
                paid: 'Paid',
                cancel: 'Cancel',
            };
            if (this.models && this.models.status && map[this.models.status]) {
                return map[this.models.status];
            }
            return (this.models && this.models.status_display) || '-';
        },
        deliveryStatusClass() {
            return this.getDeliveryStatusClass(
                this.models.active_delivery_schedule
                    ? this.models.active_delivery_schedule.status
                    : ''
            );
        },
        deliveryStatusLabel() {
            return this.getDeliveryStatusLabel(
                this.models.active_delivery_schedule
                    ? this.models.active_delivery_schedule.status
                    : ''
            );
        },
        cloudBackground() {
            const hour = new Date().getHours();
            if (hour >= 5 && hour < 10) {
                return '/img/cloud/morning.png';
            } else if (hour >= 10 && hour < 15) {
                return '/img/cloud/noon.png';
            } else if (hour >= 15 && hour < 18) {
                return '/img/cloud/evening.png';
            } else {
                return '/img/cloud/night.png';
            }
        },
        weatherIcon() {
            const hour = new Date().getHours();
            if (hour >= 5 && hour < 10) {
                return '/img/icon/cloud.png';
            } else if (hour >= 10 && hour < 17) {
                return '/img/icon/day_mode.png';
            } else {
                return '/img/icon/cloudy_night.png';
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
        openPriceHistory(partId) {
            this.$emit('open-price-history', partId);
        },
        selectPart(index, part) {
            this.$emit('select-part', index, part);
        },
        addParts() {
            this.$emit('add-parts');
        },
        removeItem(index) {
            this.$emit('remove-item', index);
        },
        toggleConsignment() {
            this.$emit('toggle-consignment');
        },
        toggleDelivery() {
            this.$emit('toggle-delivery');
        },
        save() {
            this.$emit('save');
        },
        back() {
            this.$emit('back');
        },
        selectCustomer() {
            this.$emit('select-customer');
        },
        showPartNotes() {
            this.$emit('show-part-notes');
        },
        addPartNoteRow() {
            this.$emit('add-part-note-row');
        },
        openPartNoteModal(idx) {
            this.$emit('open-part-note-modal', idx);
        },
        selectPartNote(target, part) {
            this.$emit('select-part-note', target, part);
        },
        removePartNote(idx) {
            this.$emit('remove-part-note', idx);
        },
        savePartNotes() {
            this.$emit('save-part-notes');
        },
        duplicatePartsToNotes() {
            this.$emit('duplicate-parts-to-notes');
        },
        openCustomerModal() {
            this.$emit('open-customer-modal');
        },
    },
};
