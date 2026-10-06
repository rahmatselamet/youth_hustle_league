<template>
  <div class="animated fadeIn">
    <b-card>
      <div class="display-table full-width mb-2">
        <strong class="card-title">Unique Part</strong>
      </div>
      <ResponseAlert ref="response" />

      <div class="row">
        <!-- Form Option -->
        <div class="col-md-4 col-12">
          <div class="unique-part-form">
            <b-form-group label="Branch" class="mb-2" style="max-width:400px;">
              <select v-model="filter.branch_id" class="form-control" disabled>
                <option v-for="b in masters.branches" :key="b.id" :value="b.id" v-if="b.id == filter.branch_id">{{ b.name }}</option>
              </select>
            </b-form-group>
            <b-form-group label="Division" class="mb-2">
              <select v-model="filter.division_id" class="form-control" @change="onChangeDivision">
                <option value="">-- Select Division --</option>
                <option v-for="d in masters.divisions.filter(div => div.type === 'part' && div.parent_id == 0)" :key="d.id" :value="d.id">{{ d.name }}</option>
              </select>
            </b-form-group>
            <b-form-group label="Sub Division" class="mb-2">
              <select v-model="filter.sub_division_id" class="form-control">
                <option value="">-- Select Sub Division --</option>
                <option v-for="sd in filteredSubDivisions" :key="sd.id" :value="sd.id">{{ sd.name }}</option>
              </select>
            </b-form-group>
            <b-form-group class="mb-2">
              <div class="d-flex align-items-center mb-1">
                <label class="col-form-label mr-1">Type</label>
                <small
                  class="ml-2"
                  style="cursor:pointer;font-size:11px;text-decoration:underline;"
                  @click="showTypeIndexModal = true"
                  title="Type of Part Index"
                >index reference</small>
              </div>
              <div class="input-group group transparent">
                <select v-model="filter.type_of_part_id" class="form-control">
                  <option value="">-- Select Type --</option>
                  <template v-if="filter.division_id == 9 && filter.sub_division_id">
                    <option v-for="t in tyreSizes" :key="t.id" :value="t.id">{{ t.name }}</option>
                  </template>
                  <template v-else-if="filter.division_id != 9 && filter.sub_division_id">
                    <option v-for="t in filteredTypes" :key="t.id" :value="t.id">
                      {{ t.name }}<span v-if="t.other_name"> ----- ({{ t.other_name }})</span>
                    </option>
                  </template>
                </select>
                <div class="input-group-prepend" v-if="filter.division_id != 9">
                  <button
                    class="input-group-text"
                    type="button"
                    @click="showTypeOfPartModal = true"
                    title="Add Type"
                    v-if="$store.state.permission.add_type"
                  >
                    <i class="fa fa-plus text-success"></i>
                  </button>
                </div>
              </div>
            </b-form-group>
            <b-form-group label="Manufacturer" class="mb-2">
              <div class="input-group group transparent">
                <select v-model="filter.brand_id" class="form-control" @change="onChangeBrand">
                  <option value="">-- Select Manufacturer --</option>
                  <option v-for="m in masters.brands" :key="m.id" :value="m.id">{{ m.name }}</option>
                </select>
                <div class="input-group-prepend">
                  <button
                    class="input-group-text"
                    type="button"
                    @click="showWorkOrderModal = true"
                    title="Get from WO"
                  >
                    <i class="fa fa-car text-tinfo"></i>
                  </button>
                </div>
              </div>
            </b-form-group>
            <!-- <b-form-group label="For Vehicle" class="mb-2">
              <select v-model="filter.car_id" class="form-control">
                <option value="">-- Select Vehicle --</option>
                <option v-for="c in filteredCars" :key="c.id" :value="c.id">
                  {{ c.id }} - {{ c.brand ? c.brand.name : '' }} {{ c.type ? c.type.name : '' }} {{ c.model }} {{ c.engine_name }} {{ c.cc }} CC {{ c.cylinder }} CYL {{ c.year }}{{ c.year_end ? ' - ' + c.year_end : '' }}
                </option>
              </select>
            </b-form-group> -->
            <b-form-group label="For Vehicle" class="mb-2">
              <multiselect
                v-model="selectedCarObj"
                :options="filteredCars"
                :searchable="true"
                :close-on-select="true"
                :clear-on-select="false"
                :allow-empty="true"
                :show-labels="false"
                placeholder="-- Select Vehicle --"
                label="vehicleLabel"
                track-by="id"
                :custom-label="vehicleCustomLabel"
                :max="1"
              />
            </b-form-group>
            <b-form-group label="Unique Code" class="mb-2" style="max-width:400px;">
              <div class="input-group group transparent">
                <b-form-input :value="uniqueCode" readonly />
                <div class="input-group-prepend">
                  <button class="input-group-text" type="button" @click="copyUniqueCode" :disabled="!uniqueCode">
                    <i class="fa fa-copy text-muted"></i>
                  </button>
                </div>
              </div>
            </b-form-group>
            <b-form-group v-if="uniqueCode">
              <div class="d-flex justify-content-between align-items-center mt-2">
                <b-button
                  v-if="$store.state.permission.existing_part"
                  variant="warning"
                  @click="goToUpdateExisting"
                >
                  <i class="fa fa-upload mr-2"></i>
                  Update to Existing Part
                </b-button>
                <b-button
                  v-if="$store.state.permission.create"
                  variant="success"
                  @click="goToAddNew"
                >
                  <i class="fa fa-plus mr-2"></i>
                  Unique Part
                </b-button>
              </div>
            </b-form-group>
          </div>
        </div>

        <!-- Table -->
        <div class="col-md-8 col-12">
          <div class="table-responsive table-brown">
            <div class="mb-3" style="max-width:400px;">
              <div class="input-group group transparent">
                <input
                  v-model="uniquePartSearch"
                  @keyup.enter="getTable"
                  class="form-control"
                  placeholder="Search Code, Name, Other Name, or Merk"
                />
                <div class="input-group-prepend">
                  <button
                    class="input-group-text"
                    type="button"
                    @click="getTable"
                    title="Search"
                  >
                    <i class="fa fa-search"></i>
                  </button>
                </div>
              </div>
            </div>
            <table class="table b-table table-striped">
              <thead>
                <tr>
                  <th>Code</th>
                  <th>Name</th>
                  <th>Other Name</th>
                  <th>On Hand</th>
                  <th>Price</th>
                  <th>Merk</th>
                  <th class="text-center" width="9%">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="row in table.rows" :key="row.id">
                  <td>{{ row.code }}</td>
                  <td>{{ row.name }}</td>
                  <td>{{ row.other_name }}</td>
                  <td>{{ row.on_hand | decimalCurrency }}</td>
                  <td>{{ row.price | currency }}</td>
                  <td>{{ row.part ? row.part.merk : '-' }}</td>
                  <td>
                    <router-link
                      v-if="$store.state.permission.read"
                      :to="`/sparepart/view/${row.part_id || (row.part && row.part.id)}`"
                      class="btn-action text-muted"
                      title="View"
                    >
                      <i class="fa fa-eye"></i>
                    </router-link>
                    <router-link
                      v-if="$store.state.permission.update"
                      :to="{
                        path: `/sparepart/edit/${row.part_id || (row.part && row.part.id)}`,
                        query: { unlock_name: 1 }
                      }"
                      class="btn-action text-brown"
                      title="Edit"
                    >
                      <i class="fa fa-pencil"></i>
                    </router-link>
                    <!-- <button v-if="$store.state.permission.delete" class="btn-action" @click="destroy(row.id)"><i class="fa fa-trash"></i></button> -->
                  </td>
                </tr>
                <tr v-if="!table.rows.length">
                  <td colspan="7" align="center" class="text-info-dark no-border">No available data.</td>
                </tr>
              </tbody>
            </table>
            <div v-if="table.total_data > 0" class="d-flex justify-content-end mt-25">
              <b-pagination
                @change="gotoPage"
                :total-rows="table.total_data"
                v-model="table.page"
                :per-page="table.per_page"
              ></b-pagination>
            </div>
          </div>
        </div>
      </div>
    </b-card>
    <PartModal ref="partModal" @selectPart="onSelectPart"/>
    <b-modal
      id="TypeOfPartModal"
      v-model="showTypeOfPartModal"
      size="lg"
      hide-footer
      hide-header
    >
      <FormTypeOfPart
        :defaultDivisionId="filter.division_id"
        :defaultSubDivisionId="filter.sub_division_id"
        @close="showTypeOfPartModal = false"
        @saved="onTypeOfPartSaved"
      />
    </b-modal>
    <b-modal
          id="WorkOrderModal"
          v-model="showWorkOrderModal"
          size="xl"
          hide-header
          hide-footer
          title="Select Work Order"
        >
        <b-card class="position-relative">
          <i class="fa fa-close btn-close-modal" @click="showWorkOrderModal = false"></i>
          <h5 class="mb-4">Select Work Order</h5>
          <div v-if="loadingWorkOrder" class="text-center py-4">
            <i class="fa fa-spinner fa-spin"></i> Loading...
          </div>
          <div v-else>
        <div class="mb-3" style="max-width:450px;">
          <div class="input-group group transparent">
            <input
              v-model="workOrderSearch"
              @keyup.enter="loadWorkOrders"
              class="form-control"
              placeholder="Search WO Number or Vehicle Number"
            />
            <div class="input-group-prepend">
              <button
                class="input-group-text"
                type="button"
                @click="loadWorkOrders"
                title="Search"
              >
                <i class="fa fa-search"></i>
              </button>
            </div>
          </div>
        </div>
        <table class="table b-table table-striped">
          <thead>
            <tr>
              <th>WO Number</th>
              <th>Vehicle Number</th>
              <th>Model</th>
              <th>Status</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="wo in workOrders" :key="wo.id">
              <td>{{ wo.no }}</td>
              <td>{{ wo.vehicle_number }}</td>
              <td>
                <span v-if="wo.model_detail">
                  {{ wo.model_detail.brand ? wo.model_detail.brand.name : '' }}
                  {{ wo.model_detail.type ? wo.model_detail.type.name : '' }}
                  {{ wo.model_detail.model || '' }}
                  {{ wo.model_detail.engine_name || '' }}
                  {{ wo.model_detail.cc ? wo.model_detail.cc + ' CC' : '' }}
                  {{ wo.model_detail.cylinder ? wo.model_detail.cylinder + ' CYL' : '' }}
                  {{ wo.model_detail.year || '' }}
                  <span v-if="wo.model_detail.year_end"> - {{ wo.model_detail.year_end }}</span>
                </span>
                <span v-else>-</span>
              </td>
              <td>{{ wo.status_display }}</td>
              <td align="center">
                <button class="badge badge-info" @click="selectWorkOrder(wo)">
                  <i class="fa fa-mouse-pointer"></i>
                  Select
                </button>
              </td>
            </tr>
            <tr v-if="!workOrders.length">
              <td colspan="5" class="text-center text-info-dark">No available data.</td>
            </tr>
          </tbody>
        </table>
        <div v-if="workOrderTotal > 0" class="d-flex justify-content-center mt-25">
          <b-pagination
            @change="gotoWorkOrderPage"
            :total-rows="workOrderTotal"
            v-model="workOrderPage"
            :per-page="workOrderPerPage"
          ></b-pagination>
        </div>
      </div>
        </b-card>
    </b-modal>
    <b-modal
      id="TypeIndexModal"
      v-model="showTypeIndexModal"
      size="xl"
      hide-header hide-footer
      title="Type Of Part Index"
    >
    <b-card class="position-relative">
      <i class="fa fa-close btn-close-modal" @click="showTypeIndexModal = false"></i>
      <h5 class="mb-4">Type Of Part Index</h5>
      <div class="mb-3" style="max-width:450px;">
        <div class="input-group group transparent">
          <input
            v-model="typeIndexSearch"
            @keyup.enter="filterTypeIndexTable"
            class="form-control"
            placeholder="Search..."
          />
          <div class="input-group-prepend">
            <button
              class="input-group-text"
              type="button"
              @click="filterTypeIndexTable"
              title="Search"
            >
              <i class="fa fa-search"></i>
            </button>
          </div>
        </div>
      </div>
      <div v-if="typeIndexLoading" class="text-center py-4">
        <i class="fa fa-spinner fa-spin"></i> Loading...
      </div>
      <div v-else class="table-responsive">
        <table class="table b-table table-striped">
          <thead>
            <tr>
              <th>Division</th>
              <th>Sub Division</th>
              <th>Name</th>
              <th>Other Name</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="row in filteredTypeIndexRows" :key="row.id">
              <td>{{ row.division_name }}</td>
              <td>{{ row.sub_division_name }}</td>
              <td>{{ row.name }}</td>
              <td>{{ row.other_name }}</td>
              <td>
                <button class="badge badge-info" @click="selectTypeIndex(row)">
                  <i class="fa fa-mouse-pointer"></i>
                  Select
                </button>
              </td>
            </tr>
            <tr v-if="!filteredTypeIndexRows.length">
              <td colspan="5" class="text-center text-info-dark">No data.</td>
            </tr>
          </tbody>
        </table>
        <div v-if="typeIndexTotal > typeIndexPerPage" class="d-flex justify-content-center mt-25">
          <b-pagination
            @change="gotoTypeIndexPage"
            :total-rows="typeIndexTotal"
            v-model="typeIndexPage"
            :per-page="typeIndexPerPage"
          ></b-pagination>
        </div>
      </div>
    </b-card>
    </b-modal>
  </div>
