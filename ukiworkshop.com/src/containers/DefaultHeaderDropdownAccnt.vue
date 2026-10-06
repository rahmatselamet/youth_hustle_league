<template>
  <AppHeaderDropdown right no-caret>
    <template slot="header" v-if="user">
      <!-- <img :src="user.photo" class="img-avatar" :alt="user.name" /> -->
      <div class="username mr-25 pull-right text-right ml-2">
        <p class="mb-0">{{ user.name }}</p>
        <p class="mb-0" v-if="user.role && user.role.name" style="font-size:13px;color:var(--uki-brand, #b94d1f);">
          {{ user.role.name }}
        </p>
        <p class="mb-0" v-if="user.branch && user.branch.name" style="font-size:8px;color:#666;">
          {{ user.branch.name }}
        </p>
      </div>
    </template>
    <template slot="dropdown">
      <b-dropdown-header tag="div" class="text-center">
        <strong>Account</strong>
      </b-dropdown-header>
      <a role="menuitem" href="#/change-profile" class="dropdown-item"><i class="fa fa-user" /> Change Profile</a>
      <a role="menuitem" href="#/change-password" class="dropdown-item"><i class="fa fa-key" /> Change Password</a>
      <a role="menuitem" href="#" v-on:click="logout" class="dropdown-item"><i class="fa fa-sign-out" /> Logout</a>
    </template>
  </AppHeaderDropdown>
</template>

<script>
  import {
    HeaderDropdown as AppHeaderDropdown
  } from '@coreui/vue'
  import {
    mapGetters
  } from 'vuex'

  export default {
    name: 'DefaultHeaderDropdownAccnt',
    components: {
      AppHeaderDropdown
    },
    computed: {
      ...mapGetters({
        user: 'user'
      })
    },
    methods: {
      logout() {
        let _ = this
        _.$store.dispatch('logout')
        _.$router.push('/login')
      }
    }
  }
</script>