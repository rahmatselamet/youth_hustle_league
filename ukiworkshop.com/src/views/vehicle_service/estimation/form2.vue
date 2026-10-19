<template>
  <form class="form-horizontal" @submit.prevent="save">
    <div class="animated fadeIn">
      <b-card>
        <ResponseAlert ref="response" />

        <!-- ============================================================
             TAMPILAN MENYESUAIKAN LEBAR LAYAR
               desktop >= 1033px  |  tablet 541-1032px  |  HP <= 540px
        ============================================================ -->
        <component
          :is="activeView"
          :models="models"
          :masters="masters"
          :customer-deposits="customerDeposits"
          :helpers="viewHelpers"
          :actions="viewActions"
          :errors="errors"
          :is-edit="isEdit"
          :vehicle-selected="vehicleSelected"
        />

        <!-- ============ FOOTER (desktop + tablet) ============ -->
        <template #footer>
          <div v-if="!isMobileView" class="d-flex justify-content-between align-items-center">
            <div>
              <button type="button" class="btn-action text-muted" @click="$router.go(-1)">
                <i class="fa fa-arrow-left mr-2"></i>
                Back
              </button>
            </div>
            <div v-if="isEdit || vehicleSelected">
              <b-button type="submit" variant="primary" class="btn-min-width float-right">
                <i class="fa fa-save mr-2"></i>
                Save
              </b-button>
            </div>
          </div>
        </template>
      </b-card>

      <!-- ============ FAB SPEED-DIAL (mobile) ============ -->
      <fab-speed-dial v-if="isMobileView" :items="fabItems" />

      <!-- ============ MODALS (tetap di container) ============ -->
      <VehicleModal ref="vehicle" @selectVehicle="selectVehicle" />
      <PartModal ref="part" @selectPart="selectPart" />
      <ServiceModal ref="service" @selectService="selectService" />
      <EstimationModal ref="estimation" @selectEstimation="selectEstimation" />
      <b-modal id="VehicleHistoryModal" size="xl" hide-footer hide-header>
        <b-card class="position-relative">
          <i class="fa fa-close btn-close-modal" @click="$bvModal.hide('VehicleHistoryModal')"></i>
          <h5 class="my-4 form-subtitle">Vehicle History</h5>
          <ReportUnitService
            :vehicleNumber="models.vehicle_detail.vehicle_number"
            :fromViewWo="true"
            @close="closeVehicleHistoryModal"
          />
        </b-card>
      </b-modal>
    </div>
  </form>
</template>

<style scoped>
/* =============================================================
   KHUSUS CONTAINER form2.vue
   ============================================================= */
@media (max-width: 540px) {
  /* Footer di HP digantikan FAB */
  .card-footer { display: none !important; }
}
</style>

<script>
import api from '@/utils/api.js';
import ResponseAlert from '@/components/response_alert';
import VehicleModal from '@/components/modals/vehicle';
import PartModal from '@/components/modals/part';
import ServiceModal from '@/components/modals/service';
import EstimationModal from '@/components/modals/estimation';
import ReportUnitService from '@/views/report/unit_service/index.vue';
import FabSpeedDial from '@/components/fab_speed_dial.vue';
import FormEstimationDesktop from './device/form/form2-desktop.vue';
import FormEstimationTablet from './device/form/form2-tablet.vue';
import FormEstimationMobile from './device/form/form2-mobile.vue';
import moment from 'moment';

