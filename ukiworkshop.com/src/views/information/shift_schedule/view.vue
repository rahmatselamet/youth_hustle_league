<template>
  <form class="form-horizontal">
    <div class="animated fadeIn">
      <b-card>
        <div class="display-table full-width mb-2">
          <strong class="card-title">Shift Schedule Detail</strong>
        </div>
        <ResponseAlert ref="response" />
        <b-row>
          <b-col md="6">
            <b-form-group label="User">
              {{ model.user ? model.user.name : '-' }}
            </b-form-group>
            <b-form-group label="Shift">
                <span v-if="model.shift">
                    {{ model.shift.name }}
                    <br>
                    <small class="text-muted">
                        {{ model.shift.clock_in }} - {{ model.shift.clock_out }}
                    </small>
                </span>
                <span v-else>-</span>
            </b-form-group>
            <b-form-group label="Branch">
              {{ model.branch ? model.branch.name : '-' }}
            </b-form-group>
          </b-col>
          <b-col md="6">
            <b-form-group label="Start Date">
              {{ model.start_date }}
            </b-form-group>
            <b-form-group label="End Date">
              {{ model.end_date }}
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
              <router-link
                  v-if="$store.state.permission.update"
                  :to="`/shift-schedule/edit/${model.id}`"
                  title="Edit"
                  class="btn btn-primary">
                  <i class="fa fa-pencil mr-2"></i>
                  Edit
              </router-link>
            </div>
          </div>
        </template>
      </b-card>
    </div>
  </form>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert'
export default {
  name: 'ViewShiftSchedule',
  components: { ResponseAlert },
  data() {
    return { model: {} }
  },
  created() {
    this.getById()
  },
  methods: {
    getById() {
      this.$axios.get(`shift-schedule/${this.$route.params.id}`)
        .then(res => {
          if (res.data && res.data.data) {
            this.model = res.data.data
          } else {
            this.$router.push({ name: 'page404' })
          }
        })
        .catch(() => {
          this.$router.push({ name: 'page404' })
        })
    }
  }
}
</script>