<template>
    <div>
        <router-link to="/notification" style="position:relative;">
            <span v-if="unread_notif > 0" class="badge-notif">{{unread_notif}}</span>
            <img :src="'/img/bell.png'" width="30" height="30"/>
        </router-link>
        <b-modal id="notif_modal" size="md" hide-footer hide-header>
			<div class="modal-body">
				<b-row class="position-relative">
                    <button module_type="button" class="icon-close" @click="$bvModal.hide('notif_modal')"></button>
					<b-col md="12" class="cursor-pointer" @click="read(notif)">
                        <h5 class="fw-700">{{notif.title}}</h5>
                        <p>{{notif.message}}</p>
                    </b-col>
				</b-row>
			</div>
		</b-modal>
    </div>
</template>
<style>
.b-modal .modal-content,
.modal-content {
  background: rgba(255, 255, 255, 0.95) !important;
  color: var(--uki-text-body, rgba(185, 77, 31, 0.8)) !important;
  border-radius: 18px !important;
  border: 1px solid rgba(255,255,255,0.25) !important;
  /* box-shadow: 0 8px 32px 0 rgba(31,38,135,0.13) !important; */
  transition: background 0.3s, transform 0.3s;
  opacity: 0;
  transform: translateY(30px) scale(0.98);
  animation: modal-fadein 0.5s cubic-bezier(.4,2,.6,1) forwards;
}
@keyframes modal-fadein {
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

/* Hover pada isi modal */
.modal-content:hover {
  box-shadow: 0 4px 16px 0 rgba(31,38,135,0.18) !important;
  transform: translateY(-2px) scale(1.01);
}

/* Hover pada tombol close */
.icon-close:hover {
  background: var(--uki-brand-deep, #b94d1f);
  color: #fff;
  transition: background 0.2s, color 0.2s;
}

/* (Opsional) Hover pada judul/modal body */
.modal-body:hover h5,
.modal-body:hover p {
  color: var(--uki-link, #a33000);
  transition: color 0.2s;
}
.modal-body {
  background: rgba(255, 255, 255, 0.8) !important;
  border-radius: 18px;
  padding: 1rem;
}
.icon-close{
    position: absolute;
    top: -3rem;
    right: -2rem;
    color: #2b2b2b;
    font-size: 2rem;
    border: none;
    background: #7f7f7f;
    font-weight: bold;
    padding: 0;
    border-radius: 50%;
}
.badge-notif{
    background: #e00;
    color: #fff;
    font-size: 13px;
    position: absolute;
    top: -10px;
    right: -3px;
    z-index: 1000;
    padding: 0 5px;
    font-weight: bold;
    border-radius: 50%;
}
</style>
<script>
  import Pusher from "pusher-js";
  export default {
    name: 'Notification',
    data: function () {
      return {
        unread_notif: 0,
        notif: {
            id: "",
            module_type: "",
            module_id: "",
            title: "",
            message: "",
        }
      }
    },
    methods: {
        initPusher() {
            let _ = this
            const pusher = new Pusher(process.env.VUE_APP_PUSHER_KEY, { cluster: process.env.VUE_APP_PUSHER_CLUSTER })
            const channel = pusher.subscribe('notification-channel');
            channel.bind('notification', function(data) {
                if(data.user_id == _.$store.state.user.id){
                    _.getUnreadNotif();
                    _.showNotifModal(data);
                }
            });
        },
        getUnreadNotif(){
            let _ = this
            _.$axios.get('notification', {
                params: {
                    is_read: 0
                }
            }).then(resp => {
                _.unread_notif = resp.data.data.total;
            });
        },
        showNotifModal(data){
            const _ = this;
            _.notif = data.data;
            _.$bvModal.hide('notif_modal');
            _.$bvModal.show('notif_modal');
            _.playNotif();
        },
        read(data) {
            const _ = this;
            _.$axios.post('notification/read/' + data.id).then(() => {
                _.$bvModal.hide('notif_modal');
                _.getUnreadNotif();
                window.location = data.link;
            });
        },
        playNotif(){
            let audio = new Audio('/audio/happy_bells.wav');
            // let audio = new Audio('/audio/notif_1.mp3');
            audio.play();
        }
    },
    mounted(){
        this.initPusher();
        this.getUnreadNotif();
    },
  }
</script>