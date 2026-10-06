<template>
  <form class="form-horizontal" @submit.prevent="save">
    <div class="animated fadeIn">
      <b-card>
        <div class="display-table full-width mb-2">
          <strong class="card-title">{{ $route.meta.label }}</strong>
        </div>
        <ResponseAlert ref="response" />
        <b-row>
          <b-col md="4">
            <b-form-group label="Branch">
              <select v-model="form.branch_id" class="form-control" :disabled="!isSuperAdmin" required>
                <option value="">Select Branch</option>
                <option v-for="b in branches" :key="b.id" :value="b.id">{{ b.name }}</option>
              </select>
            </b-form-group>
          </b-col>
          <b-col md="4">
            <b-form-group label="Start Date">
              <b-form-input type="date" v-model="form.start_date" required />
            </b-form-group>
          </b-col>
          <b-col md="4">
            <b-form-group label="End Date">
              <b-form-input type="date" v-model="form.end_date" required />
            </b-form-group>
          </b-col>
        </b-row>
        <b-row>
          <b-col md="4">
            <!-- <b-form-group label="User">
              <select v-model="form.user_id" class="form-control" required>
                <option value="">Select User</option>
                <option v-for="u in users" :key="u.id" :value="u.id">{{ u.nik }} | {{ u.name }}</option>
              </select>
            </b-form-group> -->
            <b-form-group label="User">
              <select
                v-model="form.user_id"
                class="form-control user-multiselect"
                :multiple="!$route.params.id"
                required
                :size="users.length > 0 ? 10 : 2"
              >
                <option value="">Select User</option>
                <option v-for="u in users" :key="u.id" :value="u.id">{{ u.nik }} | {{ u.name }}</option>
              </select>
              <small class="text-dark d-block ml-2 mt-2">
                Multiple select :<br>Windows : <b>ctrl</b> / <b>shift</b>.<br>MacOS : <b>cmd</b> / <b>shift</b>.
              </small>
            </b-form-group>
          </b-col>
          <b-col md="4">
            <b-form-group label="Shift">
              <select v-model="form.shift_id" class="form-control" required>
                <option value="">Select Shift</option>
                <option v-for="s in shifts" :key="s.id" :value="s.id">{{ s.name }} ({{ s.clock_in }} - {{ s.clock_out }})</option>
              </select>
            </b-form-group>
          </b-col>
        </b-row>
        <template #footer>
          <div class="d-flex justify-content-between align-items-center">
						<div>
              <button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
                <i class="fa fa-arrow-left mr-2"></i>
                Back
              </button>
            </div>
            <div>
              <b-button
                v-if="canSave"
                type="submit"
                variant="primary"
                class="btn-min-width float-right">
                <i class="fa fa-save mr-2"></i>
                Save
              </b-button>
            </div>
          </div>
        </template>
      </b-card>
    </div>
  </form>
</template>
<style scoped>
.user-multiselect {
  min-height: 38px;
  max-height: 350px;
  overflow-y: auto;
  /* Untuk mobile, biar tetap nyaman */
  touch-action: manipulation;
}
@media (max-width: 767px) {
  .user-multiselect {
    min-height: 38px;
    max-height: 220px;
    font-size: 15px;
  }
}
</style>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert'
export default {
  name: 'FormShiftSchedule',
  components: { ResponseAlert },
  data() {
    return {
      form: {
        user_id: '', shift_id: '', branch_id: '', start_date: '', end_date: ''
      },
      users: [],
      shifts: [],
      branches: [],
      user: {}, // untuk data user login
    }
  },
  computed: {
    canSave() {
      if (this.$route.name === 'add-shift-schedule') {
        return this.$store.state.permission.create
      }
      if (this.$route.name === 'edit-shift-schedule') {
        return this.$store.state.permission.update
      }
      return false
    },
    isSuperAdmin() {
      return this.user.role_id === 1
    }
  },
  watch: {
    'form.branch_id'(val) {
      if (val) {
        this.loadUsers()
        this.loadShifts()
      } else {
        this.users = []
        this.shifts = []
      }
    }
  },
  created() {
    this.getUserLogin()
    this.loadBranches()
    if (this.$route.params.id) this.getById()
  },
  methods: {
    getUserLogin() {
      this.$axios.get('auth/me')
        .then(res => {
          this.user = res.data.data
          // Jika bukan super admin, set branch_id otomatis
          if (this.user.role_id !== 1) {
            this.form.branch_id = this.user.branch_id
            this.loadUsers()
            this.loadShifts()
          }
        })
    },
    loadBranches() {
      this.$axios.get(`branch`, { params: { per_page: 'All' } })
        .then(res => {
          this.branches = res.data.data
        })
    },
    loadUsers() {
      // Hanya ambil user dari branch yang dipilih dan status != Inactive
      if (!this.form.branch_id) {
        this.users = []
        return
      }
      this.$axios.get(`user`, {
        params: {
          branch_id: this.form.branch_id,
          per_page: 'All'
        }
      }).then(res => {
        // Filter status selain Inactive
        this.users = (res.data.data || []).filter(u => u.status && u.status.toLowerCase() !== 'inactive')
      })
    },
    loadShifts() {
      if (!this.form.branch_id) {
        this.shifts = []
        return
      }
      this.$axios.get(`shift`, {
        params: { branch_id: this.form.branch_id }
      }).then(res => {
        this.shifts = res.data.data
      })
    },
    getById() {
      this.$axios.get(`shift-schedule/${this.$route.params.id}`)
        .then(res => {
          const data = res.data.data
          if (data) {
            this.form = { ...data, user_id: data.user_id, shift_id: data.shift_id, branch_id: data.branch_id }
            this.loadUsers()
            this.loadShifts()
          }
        })
    },
    async save() {
      const req = { ...this.form }
      let userIds = []
      if (!this.$route.params.id) {
        // ADD: multiple
        userIds = Array.isArray(req.user_id) ? req.user_id : [req.user_id]
      } else {
        // EDIT: single
        userIds = [req.user_id]
      }
      let error = null

      for (const uid of userIds) {
        const payload = { ...req, user_id: uid }
        try {
          if (this.$route.params.id && userIds.length === 1) {
            await this.$axios.post(`shift-schedule/${this.$route.params.id}`, payload)
          } else {
            await this.$axios.post(`shift-schedule`, payload)
          }
        } catch (e) {
          error = (e.response && e.response.data && e.response.data.message) ? e.response.data.message : 'Error'
          break
        }
      }

      if (!error) {
        this.$router.push({ name: 'shift-schedule' })
      } else {
        this.$refs.response.setResponse(error, 'danger')
      }
    },
  }
}
</script>