<template>
  <div class="animated fadeIn">
    <b-card class="dashboard-card">
      <div class="dashboard-row-custom">
        <!-- Col 1: Profile Picture -->
        <div class="dashboard-col-custom dashboard-col1-custom">
          <div class="dashboard-profile">
            <div class="img-profile-wrapper">
              <!-- <img :src="getProfilePhoto(user)" class="img-profile"/> -->
              <img
                :src="profilePhotoSrc"
                class="img-profile"
                @error="onProfilePhotoError"
              />
              <div class="img-profile-caption">
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h5 class="text-name">{{ capitalizeName(user.name) }}</h5>
                    <p class="text-role">{{ user.role.name }}</p>
                  </div>
                  <div class="mr-2" style="width: 80px; min-width: 60px;">
                    <apexchart type="radialBar" :options="chart_score.chartOptions" :series="chart_score.series" height="120"></apexchart>
                  </div>
                </div>
                <div class="d-flex justify-content-center">
                  <div class="box-icon">
                    <i class="fa fa-star text-warning"></i>
                    <p style="font-size: 12px;">Performance</p>
                    <h3>{{productivity}}%</h3>
                  </div>
                  <div class="box-icon">
                    <i class="fa fa-clock-o text-success"></i>
                    <p style="font-size: 12px;">Attendance</p>
                    <h3>{{attendance}}%</h3>
                  </div>
                  <div class="box-icon">
                    <i class="fa fa-snowflake-o text-info"></i>
                    <p style="font-size: 12px;">Cleanliness</p>
                    <h3>{{ cleanliness }}%</h3>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Col 2: Chart Score & Cards List -->
        <div class="dashboard-col-custom dashboard-col2-custom">
          <div class="dashboard-col2-container d-flex flex-column" style="height: 521px;">
            <!-- Chart Score -->
            <div class="dashboard-col2-chart mb-2 glass" style="flex: 0 0 40%; min-height: 0;">
              <apexchart
                type="radialBar"
                :options="chart_achievements.chartOptions"
                :series="chart_achievements.series"
                height="230"
              ></apexchart>
            </div>
            <!-- Cards List & Battery Bar -->
            <div class="dashboard-cards-list-row d-flex flex-row h-100" style="width: 100%;">
              <!-- Cards List (70%) -->
              <div class="dashboard-cards-list d-flex flex-column justify-content-start glass" style="width: 80%;">
                <div class="justify-content-start pl-2 mt-2">
                  <strong>Your Noble Work</strong>
                  <div class="dashboard-cards-subtitle">
                    Do what needs to be <strong style="font-size: 10px;">done</strong>, and <strong style="font-size: 10px;">don't</strong> put it off.<br>
                    We never <strong style="font-size: 10px;">know</strong> what will <strong style="font-size: 10px;">happen</strong> next.
                  </div>
                </div>
                <div
                  v-for="(v, k) in cards"
                  :key="k"
                  class="box-list"
                  :class="{ 'mb-2': k !== cards.length - 1 }"
                  style="width: 100%; min-height: 70px;"
                >
                  <div class="d-flex align-items-end">
                    <i :class="'fa icon-box-list mr-2 mb-2 ' + v.icon"></i>
                    <span class="number-box-list" :class="v.size || ''">
                      <template v-if="v.size === 'sm' && v.value && v.value.includes('/')">
                        {{ v.value.split('/')[0].trim() }} /<br>
                        {{ v.value.split('/')[1].trim() }}
                      </template>
                      <template v-else>
                        {{ v.value }}
                      </template>
                    </span>
                  </div>
                  <p class="text-box-list mt-1">{{ v.name }}</p>
                </div>
              </div>
              <!-- Battery Bar -->
              <div class="dashboard-cards-placeholder glass" style="width: 20%; display: flex; align-items: flex-end; justify-content: center;">
                <div class="battery-bar-vertical">
                  <div
                    class="battery-bar-fill"
                    :style="{ height: batteryBar + '%', background: batteryBarGradient }"
                  ></div>
                  <div class="battery-bar-label">{{ batteryBar }} %</div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Col 3: Personal Task -->
        <div class="dashboard-col-custom dashboard-col3-custom">
          <div class="dashboard-task-inner" style="height: 521px; display: flex; flex-direction: column;">
            <TaskPersonal/>
          </div>
        </div>
      </div>
      <div class="dashboard-row-charts">
        <!-- Kolom 1: Unit Entry -->
        <div class="dashboard-col-custom dashboard-col-unit-entry">
          <div class="unit-entry-box">
            <div class="unit-entry-card glass">
              <div class="unit-entry-label">Entry Today</div>
              <div class="unit-entry-value">{{ unitEntrySummary.today }}</div>
            </div>
            <div class="unit-entry-card glass">
              <div class="unit-entry-avg-row">
                <span class="unit-entry-avg-label">Average Day</span>
                <span class="unit-entry-avg-value">{{ unitEntrySummary.avg_day }}</span>
              </div>
            </div>
            <div class="unit-entry-card glass">
              <div class="unit-entry-avg-row">
                <span class="unit-entry-avg-label">Average Week</span>
                <span class="unit-entry-avg-value">{{ unitEntrySummary.avg_week }}</span>
              </div>
            </div>
            <div class="unit-entry-card glass">
              <div class="unit-entry-avg-row">
                <span class="unit-entry-avg-label">Average Month</span>
                <span class="unit-entry-avg-value">{{ unitEntrySummary.avg_month }}</span>
              </div>
            </div>
          </div>
        </div>
        <!-- Kolom 2: Chart -->
        <div class="dashboard-col-custom dashboard-col-charts">
          <div class="glass p-3 h-100">
            <div class="d-flex mb-2 justify-content-between align-items-center">
              <div>
                <button
                  class="btn btn-sm mb-2 ml-2"
                  :class="chart_selected == 'unit' ? 'btn-primary' : 'btn-light'"
                  @click="chart_selected = 'unit'"
                  type="button"
                >
                  <!-- <i class="fa fa-car"></i> -->
                  <i :class="user.branch_id == 4 ? 'fa fa-shopping-cart' : 'fa fa-car'"></i>
                  {{ user.branch_id == 4 ? 'Sales Order' : 'Unit' }}
                </button>
                <button 
                  class="btn btn-sm mb-2"
                  :class="chart_selected == 'revenue' ? 'btn-primary' : 'btn-light'"
                  @click="chart_selected = 'revenue'"
                  type="button"
                >
                  <i class="fa fa-money"></i>
                  Revenue
                </button>
              </div>
              <div>
              <button class="btn-sm mr-4" variant="outline-light" style="border: none; color: var(--uki-text-body, rgba(185, 77, 31, 0.8));"
                @click="prevChartYear"
                :disabled="selectedChartYear <= 2022">
                <i class="fa fa-chevron-left"></i>
              </button>
              <span class="text-muted" style="font-weight:bold;">
                {{ selectedChartYear }}
              </span>
              <button class="btn-sm ml-4" variant="outline-light" style="border: none; color: var(--uki-text-body, rgba(185, 77, 31, 0.8));"
                @click="nextChartYear"
                :disabled="selectedChartYear >= new Date().getFullYear()">
                <i class="fa fa-chevron-right"></i>
              </button>
              </div>
            </div>
            <div class="chart" v-if="chart_selected === 'revenue'">
              <apexchart type="line" height="288" ref="revenue_chart" :options="revenue_chart.chartOptions" :series="revenue_chart.series"></apexchart>
            </div>
            <div class="chart" v-if="chart_selected === 'unit'">
              <apexchart type="line" height="290" ref="unit_chart" :options="unit_chart.chartOptions" :series="unit_chart.series"></apexchart>
            </div>
          </div>
        </div>
        <!-- Kolom 3: Top 10 Customers -->
        <div class="dashboard-col-custom dashboard-col-charts">
          <div class="glass p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <h5 style="font-size: 20px; margin:0; color: rgb(85, 85, 85);"><strong>Top 10 Customers</strong></h5>
              <div class="d-flex align-items-center">
                <button class="btn-sm mr-2" variant="outline-light" style="border: none; color: var(--uki-text-body, rgba(185, 77, 31, 0.8));" @click="prevMonth" :disabled="isPrevDisabled">
                  <i class="fa fa-chevron-left"></i>
                </button>
                <span class="text-muted" style="font-weight:bold;">{{ monthName(selectedMonth) }} {{ selectedYear }}</span>
                <button class="btn-sm ml-2" variant="outline-light" style="border: none; color: var(--uki-text-body, rgba(185, 77, 31, 0.8));" @click="nextMonth" :disabled="isNextDisabled">
                  <i class="fa fa-chevron-right"></i>
                </button>
              </div>
            </div>
            <!-- Button Freq & Amount di bawah judul -->
            <div class="d-flex align-items-center mb-3">
              <button
                class="btn btn-sm"
                :class="topCustomerMode === 'freq' ? 'btn-primary' : 'btn-light'"
                style="font-size: 12px; padding: 2px 12px;"
                @click="setTopCustomerMode('freq')"
              >Freq</button>
              <button
                class="btn btn-sm ml-2"
                :class="topCustomerMode === 'amount' ? 'btn-primary' : 'btn-light'"
                style="font-size: 12px; padding: 2px 12px;"
                @click="setTopCustomerMode('amount')"
                >Amount</button>
            </div>
            <div v-if="topCustomers.length === 0" class="mt-2 text-muted">No Available Data</div>
            <div v-else class="top10-scroll">
              <div v-for="(cust, idx) in topCustomers" :key="cust.customer_id" class="d-flex align-items-center mb-2 justify-content-between">
                <!-- Kiri: No, Nama, Tipe -->
                <div class="d-flex align-items-center">
                  <span class="text-muted mr-2" style="font-weight:bold;">{{ idx+1 }}.</span>
                  <div class="d-flex flex-column" style="position:relative;">
                    <strong class="no-container" style="position:relative;">
                      {{ cust.name }}
                      <span
                        v-if="cust.creditLimitWarning"
                        class="icon-credit-warning"
                        title="Credit limit exceeded"
                      >
                        <i class="fa fa-exclamation-circle text-danger"></i>
                      </span>
                    </strong>
                    <span class="text-muted" style="font-size:11px;">{{ cust.customer_type_name }}</span>
                  </div>
                </div>
                <!-- Kanan: Frekuensi & Arrow -->
                <div class="d-flex align-items-center">
                  <span class="mr-2" style="font-weight:bold; font-size:10px;">
                    <template v-if="topCustomerMode === 'freq'">
                      {{ cust.freq }}x
                    </template>
                    <template v-else>
                      {{ formatShortAmount(cust.total) }}
                    </template>
                  </span>
                  <span class="mr-4">
                    <i v-if="cust.trend === 'up'" class="fa fa-arrow-up" style="color:green; font-size: 1.5rem;"></i>
                    <i v-else-if="cust.trend === 'down'" class="fa fa-arrow-down" style="color:red; font-size: 1.5rem;"></i>
                    <i v-else class="fa fa-minus" style="color:orange; font-size: 1.5rem;"></i>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Customer Map (khusus branch 4) -->
      <div
        v-if="user.branch_id == 4"
        class="dashboard-row-customer-map"
        style="margin-top: 15px; margin-bottom: 15px;"
      >
        <div class="glass p-3 h-100" style="width:100%;">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 style="font-size: 18px; color: rgb(85, 85, 85); margin-bottom:0;">
              <strong>Customer Map</strong>
            </h5>
            <div class="d-flex align-items-center">
              <span class="text-muted mr-2">{{ customerMapPoints.length }} Points</span>
              <button
                class="btn btn-sm btn-light"
                @click="fitCustomerMap"
                type="button"
              >
                <i class="fa fa-map-o"></i> Fit Points
              </button>
            </div>
          </div>
          <div v-if="customerMapLoading" class="text-center py-4">Loading...</div>
          <div v-else-if="customerMapPoints.length === 0" class="text-center py-4 text-muted">No Available Data</div>
          <div v-else id="customer-map" style="height:420px; width:100%;"></div>
        </div>
      </div>
      <!-- Popular Times Chart -->
      <div class="dashboard-row-popular-times" style="margin-top: 15px;">
        <div class="glass p-3 h-100" style="width:100%;">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 style="font-size: 18px; color: rgb(85, 85, 85); margin-bottom:0;"><strong>Popular Times</strong></h5>
            <div>
              <button
                class="btn btn-sm mb-2 ml-2"
                :class="popularTimesMode === 'hour' ? 'btn-primary' : 'btn-light'"
                @click="handlePopularTimesMode('hour')"
                type="button"
              >
                <i class="fa fa-clock-o"></i>
                Hour
              </button>
              <button
                class="btn btn-sm mb-2"
                :class="popularTimesMode === 'day' ? 'btn-primary' : 'btn-light'"
                @click="handlePopularTimesMode('day')"
                type="button"
              >
                <i class="fa fa-calendar"></i>
                Day
              </button>
              <button
                class="btn btn-sm mb-2"
                :class="popularTimesMode === 'week' ? 'btn-primary' : 'btn-light'"
                @click="handlePopularTimesMode('week')"
                type="button"
              >
                <i class="fa fa-calendar-week"></i>
                Week
              </button>
              <button
                class="btn btn-sm mb-2"
                :class="popularTimesMode === 'heatmap' ? 'btn-primary' : 'btn-light'"
                @click="handlePopularTimesMode('heatmap')"
                type="button"
              >
                <i class="fa fa-th"></i>
                Heatmap
              </button>
            </div>
          </div>
          <div v-if="popularTimesLoading" class="text-center py-4">Loading...</div>
          <apexchart
            v-else-if="popularTimesMode==='heatmap'"
            type="heatmap"
            height="320"
            :options="popularTimesHeatmapOptions"
            :series="popularTimesHeatmapSeries"
          />
          <apexchart
            v-else
            type="bar"
            height="300"
            :options="popularTimesChartOptions"
            :series="popularTimesChartSeries"
          />
        </div>
      </div>
      <brow>
        <TaskEvent/>
      </brow>
      <!-- customer order parts -->
      <div class="dashboard-row-parts-receivables" style="margin-top: 15px; margin-bottom: 15px;">
        <!-- Kolom kiri: Customer Order Parts -->
        <div class="dashboard-col-custom dashboard-col-parts">
           <div class="glass p-3 h-100 customer-order-parts-box">
            <h5 style="font-size: 20px; margin-bottom: 10px; color: rgb(85, 85, 85);"><strong>Customer Order Parts</strong></h5>
            <div class="customer-order-scroll">
              <table class="table b-table table-striped">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Part</th>
                    <th>Qty</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(row, idx) in unusedOrderParts" :key="idx" style="font-size: 12px;">
                    <td>{{ row.date | formatDate }}</td>
                    <td>
                      <span>{{ row.customer_name }}</span><br>
                      <span class="text-muted" style="font-size:12px;">{{ row.customer_phone }}</span>
                    </td>
                    <td>
                      <span>{{ row.part_code }}</span><br>
                      <span class="text-muted" style="font-size:12px;">{{ row.part_name }}</span><br>
                      <span
                        :class="{
                          'text-danger': row.available_stock === 'out of stock',
                          'text-warning': row.available_stock === 'limited stock',
                          'text-success': row.available_stock === 'ready stock'
                        }"
                        style="font-size:11px;"
                      >
                        {{ row.available_stock }}
                      </span>
                    </td>
                    <td align="center">{{ row.qty | decimalCurrency }}</td>
                  </tr>
                  <tr v-if="unusedOrderParts.length === 0">
                    <td colspan="4" class="text-muted text-center">No Available Data</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="dashboard-col-custom dashboard-col-parts">
          <div class="glass p-3 h-100 customer-order-parts-box">
            <h5 style="font-size: 20px; margin-bottom: 10px; color: rgb(85, 85, 85);"><strong>Outstanding Purchase Order</strong></h5>
            <div class="customer-order-scroll">
              <table class="table b-table table-striped">
                <thead>
                  <tr>
                    <th style="width: 8%;">Date</th>
                    <th style="width: 10%;">PO Number</th>
                    <th style="width: 35%;">Supplier</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="po in eligiblePOs" :key="po.id" style="font-size: 12px;">
                    <td>{{ po.date | formatDate }}</td>
                    <td>
                      <a :href="`#/purchase-order/view/${po.id}`" target="_blank" style="color: var(--uki-brand-solid, #bb3e08); text-decoration: underline;">
                        {{ po.no }}
                      </a>
                    </td>
                    <td>
                      <!-- {{ po.supplier && po.supplier.account_name ? po.supplier.account_name : '-' }} -->
                      {{ po.supplier.name }}
                    </td>
                  </tr>
                  <tr v-if="eligiblePOs.length === 0">
                    <td colspan="3" class="text-center text-muted">No Available Data</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <!-- Kolom kanan: Customer Receivables -->
        <div class="dashboard-col-custom dashboard-col-receivables" style="width:45%;">
          <div class="glass p-3 h-100 customer-receivables-box">
            <h5 style="font-size: 20px; margin-bottom: 10px; color: rgb(85, 85, 85);"><strong>Customer Receivables</strong></h5>
            <div class="customer-receivables-scroll">
              <table class="table b-table table-striped">
                <thead>
                  <tr>
                    <th>Type</th>
                    <th>Customer</th>
                    <th>Facture</th>
                    <th class="text-right">Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(row, idx) in sortedCustomerReceivables" :key="idx" style="font-size: 12px;">
                    <td>{{ row.type }}</td>
                    <td>
                      <span style="position:relative;">
                        {{ row.customer_name }}
                        <span
                          v-if="row.credit_limit_warning"
                          class="icon-credit-warning-ar"
                          title="Credit limit exceeded"
                          style="position: relative;"
                        >
                          <i class="fa fa-exclamation-circle text-danger"></i>
                        </span>
                      </span>
                    </td>
                    <td align="center">{{ row.facture_count }}</td>
                    <td align="right">{{ row.amount | currency }}</td>
                  </tr>
                  <tr v-if="customerReceivables.length === 0">
                    <td colspan="4" class="text-muted text-center">No Available Data</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <!-- Pie Chart Customer Type -->
      <div class="dashboard-row-pie" style="margin-top:10px;">
        <!-- Kolom kiri: Pie Chart -->
        <div class="dashboard-col-pie" style="width:45%; min-width:260px;">
          <div class="glass p-3 h-100" style="display:flex;flex-direction:column;justify-content:stretch;">
            <div class="d-flex justify-content-between align-items-center mb-2 pie-option-row">
              <div style="font-size: 20px; font-weight: bold; color: rgb(85, 85, 85);">
                Entry by
                  <select v-model="pieOption" @change="handlePieOptionChange" class="pie-select form-control form-control-sm d-inline-block ml-2" style="width: 140px; display:inline-block;">
                    <option value="customer_type">Customer Type</option>
                    <option value="manufacturer">Manufacturer</option>
                  </select>
              </div>
              <div class="pie-range-group" style="display: flex; gap: 8px;">
                <div v-if="selectedBrandId" class="mt-2">
                  <button class="btn-action text-muted" @click="resetBrandLegend">
                    <i class="fa fa-refresh"></i>
                  </button>
                </div>
                <select v-model="pieMonth" @change="handlePieMonthChange" class="pie-range form-control form-control-sm" style="width: 70px;">
                  <option v-for="(m, idx) in monthNames" :key="idx" :value="idx+1">{{ m }}</option>
                </select>
                <select v-model="pieYear" @change="handlePieYearChange" class="pie-range form-control form-control-sm" style="width: 70px;">
                  <option v-for="y in yearOptions" :key="y" :value="y">{{ y }}</option>
                </select>
              </div>
            </div>
            <!-- Tombol WO/SO di bawah judul -->
            <div class="mb-2 mt-2" style="display: flex; gap: 2px;" v-if="pieOption === 'customer_type'">
              <button
                class="btn btn-sm"
                :class="pieType === 'wo' ? 'btn-primary' : 'btn-light'"
                @click="handlePieType('wo')"
              >Work Order</button>
              <button
                class="btn btn-sm"
                :class="pieType === 'so' ? 'btn-primary' : 'btn-light'"
                @click="handlePieType('so')"
              >Sales Order</button>
            </div>
            <div style="display: flex; align-items: center; margin-top: 15px;">
              <!-- Pie Chart -->
              <div v-if="pieLoading" class="text-center" style="padding:40px;">Loading...</div>
              <div v-else style="display: flex; align-items: center; justify-content: left; min-width: 220px;">
                <apexchart
                  width="300"
                  type="pie"
                  :options="pieChartOptions"
                  :series="pieSeries"
                />
              </div>
              <!-- Legend -->
              <div class="pie-legend" style="min-width: 180px; margin-left: 40px; max-height: 250px; overflow-y: auto;">
                <div
                  v-for="(item, idx) in pieData.filter(d => d.count > 0)"
                  :key="item.id"
                  :class="[
                    // Hanya bisa di-klik jika manufacturer dan belum breakdown model
                    pieOption === 'manufacturer' && !selectedBrandId ? 'legend-btn' : '',
                    selectedBrandId === item.id ? 'fw-700 text-primary' : ''
                  ]"
                  style="display: flex; align-items: center; margin-bottom: 10px;"
                  @click="pieOption === 'manufacturer' && !selectedBrandId ? handleBrandLegendClick(item) : null"
                  tabindex="0"
                  :role="pieOption === 'manufacturer' && !selectedBrandId ? 'button' : undefined"
                >
                <span
                  :style="{
                    background: pieChartOptions.colors ? pieChartOptions.colors[idx] : '#ccc',
                    width: '16px',
                    height: '16px',
                    display: 'inline-block',
                    borderRadius: '50%',
                    marginRight: '10px'
                  }"
                ></span>
                <span style="font-size: 12px;">
                  {{ item.name }} ({{ item.count }})<br>
                  <span v-if="item.percentage > 0">{{ item.percentage }}%</span>
                </span>
              </div>
            </div>
            </div>
          </div>
        </div>
        <!-- Kolom kanan: Table -->
        <div class="dashboard-col-pie-detail" style="width:55%; min-width:220px;">
          <div class="glass p-3 h-100" style="display:flex;flex-direction:column;">
            <h5 style="font-size: 18px; margin-bottom: 10px; color: rgb(85, 85, 85);"><strong>Chart Details</strong></h5>
              <div class="pie-detail-scroll">
              <table class="table b-table table-striped" style="font-size:13px;">
                <thead>
                  <tr>
                    <th>
                      {{ pieOption === 'manufacturer'
                        ? (selectedBrandId ? 'Model' : 'Manufacturer')
                        : 'Type'
                      }}
                    </th>
                    <th>Amount</th>
                    <th>%</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="d in sortedPieData.filter(x => x.count > 0)" :key="d.id">
                    <td>{{ d.name }}</td>
                    <td>{{ d.count }}</td>
                    <td>{{ d.percentage }}%</td>
                  </tr>
                  <tr v-if="sortedPieData.filter(x => x.count > 0).length === 0">
                    <td colspan="3" class="text-center text-muted">No Data</td>
                  </tr>
                </tbody>
              </table>
              </div>
          </div>
        </div>
      </div>
    </b-card>
  </div>
