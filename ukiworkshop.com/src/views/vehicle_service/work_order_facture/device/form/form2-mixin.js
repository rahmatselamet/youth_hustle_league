import VehiclePic from '@/components/vehicle_pic.vue';
import ReportUnitService from '@/views/report/unit_service/index.vue';
import api from '@/utils/api.js';

export default {
    name: 'WofForm2Mixin',
    components: {
        VehiclePic,
        ReportUnitService,
    },
    props: {
        models: { type: Object, default: () => ({}) },
        masters: { type: Object, default: () => ({}) },
        errors: { type: Object, default: () => ({}) },
        isEdit: { type: Boolean, default: false },
    },
    data() {
        return {
            kasirPhotoError: false,
            roles: [],
        };
    },
    created() {
      this.fetchRoles();
    },
    mounted() {
        const host = document.querySelector('.app-body');
        if (host) host.classList.add('wof2-sticky-host');
    },
    beforeDestroy() {
        const host = document.querySelector('.app-body');
        if (host) host.classList.remove('wof2-sticky-host');
    },
    computed: {
        kasir() {
            return this.models.kasir_detail || {};
        },
        kasirName() {
            return this.kasir.name || '-';
        },
        kasirPhoto() {
            if (this.kasir.gender === 'L' || this.kasir.gender === 'Male') {
                return '/img/avatars/male.jpeg';
            }
            return '/img/avatars/female.jpeg';
        },
        kasirRoleName() {
            const found = (this.roles || []).find(
                r => Number(r.id) === Number(this.kasir.role_id)
            );
            return found ? found.name : '-';
        },
        serviceAdvisor() {
            const wod = (this.models && this.models.work_order_detail) || {};
            return wod.created_by || {};
        },
        serviceAdvisorName() {
            return this.serviceAdvisor.name || '-';
        },
        serviceAdvisorPhoto() {
            return this.kasirPhotoFor(this.serviceAdvisor);
        },
        serviceAdvisorRoleName() {
            const found = (this.roles || []).find(
                r => Number(r.id) === Number(this.serviceAdvisor.role_id)
            );
            return found ? found.name : '-';
        },
        foreman() {
            const wod = (this.models && this.models.work_order_detail) || {};
            return wod.karu_detail || {};
        },
        foremanName() {
            return this.foreman.name || '-';
        },
        foremanPhoto() {
            return this.kasirPhotoFor(this.foreman);
        },
        foremanRoleName() {
            const found = (this.roles || []).find(
                r => Number(r.id) === Number(this.foreman.role_id)
            );
            return found ? found.name : '-';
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
        vehiclePicModels() {
            const wod = (this.models && this.models.work_order_detail) || {};
            return {
                vehicle_detail: wod.vehicle_detail || {},
                odometer_in: wod.odometer_in,
            };
        },
        factureCustomer() {
            const wod = (this.models && this.models.work_order_detail) || {};
            return this.models.customer || wod.customer_detail || {};
        },
        picName() {
            const wod = (this.models && this.models.work_order_detail) || {};
            return wod.pic_name || '-';
        },
        picPhone() {
            const wod = (this.models && this.models.work_order_detail) || {};
            return wod.pic_phone || '-';
        },
        vehicleNumber() {
            const wod = (this.models && this.models.work_order_detail) || {};
            return (wod.vehicle_detail && wod.vehicle_detail.vehicle_number) || '';
        },
        cloudBackground() {
            const hour = new Date().getHours();
            if (hour >= 5 && hour < 10) return '/img/cloud/morning.png';
            else if (hour >= 10 && hour < 15) return '/img/cloud/noon.png';
            else if (hour >= 15 && hour < 18) return '/img/cloud/evening.png';
            else return '/img/cloud/night.png';
        },
        weatherIcon() {
            const hour = new Date().getHours();
            if (hour >= 5 && hour < 10) return '/img/icon/cloud.png';
            else if (hour >= 10 && hour < 17) return '/img/icon/day_mode.png';
            else return '/img/icon/cloudy_night.png';
        },
        stooringVisitIcon() {
            const sd =
                this.models.work_order_detail &&
                this.models.work_order_detail.stooring_detail
                    ? this.models.work_order_detail.stooring_detail
                    : null;
            const visit = sd && sd.visit_by ? String(sd.visit_by).toLowerCase() : '';
            if (visit === 'motorcycle') return '/img/icon/motorcycle.png';
            if (visit === 'car') return '/img/icon/van.png';
            if (visit === 'towing') return '/img/icon/towing.png';
            return null;
        },
        hasServiceDiscount() {
            return (this.models.services || []).some(
                s => s.discount && Number(s.discount) !== 0
            );
        },
        totalService() {
            return (this.models.services || []).reduce(
                (sum, s) => sum + Number(s.subtotal || 0),
                0
            );
        },
        totalParts() {
            return (this.models.parts || []).reduce(
                (sum, p) => sum + Number(p.subtotal || 0),
                0
            );
        },
    },
    methods: {
        openVehicleHistoryModal() {
            this.$bvModal.show('WofVehicleHistoryModal');
        },
        openStooringMaps() {
            const stooring =
                this.models &&
                this.models.work_order_detail &&
                this.models.work_order_detail.stooring_detail
                    ? this.models.work_order_detail.stooring_detail
                    : null;
            const maps = stooring ? stooring.maps : null;
            if (maps) window.open(maps);
        },
        showDiscountDetail(id) {
            if (this.$parent && typeof this.$parent.showDiscountDetail === 'function') {
                this.$parent.showDiscountDetail(id);
            }
        },
        kasirPhotoFor(kasir) {
            if (!kasir) return '/img/avatars/male.jpeg';
            const g = String(kasir.gender || '');
            if (g === 'L' || g === 'Male') return kasir.photo || '/img/avatars/male.jpeg';
            return kasir.photo || '/img/avatars/female.jpeg';
        },
        fetchRoles() {
            const _ = this;
            _.$axios.get(`${api.role}?per_page=All`)
                .then((res) => { _.roles = (res.data && res.data.data) || []; })
                .catch(() => { _.roles = []; });
        },
    },
};
