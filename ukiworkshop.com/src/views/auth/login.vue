<template>
  <div class="app flex-row align-items-center bg-white">
    <spinner/>
    <div class="container">
      <router-link
        to="/"
        class="btn btn-link position-absolute text-muted"
        style="top:18px; left:18px; z-index:10; font-size:14px;"
        title="back to home"
      >
        <i class="fa fa-arrow-left mr-2 text-muted"></i>Home Page
      </router-link>
      <b-row class="justify-content-center">
        <b-col cols="12" md="auto">
          <b-card-group>
            <b-card no-body class="p-5 login-card" style="border: 2px solid var(--uki-text-body, rgba(185, 77, 31, 0.8));">
              <b-card-body>
                <b-row>
                    <b-col md="12" class="text-center">
                      <img src="img/brand/logo.png" width="120">
                    </b-col>
                    <b-col md="12" class="text-center mb-4">
                      <img src="img/uki-workshop-straight.png" width="60%">
                    </b-col>
                </b-row>
                <ResponseAlert ref="response" />
                <form @submit.prevent="login" class="needs-validation" novalidate>
                  <div class="form-group" :class="{'has-error': errors.has('NIK') }">
                    <input v-model="models.nik" 
                      v-validate="'required'" 
                      name="NIK" 
                      class="form-control" 
                      type="text" 
                      placeholder="NIK">
                      <div class="help-block" v-if="errors.has('NIK')">
                        <p class="text-danger">{{ errors.first('NIK') }}</p>
                      </div>
                  </div>
                  <div class="form-group" :class="{'has-error': errors.has('password') }">
                    <div class="input-group group-transparent">
                      <input v-model="models.password" 
                        v-validate="'required'" 
                        name="password" 
                        class="form-control" 
                        :type="password_show ? 'text' : 'password'"
                        placeholder="Password">
                      <div class="input-group-prepend">
                        <span class="input-group-text cursor-pointer" @click="password_show = password_show ? false : true">
                          <i :class=" password_show ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                        </span>
                      </div>
                    </div>
                    <div class="help-block" v-if="errors.has('password')">
                      <p class="text-danger">{{ errors.first('password') }}</p>
                    </div>
                  </div>
                  <b-row>
                    <b-col cols="12">
                      <b-button type="submit" variant="primary" class="px-4 btn-block">Login</b-button>
                    </b-col>
                  </b-row>
                </form>
              </b-card-body>
            </b-card>
          </b-card-group>
          <div class="text-center mt-4 mb-2" style="font-size:10px; color:var(--uki-text-body, #b8540a); opacity:0.7;">
            <!-- &copy; {{ new Date().getFullYear() }} ukiworkshop.com. All rights reserved. -->
            This system and its contents are protected under applicable copyright laws.<br>
            Unauthorized duplication, distribution, or use is strictly prohibited.<br><br>
            <strong style="font-size:13px;">Copyright &copy; {{ new Date().getFullYear() }} ukiworkshop. All rights reserved</strong>
          </div>
        </b-col>
      </b-row>
    </div>
  </div>
</template>

<script>
import Spinner from "@/components/spinner";
import ResponseAlert from '@/components/response_alert';
export default {
  name: 'LoginPage',
  components: {
    Spinner,
    ResponseAlert,
  },
  data() {
    return {
      models : {},
			password_show: false,
    }
  },
  methods : {
    login(){
      const _ = this;
      _.$validator.validate().then(valid => {
        if (valid) {
          _.$axios.post('/login',_.models)
          .then(resp => {
            _.$store.dispatch('login',resp.data.data);
            _.$store.dispatch('setUser', resp.data.data);
            // Tambahkan redirect ke dashboard
            _. $router.push('/dashboard');
          })
          .catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
        }
      });
    }
  }
}
</script>
