<template>
  <div class="app">
    <div class="app-body">
      <AppSidebar v-if="format !== 'lite'" fixed>
        <div class="sidebar-logo">
          <img
            :src="sidebarLogoUrl"
            style="width: 100%;height: 100%;"
            alt="Sidebar Logo"
            @error="onLogoError"
          >
        </div>
        <SidebarNav :navItems="nav"></SidebarNav>
      </AppSidebar>
      <main class="main">
        <AppHeader v-if="format !== 'lite'" fixed>
          <SidebarToggler class="d-lg-none" display="md" mobile />
          <SidebarToggler class="d-md-down-none" display="lg" />
          <div class="date-time-header d-none d-md-flex">
            <span class="date-text">{{ currentDate }}</span>
            <span class="time-text">{{ currentTime }}</span>
          </div>
          <b-navbar-nav class="ml-auto">
            <Notification ref="notification"/>
            <DefaultHeaderDropdownAccnt />
          </b-navbar-nav>
        </AppHeader>
        <div :class="'container-fluid ' + (format === 'lite' ? 'm-0' : '')">
          <router-view @getUnreadNotif="getUnreadNotif"></router-view>
        </div>
      </main>
    </div>
    <spinner />
    <div class="copyright-bottom">
      Copyright &copy; {{ new Date().getFullYear() }} ukiworkshop. All rights reserved.
    </div>
  </div>
</template>
<style src="vue-multiselect/dist/vue-multiselect.min.css"></style>
<style>
.date-time-header {
  display: flex;
  align-items: flex-end;
  justify-content: left;
  flex: 1 1 0%;
  font-weight: 500;
  color: rgb(85, 85, 85);
}
.date-text {
  font-size: 18px;
  margin-right: 10px;
}
.time-text {
  font-size: 13px;
  opacity: 0.85;
  letter-spacing: 1px;
  margin-bottom: 3px;
}
</style>

<script>
  import {
    Header as AppHeader,
    SidebarToggler,
    Sidebar as AppSidebar,
    SidebarNav,
  } from '@coreui/vue'
  import DefaultHeaderDropdownAccnt from './DefaultHeaderDropdownAccnt'
  import Spinner from "@/components/spinner"
  import Notification from './Notification'

  export default {
    name: 'DefaultContainer',
    components: {
      AppHeader,
      AppSidebar,
      DefaultHeaderDropdownAccnt,
      SidebarToggler,
      SidebarNav,
      Spinner,
      Notification,
    },
    data() {
      return {
        nav: [],
        user: this.$store.state.user,
        format: this.$route.query.format,
        currentDate: this.getCurrentDate(),
        currentTime: this.getCurrentTime(),
      }
    },
    created() {
      const _ = this;
      _.getMenu();
    },
    mounted() {
      this.updateTime();
      setInterval(this.updateTime, 1000);
    },
    methods: {
      getMenu() {
        let _ = this
        _.$axios.get('auth/mymenu')
          .then(resp => {
            const menu = resp.data.data;
            menu.map(val => {
              if (!val.children || !val.children.length) {
                delete val.children;
            }
            _.nav.push(val);
          });
          }).catch(e => {
            console.log(e)
          })
      },
      getUnreadNotif(){
        this.$refs.notification.getUnreadNotif();
      },
      onLogoError(e) {
        // Jika gagal load logo, fallback ke default
        e.target.src = 'img/logo.png';
      },
      // getCurrentDate() {
      //   const options = { weekday: 'long', year: 'numeric', month: 'long', day: '2-digit' };
      //   let date = new Date().toLocaleDateString('en-GB', options);
      //   return date.replace(/(\w+)(\s)/, '$1, ');
      // },
      getCurrentDate() {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: '2-digit' };
        return new Date().toLocaleDateString('en-GB', options);
      },
      getCurrentTime() {
        return new Date().toLocaleTimeString();
      },
      updateTime() {
        this.currentTime = this.getCurrentTime();
      },
    },
    computed: {
      name() {
        return this.$route.name
      },
      list() {
        return this.$route.matched.filter((route) => route.meta.label)
      },
      sidebarLogoUrl() {
        // Cek jika ada logo cabang
        const logo = this.user && this.user.branch && this.user.branch.sidebar_logo
          ? this.user.branch.sidebar_logo
          : null;
        if (logo) {
          let baseUrl = process.env.VUE_APP_API || '';
          baseUrl = baseUrl.replace(/\/api\/v1\/?$/, ''); // hapus /api/v1 di akhir
          return `${baseUrl}/img/sidebar_logo/${logo}`;
        }
        // Jika tidak ada, pakai logo default
        return 'img/logo.png';
      }
    }
  }
</script>