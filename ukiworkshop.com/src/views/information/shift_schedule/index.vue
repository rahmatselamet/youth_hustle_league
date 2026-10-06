<template>
  <div class="animated fadeIn">
    <b-card>
      <div class="display-table full-width mb-2">
        <strong class="card-title">Shift Schedule</strong>
      </div>
      <ResponseAlert ref="response" />
      <b-row class="mb-3">
        <b-col sm="3">
          <b-form-group label="Search By">
            <select class="form-control form-control-sm" v-model="search.field">
              <option value="user">User Name</option>
              <option value="branch">Branch Name</option>
              <option value="shift">Shift Name</option>
              <option value="start_date">Start Date</option>
              <option value="end_date">End Date</option>
            </select>
          </b-form-group>
        </b-col>
        <b-col sm="3">
          <b-form-group>
            <label>&nbsp;</label>
            <div class="input-group group-transparent">
              <!-- Datepicker untuk start_date & end_date -->
              <b-form-input
                v-if="search.field === 'start_date' || search.field === 'end_date'"
                type="date"
                v-model="search.key"
                @change="loadSchedules"
                class="form-control form-control-sm"
                style="width:100%;"
              ></b-form-input>
              <template v-else>
                <input type="text" placeholder="Search.." v-model="search.key" @keyup.enter="loadSchedules"
                  class="form-control form-control-sm" />
                <div class="input-group-prepend">
                  <div class="input-group-text" @click="loadSchedules">
                    <i class="fa fa-search"></i>
                  </div>
                </div>
              </template>
            </div>
          </b-form-group>
        </b-col>
        <b-col sm="6" class="d-flex align-items-end justify-content-end">
          <router-link
            v-if="$store.state.permission.create"
            :to="'/shift-schedule/add'"
            class="btn btn-success w-sm-100"
          >
            <i class="fa fa-plus mr-2"/>
            Shift Schedule
          </router-link>
        </b-col>
      </b-row>
      <b-row>
        <b-col sm="12">
          <div class="table-responsive table-brown">
            <table class="table b-table table-striped">
              <thead>
                <tr>
                  <th v-for="(header, idx) in config.headers" :key="idx" :width="header.width" :class="header.class">
                    <a v-if="header.value" class="sort dark-font" href="javascript:void(0)" @click="sort(header.value)">
                      {{ header.title }}
                      <i :id="header.value" class="fa fa-sort"></i>
                    </a>
                    <span v-else>{{ header.title }}</span>
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="row in config.rows" :key="row.id">
                  <td>{{ row.user ? row.user.name : '-' }}</td>
                  <td>
                    <span v-if="row.shift">
                      {{ row.shift.name }}
                      <br>
                      <small class="text-muted">
                        {{ row.shift.clock_in }} - {{ row.shift.clock_out }}
                      </small>
                    </span>
                    <span v-else>-</span>
                  </td>
                  <td>{{ row.branch ? row.branch.name : '-' }}</td>
                  <td>{{ row.start_date }}</td>
                  <td>{{ row.end_date }}</td>
                  <td align="center">
                    <router-link
                      v-if="$store.state.permission.read"
                      :to="`/shift-schedule/view/${row.id}`"
                      class="btn-action text-muted" title="View">
                      <i class="fa fa-eye"></i>
                    </router-link>
                    <router-link
                      v-if="$store.state.permission.update"
                      :to="`/shift-schedule/edit/${row.id}`"
                      class="btn-action text-brown" title="Edit">
                      <i class="fa fa-pencil"></i>
                    </router-link>
                    <button
                      v-if="$store.state.permission.delete"
                      @click="remove(row.id)"
                      class="btn-action text-danger" title="Delete">
                      <i class="fa fa-trash"></i>
                    </button>
                  </td>
                </tr>
                <tr v-if="!config.rows.length">
                  <td :colspan="config.headers.length" align="center" class="text-info-dark no-border">No available data.</td>
                </tr>
              </tbody>
              <tfoot v-if="config.total_data">
                <tr>
                  <td :colspan="config.headers.length" class="no-padding">
                    <div class="pull-left table-information mt-25">
                      <p>Showing page {{config.page}} of {{config.total_page}}</p>
                    </div>
                    <div class="pull-right pagination mt-25">
                      <b-pagination @change="gotoPage" :total-rows="config.total_data"
                        v-model="config.page" :per-page="config.per_page">
                      </b-pagination>
                    </div>
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert'
import axios from 'axios'
export default {
  name: 'ListShiftSchedule',
  components: { ResponseAlert },
  data() {
    return {
      search: {
        field: 'user',
        key: ''
      },
      config: {
        api: api.shift_schedule || 'shift-schedule',
        rows: [],
        total_data: 0,
        total_page: 0,
        per_page: 10,
        page: 1,
        orderby: "id",
        sort: "desc",
        headers: [
          { title: "User", value: "user", align: "text-left", width: "18%" },
          { title: "Shift", value: "shift", align: "text-left", width: "10%" },
          { title: "Branch", value: "branch", align: "text-left", width: "18%" },
          { title: "Start Date", value: "start_date", align: "text-left", width: "12%" },
          { title: "End Date", value: "end_date", align: "text-left", width: "12%" },
          { title: "Action", value: false, class: "text-center", width: "16%" }
        ]
      }
    }
  },
  created() {
    this.loadSchedules()
  },
  methods: {
    loadSchedules() {
      const params = {
        per_page: this.config.per_page,
        page: this.config.page,
        orderby: this.config.orderby,
        sort: this.config.sort,
        branch_id: this.$cookies.get('branchId'),
        search_field: this.search.field,
        search_key: this.search.key
      }
      axios.get(this.config.api, { params }).then(res => {
        // Support response paginated & non-paginated
        const data = res.data.data
        if (Array.isArray(data)) {
          this.config.rows = data
          this.config.total_data = data.length
          this.config.total_page = 1
        } else {
          this.config.rows = data.data || []
          this.config.total_data = data.total || 0
          this.config.total_page = data.last_page || 1
        }
      })
    },
    sort(orderby) {
      const elm = document.getElementById(orderby)
      if (elm) elm.classList.remove("fa-sort", "fa-sort-" + this.config.sort)
      this.config.orderby = orderby
      this.config.sort = this.config.sort === "asc" ? "desc" : "asc"
      if (elm) elm.classList.add("fa-sort-" + this.config.sort)
      this.loadSchedules()
    },
    gotoPage(page) {
      this.config.page = page
      this.loadSchedules()
    },
    remove(id) {
      const _ = this;
				_.$dialog.confirm(
          `
            <div class="delete-dialog-custom text-center">
              <i class="fa fa-exclamation text-danger fa-5x mt-2 mb-2"></i>
              <div class="mb-1 mt-3 font-weight-bold">Are you sure<br>you want to delete this<br>Shift Schedule ?</div>
            </div>
          `,
          {
            okText: '<i class="fa fa-trash"></i> Delete',
            okClass: 'btn btn-danger btn-delete-dialog',
            cancelText: 'Keep Shift Schedule',
            html: true
          })
      .then(() => {
        this.$axios.delete(`shift-schedule/${id}`)
          .then(() => this.loadSchedules())
      })
    }
  }
}
</script>