</template>

<script>
import table from '@/utils/table.js'
import PartModal from '@/components/modals/part'
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert'
import FormTypeOfPart from '@/views/setting/type_of_part/form.vue'
import Multiselect from 'vue-multiselect'

export default {
  name: 'UniquePartIndex',
  components: {
    ResponseAlert,
    PartModal,
    FormTypeOfPart,
    Multiselect
    
  },
  data() {
    return {
      filter: {
        branch_id: '',
        division_id: '',
        sub_division_id: '',
        type_of_part_id: '',
        brand_id: '',
        car_id: ''
      },
      masters: {
        branches: [],
        divisions: [],
        types: [],
        brands: [],
        cars: []
      },
      table: {
        rows: [],
        total_data: 0,
        total_page: 0,
        per_page: 10,
        page: 1,
        orderby: 'id',
        sort: 'desc'
      },
      showTypeOfPartModal: false,
      showWorkOrderModal: false,
      workOrders: [],
      workOrderTotal: 0,
      workOrderPage: 1,
      workOrderPerPage: 10,
      loadingWorkOrder: false,
      workOrderSearch: '', // <-- Tambah ini
      workOrderSearchTimeout: null,
      uniquePartSearch: '',
      uniquePartSearchTimeout: null,
      tyreSizes: [],
      showTypeIndexModal: false,
      typeIndexRows: [],
      filteredTypeIndexRows: [],
      typeIndexSearch: '',
      typeIndexPage: 1,
      typeIndexPerPage: 10,
      typeIndexTotal: 0,
      typeIndexLoading: false,
    }
  },
  computed: {
    filteredSubDivisions() {
      return this.masters.divisions.filter(
        v => v.parent_id == this.filter.division_id && v.id != 306
      )
    },
    filteredTypes() {
      // Filter berdasarkan sub_division_id dan status aktif, lalu hilangkan duplikat berdasarkan id
      const filtered = this.masters.types.filter(
        t => t.division_id == this.filter.sub_division_id && t.status === 'Active'
      );
      // Hilangkan duplikat berdasarkan id
      const unique = [];
      const map = {};
      for (const t of filtered) {
        if (!map[t.id]) {
          unique.push(t);
          map[t.id] = true;
        }
      }
      return unique;
    },
    filteredCars() {
      if (!this.filter.brand_id) return [];
      return this.masters.cars.filter(c => c.brand_id == this.filter.brand_id);
    },
    selectedCarObj: {
      get() {
        // cari object dari filteredCars yang id-nya sama dengan filter.car_id
        return this.filteredCars.find(c => c.id === this.filter.car_id) || null;
      },
      set(val) {
        this.filter.car_id = val ? val.id : '';
      }
    },
    uniqueCode() {
      if (
        this.filter.branch_id &&
        this.filter.sub_division_id &&
        this.filter.type_of_part_id &&
        this.filter.car_id
      ) {
        return (
          this.filter.branch_id +
          '-' +
          this.pad3(this.filter.sub_division_id) +
          '-' +
          this.pad4(this.filter.type_of_part_id) +
          '-' +
          this.pad4(this.filter.car_id)
        )
      }
      return ''
    }
  },
  created() {
    this.filter.branch_id = this.$cookies.get('branchId');
    this.getMasters()
    this.getTable()
    this.getTyreSizes()
  },
  methods: {
    pad3(val) {
      return String(val).padStart(3, '0')
    },
    pad4(val) {
      return String(val).padStart(4, '0')
    },
    getMasters() {
      this.$axios.get(api.branch, { params: { per_page: 1000 } }).then(res => {
        this.masters.branches = res.data.data.data || res.data.data
      })
      this.$axios.get(api.division, { params: { per_page: 1000 } }).then(res => {
        this.masters.divisions = res.data.data.data || res.data.data
      })
      this.$axios.get(api.type_of_part, { params: { per_page: -1 } }).then(res => {
        this.masters.types = res.data.data.data || res.data.data
      })
      this.$axios.get(api.brand, { params: { per_page: 1000 } }).then(res => {
        this.masters.brands = res.data.data.data || res.data.data
      })
      this.$axios.get(api.model, { params: { per_page: 1000 } }).then(res => {
        this.masters.cars = res.data.data.data || res.data.data
      })
    },
    onChangeBrand() {
      this.filter.car_id = '';
    },
    onChangeBranch() {
      // Optional: filter division by branch if needed
    },
    onChangeDivision() {
      this.filter.sub_division_id = ''
    },
    getTable() {
      this.$axios
        .get(api.unique_part, {
          params: {
            per_page: this.table.per_page,
            page: this.table.page,
            orderby: this.table.orderby,
            sort: this.table.sort,
            key: this.uniquePartSearch // <-- tambahkan ini
          }
        })
        .then(res => {
          const data = res.data.data;
          this.table.rows = data.data || data;
          this.table.total_data = data.total || 0;
          this.table.total_page = data.last_page || 1;
        })
    },
    view(row) {
      // kosongkan dulu, nanti diisi
      // const partId = row.part_id || (row.part && row.part.id);
      // if (partId) {
      //   this.$router.push(`/sparepart/view/${partId}`);
      // } else {
      //   this.$refs.response.show('Part ID not found!', 'danger');
      // }
    },
    edit(row) {
      // kosongkan dulu, nanti diisi
    },
    destroy(id) {
      // kosongkan dulu, nanti diisi
    },
    onTypeOfPartSaved() {
      this.getMasters(); // reload semua master, atau bisa hanya type_of_part saja
      this.showTypeOfPartModal = false;
    },
    copyUniqueCode() {
      const el = document.createElement('textarea');
      el.value = this.uniqueCode;
      document.body.appendChild(el);
      el.select();
      document.execCommand('copy');
      document.body.removeChild(el);
      this.$refs.response.show('Unique code copied to clipboard!', 'success');
    },
    goToAddNew() {
      this.$router.push({
        path: '/sparepart/add',
        query: {
          barcode: this.uniqueCode,
          code: this.uniqueCode,
          division_id: this.filter.division_id,
          sub_division_id: this.filter.sub_division_id,
          type_of_part_id: this.filter.type_of_part_id,
          brand_id: this.filter.brand_id,
          car_id: this.filter.car_id
        }
      });
    },
    goToUpdateExisting() {
      this.$refs.partModal.show(null,'', '', true, 'DISCONTINUE', true);
      this.selectedUniquePartData = {
        barcode: this.uniqueCode,
        code: this.uniqueCode,
        division_id: this.filter.division_id,
        sub_division_id: this.filter.sub_division_id,
        type_of_part_id: this.filter.type_of_part_id,
        brand_id: this.filter.brand_id,
        car_id: this.filter.car_id
      };
    },
    onSelectPart(target, selectedPart) {
      // Redirect ke form edit, bawa id part dan query dari unique part
      this.$router.push({
        path: `/sparepart/edit/${selectedPart.id}`,
        query: this.selectedUniquePartData
      });
    },
    async loadWorkOrders() {
      this.loadingWorkOrder = true;
      try {
        const userBranchId = Number(this.filter.branch_id);
        const params = {
          per_page: this.workOrderPerPage,
          page: this.workOrderPage,
          branch_id: userBranchId,
          status_multiple: 'on_progress,checking_karu,checking_sa',
          // status_multiple: 'close',
          orderby: 'id',
          sort: 'desc'
        };
        if (this.workOrderSearch) {
          params.key = this.workOrderSearch;
        }
        const res = await this.$axios.get(api.wo, { params });
        const data = res.data.data;
        const rows = data.data || data;
        this.workOrders = rows.map(wo => {
          let vehicle = wo.vehicle_detail || {};
          if (typeof vehicle === 'string') {
            try { vehicle = JSON.parse(vehicle); } catch {}
          }
          let model_detail = vehicle.model_detail || {};
          if (typeof model_detail === 'string') {
            try { model_detail = JSON.parse(model_detail); } catch {}
          }
          return {
            ...wo,
            vehicle_number: vehicle.vehicle_number || '-',
            brand_id: vehicle.brand_id || (vehicle.brand_detail && vehicle.brand_detail.id) || null,
            model_id: vehicle.model_id || null,
            model_detail
          }
        });
        this.workOrderTotal = data.total || 0;
      } finally {
        this.loadingWorkOrder = false;
      }
    },
    gotoWorkOrderPage(page) {
      this.workOrderPage = page;
      this.loadWorkOrders();
    },
    onWorkOrderSearch() {
      // debounce agar tidak terlalu sering request
      clearTimeout(this.workOrderSearchTimeout);
      this.workOrderSearchTimeout = setTimeout(() => {
        this.loadWorkOrders();
      }, 400);
    },
    selectWorkOrder(wo) {
      this.filter.brand_id = wo.brand_id;
      this.filter.car_id = wo.model_id;
      this.showWorkOrderModal = false;
    },
    getTable() {
      this.$axios
        .get(api.unique_part, {
          params: {
            per_page: this.table.per_page,
            page: this.table.page,
            orderby: this.table.orderby,
            sort: this.table.sort,
            key: this.uniquePartSearch // <-- tambahkan ini
          }
        })
        .then(res => {
          const data = res.data.data;
          this.table.rows = data.data || data;
          this.table.total_data = data.total || 0;
          this.table.total_page = data.last_page || 1;
        })
    },
    gotoPage(page) {
      this.table.page = page;
      this.getTable();
    },
    getTyreSizes() {
        this.$axios.get('tyre_size', { params: { per_page: 1000 } }).then(res => {
            this.tyreSizes = res.data.data.data || res.data.data;
        });
    },
    async openTypeIndexModal() {
      this.showTypeIndexModal = true;
      await this.loadTypeIndexTable();
    },
    async loadTypeIndexTable() {
      this.typeIndexLoading = true;
      try {
        // Ambil data type_of_part beserta division & sub_division
        const [typesRes, divisionsRes] = await Promise.all([
          this.$axios.get(api.type_of_part, {
            params: {
              per_page: this.typeIndexPerPage,
              page: this.typeIndexPage,
              key: this.typeIndexSearch
            }
          }),
          this.$axios.get(api.division, { params: { per_page: 1000 } }),
        ]);
        const typesData = typesRes.data.data;
        const types = typesData.data || typesData;
        this.typeIndexTotal = typesData.total || 0;
        const divisions = divisionsRes.data.data.data || divisionsRes.data.data;
        // Buat map division by id
        const divisionMap = {};
        divisions.forEach(d => { divisionMap[d.id] = d; });
        this.typeIndexRows = types.map(t => {
          const subDiv = divisionMap[t.division_id] || {};
          const parentDiv = divisionMap[subDiv.parent_id] || {};
          return {
            id: t.id,
            name: t.name,
            other_name: t.other_name,
            sub_division_id: t.division_id,
            sub_division_name: subDiv.name || '-',
            division_id: subDiv.parent_id,
            division_name: parentDiv.name || '-',
          }
        });
        this.filteredTypeIndexRows = this.typeIndexRows;
      } finally {
        this.typeIndexLoading = false;
      }
    },
    filterTypeIndexTable() {
      this.typeIndexPage = 1;
      this.loadTypeIndexTable();
    },
    gotoTypeIndexPage(page) {
      this.typeIndexPage = page;
      this.loadTypeIndexTable();
    },
    selectTypeIndex(row) {
      this.filter.division_id = row.division_id;
      this.filter.sub_division_id = row.sub_division_id;
      this.filter.type_of_part_id = row.id;
      this.showTypeIndexModal = false;
    },
    vehicleCustomLabel(option) {
      if (!option) return '';
      return (
        option.id +
        ' - ' +
        (option.brand ? option.brand.name : '') +
        ' ' +
        (option.type ? option.type.name : '') +
        ' ' +
        (option.model || '') +
        ' ' +
        (option.engine_name || '') +
        (option.cc ? ' ' + option.cc + ' CC' : '') +
        (option.cylinder ? ' ' + option.cylinder + ' CYL' : '') +
        (option.year ? ' ' + option.year : '') +
        (option.year_end ? ' - ' + option.year_end : '')
      );
    },
  },
  filters: {
    currency(val) {
      if (!val) return '0';
      return parseInt(val).toLocaleString('id-ID');
    }
  },
  watch: {
    showWorkOrderModal(val) {
      if (val) {
        this.workOrderPage = 1;
        this.loadWorkOrders();
      }
    },
    showTypeIndexModal(val) {
      if (val) {
        this.openTypeIndexModal();
      }
    },
  }
}
</script>