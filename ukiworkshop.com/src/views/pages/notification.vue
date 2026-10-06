<template>
  <div class="animated fadeIn">
    <b-card>
		  <div class="d-flex justify-content-between mb-2">
        <strong class="card-title">Notifications</strong>
        <button class="btn btn-warning btn-sm" @click="readAll">Read All</button>
      </div>
      <b-row>
        <b-col sm="12">
            <div v-for="(v,k) in notification" :key="k" @click="read(v)" :class="'notif-item ' + (!v.is_read ? 'unread':'')">
                <p class="title">{{ v.title }}</p>
                <p class="message">{{ v.message }}</p>
                <p class="date">{{ v.created_at | formatDateTime }}</p>
            </div>
        </b-col>
      </b-row>
    </b-card>
  </div>
</template>
<style>
.notif-item {
    background: rgba(255,255,255,0.8);
    border: 1px solid rgba(255,255,255,0.5);
    border-radius: 15px;
    box-shadow: 0 2px 8px 0 rgba(31,38,135,0.10);
    /* backdrop-filter: blur(10px); */
    /* -webkit-backdrop-filter: blur(10px); */
    padding: 14px 18px 14px 18px;
    cursor: pointer;
    margin-bottom: 16px;
    position: relative;
    color: var(--uki-header-text, #502814);
    opacity: 0;
    transform: translateY(20px);
    animation: notif-fadein 0.6s cubic-bezier(.4,2,.6,1) forwards;
    transition: transform 0.3s;
}
@keyframes notif-fadein {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.notif-item.unread {
    background: var(--uki-brand-glass, rgba(185, 77, 31, 0.85));
    color: #fff;
    box-shadow: 0 2px 8px 0 var(--uki-brand-weak, rgba(185,77,31,0.18));
}
.notif-item:hover {
    box-shadow: 0 4px 16px 0 rgba(31,38,135,0.18);
    transform: translateY(20px);
    animation: notif-fadein 0.6s cubic-bezier(.4,2,.6,1) forwards;
    transition: transform 0.3s;
}
.notif-item.unread .title,
.notif-item.unread .date,
.notif-item.unread p{
  color:#fff;
}
.notif-item .title{
    font-weight: bold;
    margin-bottom: 2px;
}
.notif-item .date{
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 13px;
    color: #4b4b4b;
}
.notif-item p{
    margin: 0;
}
</style>
<script>
export default {
  name: 'dashboard',
  data: function () {
    return {
      notification: [],
    }
  },
  created() {
    this.getNotifications();
  },
  methods: {
    getNotifications(){
      let _ = this
      _.$axios.get('notification', {
          params: {
              orderby: 'created_at',
              sort: 'desc'
          }
      }).then(res => {
        _.notification = res.data.data.data;
      });
    },
    read(data) {
        const _ = this;
        _.$axios.post('notification/read/' + data.id).then(() => {
          _.$emit("getUnreadNotif");
          window.location = data.link;
        });
    },
    readAll() {
        const _ = this;
        _.$axios.post('notification/read-all').then(() => {
          _.$emit("getUnreadNotif");
          _.getNotifications();
        });
    },
  }
}
</script>