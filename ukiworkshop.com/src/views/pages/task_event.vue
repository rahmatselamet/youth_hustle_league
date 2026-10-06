<template>
  <b-row class="mt-3">
    <b-col md="6">
      <vue-cal
        class="vuecal--date-picker fixed-calendar-height glass"
        xsmall
        hide-view-selector
        :time="false"
        :transitions="true"
        active-view="month"
        :disable-views="['week']"
        :events="event_higlights"
        style="height: 394px; overflow: hidden;">
      </vue-cal>
    </b-col>
    <b-col md="3" class="no-x-padding">
      <div class="glass event-glass p-0">
        <div class="card-header bg-primary d-flex align-items-center justify-content-start">
          <!-- Grup kiri: tombol navigasi dan Task Event -->
          <div class="d-flex align-items-center">
            <b-button @click="changeMonth(-1)" variant="outline-light" class="ml-0 p-0" style="border: none; margin: 0;">
              <i class="fa fa-chevron-left"></i>
            </b-button>
            <b class="ml-3">Event {{ currentMonthName }}</b>
            <b-button @click="changeMonth(1)" variant="outline-light" class="ml-3 p-0" style="border: none; margin: 0;">
              <i class="fa fa-chevron-right"></i>
            </b-button>
          </div>
          <!-- Ikon + di ujung kanan -->
          <div class="ml-auto">
            <a href="javascript:void(0);" style="color:white;" @click="addEvent">
              <i class="fa fa-plus"></i>
            </a>
          </div>
        </div>
        <ul class="list-group group-scrollable">
          <template v-if="events.length">
            <li v-for="(v,k) in events" :key="k" class="list-group-item d-flex justify-content-between p-2" style="min-height: 52px;">
              <div>
                <p class="event-date" style="font-size: 12px;"> {{v.date | formatDate }} </p>
                <span style="font-size: 16px;"> {{ v.title }} </span>
              </div>
              <div class="text-right">
                <a href="javascript:void(0);" style="margin-right:3px;" @click="editEvent(v)">
                  <i class="fa fa-pencil text-brown"></i>
                </a>
                <a href="javascript:void(0);" @click="destroy(v.id)">
                  <i class="fa fa-trash text-danger"></i>
                </a>
              </div>
            </li>
          </template>
          <li v-else class="text-center p-1">
            <i class="">No Task Event Available</i>
          </li>
        </ul>
        <b-modal id="eventModal" size="md" hide-footer hide-header>
          <div class="position-relative">
            <i class="fa fa-close btn-close-modal" @click="hide"></i>
            <h5 class="mb-3">Add Task Event</h5>
            <form class="form-horizontal" @submit.prevent="save">
              <b-card class="position-relative glass">
                <ResponseAlert ref="response" />
                <b-row>
                  <b-col md="12" class="mb-2">
                    <b-form-group v-bind:class="{ 'is-invalid': errors.has('date')}" label="Date">
                      <b-form-input type="date" v-model="models.date" v-validate="'required'" data-vv-name="date">
                      </b-form-input>
                      <div v-if="errors.has('date')">
                        <p class="text-danger">{{ errors.first('date') }}</p>
                      </div>
                    </b-form-group>
                    <b-form-group v-bind:class="{ 'is-invalid': errors.has('title')}" label="Title">
                      <b-form-input v-model="models.title" v-validate="'required'" data-vv-name="title">
                      </b-form-input>
                      <div v-if="errors.has('title')">
                        <p class="text-danger">{{ errors.first('title') }}</p>
                      </div>
                    </b-form-group>
                  </b-col>
                </b-row>
                <template #footer>
                  <b-button type="submit" variant="primary" class="btn-min-width float-right">
                    <i class="fa fa-save mr-2"></i>
                    Save
                  </b-button>
                </template>
              </b-card>
            </form>
          </div>
        </b-modal>
      </div>
    </b-col>
    <!-- current date & time -->
    <b-col md="3" class="d-flex flex-column fixed-calendar-height today-col-gap text-center">
      <div class="glass d-flex flex-column justify-content-between align-items-center" style="flex: 0 1 80%; position: relative; height: 100%;">
        <!-- Nama hari di atas -->
        <div
          v-if="todayDayName !== 'Sunday'"
          class="bg-primary"
          style="width: 100%; text-align: center;">
          <span 
            :style="`font-size: 1.3rem; color: ${todayDayNameColor};`">
            {{ todayDayName }}
          </span>
        </div>
        <div
          v-else
          style="width: 100%; text-align: center;">
          <span 
            :style="`font-size: 1.3rem; color: ${todayDayNameColor};`">
            {{ todayDayName }}
          </span>
        </div>
        <!-- Angka tanggal di tengah -->
        <div class="d-flex justify-content-center align-items-center flex-column" style="flex: 1; width: 100%;">
          <!-- <span style="font-size: 8rem; font-weight: bold; line-height: 1; color: rgb(85, 85, 85);">
            {{ todayDateNumber }}
          </span> -->
          <span
            :style="`font-size: 8rem; font-weight: bold; line-height: 1; color: ${todayDateNumberColor};`">
            {{ todayDateNumber }}
          </span>
          <span v-if="todayEventTitle"
            style="font-size: 0.95rem;" class="text-muted">
            {{ todayEventTitle }}
          </span>
        </div>
        <!-- Bulan dan tahun di bawah -->
        <div class="mb-3" style="width: 100%; text-align: center;">
          <b
            :style="`font-size: 1.1rem; color: ${todayMonthYearColor};`">
            {{ todayMonthYear }}
          </b>
        </div>
      </div>
      <div class="glass p-3 d-flex flex-column justify-content-center align-items-center" style="flex: 0 1 20%;">
        <h5 class="mb-0" style="color: rgb(85, 85, 85); font-size: 1.3rem;">{{ todayTime }}</h5>
      </div>
    </b-col>
  </b-row>