</template>
<style>
  .dashboard-card{
    background: rgba(255,255,255,0.4) !important;
  }
  .legend-btn {
    cursor: pointer;
    background: #fff;
    border: 1px solid var(--uki-brand, rgba(185, 77, 31, 0.8));
    border-radius: 10px;
    padding: 6px 10px;
    transition: background 0.2s, border 0.2s;
    box-shadow: 0 2px 8px 0 rgba(31,38,135,0.07);
  }
  .legend-btn:hover, .legend-btn:focus {
    background: var(--uki-brand, rgba(185, 77, 31, 0.8));
    color: var(--uki-on-brand, #ffe5d0);
    border-color: var(--uki-brand, rgba(185, 77, 31, 0.8));
  }
  .cursor-pointer {
    cursor: pointer;
  }
  .box-cover{
    /* border: 2px solid #a74012;
    border-radius: 20px; */
    padding: 1rem;
  }
  .img-profile{
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 8px 32px 0 rgba(31,38,135,0.10);
    width: 322px;
    height: 521px;
    border-radius: 18px;
    object-fit: cover;
  }
  .box-icon{
    text-align:center;
    margin: 0 20px;
    /* width: 25%; */
  }
  .box-icon .fa{
    font-size: 1.5rem;
    margin-bottom: 5px;
  }
  .box-icon p,
  .text-card-list{
    color: rgb(70, 70, 70);
    margin-bottom: 10px;
  }
  .box-icon h3{
    /* font-weight: bold; */
    font-size: 20px;
    color: rgb(230, 230, 230);
  }
  .fs-1rem{
    font-size: 1rem;;
  }
  .text-name{
    margin-top: 10px;
    margin-bottom: 0px;
    margin-left: 10px;
    font-size: 1.2rem;
    font-weight: bold;
    /* color: var(--uki-brand, rgba(185, 77, 31, 0.8)) */
    color: rgb(85, 85, 85);
  }
  .text-role{
    margin-left: 10px;
    font-size: .8rem;
    /* color: #464646; */
    color: rgb(230, 230, 230);
  }
  .dashboard-col2-container {
    /* height: 521px; */
    min-height: 521px;
    max-height: 521px;
    /* overflow: auto; Tambahkan ini */
    display: flex;
    flex-direction: column;
  }
  .dashboard-col2-chart {
    flex: 0 0 35%;
    min-height: 0;
    display: flex;
    align-items: flex-start;
    justify-content: center;
  }
  .dashboard-cards-list {
    flex: 1 1 65%;
    min-height: 0;
    width: 70%;
    /* width: 70%; */
    justify-content: flex-end;
  }
  .dashboard-cards-placeholder {
    min-height: 70px;
    margin-left: 10px;
    display: flex;
    align-items: stretch;
    justify-content: center;
    /* height: 100%; */
  }
  .box-list {
    display: flex;
    flex-direction: column;
    align-items: flex-start;      /* rata kiri */
    justify-content: flex-end;    /* rata bawah */
    border-radius: 18px;
    padding: .1rem 1rem;
    margin-bottom: 0.5rem;
    /* height: 75px;
    width: 157px; */
    min-height: 75px;
    width: 100%;
  }
  .number-box-list{
    font-size: 30px;
    font-weight: 600;
    margin: 0;
    color: rgb(85, 85, 85);
  }

  .number-box-list.sm{
    font-size: 18px;
  }

  .text-box-list {
    font-size: 10px;
    font-weight: 600;
    margin: 0;
    text-align: left;             /* rata kiri */
  }
  .icon-box-list{
    font-size: 13px;
    font-weight: 600;
    color: var(--uki-text-body, rgba(185, 77, 31, 0.8));
  }
  
  .date-time {
    font-size: 18px;
    text-align: center;
    margin-top: 10px;
  }
  .date-time span {
    display: block;
  }
  .display-table {
    color: var(--uki-text-body, var(--uki-brand, rgba(185, 77, 31, 0.8)));
  }
  .slide-taskpersonal-enter-active,
  .slide-taskpersonal-leave-active {
    transition: transform 0.25s cubic-bezier(.4,0,.2,1), opacity 0.2s;
  }
  .slide-taskpersonal-enter,
  .slide-taskpersonal-leave-to {
    transform: translateX(100%);
    opacity: 0;
  }
  .slide-taskpersonal-enter-to,
  .slide-taskpersonal-leave {
    transform: translateX(0);
    opacity: 1;
  }
  .btn-toggle-taskpersonal {
    border-radius: 50%;
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: 0 2px 8px 0 rgba(31,38,135,0.10);
    background: rgba(255,255,255,0.18);
    border: 1px solid rgba(255,255,255,0.25);
    color: var(--uki-text-strong, var(--uki-brand-solid, #bb3e08));
    transition: background 0.2s, color 0.2s;
  }
  .btn-toggle-taskpersonal:hover {
    background: var(--uki-brand-solid, #bb3e08);
    color: var(--uki-on-brand, #ffe5d0);
  }
  .main-col-resize-enter-active,
  .main-col-resize-leave-active {
    transition: width 0.3s cubic-bezier(.4,0,.2,1);
  }
  .main-col-resize-enter,
  .main-col-resize-leave-to {
    width: 100%;
  }
  .main-col-resize-enter-to,
  .main-col-resize-leave {
    width: 75%;
  }
  .sheet-toggle-text {
    writing-mode: vertical-rl;
    transform: rotate(0deg);
    font-size: 12px;
    font-style: bold;
    color: var(--uki-text-accent, var(--uki-brand-solid, #bb3e08));
    font-weight: 600;
    letter-spacing: 1px;
    cursor: pointer;
    user-select: none;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,0.18);
    border-radius: 0px 8px 0px 8px;
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow: 0 6px 10px 0 rgba(31,38,135,0.10);
  }
  .sheet-toggle-text:hover {
    background: rgba(255,255,255,0.35);
    color: var(--uki-text-accent, var(--uki-brand-solid, #bb3e08)) !important;
    box-shadow: 0 2px 8px 0 rgba(31,38,135,0.10);
    transform: translateX(3px);
  }
  .sheet-toggle-text.active {
    background: var(--uki-brand, rgba(185, 77, 31, 0.8));
    color: var(--uki-on-brand, #ffe5d0);
    /* border-color: var(--uki-brand, rgba(185, 77, 31, 0.8)); */
    box-shadow: 0 2px 24px 0 rgba(31,38,135,0.22);
  }
  .sheet-toggle-text.active:hover {
    background: var(--uki-brand, rgba(185, 77, 31, 0.8));
    color: #fff !important;
    box-shadow: 0 2px 8px 0 rgba(31,38,135,0.10);
    transform: translateX(3px);
  }

  /* test styling */
  .img-profile-wrapper {
    position: relative;
    display: inline-block;
  }
  .img-profile-caption {
    position: absolute;
    left: 0;
    bottom: 0;
    width: 100%;
    height: 199px;
    box-sizing: border-box;
    border-bottom-left-radius: 18px;
    border-bottom-right-radius: 18px;
    /* border-top-left-radius: 18px;
    border-top-right-radius: 18px; */
    /* Glassmorphism effect */
    background: linear-gradient(
      to bottom,
      rgba(255, 255, 255, 0) 0%,
      rgba(223, 223, 223, 0.18) 20%,
      rgba(191, 191, 191, 0.35) 60%,
      rgba(112, 112, 112, 0.65) 100%
    );
  }
  .dashboard-row-custom {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    gap: 1vw;
    padding: 0 0vw;
    width: 100%;
    box-sizing: border-box;
  }
  .dashboard-col-custom {
    display: flex;
    flex-direction: column;
  }
  /* .dashboard-col1-custom {
    width: 40%;
    min-width: 220px;
  } */
  .dashboard-col2-custom {
    width: 30%;
    min-width: 260px;
  }
  .dashboard-col3-custom {
    width: 50%;
    min-width: 220px;
  }
  .dashboard-row-charts {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    gap: 15px;
    margin-top: 15px;
    margin-bottom: 16px;
    width: 100%;
    box-sizing: border-box;
    height: 380px;
  }
  .dashboard-col-unit-entry {
    width: 16.6%; /* 1/6 dari row */
    height: 100%;
    min-width: 120px;
    display: flex;
    flex-direction: column;
    justify-content: stretch;
  }
  .dashboard-col-charts:first-child {
    width: 50%;
  }
  .dashboard-col-charts:last-child {
    width: 33.3%;
  }
  .dashboard-col-charts {
    height: 100%;
    width: 49%;
    min-width: 260px;
    display: flex;
    flex-direction: column;
    justify-content: stretch;
  }
  .dashboard-col-charts > .glass {
    height: 100%; /* Card glass juga mengisi penuh */
  }

  .dashboard-cards-subtitle {
    font-size: 0.45rem;
    color: rgb(85, 85, 85);
    margin-bottom: 0px;
    margin-top: 2px;
    line-height: 1.5;
  }
  .battery-bar-vertical {
    width: 90%;
    height: 95%;
    margin: 8px 8px;
    border-radius: 10px;
    background: #e0e0e0;
    box-shadow: 0 2px 8px rgba(31,38,135,0.10);
    position: relative;
    display: flex;
    flex-direction: column-reverse;
    align-items: center;
    justify-content: flex-start;
    overflow: hidden;
  }
  .battery-bar-fill {
    width: 100%;
    border-radius: 0 0 12px 12px;
    transition: height 0.6s cubic-bezier(.4,0,.2,1);
  }
  .battery-bar-label {
    position: absolute;
    top: 8px;
    left: 0;
    width: 100%;
    text-align: center;
    font-size: 0.5rem;
    font-weight: bold;
    color: rgb(51, 94, 46);
    text-shadow: 0 1px 4px #fff, 0 1px 8px #fff;
    letter-spacing: 1px;
    pointer-events: none;
  }

  .top10-scroll {
    max-height: 280px; /* atau sesuai kebutuhan */
    overflow-y: auto;
    padding-right: 1px;
  }

  .dashboard-row-parts-receivables {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    gap: 1vw;
    width: 100%;
    box-sizing: border-box;
    min-height: 380px;
    height: 380px;
  }
  .dashboard-col-parts {
    height: 100%;
    width: 35%;
    min-width: 260px;
    display: flex;
    flex-direction: column;
    justify-content: stretch;
  }
  .dashboard-col-parts > .glass {
    height: 100%; /* Card glass juga mengisi penuh */
  }

  .dashboard-row-pie {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    gap: 1vw;
    width: 100%;
    box-sizing: border-box;
    min-height: 380px;
    height: 380px;
  }
  .dashboard-col-pie {
    height: 100%;
    width: 35%;
    min-width: 260px;
    display: flex;
    flex-direction: column;
    justify-content: stretch;
  }
  .dashboard-col-pie > .glass {
    height: 100%; /* Card glass juga mengisi penuh */
  }

  .dashboard-col-pie-detail {
    height: 100%;
    width: 35%;
    min-width: 260px;
    display: flex;
    flex-direction: column;
    justify-content: stretch;
  }
  .dashboard-col-pie-detail > .glass {
    height: 100%; /* Card glass juga mengisi penuh */
  }

  .customer-order-parts-box {
    height: 380px;
    display: flex;
    flex-direction: column;
  }
  .customer-order-scroll {
    flex: 1 1 auto;
    overflow-y: auto;
    max-height: 320px; /* sisa space dari judul dan padding */
  }
  .dashboard-col-receivables {
    height: 100%;
    width: 45%;
    min-width: 260px;
    display: flex;
    flex-direction: column;
    justify-content: stretch;
  }
  .dashboard-col-receivables > .glass {
    height: 100%;
  }
  .customer-receivables-box {
    height: 380px;
    display: flex;
    flex-direction: column;
  }
  .customer-receivables-scroll {
    flex: 1 1 auto;
    overflow-y: auto;
    max-height: 320px;
  }

  .pie-detail-scroll {
    flex: 1 1 auto;
    overflow-y: auto;
    max-height: 320px;
  }

  .unit-entry-box {
    display: flex;
    flex-direction: column;
    height: 100%;
    gap: 11px;
  }

  .unit-entry-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    position: relative;
  }

  /* Proporsi tinggi */
  .unit-entry-card:nth-child(1) { flex: 0 0 40%; }
  .unit-entry-card:nth-child(2),
  .unit-entry-card:nth-child(3),
  .unit-entry-card:nth-child(4) { flex: 0 0 17.1%; }

  .unit-entry-label {
    position: absolute;
    top: 5px;
    left: 0;
    width: 100%;
    text-align: center;
    font-size: 14px;
    font-weight: 600;
    z-index: 2;
  }

  .unit-entry-value {
    font-size: 8rem;
    font-weight: bold;
    text-align: center;
    margin-top: 8px;
    flex: 1 1 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgb(85, 85, 85);
  }

  .unit-entry-avg-row {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 0 15px;
  }

  .unit-entry-avg-label {
    font-size: 14px;
    font-weight: 600;
  }

  .unit-entry-avg-value {
    font-size: 2.2rem;
    font-weight: bold;
    margin-left: 12px;
    color: rgb(85, 85, 85);
  }

  .dashboard-row-popular-times {
    width: 100%;
    margin-bottom: 15px;
  }
  .dashboard-row-customer-map {
    width: 100%;
  }
  #customer-map {
    height: 420px;
    width: 100%;
    border-radius: 12px;
    z-index: 0;
  }
  .customer-map-pin-inner {
    width: 28px;
    height: 28px;
    background: #eb5045;
    border: 2px solid #ffffff;
    border-radius: 50% 50% 50% 0;
    transform: rotate(-45deg);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
  }
  .customer-map-pin-inner i {
    transform: rotate(45deg);
    color: #ffffff;
    font-size: 14px;
  }
  .leaflet-popup-content-wrapper {
    border-radius: 12px;
  }
  .leaflet-popup-content {
    font-family: inherit;
  }

  /* HP: semua stack */
  @media (max-width: 540px) {
    .card-body {
      padding: 0;
      margin-top: 15px;
    }
    .dashboard-row-custom {
      flex-direction: column;
      gap: 16px;
      padding: 0 4vw;
    }
    .dashboard-col1-custom,
    .dashboard-col2-custom,
    .dashboard-col3-custom {
      width: 100% !important;
      min-width: unset !important;
      margin-top: 0;
    }
    .dashboard-col2-container {
      width: 100% !important;
      max-width: 100% !important;
      min-width: unset !important;
      height: auto !important;
      min-height: unset !important;
      max-height: unset !important;
      margin-top: 5px !important;
    }
    .img-profile{
      width: 100% !important;
      max-width: 100% !important;
      height: 521px;
      border-radius: 18px;
      object-fit: cover;
    }
    .img-profile-wrapper {
      position: relative;
      display: inline-block;
    }
    .img-profile-caption {
      position: absolute;
      left: 0;
      bottom: 0;
      width: 100%;
      height: 199px;
      box-sizing: border-box;
      border-bottom-left-radius: 18px;
      border-bottom-right-radius: 18px;
      /* border-top-left-radius: 18px;
      border-top-right-radius: 18px; */
      /* Glassmorphism effect */
      background: linear-gradient(
        to bottom,
        rgba(255, 255, 255, 0) 0%,
        rgba(223, 223, 223, 0.18) 20%,
        rgba(191, 191, 191, 0.35) 60%,
        rgba(112, 112, 112, 0.65) 100%
      );
    }
    .box-icon{
      text-align:center;
      margin: 0 15px;
      /* width: 25%; */
    }
    .box-icon .fa{
      font-size: 1.5rem;
      margin-bottom: 5px;
    }
    .box-icon p,
    .text-card-list{
      color: rgb(70, 70, 70);
      margin-bottom: 10px;
    }
    .box-icon h3{
      /* font-weight: bold; */
      font-size: 20px;
      color: rgb(230, 230, 230);
    }
    .text-name{
      margin-top: 10px;
      margin-bottom: 0px;
      margin-left: 10px;
      font-size: 1.2rem;
      font-weight: bold;
      /* color: var(--uki-brand, rgba(185, 77, 31, 0.8)) */
      color: rgb(85, 85, 85);
    }
    .text-role{
      margin-left: 10px;
      font-size: .8rem;
      /* color: #464646; */
      color: rgb(230, 230, 230);
    }
    .box-list {
      margin-bottom: 1px !important;
      min-height: 40px !important; /* box-list default di HP */
      padding: .1rem 0.5rem !important;
    }
    .dashboard-cards-list .box-list:first-child {
      min-height: 90px !important; /* box-list pertama tetap tinggi */
    }
    .number-box-list{
      font-size: 20px !important;
      font-weight: 600;
      margin: 0;
      color: rgb(85, 85, 85);
    }

    .number-box-list.sm{
      font-size: 18px !important;
    }

    .text-box-list {
      font-size: 9px !important;
      font-weight: 600;
      margin: 0;
      text-align: left;             /* rata kiri */
    }
    .icon-box-list{
      font-size: 8px !important;
      font-weight: 600;
    }
    .dashboard-row-charts {
      flex-wrap: nowrap !important;
      flex-direction: column !important;
      gap: 10px;
      height: auto !important;
    }
    .dashboard-row-charts .dashboard-col-charts {
      width: 100% !important;
      min-width: unset !important;
      margin: 0 !important;
    height: 50% !important; /* Biar chart & top10 masing-masing setengah tinggi row */
  }
  .dashboard-row-charts .dashboard-col-charts:first-child {
    width: 80%;
    min-width: unset;
  }
  .dashboard-row-charts .dashboard-col-charts:last-child {
    width: 18%;
    min-width: unset;
  }
  .dashboard-row-charts .btn {
    font-size: 0.7rem !important;
    padding: 3px 8px !important;
    min-width: 48px !important;
    border-radius: 5px !important;
  }
  .dashboard-col-charts {
    min-width: unset;
    width: auto;
  }
  .dashboard-col-charts > .glass {
    height: 100% !important;
  }
  .chart > .apexcharts-canvas {
    min-height: 180px !important;
    max-height: 260px !important;
  }
  .dashboard-cards-subtitle {
    font-size: 0.5rem !important;
  }
  .battery-bar-vertical {
    height: 93%;
  }

  .dashboard-row-parts-receivables {
    display: flex !important;
    flex-direction: column !important;
    gap: 16px !important;
    width: 100%;
  }
  .dashboard-col-parts {
    width: 100% !important;
    min-width: unset !important;
  }
  .dashboard-col-parts > .glass {
    width: 100% !important;
  }

  .dashboard-row-pie {
    display: flex !important;
    flex-direction: column !important;
    gap: 16px !important;
    width: 100%;
  }
  .dashboard-col-pie {
    width: 100% !important;
    min-width: unset !important;
  }
  .dashboard-col-pie > .glass {
    width: 100% !important;
  }
  .dashboard-col-pie-detail {
    width: 100% !important;
    min-width: unset !important;
  }
  .dashboard-col-pie-detail > .glass {
    width: 100% !important;
  }

  .customer-order-parts-box {
    height: 180px !important;
    min-height: 180px !important;
  }
  .customer-order-scroll {
    max-height: 180px !important;
  }
  .dashboard-col-receivables {
    width: 100% !important;
    min-width: unset !important;
  }
  .dashboard-col-receivables > .glass {
    width: 100% !important;
  }
  .customer-receivables-box {
    height: 180px !important;
    min-height: 180px !important;
  }
  .customer-receivables-scroll {
    max-height: 180px !important;
  }

  .pie-detail-scroll {
    max-height: 180px !important;
  }
  .customer-order-parts-box table,
  .customer-receivables-box table {
    font-size: 11px !important;
  }
  .customer-order-parts-box th,
  .customer-order-parts-box td,
  .customer-receivables-box th,
  .customer-receivables-box td {
    font-size: 11px !important;
    padding: 4px 6px !important;
  }
  .dashboard-col-unit-entry {
    width: 100% !important;
    min-width: unset !important;
    /* Agar box entry memenuhi lebar parent */
  }
  .unit-entry-box {
    width: 100% !important;
    gap: 8px !important;
  }
  .unit-entry-card {
    width: 100% !important;
    min-width: unset !important;
    /* Agar card di dalam entry juga lebar penuh */
  }
  .pie-legend {
    display: none !important;
  }
  .pie-option-row {
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 8px !important;
  }
  .pie-range-group {
    width: 100%;
    margin-top: 6px;
    gap: 8px;
    display: flex;
    flex-direction: row;
    justify-content: flex-start;
  }
  .pie-select {
    width:100% !important;
    margin-left: 0 !important;
    margin-top: 6px;
  }
  .pie-range {
    width: 48% !important;
    min-width: 48% !important;
  }
}

/* Tablet: col1 & col2 sejajar, col3 di bawah */
@media (max-width: 1032px) {
  .dashboard-row-custom {
    flex-wrap: wrap;
    gap: 1vw;
  }
  .dashboard-col1-custom,
  .dashboard-col2-custom {
    width: 49%;
    min-width: 180px;
  }
  .dashboard-col3-custom {
    width: 100%;
    min-width: 180px;
    margin-top: 5px;
  }
  .dashboard-col2-container {
  /* height: 521px; */ /* Hapus height fixed */
  min-height: 300px;
  max-height: 496px;
}
  .img-profile {
    width: 100% !important;
    max-width: 100% !important;
    height: 521px !important; /* atau auto jika ingin proporsional */
    min-height: 220px;
    object-fit: cover;
    border-radius: 18px;
  }
  .img-profile-wrapper {
    width: 100%;
    max-width: 100%;
    margin: 0 auto;
    position: relative;
    display: block;
  }
  .number-box-list{
    font-size: 29px;
    font-weight: 600;
    margin: 0;
    color: var(--uki-text-body, rgb(85, 85, 85));
  }
  .number-box-list.sm{
        font-size: 23px;
    }

.text-box-list {
  font-size: 9px;
  font-weight: 600;
  margin: 0;
  text-align: left;             /* rata kiri */
}
  .icon-box-list{
    font-size: 13px;
    font-weight: 600;
  }
  .dashboard-row-charts {
    flex-direction: row;
    gap: 10px;
    height: auto; /* atau sesuai kebutuhan, lebih kecil dari desktop */
  }
  .dashboard-col-unit-entry {
    width: 18%;
    min-width: 90px;
  }
  .dashboard-col-charts:first-child {
    width: 52%;
    min-width: unset;
  }
  .dashboard-col-charts:last-child {
    width: 30%;
    min-width: unset;
  }
  .dashboard-row-charts .btn {
    font-size: 0.75rem !important;
    padding: 4px 12px !important;
    min-width: 60px !important;
    border-radius: 6px !important;
  }
  .dashboard-col-charts {
    min-width: unset;
    width: auto;
    height: auto;
  }
  .dashboard-col-charts > .glass {
    height: 100%;
  }
  .chart > .apexcharts-canvas {
    min-height: 180px !important;
    max-height: 260px !important;
  }
  .dashboard-cards-subtitle {
    font-size: 0.645rem;
  }

  .battery-bar-label {
  font-size: 0.6rem;
  }

  .dashboard-row-parts-receivables {
    flex-direction: row;
    flex-wrap: nowrap;
    gap: 1vw;
    width: 100%;
    height:unset;
    min-height: unset;
  }

  .dashboard-col-parts {
  height: 100%;
  width: 49%;
  min-width: 200px;
  display: flex;
  flex-direction: column;
  justify-content: stretch;
}
.dashboard-col-parts > .glass {
  height: 100%; /* Card glass juga mengisi penuh */
}

.dashboard-row-pie {
  flex-direction: column !important;
  gap: 16px !important;
  min-height: unset !important;
  height: auto !important;
}
.dashboard-col-pie,
  .dashboard-col-pie-detail {
    width: 100% !important;
    min-width: unset !important;
    height: auto !important;
  }
  .dashboard-col-pie > .glass,
  .dashboard-col-pie-detail > .glass {
    width: 100% !important;
    height: auto !important;
  }
.pie-detail-scroll {
    max-height: 330px !important;
  }

  .customer-order-parts-box {
    height: 320px !important;
    min-height: 320px !important;
  }
  .customer-order-scroll {
    max-height: 320px !important;
  }
  .dashboard-col-receivables {
    height: 100%;
  width: 45%;
  min-width: 200px;
  display: flex;
  flex-direction: column;
  justify-content: stretch;
  }
  .dashboard-col-receivables > .glass {
    height: 100%;
  }
  .customer-receivables-box {
    height: 320px !important;
    min-height: 320px !important;
  }
  .customer-receivables-scroll {
    max-height: 320px !important;
  }
  .customer-order-parts-box table,
  .customer-receivables-box table {
    font-size: 12px !important;
  }
  .customer-order-parts-box th,
  .customer-order-parts-box td,
  .customer-receivables-box th,
  .customer-receivables-box td {
    font-size: 12px !important;
    padding: 4px 6px !important;
  }

  .unit-entry-avg-row {
  display: flex;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  height: 73px;
  padding: 0 15px;
}
  .unit-entry-label {
    font-size: 12px !important;
  }
  .unit-entry-value {
    font-size: 6rem !important;
  }
  .unit-entry-avg-label {
    font-size: 12px !important;
  }
  .unit-entry-avg-value {
    font-size: 1.5rem !important;
  }

  .pie-legend {
    display: block;
    min-width: 250px;
    max-height: 200px !important;
  }
}

.icon-credit-warning {
  position: absolute;
  top: -0.3em;
  right: -1em;
  font-size: 13px;
  z-index: 2;
  pointer-events: none;
}
.icon-credit-warning-ar {
  position: absolute;
  top: -0.3em;
  right: 0em;
  font-size: 13px;
  z-index: 2;
  pointer-events: none;
}
.apexcharts-tooltip-text, .apexcharts-tooltip-title, .apexcharts-tooltip-series-group {
  color: var(--uki-text-strong, var(--uki-brand-solid, #bb3e08)) !important; /* Ganti sesuai keinginan */
}
  
</style>
<script>
import { mapGetters } from 'vuex';
import VueApexCharts from 'vue-apexcharts';
import { formattedNumber } from '../../utils/helpers';
import { getTheme } from '@/utils/theme.js';
import { getTextPalette } from '@/utils/theme.js';
import TaskEvent from './task_event';
import TaskPersonal from './task_personal';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
export default {
  name: 'dashboard',
  components: {
    apexchart: VueApexCharts,
    TaskEvent,
    TaskPersonal
  },
  data: function () {
    const _ = this;
    const monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const now = new Date(); // Tambahkan definisi now
    const _pal = getTheme((this.$store.state.user && this.$store.state.user.theme) || 'default'); // pallete tema untuk chart
    const _textPal = getTextPalette((this.$store.state.user && this.$store.state.user.text_color) || 'brand'); // pallete teks untuk chart
    return {
      // currentDate: this.getCurrentDate(),
      // currentTime: this.getCurrentTime(),
      // chart_selected: 'unit',
      // Default chart: user branch 4 langsung tampil Revenue, selain itu Unit
      chart_selected: this.$store.state.user && this.$store.state.user.branch_id == 4 ? 'revenue' : 'unit',
      productivity: 0,
      attendance: 0,
      cleanliness: 0,
      cards: [],
      chart_score : {
        series: [0],
        chartOptions: {
          chart: {
            type: 'radialBar',
            events: {
              mounted: (chart) => {
                chart.windowResizeHandler();
              }
            },
          },
          plotOptions: {
            radialBar: {
              name: {
                show: false, // Hide the label name
              },
              hollow: {
                size: '60%',
              },
              dataLabels: {
                value: {
                  fontSize: "15px", // Font size for the value
                  color: "rgb(230, 230, 230)",
                  fontWeight: "bold",
                  offsetY: -10
                },
              },
            },
          },
          colors: [_pal.brand],
          // colors: ["#4dbd74"],
          labels: [''],
        },
      },
      showTaskPersonal: false,
      chart_achievements : {
        series: [0],
        chartOptions: {
          chart: {
            height: 350,
            type: 'radialBar',
          },
          plotOptions: {
            radialBar: {
              name: {
                show: false, // Hide the label name
              },
              hollow: {
                size: '60%',
              },
              dataLabels: {
                value: {
                  fontSize: "25px", // Font size for the value
                  // color: _pal.brand,
                  color: _textPal,
                  fontWeight: "bold",
                  offsetY: -20
                },
                name: {
                  fontSize: "12px", // Font size for the name
                  // color: _pal.brand,
                  color: _textPal,
                  fontWeight: "bold",
                  offsetY: 10
                },
              },
            },
          },
          colors: [_pal.brand], // Set the bar color
          labels: ['Target Achievement'],
        },
      },
      revenue_chart: {
        series: [{
          name: "Annual Report Revenue",
          data: []
        }],
        chartOptions: {
          chart: {
            height: 350,
            type: 'line',
            zoom: {
              enabled: false
            },
            events: {
              mounted: (chart) => {
                chart.windowResizeHandler();
              }
            },
          },
          yaxis: {
            min: 0,
            tickAmount: 5,
            labels: {
              formatter: function (value) {
                return _.$options.filters.currency(value);
              }
            },
          },
          colors: [_pal.brand],
          dataLabels: {
            enabled: false
          },
          stroke: {
            curve: 'straight',
            width: [3, 2],
            dashArray: [0, 8],
          },
          title: {
            text: 'Annual Report  Revenue',
            align: 'left'
          },
          grid: {
            row: {
              colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
              opacity: 0.5
            },
          },
          xaxis: {
            categories: monthNames,
          }
        }
      },
      unit_chart: {
        series: [{
          name: "Annual Report Unit",
          data: []
        }],
        chartOptions: {
          chart: {
            height: 350,
            type: 'line',
            zoom: {
              enabled: false
            },
            events: {
              mounted: (chart) => {
                chart.windowResizeHandler();
              }
            },
          },
          yaxis: {
            min: 0,
            tickAmount: 5,
            labels: {
              formatter: function (value) {
                return _.$options.filters.currency(value);
              }
            },
          },
          colors: [_pal.brand],
          dataLabels: {
            enabled: false
          },
          stroke: {
            curve: 'straight',
            width: [3, 2],
            dashArray: [0, 8],
          },
          title: {
            text: 'Annual Report Unit',
            align: 'left'
          },
          grid: {
            row: {
              colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
              opacity: 0.5
            },
          },
          xaxis: {
            categories: monthNames,
          }
        }
      },
      pieChartOptions: {
        labels: [],
        legend: { show: false },
        colors: [
          '#dcdcdc',
        ],
        tooltip: {
          y: {
            formatter: (val) => val + ' (' + (this.pieTotal ? (val / this.pieTotal * 100).toFixed(2) : 0) + '%)'
          }
        },
        plotOptions: {
          pie: {
            expandOnClick: true,
            donut: {
              labels: { show: false }
            },
            // Border untuk setiap slice
            dataLabels: {
              style: {
                colors: ['rgb(85, 85, 85)']
              }
            }
          }
        },
        stroke: {
          show: true,
          width: 1,
          colors: [_pal.brand] // warna border antar slice
        }
      },
      pieOption: 'customer_type', // 'customer_type' | 'manufacturer'
      // pieType: 'wo', // 'wo' or 'so'
      pieType: this.$store.state.user && this.$store.state.user.branch_id == 4 ? 'so' : 'wo',
      pieMonth: now.getMonth() + 1, // 1-12
      pieYear: now.getFullYear(),
      pieData: [],
      pieTotal: 0,
      pieLoading: false,
      customerTypeLabels: [],
      pieSeries: [],
      monthNames,
      yearOptions: [now.getFullYear() - 1, now.getFullYear(), now.getFullYear() + 1], // bisa diubah sesuai kebutuhan
      batteryBar: 0,
      selectedMonth: now.getMonth() + 1,
      selectedYear: now.getFullYear(),
      topCustomers: [],
      topCustomerMode: 'freq',
      profilePhotoError: false,
      selectedChartYear: now.getFullYear(),
      unusedOrderParts: [],
      customerReceivables: [],
      unitEntrySummary: {
        today: 0,
        avg_week: 0,
        avg_month: 0,
      },
      eligiblePOs: [],
      selectedBrandId: null,
      brandModelData: [],
      brandModelLoading: false,
      popularTimesMode: 'day', // hour|day|week|heatmap
      popularTimesData: [],
      popularTimesLoading: false,
      customerMapPoints: [],
      customerMapLoading: false,
      customerMapFitted: false,
    }
  },
  // mounted() {
  //   this.updateTime();
  //   setInterval(this.updateTime, 1000); // Update every second
  // },
  mounted() {
    this.fetchPieData();
    this.fetchPopularTimes();
    window.addEventListener('resize', this.handleMapResize);
  },
  beforeDestroy() {
    window.removeEventListener('resize', this.handleMapResize);
    if (this.customerMap) {
      this.customerMap.remove();
      this.customerMap = null;
    }
  },
  computed: {
    ...mapGetters({
      user: 'user'
    }),
    batteryBarGradient() {
      // Gradasi hijau kekinian
      return 'linear-gradient(0deg, #006400 0%, #32cd32 50%, #a8ff78 100%)';
    },
    isNextDisabled() {
      const now = new Date();
      return this.selectedYear > now.getFullYear() ||
        (this.selectedYear === now.getFullYear() && this.selectedMonth >= now.getMonth() + 1);
    },
    isPrevDisabled() {
      // Optional: batasi ke tahun tertentu, misal 2022
      return this.selectedYear < 2022;
    },
    profilePhotoSrc() {
      if (this.profilePhotoError || !this.user.photo) {
        if (this.user.gender === 'L' || this.user.gender === 'Male') {
          return '/img/avatars/male.jpeg';
        } else {
          return '/img/avatars/female.jpeg';
        }
      }
      return this.user.photo;
    },
    sortedCustomerReceivables() {
      // Urutkan: type SO dulu, lalu CONS, lalu WO, lalu facture_count terbesar
      const typeOrder = { SO: 1, CONS: 2, WO: 3 };
      return [...this.customerReceivables]
        .sort((a, b) => {
          // Urutkan berdasarkan typeOrder
          const orderA = typeOrder[a.type] || 99;
          const orderB = typeOrder[b.type] || 99;
          if (orderA !== orderB) return orderA - orderB;
          // Jika type sama, urutkan facture_count terbesar
          return b.facture_count - a.facture_count;
        });
    },
    sortedPieData() {
      // Urutkan dari count terbesar ke terkecil
      return [...(this.pieData || [])].sort((a, b) => b.count - a.count);
    },
    popularTimesChartOptions() {
      const _pal = getTheme((this.$store.state.user && this.$store.state.user.theme) || 'default');
      let categories = [];
      let data = [];
      if (this.popularTimesMode === 'hour') {
        data = Array.isArray(this.popularTimesData) ? this.popularTimesData : [];
        categories = data
          .map((val, idx) => ({ idx, val }))
          .filter(d => d.val > 0)
          .map(d => d.idx + ":00");
        return {
          chart: { type: 'bar', height: 300 },
          plotOptions: {
            bar: {
              columnWidth: '35%',
              borderRadius: 12,
              borderRadiusApplication: 'around',
            }
          },
          xaxis: { categories },
          colors: [_pal.brand],
          title: { text: 'Popular Times by Hour', align: 'left' }
        }
      }
      if (this.popularTimesMode === 'day') {
        const dayNames = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
        data = Array.isArray(this.popularTimesData) ? this.popularTimesData : [];
        categories = data
          .map((val, idx) => ({ idx, val }))
          .filter(d => d.val > 0)
          .map(d => dayNames[d.idx]);
        return {
          chart: { type: 'bar', height: 300 },
          plotOptions: {
            bar: {
              columnWidth: '35%',
              borderRadius: 12,
              borderRadiusApplication: 'around',
            }
          },
          xaxis: { categories },
          colors: [_pal.brand],
          title: { text: 'Popular Times by Day', align: 'left' }
        }
      }
      if (this.popularTimesMode === 'week') {
        const weekNames = ['Week 1','Week 2','Week 3','Week 4','Week 5'];
        const dataObj = this.popularTimesData || {};
        categories = Object.keys(dataObj)
          .filter(k => dataObj[k] > 0)
          .map(k => weekNames[k-1]);
        return {
          chart: { type: 'bar', height: 300 },
          plotOptions: {
            bar: {
              columnWidth: '35%',
              borderRadius: 12,
              borderRadiusApplication: 'around',
            }
          },
          xaxis: { categories },
          colors: textPal,
          title: { text: 'Popular Times by Week (Avg per Month)', align: 'left' }
        }
      }
      return {};
    },
    popularTimesChartSeries() {
      if (this.popularTimesMode === 'week') {
        const weekNames = ['Week 1','Week 2','Week 3','Week 4','Week 5'];
        const dataObj = this.popularTimesData || {};
        const filtered = Object.keys(dataObj)
          .filter(k => dataObj[k] > 0)
          .map(k => dataObj[k]);
        return [{
          name: 'Unit',
          data: filtered
        }];
      }
      // hour/day: array
      const data = Array.isArray(this.popularTimesData) ? this.popularTimesData : [];
      const filtered = data
        .map((val, idx) => ({ idx, val }))
        .filter(d => d.val > 0)
        .map(d => d.val);
      return [{
        name: 'Unit',
        data: filtered
      }];
    },
    popularTimesHeatmapSeries() {
      if (!this.popularTimesData || !this.popularTimesData.heatmap) return [];
      const heatmap = this.popularTimesData.heatmap;
      // Urutan hari: 1=Mon, 2=Tue, ..., 6=Sat, 0=Sun
      const dayOrder = [1,2,3,4,5,6,0];
      const dayNames = ['Sun','Sat','Fri','Thu','Wed','Tue','Mon'];
      // Cari jam yang ada data
      const jamAdaData = [];
      for (let hour = 0; hour < 24; hour++) {
        let found = false;
        for (let d = 0; d < 7; d++) {
          if (heatmap[d][hour] > 0) {
            found = true;
            break;
          }
        }
        if (found) jamAdaData.push(hour);
      }
      // Susun series sesuai urutan hari mulai Senin
      return dayOrder.map((d, idx) => ({
        name: dayNames[idx],
        data: jamAdaData.map(hour => ({
          x: hour + ":00",
          y: heatmap[d][hour]
        }))
      }));
    },
    popularTimesHeatmapOptions() {
      const _pal = getTheme((this.$store.state.user && this.$store.state.user.theme) || 'default');
      // Dapatkan x-axis categories dari jam yang ada data
      if (!this.popularTimesData || !this.popularTimesData.heatmap) return {};
      const heatmap = this.popularTimesData.heatmap;
      const jamAdaData = [];
      for (let hour = 0; hour < 24; hour++) {
        let found = false;
        for (let day = 0; day < 7; day++) {
          if (heatmap[day][hour] > 0) {
            found = true;
            break;
          }
        }
        if (found) jamAdaData.push(hour + ":00");
      }
      return {
        chart: { type: 'heatmap', height: 320 },
        plotOptions: {
          heatmap: {
            shadeIntensity: 0.5,
            colorScale: {
              ranges: [
                { from: 0, to: 0, color: "#ececec", name: "None" },
                { from: 0.01, to: 1, color: _pal.onBrand, name: "Low" },
                { from: 1.01, to: 3, color: _pal.mid, name: "Medium" },
                { from: 3.01, to: 1000, color: _pal.solid, name: "High" }
              ]
            }
          }
        },
        dataLabels: { enabled: false },
        xaxis: { type: 'category', categories: jamAdaData },
        title: { text: 'Popular Times Heatmap (Hour vs Day)', align: 'left' }
      }
    },
  },
  methods: {
    formattedNumber(val) {
      return formattedNumber(val);
    },
    // getProfilePhoto(user) {
    //   if (user.photo) {
    //     return user.photo;
    //   }
    //   if (user.gender === 'L' || user.gender === 'Male') {
    //     return '/img/avatars/male.jpeg';
    //   } else {
    //     return '/img/avatars/female.jpeg';
    //   }
    // },
    onProfilePhotoError() {
      this.profilePhotoError = true;
    },
    capitalizeName(name) {
      return name
      .split(' ') // Memisahkan berdasarkan spasi
      .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()) // Kapitalisasi setiap kata
      .join(' '); // Menggabungkan kembali menjadi string
    },
    monthName(month) {
      const names = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
      return names[month-1] || month;
    },
    async fetchTopCustomers() {
      let _ = this;
      let url = _.topCustomerMode === 'freq'
        ? 'report/top-customers'
        : 'report/top-customers-total';
      const res = await _.$axios.get(url, {
        params: {
          branch_id: _.user.branch_id,
          month: _.selectedMonth,
          year: _.selectedYear
        }
      });
      let customers = res.data.status ? res.data.data : [];
      // Cek credit limit untuk setiap customer (branch aktif saja)
      await Promise.all(customers.map(async (cust) => {
        try {
          const resp = await _.$axios.get(`customer/${cust.customer_id}/credit-status`, {
            params: { branch_id: _.user.branch_id }
          });
          const limit = resp.data.data.limit;
          const total_debit = resp.data.data.total_debit;
          cust.creditLimitWarning = limit > 0 && total_debit > limit;
        } catch (e) {
          cust.creditLimitWarning = false;
        }
      }));
      _.topCustomers = customers;
    },
    prevMonth() {
      if (this.selectedMonth === 1) {
        this.selectedMonth = 12;
        this.selectedYear -= 1;
      } else {
        this.selectedMonth -= 1;
      }
      this.fetchTopCustomers();
    },
    nextMonth() {
      const now = new Date();
      if (this.selectedMonth === 12) {
        this.selectedMonth = 1;
        this.selectedYear += 1;
      } else {
        this.selectedMonth += 1;
      }
      this.fetchTopCustomers();
    },
    setTopCustomerMode(mode) {
      this.topCustomerMode = mode;
      this.fetchTopCustomers();
    },
    prevChartYear() {
     if (this.selectedChartYear > 2022) {
        this.selectedChartYear--;
        this.fetchDashboardChart();
      }
    },
    nextChartYear() {
      const nowYear = new Date().getFullYear();
      if (this.selectedChartYear < nowYear) {
        this.selectedChartYear++;
        this.fetchDashboardChart();
      }
    },
    // async fetchDashboardChart() {
    //   let _ = this;
    //   const res = await _.$axios.get('dashboard', {
    //     params: { year: _.selectedChartYear }
    //   });
    //   if (res.data.status) {
    //     const data = res.data.data;
    //     _.revenue_chart.series[0].data = data.revenues.values;
    //     _.revenue_chart.chartOptions.xaxis.categories = data.revenues.months;
    //     _.revenue_chart.chartOptions.title.text = `Annual Report Revenue ${data.revenues.year}`;

    //     _.unit_chart.series[0].data = data.units.values;
    //     _.unit_chart.chartOptions.xaxis.categories = data.units.months;
    //     _.unit_chart.chartOptions.title.text = `Annual Report Unit ${data.units.year}`;
    //   }
    // },
    async fetchDashboardChart() {
      let _ = this;
      const res = await _.$axios.get('dashboard', {
        params: { year: _.selectedChartYear }
      });
      if (res.data.status) {
        const data = res.data.data;
        // Revenue chart
        _.revenue_chart.series = [
          {
            name: "Actual Revenue",
            data: data.revenues.values
          },
          {
            name: "Target Revenue",
            data: data.revenues.target_values,
            color: "#bdbdbd", // grey
            stroke: { dashArray: 8 }
          }
        ];
        _.revenue_chart.chartOptions.xaxis.categories = data.revenues.months;
        _.revenue_chart.chartOptions.title.text = `Annual Report Revenue ${data.revenues.year}`;
        if (_.revenue_chart && _.$refs.revenue_chart) {
          _.$refs.revenue_chart.updateOptions({
            title: { text: `Annual Report Revenue ${data.revenues.year}` }
          });
        }

        // Unit chart
        _.unit_chart.series = [
          {
            name: "Actual Unit",
            data: data.units.values
          },
          {
            name: "Target Unit",
            data: data.units.target_values,
            color: "#bdbdbd",  // grey
            stroke: { dashArray: 8 }
          }
        ];
        _.unit_chart.chartOptions.xaxis.categories = data.units.months;
        _.unit_chart.chartOptions.title.text = `Annual Report Unit ${data.units.year}`;
        if (_.unit_chart && _.$refs.unit_chart) {
          _.$refs.unit_chart.updateOptions({
            title: { text: `Annual Report Unit ${data.units.year}` }
          });
        }
      }
    },
    async fetchUnusedOrderParts() {
      let _ = this;
      const res = await _.$axios.get('customer-deposit/unused-order-parts', {
        params: { branch_id: _.user.branch_id }
      });
      _.unusedOrderParts = res.data.status ? res.data.data : [];
    },
    async fetchCustomerReceivables() {
      let _ = this;
      const res = await _.$axios.get('report/customer-receivables-summary', {
        params: { branch_id: _.user.branch_id }
      });
      _.customerReceivables = res.data.status ? res.data.data : [];
    },
    async fetchUnitEntrySummary() {
      let _ = this;
      const res = await _.$axios.get('report/unit-entry-summary', {
        params: { branch_id: _.user.branch_id }
      });
      if (res.data.status) {
        _.unitEntrySummary = res.data.data;
      }
    },
    async fetchEligiblePOs() {
      const branchId = this.$store.state.user.branch_id;
      const res = await this.$axios.get(`purchase-order/force-eligible?branch_id=${branchId}`);
      this.eligiblePOs = res.data.map(po => ({
        ...po,
        supplier: typeof po.supplier === 'string' ? JSON.parse(po.supplier) : po.supplier
      }));
    },
    async fetchPieData() {
      this.pieLoading = true;
      try {
        let url, params;
        if (this.pieOption === 'manufacturer') {
          url = 'report/brand-pie';
          params = {
            month: this.pieMonth,
            year: this.pieYear,
            branch_id: this.user.branch_id
          };
        } else {
          url = 'report/customer-type-pie';
          params = {
            type: this.pieType,
            month: this.pieMonth,
            year: this.pieYear,
            branch_id: this.user.branch_id
          };
        }
        const res = await this.$axios.get(url, { params });
        this.pieData = res.data.data;
        this.pieTotal = res.data.total;
        this.customerTypeLabels = this.pieData.map(d => d.name);
        this.pieSeries = this.pieData.map(d => d.count);
        this.pieChartOptions.labels = this.customerTypeLabels;
      } finally {
        this.pieLoading = false;
      }
    },
    handlePieOptionChange() {
      if (this.pieOption === 'manufacturer') {
        this.pieType = 'wo';
      }
      this.selectedBrandId = null;
      this.brandModelData = [];
      this.fetchPieData();
    },
    handlePieType(type) {
      this.pieType = type;
      this.fetchPieData();
    },
    handlePieMonthChange(e) {
      this.pieMonth = Number(e.target.value);
      this.fetchPieData();
    },
    handlePieYearChange(e) {
      this.pieYear = Number(e.target.value);
      this.fetchPieData();
    },
    async handleBrandLegendClick(item) {
      if (this.selectedBrandId === item.id) return; // Sudah aktif
      this.selectedBrandId = item.id;
      this.brandModelLoading = true;
      try {
        // Ambil data nested dari endpoint brand-model-pie
        const res = await this.$axios.get('report/brand-model-pie', {
          params: {
            month: this.pieMonth,
            year: this.pieYear,
            branch_id: this.user.branch_id
          }
        });
        // Cari data brand yang dipilih
        const found = (res.data.data || []).find(b => b.id === item.id);
        this.brandModelData = found && found.models ? found.models : [];
        // Pie chart dan tabel akan pakai data model
        this.pieSeries = this.brandModelData.map(d => d.count);
        this.pieChartOptions = {
          ...this.pieChartOptions,
          labels: this.brandModelData.map(d => d.key)
        };
        this.pieData = this.brandModelData.map(d => ({
          id: d.key,
          name: d.key,
          count: d.count,
          percentage: d.percentage
        }));
      } finally {
        this.brandModelLoading = false;
      }
    },
    resetBrandLegend() {
      this.selectedBrandId = null;
      this.brandModelData = [];
      this.fetchPieData();
    },
    async fetchPopularTimes() {
      this.popularTimesLoading = true;
      try {
        const res = await this.$axios.get('report/popular-times', {
          params: {
            mode: this.popularTimesMode,
            branch_id: this.user.branch_id
          }
        });
        if (res.data.status) {
          this.popularTimesData = res.data.data;
        }
      } finally {
        this.popularTimesLoading = false;
      }
    },
    handlePopularTimesMode(mode) {
      this.popularTimesMode = mode;
      this.fetchPopularTimes();
    },
    formatShortAmount(val) {
      if (val == null || isNaN(val)) return '0';
      val = Number(val);
      if (val >= 1000000000) return (val / 1000000000).toLocaleString('en-US', {maximumFractionDigits: 3}).replace('.', ',') + ' B';
      if (val >= 1000000) return (val / 1000000).toLocaleString('en-US', {maximumFractionDigits: 3}).replace('.', ',') + ' M';
      if (val >= 1000) return (val / 1000).toLocaleString('en-US', {maximumFractionDigits: 3}).replace('.', ',') + ' K';
      return val.toLocaleString('en-US');
    },
    async fetchCustomerMap() {
      this.customerMapLoading = true;
      try {
        const res = await this.$axios.get('report/customer-map', {
          params: { branch_id: this.user.branch_id }
        });
        this.customerMapPoints = res.data.status ? res.data.data : [];
      } finally {
        this.customerMapLoading = false;
      }
    },
    initCustomerMap() {
      const el = document.getElementById('customer-map');
      if (!el) return;

      // Hapus map lama (kalau ada) biar tidak double
      if (this.customerMap) {
        this.customerMap.remove();
        this.customerMap = null;
      }

      const points = this.customerMapPoints || [];
      if (!points.length) return;

      // Inisialisasi map Leaflet
      this.customerMap = L.map('customer-map');

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
      }).addTo(this.customerMap);

      const markers = [];

      points.forEach((cust) => {
        const lat = parseFloat(cust.latitude);
        const lng = parseFloat(cust.longitude);
        if (isNaN(lat) || isNaN(lng)) return;

        // Pin custom (divIcon) supaya tidak muncul gambar icon rusak
        const icon = L.divIcon({
          className: 'customer-map-pin',
          html: '<div class="customer-map-pin-inner"><i class="fa fa-map-marker"></i></div>',
          iconSize: [30, 34],
          iconAnchor: [15, 32],
          popupAnchor: [0, -30]
        });

        const marker = L.marker([lat, lng], { icon: icon })
          .addTo(this.customerMap)
          .bindPopup(this.buildCustomerPopup(cust));
        markers.push(marker);
      });

      // Sesuaikan zoom biar semua titik terlihat
      if (markers.length === 1) {
        const pos = markers[0].getLatLng();
        this.customerMap.setView(pos, 15);
      } else if (markers.length > 1) {
        const group = L.featureGroup(markers);
        this.customerMap.fitBounds(group.getBounds().pad(0.14));
      }
    },
    buildCustomerPopup(cust) {
      const _pal = getTheme((this.$store.state.user && this.$store.state.user.theme) || 'default');
      const city = cust.city && cust.city.name ? cust.city.name : '';
      const province = cust.province && cust.province.name ? cust.province.name : '';
      const address = [cust.address, city, province].filter(Boolean).join(', ') || '-';

      let mapsUrl = (cust.maps || '').trim();
      mapsUrl = mapsUrl
        ? (/^https?:\/\//i.test(mapsUrl) ? mapsUrl : 'https://' + mapsUrl)
        : ('https://www.google.com/maps?q=' + cust.latitude + ',' + cust.longitude);

      return '' +
        '<div style="min-width:220px; font-size:13px; color:#555;">' +
          '<strong style="font-size:14px; color:#333;">' + (cust.name || '-') + '</strong>' +
          '<div style="margin-top:4px;"><i class="fa fa-map-marker text-danger"></i> ' + address + '</div>' +
          '<div style="margin-top:4px;"><i class="fa fa-phone text-muted"></i> ' + (cust.phone || '-') + '</div>' +
          '<a href="' + mapsUrl + '" target="_blank" rel="noopener" class="text-muted" style="display:inline-block; margin-top:10px; color:' + _pal.solid + '; text-decoration:underline;">' +
            '<i class="fa fa-external-link text-success"></i> Open Google Maps' +
          '</a>' +
        '</div>';
    },
    fitCustomerMap() {
      if (!this.customerMap) return;
      const markers = [];
      this.customerMap.eachLayer((layer) => {
        if (layer instanceof L.Marker) {
          markers.push(layer);
        }
      });
      if (markers.length === 1) {
        this.customerMap.setView(markers[0].getLatLng(), 15);
      } else if (markers.length > 1) {
        const group = L.featureGroup(markers);
        this.customerMap.fitBounds(group.getBounds().pad(0.15));
      }
    },
    handleMapResize() {
      if (this.customerMap) {
        this.customerMap.invalidateSize();
      }
    },
  }, 
  watch: {
    'unit_chart.series': {
      handler(newValue) {
        this.$refs.unit_chart.updateSeries(newValue);
      },
      deep: true,
    },
    'revenue_chart.series': {
      handler(newValue) {
        this.$refs.revenue_chart.updateSeries(newValue);
      },
      deep: true,
    },
    user: {
      handler() {
        this.profilePhotoError = false;
      },
      deep: true
    },
  },
  created() {
    let _ = this
		_.$axios.get('dashboard').then(res => {
      if(res.data.status){
        const data = res.data.data;
        _.productivity = formattedNumber(data.productivity);
        _.attendance = formattedNumber(data.attendance);
        _.cleanliness = formattedNumber(data.cleanliness);
        _.cards = data.cards;
        _.chart_score.series = [_.$options.filters.currency(data.personal_score)];
        _.chart_achievements.series = [_.$options.filters.currency(data.target_revenue)];

        _.revenue_chart.series[0].data = data.revenues.values;
        _.revenue_chart.chartOptions.xaxis.categories = data.revenues.months;
        _.revenue_chart.chartOptions.title.text = `Annual Report Revenue ${data.revenues.year}`;

        _.unit_chart.series[0].data = data.units.values;
        _.unit_chart.chartOptions.xaxis.categories = data.units.months;
        _.unit_chart.chartOptions.title.text = `Annual Report Unit ${data.units.year}`;

        _.batteryBar = data.battery_bar || 0;
      }
		});
    _.fetchDashboardChart();
    this.fetchTopCustomers();
    this.fetchUnusedOrderParts();
    this.fetchCustomerReceivables();
    this.fetchUnitEntrySummary();

    if (this.$route.query.showTaskPersonal == '1') {
      this.showTaskPersonal = true;
    };
    this.fetchEligiblePOs();

    // Customer Map: khusus branch 4
    if (_.user.branch_id == 4) {
      _.fetchCustomerMap().then(() => {
        _.$nextTick(() => {
          _.initCustomerMap();
        });
      });
    }
  },
}
</script>
