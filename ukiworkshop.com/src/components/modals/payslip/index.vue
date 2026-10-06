<template>
  <b-modal :id="modalId" size="xl" hide-footer hide-header>
    <div>
      <b-card class="position-relative">
      <i class="fa fa-close btn-close-modal" @click="close"></i>
      <h5 class="mb-4">Select Payslip</h5>
      <div class="table-responsive">
        <table class="table b-table table-striped">
          <thead>
            <tr>
              <th>
                <input type="checkbox" v-model="selectAll" @change="toggleSelectAll">
              </th>
              <th>No.</th>
              <th>Generate At</th>
              <th>Period</th>
              <th>Employee</th>
              <th>Take Home Pay</th>
              <th class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(row, idx) in config.rows" :key="row.id">
              <td>
                <input type="checkbox" :value="row.id" v-model="selectedIds">
              </td>
              <td>{{ row.no }}</td>
              <td>{{ row.created_at | formatDate }}</td>
              <td>{{ row.start_date | formatDate }} - {{ row.end_date | formatDate }}</td>
              <td>
                <span v-if="row.employee_detail">
                  {{ row.employee_detail.name }}<br>
                  {{ row.employee_detail.phone }}
                </span>
              </td>
              <td>
                {{ getTHPMinusBonus(row) | currency }}
              </td>
              <td align="center">
                <button class="badge badge-primary" @click="selectPayslip(row)" :disabled="isSelected(row)">
                  <i class="fa fa-mouse-pointer mr-2"></i>
                  {{ isSelected(row) ? 'Selected' : 'Select' }}
                </button>
              </td>
            </tr>
            <tr v-if="!config.rows.length">
              <td colspan="7" class="text-center">No payslip data found.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="d-flex justify-content-center align-items-center mt-2">
        <b-pagination
          v-if="config.total_page > 1"
          v-model="config.page"
          :total-rows="config.total_data"
          :per-page="config.per_page"
          @change="gotoPage"
          size="sm"
        ></b-pagination>
      </div>
      <div class="d-flex justify-content-between align-items-center">
        <button variant="secondary" class="btn-action text-muted" @click="close">
          <i class="fa fa-arrow-left mr-2"></i>
          Back
        </button>
        <b-button class="btn-sm" variant="info" @click="selectAllPayslips" :disabled="!selectedIds.length">
          <i class="fa fa-th-list mr-2"></i>
          Select All
        </b-button>
      </div>
      </b-card>
    </div>
  </b-modal>
</template>
<script>
import table from '@/utils/table.js'
import api from '@/utils/api.js'
export default {
  name: 'PayslipModal',
  props: {
    value: Boolean,
    selected: Array,
    modalId: {
      type: String,
      default: 'modalPayslip'
    },
    outcomePurposeId: {
      type: Number,
      default: null
    }
  },
  data() {
    return {
      config: {
        api: api.payslip,
        rows: [],
        total_data: 0,
        total_page: 1,
        per_page: 10,
        page: 1,
        orderby: "id",
        sort: "desc",
        search: {
          branch_id: this.$cookies.get('branchId'),
          exclude_outcome_payslip: 1,
          min_created_at: '2025-08-11' // agar payslip data lama tidak muncul, nanti sesuaikan jika di jual
        }
      },
      selectAll: false,
      selectedIds: [],
    }
  },
  watch: {
    selectedIds(val) {
      this.selectAll = val.length === this.config.rows.length && this.config.rows.length > 0;
    }
  },
  methods: {
    show() {
      this.config.page = 1;
      this.$bvModal.show(this.modalId);
      this.get();
    },
    close() {
      this.$bvModal.hide(this.modalId);
    },
    get() {
      // Jika outcomePurposeId == 7, tambahkan filter ke API
      if (this.outcomePurposeId == 7) { 
        this.config.search.has_monthly_bonus = 1;
      } else {
        delete this.config.search.has_monthly_bonus;
      }
      // Tambahkan outcome_purpose_id ke search
      this.config.search.outcome_purpose_id = this.outcomePurposeId;
      table.get(this.config);
    },
    gotoPage(page) {
      table.gotoPage(this.config, page);
    },
    getTHPMinusBonus(row) {
      // Untuk outcomePurposeId == 7, return amount Monthly Bonus
      if (this.outcomePurposeId == 7) {
        if (row.items && Array.isArray(row.items)) {
          const found = row.items.find(i => i.name === 'Monthly Bonus');
          if (found && found.amount) return parseFloat(found.amount);
        }
        return 0;
      }
      // Default
      let thp = parseFloat(row.take_home_pay) || 0;
      let bonus = 0;
      if (row.items && Array.isArray(row.items)) {
        const found = row.items.find(i => i.name === 'Monthly Bonus');
        if (found && found.amount) bonus = parseFloat(found.amount);
      }
      return thp - bonus;
    },
    selectPayslip(row) {
      this.$emit('select', row);
    },
    isSelected(row) {
      return this.selected && this.selected.find(r => r.id === row.id);
    },
    toggleSelectAll() {
      if (this.selectAll) {
        this.selectedIds = this.config.rows.map(row => row.id);
      } else {
        this.selectedIds = [];
      }
    },
    selectAllPayslips() {
      // Emit semua payslip yang terpilih
      const selectedPayslips = this.config.rows.filter(row => this.selectedIds.includes(row.id));
      selectedPayslips.forEach(row => this.selectPayslip(row));
    },
  },
}
</script>