</template>
<style>
.no-x-padding {
  padding-left: 0 !important;
  padding-right: 0 !important;
}

    .group-scrollable {
      flex: 1 1 auto;
      position: relative;
        /* max-height: calc(7 * 50px);
        min-height: calc(7 * 50px); */
        min-height: 0;
        max-height: unset;
        overflow-y: auto;
        overflow-x: hidden;
        background: transparent;
        border: none;
        box-shadow: none;
    }

    .group-scrollable .list-group-item {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: var(--uki-text-body,var(--uki-brand-text, rgb(185, 77, 31))) !important;
    }
    .group-scrollable .list-group-item > div:first-child {
      max-width: 400px; /* atur sesuai kebutuhan layout */
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      display: block;
    }

    .card-header {
        border-radius: 0;
        background: var(--uki-table-head, rgba(185, 77, 31, 0.8)) !important;
        color: #ffffff !important;
        border-bottom: 1px solid rgba(255,255,255,0.18);
    }
    
    .modal-content {
        background: rgba(255,255,255,0.18) !important;
        border-radius: 18px;
        border: 1px solid rgba(255,255,255,0.25);
        box-shadow: 0 8px 32px 0 rgba(31,38,135,0.10);
        /* backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px); */
        /* transition: background 0.3s, box-shadow 0.3s; */
    }

    /* Optional: biar input di modal lebih soft */
    .b-modal .form-control {
        background: rgba(255,255,255,0.5);
        border: 1px solid rgba(255,255,255,0.25);
        color: var(--uki-link, #a33000);
    }
    .event-date{
        margin: 0;
        font-size: 10px;
        color: #646464;
        font-weight: 600;
    }
    /* .bg-primary{
        background: var(--uki-brand-strong, #ab4a22);
    } */

    .vuecal--date-picker.fixed-calendar-height {
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 8px 32px 0 rgba(31,38,135,0.10);
        background: rgba(255,255,255,0.18);
        border: 1px solid rgba(255,255,255,0.25);
        max-height: calc(8 * 50px);
        min-height: calc(8 * 50px);
        /* backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px); */
        /* transition: background 0.3s, box-shadow 0.3s; */
    }

    .vuecal--date-picker:not(.vuecal--day-view) .vuecal__cell--current .vuecal__cell-content, .vuecal--date-picker:not(.vuecal--day-view) .vuecal__cell--today .vuecal__cell-content{
        background-color: var(--uki-brand, rgba(185, 77, 31, 0.8));
        color: #fff;
        border-color: var(--uki-brand-strong, #a94311);
    }
    .vuecal--date-picker:not(.vuecal--day-view) .vuecal__cell--selected .vuecal__cell-content{
        background: #fff;
        color:var(--uki-link, #a33000);
    }
    .vuecal--date-picker .vuecal__title-bar{
        background: var(--uki-table-head, rgba(185, 77, 31, 0.8));
    }
    .vuecal__arrow i.angle{
        color: #fff;
    }
    .vuecal__title button{
        color: #fff;
        font-weight: bold;
    }
    .vuecal__event-title,
    .vuecal__cell-events-count{
        background: var(--uki-brand, rgba(185, 77, 31, 0.8));
        color: #fff;
    }
    .vuecal--date-picker.glass:hover {
      box-shadow: 0 8px 32px 0 rgba(31,38,135,0.22);
      background: rgba(255,255,255,0.28);
      /* transition: background 0.3s, box-shadow 0.3s; */
      cursor: pointer;
    }
    .today-col-gap {
      gap: 15px; /* atur jarak sesuai kebutuhan */
    }

    /* hp */
    @media (max-width: 540px) {
      .event-glass {
        margin-bottom: 10px !important;
      }
      .vuecal--date-picker.fixed-calendar-height {
        margin-bottom: 12px !important;
      }
      .no-x-padding {
    padding-left: 15px !important;
    padding-right: 15px !important;
  }
    }

    @media (max-width: 1024px) {
  .vuecal--date-picker.fixed-calendar-height,
  .event-glass {
    height: 300px !important;   /* atur sesuai kebutuhan */
    min-height: 280px !important;
    max-height: 340px !important;
  }
}

</style>
<script>
  import ResponseAlert from '@/components/response_alert';
  import VueCal from 'vue-cal';
  import 'vue-cal/dist/vuecal.css';
  export default {
    name: 'TaskEvent',
    components: {
        ResponseAlert,
        VueCal,
    },
    data: function () {
      return {
        events: [],
        currentTime: '',
        selected_id: 0,
        models: {
            date: "",
            title: ""
        },
        event_higlights: [],
        currentMonth: this.getCurrentMonth(),
        currentMonthName: this.getMonthName(this.getCurrentMonth()),
        todayDate: this.getCurrentDate(),
        todayTime: this.getCurrentTime(),
      }
    },
    created() {
      this.getEvents();
    },
    mounted() {
      setInterval(() => {
        this.todayTime = this.getCurrentTime();
      }, 1000);
    },
    methods: {
      getMonthName(month) {
          const months = [
              'January', 'February', 'March', 'April', 'May', 'June',
              'July', 'August', 'September', 'October', 'November', 'December'
          ];
          let monthIndex = parseInt(month.split('-')[1]) - 1;
          return months[monthIndex];
      },
      // Method untuk perubahan bulan
      changeMonth(direction) {
          let currentDate = new Date(this.currentMonth + "-01");
          currentDate.setMonth(currentDate.getMonth() + direction);
          this.currentMonth = this.formatMonth(currentDate);
          this.currentMonthName = this.getMonthName(this.currentMonth);
          this.getEvents();  // Panggil ulang data untuk bulan baru
      },

      // Format bulan menjadi string "YYYY-MM"
       formatMonth(date) {
          let month = date.getMonth() + 1;
          let year = date.getFullYear();
          return `${year}-${month < 10 ? '0' + month : month}`;
       },

      // Mendapatkan bulan saat ini
      getCurrentMonth() {
          let currentDate = new Date();
          return this.formatMonth(currentDate);
      },
      getEvents(){
          let _ = this
          _.$axios.get('event', {
              params: {
                  per_page: "All",
                  branch_id: this.$cookies.get('branchId'),
                  orderby: 'date',
                  sort: 'asc',
                  month: this.currentMonth // Menambahkan parameter bulan
              }
          }).then(res => {
              _.events = res.data.data;
              _.events.map((v) => {
                  _.event_higlights.push({
                      start: v.date,
                      end: v.date,
                      title: v.title,
                  });
              });
          });
      },
      addEvent() {
          const _ = this;
          _.models = {
              date: "",
              title: ""
          };
          _.$bvModal.show('eventModal');
      },
      editEvent(model){
          const _ = this;
          _.selected_id = model.id;
          _.models.title  = model.title;
          _.models.date  = model.date;
          _.$bvModal.show('eventModal');
      },
      hide() {
          this.$bvModal.hide('eventModal');
      },
      save(){
          const _ = this;
		        _.$validator.validate().then(valid => {
				      if (valid) {
					      let request = "";
					        if (_.selected_id === 0) {
					            request = _.$axios.post('event', _.models);
				          } else {
					          request = _.$axios.post(`event/${_.selected_id}`, _.models);
				          }
				          request
						      .then((resp) => {
                    _.hide();
                    _.getEvents();
                  })
					      .catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
			        } else {
				        window.scrollTo(0, 0);
  			      }
			      });
        },
        destroy(id) {
			    const _ = this;
		        _.$dialog.confirm('Are you sure want to delete this data?', {
			        "okText": "Yes",
			        "cancelText": "No"
			      })
			  .then(() => {
			    _.$axios.delete(`event/${id}`)
			      .then(res => {
				      _.getEvents();
			      })
			  }).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
		  },
      getCurrentDate() {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: '2-digit' };
        let date = new Date().toLocaleDateString('en-GB', options);
        return date.replace(/(\w+)(\s)/, '$1, ');
      },
      getCurrentTime() {
        return new Date().toLocaleTimeString();
      },
    },
    computed: {
      todayDateNumber() {
        return new Date().getDate();
      },
      todayDayName() {
        const options = { weekday: 'long' };
        return new Date().toLocaleDateString('en-GB', options);
      },
      todayMonthYear() {
        const options = { month: 'long', year: 'numeric' };
        return new Date().toLocaleDateString('en-GB', options);
      },
      todayDateNumberColor() {
        // Jika hari Minggu, warna merah
        return this.todayDayName === 'Sunday' ? 'rgba(199, 6, 6, 0.7)' : 'rgb(85, 85, 85)';
      },
      todayDayNameColor() {
        // Jika hari Minggu, warna merah
        return this.todayDayName === 'Sunday' ? 'rgba(199, 6, 6, 0.7)' : '#ffffff';
      },
      todayMonthYearColor() {
        // Jika hari Minggu, warna merah
        return this.todayDayName === 'Sunday' ? 'rgba(199, 6, 6, 0.7)' : 'rgb(85, 85, 85)';
      },
      todayEventTitle() {
        const today = new Date();
        const todayStr = today.toISOString().slice(0, 10); // format: YYYY-MM-DD
        const found = this.events.find(ev => ev.date === todayStr);
        return found ? found.title : '';
      },
    },
  }
  </script>