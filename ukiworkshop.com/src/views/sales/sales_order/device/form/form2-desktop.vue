<template>
  <div class="form-so-2 form-so-desktop">
    <div class="form-so-cols">
      <!-- ==================== KOLOM KIRI : 25% ==================== -->
      <div class="form-so-col-left">

        <!-- DATE -->
        <div class="area-box form-so-area">
          <div class="form-so-row">
            <div class="form-so-group">
              <p class="form-so-input-title">Date</p>
              <input
                type="date"
                :value="models.date"
                @input="$emit('update:models', { ...models, date: $event.target.value })"
                required
              />
            </div>
          </div>
        </div>

        <!-- CUSTOMER INFORMATION -->
        <div class="area-box form-so-area">
          <div class="form-so-section-title">Customer Information</div>

          <div class="form-so-customer">
            <input type="hidden" :value="models.customer_id" />
            <button
              type="button"
              class="btn btn-default btn-sm w-100"
              @click="$emit('open-customer-modal')"
            >
              <i class="fa fa-search mr-2" /> Search Customer
            </button>
          </div>

          <!-- Customer detail display -->
          <div v-if="models.customer_detail && models.customer_detail.id" class="form-so-customer-detail mt-2">
            <p class="m-0"><b>Name</b> : {{ models.customer_detail.name }}</p>
            <p class="m-0" v-if="models.customer_detail.address">
              <b>Address</b> : {{ models.customer_detail.address }}
              <span v-if="models.customer_detail.city && models.customer_detail.province">
                {{ models.customer_detail.city.name }} {{ models.customer_detail.province.name }}
              </span>
            </p>
            <p class="m-0" v-if="models.customer_detail.phone"><b>Phone</b> : {{ models.customer_detail.phone }}</p>
          </div>

          <!-- Consignment Toggle (kondisional) -->
          <b-form-checkbox
            v-if="showConsignmentToggle"
            :checked="models.consignment"
            @change="toggleConsignment"
            switch
            size="sm"
            :disabled="isEdit"
          >
            Consignment
          </b-form-checkbox>

          <!-- Delivery Toggle -->
          <b-form-checkbox
            :checked="models.delivery"
            @change="toggleDelivery"
            switch
            size="sm"
          >
            List To Delivery Schedule
          </b-form-checkbox>

          <!-- Validation error customer -->
          <div v-if="errors && errors.has('customer_id')">
            <p class="text-danger text-center">{{ errors.first('customer_id') }}</p>
          </div>
        </div>

        <!-- CUSTOMER ORDER PART -->
        <div v-if="customerDeposits.length > 0" class="area-box form-so-area">
          <div class="form-so-section-title">Customer Order Part</div>
          <table class="table b-table table-striped">
            <thead>
              <tr>
                <th width="40%">Part</th>
                <th width="15%">Qty</th>
                <th width="15%">Price</th>
                <th width="20%">Available Stock</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in customerDeposits.flatMap(d => d.items)" :key="item.id">
                <td>
                  <div class="fw-700">{{ item.part_detail ? item.part_detail.code : '-' }}</div>
                  <div class="size12 text-gray-500">{{ item.part_detail ? item.part_detail.part_name : '-' }}</div>
                </td>
                <td>{{ item.qty }}</td>
                <td>{{ item.price | currency }}</td>
                <td>
                  <span
                    :class="{
                      'badge badge-success': item.available_stock === 'ready stock',
                      'badge badge-warning': item.available_stock === 'limited stock',
                      'badge badge-danger': item.available_stock === 'out of stock'
                    }"
                  >
                    {{ item.available_stock }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- OTHER INFORMATION -->
        <div class="area-box form-so-area">
          <div class="form-so-section-title">Other Information</div>

          <div class="form-so-group">
            <label class="form-so-input-title">Note</label>
            <textarea
              rows="7"
              class="form-control"
              :value="models.note"
              @input="$emit('update:models', { ...models, note: $event.target.value })"
            ></textarea>
          </div>

          <div class="form-so-group mt-2">
            <label class="form-so-input-title">Sales Man</label>
            <input
              type="text"
              required
              class="form-control"
              :value="models.pickup_by"
              @input="$emit('update:models', { ...models, pickup_by: $event.target.value })"
            />
          </div>
        </div>

      </div>

      <!-- ==================== KOLOM KANAN : 75% ==================== -->
      <div class="form-so-col-right">

        <!-- PART INFORMATION -->
        <div class="area-box form-so-area" style="box-shadow: 0 3px 10px var(--uki-focus, rgba(31,38,135,0.06));">
          <div class="form-so-section-title">Part Information</div>
          <table class="table b-table table-striped">
            <thead>
              <tr>
                <th class="text-left" width="25%">Part</th>
                <th class="text-right" width="10%">Qty</th>
                <th class="text-right" width="15%">Price</th>
                <th class="text-left" width="1%"></th>
                <th class="text-right" width="15%">Total</th>
                <th class="text-center" width="15%"></th>
              </tr>
            </thead>
            <tbody>
              <template v-if="models.items.length > 0">
                <tr v-for="(v, k) in models.items" :key="k">
                  <td>
                    <div class="form-group-border">
                      <div v-if="!v.part || !v.part.id" class="text-center">
                        <a
                          href="javascript:void(0)"
                          class="btn btn-transparent btn-sm text-brown"
                          @click="selectPart(k, null)"
                        >
                          <i class="fa fa-search mr-2" /> Search Part
                        </a>
                      </div>
                      <div v-else class="my-1 cursor-pointer" @click="selectPart(k, v.part)">
                        <p class="m-0 fw-700">{{ v.part.barcode }}</p>
                        <p class="m-0">{{ v.part.part_name }}</p>
                        <p class="m-0">Stock : {{ v.part.stock }}</p>
                      </div>
                    </div>
                  </td>
                  <td>
                    <input
                      type="number"
                      min="0"
                      class="form-control text-right"
                      :value="v.qty"
                      @input="
                        $emit('update:models', {
                          ...models,
                          items: models.items.map((item, idx) =>
                            idx === k ? { ...item, qty: Number($event.target.value) } : item
                          )
                        })
                      "
                      step="any"
                    />
                  </td>
                  <td align="right">{{ v.price | currency }}</td>
                  <td align="left">
                    <i
                      v-if="v.part && v.part.id"
                      class="fa fa-tags text-success ml-2"
                      style="cursor:pointer"
                      @click="openPriceHistory(v.part.id)"
                      title="History"
                    ></i>
                  </td>
                  <td align="right">{{ ((v.price * v.qty) - v.discount) | currency }}</td>
                  <td align="center">
                    <a
                      class="btn btn-success btn-sm my-1"
                      v-if="(k + 1) === models.items.length"
                      href="javascript:void(0)"
                      @click="addParts"
                    >
                      <i class="fa fa-plus"></i>
                    </a>
                    <a
                      class="btn btn-danger btn-sm my-1"
                      href="javascript:void(0)"
                      @click="removeItem(k)"
                    >
                      <i class="fa fa-trash"></i>
                    </a>
                  </td>
                </tr>
              </template>
              <tr v-else>
                <td colspan="6" align="center">
                  <a
                    href="javascript:void(0);"
                    @click="addParts"
                    class="btn btn-success btn-sm"
                  >
                    <i class="fa fa-plus mr-2"></i> Part
                  </a>
                </td>
              </tr>
            </tbody>
          </table>

          <b-button
            v-if="models.items.length > 0 && models.consignment"
            variant="secondary"
            class="mb-2"
            @click="duplicatePartsToNotes"
          >
            <i class="fa fa-copy mr-1"></i> Copy All Parts to Notes
          </b-button>
        </div>

        <!-- GRAND TOTAL -->
        <div v-if="models.grand_total" class="area-box form-so-area form-so-area-grand-total" style="background: var(--uki-brand);">
          <div class="form-so-grand-total-row">
            <span class="form-so-grand-total-label">Grand Total</span>
            <span class="form-so-grand-total-value">{{ models.grand_total | currency }}</span>
          </div>
        </div>

      </div>
    </div>
  </div>
</template>

<script>
import formSalesOrder2 from './form2-mixin.js';

export default {
  name: 'FormSalesOrderDesktop',
  mixins: [formSalesOrder2],
  props: {
    models: {
      type: Object,
      required: true
    },
    isEdit: {
      type: Boolean,
      default: false
    },
    showConsignmentToggle: {
      type: Boolean,
      default: false
    },
    customerDeposits: {
      type: Array,
      default: () => []
    },
    partNotes: {
      type: Array,
      default: () => []
    },
    errors: {
      type: Object,
      default: () => ({})
    }
  },
  computed: {},
  methods: {}
};
</script>

<style scoped>
.form-so-desktop {
  /* knob lokal desktop */
}

.form-so-desktop .form-so-cols {
  display: flex;
  flex-direction: row;
  gap: 12px;
  width: 100%;
}

.form-so-desktop .form-so-col-left {
  width: 25%;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.form-so-desktop .form-so-col-right {
  width: 75%;
  min-width: 0;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.form-so-desktop .form-so-area {
  padding: 12px 14px;
  box-sizing: border-box;
}

.form-so-desktop .form-so-row {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.form-so-desktop .form-so-group {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.form-so-desktop .form-so-input-title {
  font-size: 13px;
  font-weight: 600;
  color: #555;
  margin: 0;
}

.form-so-desktop .form-so-section-title {
  font-size: 16px;
  font-weight: 700;
  margin-bottom: 12px;
  padding-bottom: 6px;
  border-bottom: 2px solid var(--uki-brand, rgba(185, 77, 31, 0.8));
}

.form-so-desktop .form-so-customer {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-so-desktop .form-so-customer-detail {
  font-size: 14px;
}

.form-so-desktop .form-so-area-grand-total {
  flex: 0 0 auto;
  flex-shrink: 0;
  min-height: 0;
  color: #ffffff;
  padding: 12px 14px;
}

.form-so-desktop .form-so-grand-total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 16px;
  font-weight: 600;
  color: #ffffff;
  gap: 10px;
}

.form-so-desktop .form-so-grand-total-value {
  font-size: 20px;
  font-weight: 700;
  white-space: nowrap;
  text-align: right;
}
</style>
