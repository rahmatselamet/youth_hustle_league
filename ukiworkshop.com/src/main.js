// The Vue build version to load with the `import` command
// (runtime-only or standalone) has been set in webpack.base.conf with an alias.
import 'core-js/es6/promise'
import 'core-js/es6/string'
import 'core-js/es7/array'
// import cssVars from 'css-vars-ponyfill'
import Vue from 'vue'
import BootstrapVue from 'bootstrap-vue'
import App from './App'
import VeeValidate from 'vee-validate'
import router from './routers'
import axios from 'axios'
import store from './store/store.js'
import { applyTheme, refreshBackground, applyPublicTheme, isPublicUrl } from './utils/theme.js';

//date time
import moment from 'moment';

//dialog
import VuejsDialog from 'vuejs-dialog'
import 'vuejs-dialog/dist/vuejs-dialog.min.css'

//currency
import VueCurrencyFilter from 'vue-currency-filter'
import money from 'v-money'

//cookies
import VueCookies from 'vue-cookies';
Vue.use(VueCookies, { expires: '1d'});
Vue.prototype.$cookies = VueCookies;


// todo
// cssVars()
Vue.use(BootstrapVue)
Vue.use(VuejsDialog, {
    html: true,
    okText: 'OK',
    cancelText: 'Cancel',
})
Vue.use(VeeValidate)

Vue.use(VueCurrencyFilter, {
    symbol: '',
    thousandsSeparator: '.',
    fractionCount: 0,
    fractionSeparator: ',',
    symbolPosition: 'front',
    symbolSpacing: true
})
Vue.use(money, { precision: 0, thousands: '.' })

Vue.filter('formatDate', function(value, format = 'DD/MM/YYYY') {
    if (value) {
        return moment(String(value)).format(format)
    }
})


Vue.filter('formatDateTime', function(value, format = 'DD/MM/YYYY HH:mm') {
    if (value) {
        return moment(String(value)).format(format)
    }
})

Vue.filter('formatTime', function(value, format = 'HH:mm') {
    if (value) {
        return moment(String(value)).format(format)
    }
})

Vue.filter('decimalCurrency', function(value) {
    if (value === null || value === undefined || value === '') return '0';
    const num = Number(value);
    if (isNaN(num)) return value;
    if (num % 1 === 0) {
        return num.toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    } else {
        return num.toLocaleString('id-ID', { minimumFractionDigits: 3, maximumFractionDigits: 3 });
    }
})


// axios setting
Vue.prototype.$axios = axios
axios.defaults.baseURL = process.env.VUE_APP_API
axios.defaults.headers.get['Content-Type'] = 'application/json'

if (VueCookies.get('token')) {
    axios.defaults.headers.common['Authorization'] = "Bearer " + VueCookies.get('token');
}

axios.interceptors.request.use(function(config) {
    // store.commit('set_spinner', true)
    return config;
}, function(error) {
    return Promise.reject(error);
});

// 401 and 422 handle
axios.interceptors.response.use(function(response) {
    // store.commit('set_spinner', false);
    return response;
}, function(error) {
    // store.commit('set_spinner', false);
    if (error.response.status === 401) {
        store.dispatch('logout');
        router.push('/login');
    }
    if (error.response.status === 403) {
        router.push('/403');
    }
    if (error.response.status === 500) {
        // router.push('/500');
    }
    return Promise.reject(error);
})

try {
    // Halaman publik (landing & login) memakai tampilan bawaan aplikasi.
    // Tema / background milik user TIDAK diterapkan di sini.
    if (isPublicUrl()) {
        applyPublicTheme();
    } else {
        const savedTheme = localStorage.getItem('uki_theme');
        const savedText = localStorage.getItem('uki_text');
        const savedTable = localStorage.getItem('uki_table');
        if (savedTheme || savedText || savedTable) {
            applyTheme(savedTheme || 'default', savedText || 'brand', savedTable || 'theme');
        }
        // background: pakai cache dulu supaya tidak kedip sebelum /auth/me
        const savedBg = localStorage.getItem('uki_bg');
        if (savedBg) {
            try {
                const cfg = JSON.parse(savedBg);
                refreshBackground(cfg.user || {}, cfg.branch || {}, savedTheme || 'default');
            } catch (e) {}
        }
    }
} catch (e) {}

/* eslint-disable no-new */
new Vue({
    el: '#app',
    router,
    store,
    template: '<App/>',
    components: {
        App
    }
})