export default {
  name: 'FormPkb',
  components: {
    ResponseAlert,
    VehicleModal,
    PartModal,
    ServiceModal,
    EstimationModal,
    ReportUnitService,
    FabSpeedDial,
    FormEstimationDesktop,
    FormEstimationTablet,
    FormEstimationMobile,
  },
  data() {
    return {
      config: {
        uri: this.$route.meta.permission.link,
      },
      models: {
        type: 'General Service',
        date: moment().format('YYYY-MM-DD'),
        expired_at: moment().format('YYYY-MM-DD'),
        submission_date: '',
        vehicle_id: '',
        vehicle_detail: {
          model_id: '',
        },
        customer_id: '',
        customer_detail: {},
        pic_name: '',
        pic_phone: '',
        grand_total: '',
        estimation_time: '',
        estimation_cost: '',
        status: 'draft',
        complaints: [],
        parts: [],
        services: [],
        stooring_detail: {},
        odometer_in: '',
        instruction: '',
      },
      masters: {
        total_service: 0,
        total_part: 0,
      },
      customerDeposits: [],

      // ==== RESPONSIVE : deteksi lebar layar ====
      isTabletView: false, // 541 - 1032 px
      isMobileView: false, // <= 540 px
      viewportQueries: null,
      viewportHandler: null,
    };
  },
  created() {
    this.getById();
  },
  mounted() {
    this.bindViewport();
  },
  beforeDestroy() {
    this.unbindViewport();
  },
  computed: {
    // ===== STATUS FORM =====
    isEdit() {
      return !!this.$route.params.id;
    },
    vehicleSelected() {
      return this.models.vehicle_detail && this.models.vehicle_detail.id ? true : false;
    },

    // ===== RESPONSIVE : pilih tampilan =====
    activeView() {
      if (this.isMobileView) return 'FormEstimationMobile';
      if (this.isTabletView) return 'FormEstimationTablet';
      return 'FormEstimationDesktop';
    },

    // ===== HELPERS (dikirim ke child) =====
    typeAbbr() {
      switch (this.models.type) {
        case 'General Service': return 'GR';
        case 'Stooring':        return 'STO';
        case 'Warranty Claim':  return 'W-CL';
        default:                return this.models.type;
      }
    },
    cloudBackground() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10)  return '/img/cloud/morning.png';
      if (hour >= 10 && hour < 15) return '/img/cloud/noon.png';
      if (hour >= 15 && hour < 18) return '/img/cloud/evening.png';
      return '/img/cloud/night.png';
    },
    weatherIcon() {
      const hour = new Date().getHours();
      if (hour >= 5 && hour < 10)  return '/img/icon/cloud.png';
      if (hour >= 10 && hour < 17) return '/img/icon/day_mode.png';
      return '/img/icon/cloudy_night.png';
    },
    hasAnyServiceDiscountInfo() {
      return (this.models.services || []).some(
        s =>
          s.discounts &&
          s.discounts.length > 0 &&
          (!s.service.original_price || s.service.price >= s.service.original_price)
      );
    },
    totalServiceWithDiscounts() {
      const services = this.models.services || [];
      let discountOptions = services.map(s => {
        let price = s.service.price || 0;
        const showDiscount =
          s.discounts &&
          s.discounts.length > 0 &&
          (!s.service.original_price || s.service.price >= s.service.original_price);
        if (showDiscount) {
          return s.discounts.map(d => {
            if (d.discount_type === 'percent') {
              return Math.round(price - (price * parseFloat(d.value)) / 100);
            } else if (d.discount_type === 'nominal') {
              return Math.round(price - parseFloat(d.value));
            }
            return price;
          });
        }
        return [Math.round(price)];
      });

      function combine(arr) {
        return arr.reduce((a, b) => {
          let result = [];
          a.forEach(x => {
            b.forEach(y => {
              result.push([].concat(x, y));
            });
          });
          return result;
        });
      }

      let allCombinations = [];
      if (discountOptions.length === 0) return [];
      if (discountOptions.length === 1) {
        allCombinations = discountOptions[0].map(x => [x]);
      } else {
        allCombinations = combine(discountOptions);
      }

      let totals = allCombinations.map(arr => arr.reduce((a, b) => a + b, 0));
      totals = [...new Set(totals)].sort((a, b) => a - b);
      return totals;
    },
    totalGrandWithDiscounts() {
      const totalPart = this.masters.total_part || 0;
      return this.totalServiceWithDiscounts.map(totalService => totalService + totalPart);
    },

    // ===== OBJECT HELPERS (dikirim ke child sebagai props.helpers) =====
    viewHelpers() {
      return {
        typeAbbr: this.typeAbbr,
        cloudBackground: this.cloudBackground,
        weatherIcon: this.weatherIcon,
        hasAnyServiceDiscountInfo: this.hasAnyServiceDiscountInfo,
        totalServiceWithDiscounts: this.totalServiceWithDiscounts,
        totalGrandWithDiscounts: this.totalGrandWithDiscounts,
      };
    },

    // ===== OBJECT ACTIONS (dikirim ke child sebagai props.actions) =====
    viewActions() {
      const _ = this;
      return {
        searchVehicle: () => _.$refs.vehicle.show('vehicle_detail'),
        openVehicleHistoryModal: () => _.openVehicleHistoryModal(),
        closeVehicleHistoryModal: () => _.closeVehicleHistoryModal(),
        setExpiredAt: () => _.setExpiredAt(),
        openEstimationModal: () => _.$refs.estimation.show(_.models.vehicle_detail.model_id),
        openServiceModal: k => _.$refs.service.show(k, _.models.vehicle_detail.model_id, _.models.vehicle_detail.brand_id),
        openPartModal: (k, isExisting) => {
          if (isExisting) {
            _.$refs.part.show(k, _.models.vehicle_detail.model_id, _.models.vehicle_detail.brand_id, false);
          } else {
            _.$refs.part.show(
              k,
              _.models.vehicle_detail.model_id,
              _.models.vehicle_detail.brand_id,
              false,
              '',
              false,
              _.models.parts.filter(p => p.part && p.part.id).map(p => p.part.id)
            );
          }
        },
        addComplaint: () => _.addComplaint(),
        addServices: () => _.addServices(),
        addParts: () => _.addParts(),
        save: () => _.save(),
      };
    },

    // ===== FAB ITEMS (mobile) =====
    fabItems() {
      const _ = this;
      const items = [];

      if (this.isEdit || this.vehicleSelected) {
        items.push({
          icon: 'fa fa-save',
          title: 'Save',
          class: 'is-primary',
          click: () => _.save(),
        });
      }
      return items;
    },
  },
  methods: {
    // ===== RESPONSIVE : deteksi lebar layar =====
    syncViewport() {
      const width = typeof window !== 'undefined' ? window.innerWidth : 999;
      this.isMobileView = width <= 540;
      this.isTabletView = width > 540 && width <= 1032;
    },
    bindViewport() {
      if (typeof window === 'undefined') return;
      this.syncViewport();
      if (window.matchMedia) {
        this.viewportQueries = [
          window.matchMedia('(max-width: 1032px)'),
          window.matchMedia('(max-width: 540px)'),
        ];
        this.viewportQueries.forEach(q => {
          if (q.addEventListener) q.addEventListener('change', this.syncViewport);
          else q.addListener(this.syncViewport);
        });
        return;
      }
      this.viewportHandler = this.syncViewport;
      window.addEventListener('resize', this.viewportHandler);
    },
    unbindViewport() {
      if (this.viewportQueries) {
        this.viewportQueries.forEach(q => {
          if (q.removeEventListener) q.removeEventListener('change', this.syncViewport);
          else q.removeListener(this.syncViewport);
        });
        this.viewportQueries = null;
      } else if (this.viewportHandler) {
        window.removeEventListener('resize', this.viewportHandler);
        this.viewportHandler = null;
      }
    },

    // ===== DATA LOADING =====
    async getById() {
      const _ = this;
      if (_.$route.params.id) {
        _.models.services = [];
        _.models.parts = [];
        try {
          const res = await _.$axios.get(`${api.wo}/${_.$route.params.id}`);
          const { data } = res.data;
          _.models.type = data.type;
          _.models.date = data.date;
          _.models.expired_at = data.expired_at;
          _.models.no = data.no;
          _.models.created_by = data.created_by;
          _.models.vehicle_id = data.vehicle_id;
          _.models.vehicle_detail = data.vehicle_detail;
          _.models.customer_id = data.customer_id;
          _.models.customer_detail = data.customer_detail;
          _.models.pic_name = data.pic_name;
          _.models.pic_phone = data.pic_phone;
          _.models.complaints = data.complaints;
          _.models.instruction = data.instruction;
          _.models.odometer_in = data.odometer_in;
          _.models.submission_date = data.submission_date;
          _.models.estimation_cost = data.estimation_cost;
          _.models.status = data.status;
          data.services.forEach(v => {
            v.service = v.service_detail;
            delete v.service_detail;
            if (v.service) {
              v.service.original_price = v.service.price;
              v.service.price = v.service_price;
            }
            v.discounts = [];
            _.models.services.push(v);
          });
          data.parts.forEach(v => {
            v.part = v.part_detail;
            delete v.part_detail;
            _.models.parts.push(v);
          });

          // === Ambil diskon ===
          const serviceIds = _.models.services.map(s => s.service_id);
          const customerTypeId = _.models.customer_detail && _.models.customer_detail.customer_type_id;
          if (serviceIds.length && customerTypeId) {
            try {
              const resDiscount = await _.$axios.post('/discount-service/by-services', {
                service_ids: serviceIds,
                customer_type_id: customerTypeId,
              });
              const discountsArr = resDiscount.data && resDiscount.data.data ? resDiscount.data.data : [];
              const discountsMap = {};
              discountsArr.forEach(item => {
                discountsMap[item.service_id] = item.discounts;
              });
              _.models.services.forEach(s => {
                s.discounts = discountsMap[s.service_id] || [];
              });
            } catch (e) {
              _.models.services.forEach(s => {
                s.discounts = [];
              });
            }
          } else {
            _.models.services.forEach(s => {
              s.discounts = [];
            });
          }
        } catch (e) {
          _.$router.push({ name: 'page404' });
        }
      }
    },
    async fetchCustomerDeposits(customer_id) {
      const res = await this.$axios.get(`${api.customer_deposit}?customer_id=${customer_id}&status=approve`);
      const deposits = (res.data.data && res.data.data.data) ? res.data.data.data : [];
      this.customerDeposits = deposits.filter(
        d => d.used_status !== 'Completely Used' && d.items && d.items.length > 0
      );
    },

    // ===== CRUD OPERATIONS =====
    selectVehicle(target, row) {
      const _ = this;
      _.models.vehicle_detail = row;
      _.models.vehicle_id = row.id;
      _.models.customer_detail = row.customer_detail;
      _.models.customer_id = row.customer_detail.id;
      _.setExpiredAt();
    },
    addParts() {
      this.models.parts.push({ id: 0, part: {}, price: 0, qty: 1, sa_status: 2 });
    },
    selectPart(target, row) {
      const _ = this;
      let price = row.price;
      if (_.models.customer_detail.customer_type.code === 'PS') price = row.price_partshop;
      if (_.models.customer_detail.customer_type.code === 'WS') price = row.price_workshop;
      _.models.parts[target].part = row;
      _.models.parts[target].price = price;
    },
    addServices() {
      this.models.services.push({ id: 0, service: {}, note: '', status: 2, mechanics: [], discounts: [] });
    },
    async selectService(target, row) {
      const _ = this;
      this.models.services[target].service = { ...row, original_price: row.price };
      const customerTypeId = _.models.customer_detail.customer_type_id;
      if (!customerTypeId) {
        _.models.services[target].discounts = [];
        return;
      }
      try {
        const res = await _.$axios.get(`${api.discount_service}/by-services`, {
          params: { service_ids: [row.id], customer_type_id: customerTypeId },
        });
        const data = res.data.data || [];
        const found = data.find(d => d.service_id == row.id);
        _.models.services[target].discounts = found ? found.discounts : [];
      } catch (e) {
        _.models.services[target].discounts = [];
      }
    },
    addComplaint() {
      this.models.complaints.push({ id: 0, complaint: '', status: 'open' });
    },
    async selectEstimation(row) {
      const _ = this;
      const beforeCount = _.models.services.length;
      row.services.forEach(s => {
        if (!s.discounts) s.discounts = [];
      });
      _.models.parts = _.models.parts.concat(row.parts);
      _.models.services = _.models.services.concat(row.services);
      const customerTypeId = _.models.customer_detail && _.models.customer_detail.customer_type_id;
      if (!customerTypeId) {
        for (let i = beforeCount; i < _.models.services.length; i++) {
          _.models.services[i].discounts = [];
        }
        this.calculate();
        return;
      }
      for (let i = beforeCount; i < _.models.services.length; i++) {
        const serviceObj = _.models.services[i];
        if (serviceObj.service && serviceObj.service.id) {
          serviceObj.service.original_price = serviceObj.service.price;
          try {
            const res = await this.$axios.get(`${api.discount_service}/by-services`, {
              params: { service_ids: [serviceObj.service.id], customer_type_id: customerTypeId },
            });
            const data = res.data.data || [];
            const found = data.find(d => d.service_id == serviceObj.service.id);
            this.$set(serviceObj, 'discounts', found ? found.discounts : []);
          } catch (e) {
            this.$set(serviceObj, 'discounts', []);
          }
        } else {
          this.$set(serviceObj, 'discounts', []);
        }
      }
      this.calculate();
    },

    // ===== CALCULATION =====
    calculate() {
      const _ = this;
      _.models.estimation_time = 0;
      _.models.grand_total = 0;
      _.masters.total_service = 0;
      _.masters.total_part = 0;
      _.models.services.forEach(v => {
        if (v.service) {
          _.masters.total_service += Number(v.service.price);
          _.models.estimation_time += Number(v.service.service_time);
          _.models.grand_total += Number(v.service.price);
        }
      });
      _.models.estimation_time = Number(_.models.estimation_time.toFixed(3));
      _.models.parts.forEach(v => {
        if (v.part) {
          _.masters.total_part += Number(v.price) * Number(v.qty);
          _.models.grand_total += Number(v.price) * Number(v.qty);
        }
      });
    },
    setExpiredAt() {
      const _ = this;
      let top = 0;
      if (_.models.customer_detail) {
        top = _.models.customer_detail.customer_type ? _.models.customer_detail.customer_type.top : 0;
      }
      _.models.expired_at = moment(_.models.date).add(top, 'days').format('YYYY-MM-DD');
    },

    // ===== SAVE =====
    save() {
      const _ = this;

      // Validasi harga part vs HPP
      const invalidPart = _.models.parts.find(v => v.part && Number(v.price) < Number(v.part.hpp));
      if (invalidPart) {
        _.$bvToast.toast(`${invalidPart.part.code} cannot be less than "Base Price".`, {
          title: 'Warning',
          variant: 'danger',
          solid: true,
        });
        return;
      }

      // Validasi harga setelah diskon maksimal vs HPP
      const invalidDiscountPart = _.models.parts.find(
        v =>
          v.part &&
          v.part.price &&
          v.part.maximum_discount &&
          Number(v.price) <= Number(v.part.price - (v.part.price * v.part.maximum_discount) / 100) &&
          Number(v.price) !== Number(v.part.price_partshop) &&
          Number(v.price) !== Number(v.part.price_workshop)
      );
      if (invalidDiscountPart) {
        _.$bvToast.toast(`${invalidDiscountPart.part.code} cannot be less than "Minimum Price".`, {
          title: 'Warning',
          variant: 'danger',
          solid: true,
        });
        return;
      }

      _.$validator.validate().then(valid => {
        if (valid) {
          let request = '';
          if (!_.$route.params.id) {
            request = _.$axios.post(api.wo, _.models);
          } else {
            request = _.$axios.post(`${api.wo}/${_.$route.params.id}`, _.models);
          }
          request
            .then(resp => {
              _.$router.push({ name: 'viewEstimation', params: { id: resp.data.data.work_order.id } });
            })
            .catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
        } else {
          window.scrollTo(0, 0);
        }
      });
    },

    // ===== MODAL HELPERS =====
    openVehicleHistoryModal() {
      this.$bvModal.show('VehicleHistoryModal');
    },
    closeVehicleHistoryModal() {
      this.$bvModal.hide('VehicleHistoryModal');
    },
  },
  watch: {
    'models.services': {
      handler() {
        this.calculate();
      },
      deep: true,
    },
    'models.parts': {
      handler() {
        this.calculate();
      },
      deep: true,
    },
    'models.customer_id': {
      immediate: true,
      handler(val) {
        if (val) this.fetchCustomerDeposits(val);
      },
    },
  },
};
</script>