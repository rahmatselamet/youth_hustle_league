// import Vue from 'vue';
// import Router from 'vue-router';
// import axios from 'axios';
// import store from '@/store/store.js';
// import role from '@/routers/setting/role';
// import user from '@/routers/information/user';
// import media from '@/routers/media';
// import color from '@/routers/setting/color';
// import stall from '@/routers/setting/stall';
// import satuan from '@/routers/setting/satuan';
// import customer_type from '@/routers/setting/customer_type';
// import branch from '@/routers/setting/branch';
// import brand from '@/routers/setting/brand';
// import types from '@/routers/setting/type';
// import model from '@/routers/setting/model';
// import division_service from '@/routers/setting/division_service';
// import division_part from '@/routers/setting/division_part';
// import type_of_part from '@/routers/setting/type_of_part';
// import unique_part from '@/routers/information/sparepart/unique_part';
// import asset_type from '@/routers/setting/asset_type';
// import customer from '@/routers/information/customer';
// import supplier from '@/routers/information/supplier';
// import vendor from '@/routers/information/vendor';
// import service from '@/routers/information/service';
// import sparepart from '@/routers/information/sparepart';
// import asset from '@/routers/setting/asset';
// import discount from '@/routers/setting/discount';
// import wallet from '@/routers/setting/wallet';
// import master_estimation from '@/routers/setting/master_estimation';
// import estimation from '@/routers/vehicle_service/estimation';
// import work_order from '@/routers/vehicle_service/work-order';
// import work_order_facture from '@/routers/vehicle_service/facture';
// import purchase_order from '@/routers/purchase/purchase_order';
// import purchase_order_receive from '@/routers/purchase/purchase_order_receive';
// import purchase_order_facture from '@/routers/purchase/purchase_order_facture';
// import payment_method from '@/routers/setting/payment_method';
// import sales_order from '@/routers/sales/sales_order/';
// import sales_order_facture from '@/routers/sales/sales_order_facture';
// import stock_card from '@/routers/stock_card';
// import cashflow from '@/routers/wallet/cashflow';
// import outcome from '@/routers/outcome/outcome';
// import outcome_facture from '@/routers/outcome/outcome_facture';
// import customer_deposit from '@/routers/wallet/customer_deposit';
// import consumable from '@/routers/consumable/';
// import work_order_facture_recap from '@/routers/recap/work_order_facture_recap';
// import purchase_order_facture_recap from '@/routers/recap/purchase_order_facture_recap';
// import sales_order_facture_recap from '@/routers/recap/sales_order_facture_recap';
// import coupon_service_recap from '@/routers/recap/coupon_service_recap';
// import outcome_facture_recap from '@/routers/recap/outcome_facture_recap';
// import outcome_purpose from '@/routers/setting/outcome_purpose';
// import wallet_transaction from '@/routers/wallet/wallet_transaction';
// import report_service_income from '@/routers/report/service_income';
// import report_unit_enter from '@/routers/report/unit_enter';
// import report_stock_sparepart from '@/routers/report/stock_sparepart';
// import report_outcome from '@/routers/report/outcome';
// import report_service from '@/routers/report/service';
// import report_part from '@/routers/report/part';
// import report_productivity from '@/routers/report/productivity';
// import report_income from '@/routers/report/income';
// import report_receive from '@/routers/report/receive';
// import report_customer_deposit from '@/routers/report/customer_deposit';
// import report_sales_order from '@/routers/report/sales_order';
// import report_purchase_order from '@/routers/report/purchase_order';
// import report_supplier from '@/routers/report/supplier';
// import report_stock_opname from '@/routers/report/stock_opname';
// import report_order_part from '@/routers/report/order_part';
// import report_unit_service from '@/routers/report/unit_service';
// import daily from '@/routers/report/daily';
// import monthly from '@/routers/report/monthly';
// import budget from '@/routers/setting/budget';
// import shiftschedule from '@/routers/information/shiftschedule';

// // hrd
// import employee_grade from '@/routers/setting/employee_grade';
// import employee_level from '@/routers/setting/employee_level';
// // import salary_component from '@/routers/setting/salary_component';
// import attendance from '@/routers/hrd/attendance';
// import cleanliness from '@/routers/hrd/cleanliness';
// import sop_score from '@/routers/hrd/sop_score';
// import payslip from '@/routers/hrd/payslip';
// import duty_permission from '@/routers/hrd/duty_permission';
// import part_warranty_claim from '@/routers/information/sparepart/part_warranty_claim';

// // Containers
// const DefaultContainer = () =>
//     import ('@/containers/DefaultContainer')
//     //page
// const Login = () =>
//     import ('@/views/auth/login')
// const Page404 = () =>
//     import ('@/views/pages/page_404')
// const Page403 = () => import ('@/views/pages/page_403')
// const Page500 = () =>
//     import ('@/views/pages/page_500')
// const Dashboard = () =>
//     import ('@/views/pages/dashboard')
// const ChangeProfile = () =>
//     import ('@/views/auth/change_profile')
// const ChangePassword = () =>
//     import ('@/views/auth/change_password')
// const Notification = () =>
//     import ('@/views/pages/notification')
// Vue.use(Router)

// const router = new Router({
//     mode: 'hash', // https://router.vuejs.org/api/#mode
//     linkActiveClass: 'open active',
//     scrollBehavior: () => ({ y: 0 }),
//     routes: [{
//             path: '/',
//             redirect: '/dashboard',
//             name: 'home',
//             component: DefaultContainer,
//             meta: {
//                 label: "Home",
//             },
//             children: [{
//                     path: 'dashboard',
//                     name: 'Dashboard',
//                     component: Dashboard,
//                     meta: {
//                         auth: true,
//                         permission: {
//                             link: "dashboard",
//                             action: "",
//                         }
//                     }
//                 },{
//                     path: '/notification',
//                     name: 'notification',
//                     component: Notification,
//                 }, {
//                     path: 'change-profile',
//                     name: 'Change Profile',
//                     component: ChangeProfile,
//                     meta: {
//                         auth: true,
//                         label: 'Edit Profil',
//                         permission: {
//                             link: "",
//                         }
//                     }
//                 }, {
//                     path: 'change-password',
//                     name: 'Change Password',
//                     component: ChangePassword,
//                     meta: {
//                         auth: true,
//                         label: 'Edit Password',
//                         permission: {
//                             link: "",
//                         }
//                     }
//                 },
//                 budget,
//                 role,
//                 user,
//                 media,
//                 color,
//                 stall,
//                 satuan,
//                 customer_type,
//                 branch,
//                 customer,
//                 supplier,
//                 vendor,
//                 brand,
//                 types,
//                 model,
//                 master_estimation,
//                 division_service,
//                 division_part,
//                 type_of_part,
//                 unique_part,
//                 asset_type,
//                 service,
//                 sparepart,
//                 asset,
//                 discount,
//                 wallet,
//                 estimation,
//                 work_order,
//                 work_order_facture,
//                 purchase_order,
//                 purchase_order_receive,
//                 purchase_order_facture,
//                 sales_order,
//                 sales_order_facture,
//                 cashflow,
//                 outcome,
//                 customer_deposit,
//                 outcome_facture,
//                 payment_method,
//                 stock_card,
//                 consumable,
//                 outcome_purpose,
//                 wallet_transaction,
//                 work_order_facture_recap,
//                 purchase_order_facture_recap,
//                 sales_order_facture_recap,
//                 coupon_service_recap,
//                 outcome_facture_recap,
//                 report_service_income,
//                 report_unit_enter,
//                 report_stock_sparepart,
//                 report_outcome,
//                 report_service,
//                 report_part,
//                 report_productivity,
//                 report_income,
//                 report_receive,
//                 report_customer_deposit,
//                 report_sales_order,
//                 report_purchase_order,
//                 report_supplier,
//                 report_stock_opname,
//                 report_order_part,
//                 report_unit_service,
//                 daily,
//                 monthly,
//                 //salary_component,
//                 employee_grade,
//                 employee_level,
//                 attendance,
//                 cleanliness,
//                 sop_score,
//                 payslip,
//                 shiftschedule,
//                 duty_permission,
//                 part_warranty_claim,
//             ]
//         },
//         {
//             path: '/login',
//             name: 'login',
//             component: Login,
//         },
//         {
//             path: '/404',
//             name: 'page404',
//             component: Page404,
//         },
//         {
//             path: '/403',
//             name: 'page403',
//             component: Page403,
//         },
//         {
//             path: '/500',
//             name: 'page500',
//             component: Page500,
//         }
//     ]
// });

// router.beforeEach((to, from, next) => {
//     /* auth middleware */
//     if(store.state.user){
//         if(!store.state.user.id){
//             axios.get("auth/me").then(res => {
//                 store.dispatch('setUser', res.data.data);
//             });
//         }
//     }

//     if (to.matched.some(record => record.meta.auth)) {
//         //check page and action permission
//         if (to.matched.some(record => record.meta.permission)) {
//             let permission = to.meta.permission
//             if(permission.link){
//                 axios.post('auth/check-permission', {
//                     "link": permission.link,
//                     "action": permission.action
//                 }).then(resp => {
//                     store.commit('set_permission', resp.data.data)
//                     next();
//                 });
//             } else {
//                 next();
//             }
//         } else {
//             next();
//         }
//     } else {
//         next();
//     }
// });

// export default router

import Vue from 'vue';
import Router from 'vue-router';
import axios from 'axios';
import store from '@/store/store.js';
import { applyTheme, refreshBackground, cacheBackground, applyPublicTheme, applyUserTheme, isPublicPath } from '@/utils/theme.js';
import role from '@/routers/setting/role';
import user from '@/routers/information/user';
import media from '@/routers/media';
import color from '@/routers/setting/color';
import stall from '@/routers/setting/stall';
import satuan from '@/routers/setting/satuan';
import customer_type from '@/routers/setting/customer_type';
import branch from '@/routers/setting/branch';
import brand from '@/routers/setting/brand';
import types from '@/routers/setting/type';
import model from '@/routers/setting/model';
import division_service from '@/routers/setting/division_service';
import division_part from '@/routers/setting/division_part';
import type_of_part from '@/routers/setting/type_of_part';
import unique_part from '@/routers/information/sparepart/unique_part';
import asset_type from '@/routers/setting/asset_type';
import customer from '@/routers/information/customer';
import supplier from '@/routers/information/supplier';
import vendor from '@/routers/information/vendor';
import service from '@/routers/information/service';
import sparepart from '@/routers/information/sparepart';
import asset from '@/routers/setting/asset';
import discount from '@/routers/setting/discount';
import wallet from '@/routers/setting/wallet';
import master_estimation from '@/routers/setting/master_estimation';
import estimation from '@/routers/vehicle_service/estimation';
import work_order from '@/routers/vehicle_service/work-order';
import work_order_facture from '@/routers/vehicle_service/facture';
import purchase_order from '@/routers/purchase/purchase_order';
import purchase_order_receive from '@/routers/purchase/purchase_order_receive';
import purchase_order_facture from '@/routers/purchase/purchase_order_facture';
import payment_method from '@/routers/setting/payment_method';
import sales_order from '@/routers/sales/sales_order/';
import sales_order_facture from '@/routers/sales/sales_order_facture';
import delivery_schedule from '@/routers/sales/delivery_schedule';
import stock_card from '@/routers/stock_card';
import cashflow from '@/routers/wallet/cashflow';
import outcome from '@/routers/outcome/outcome';
import outcome_facture from '@/routers/outcome/outcome_facture';
import customer_deposit from '@/routers/wallet/customer_deposit';
import consumable from '@/routers/consumable/';
import work_order_facture_recap from '@/routers/recap/work_order_facture_recap';
import purchase_order_facture_recap from '@/routers/recap/purchase_order_facture_recap';
import sales_order_facture_recap from '@/routers/recap/sales_order_facture_recap';
import coupon_service_recap from '@/routers/recap/coupon_service_recap';
import outcome_facture_recap from '@/routers/recap/outcome_facture_recap';
import outcome_purpose from '@/routers/setting/outcome_purpose';
import wallet_transaction from '@/routers/wallet/wallet_transaction';
import report_service_income from '@/routers/report/service_income';
import report_unit_enter from '@/routers/report/unit_enter';
import report_stock_sparepart from '@/routers/report/stock_sparepart';
import report_outcome from '@/routers/report/outcome';
import report_service from '@/routers/report/service';
import report_part from '@/routers/report/part';
import report_productivity from '@/routers/report/productivity';
import report_income from '@/routers/report/income';
import report_receive from '@/routers/report/receive';
import report_customer_deposit from '@/routers/report/customer_deposit';
import report_sales_order from '@/routers/report/sales_order';
import report_purchase_order from '@/routers/report/purchase_order';
import report_supplier from '@/routers/report/supplier';
import report_stock_opname from '@/routers/report/stock_opname';
import report_order_part from '@/routers/report/order_part';
import report_unit_service from '@/routers/report/unit_service';
import report_follow_up from '@/routers/report/follow_up';
import daily from '@/routers/report/daily';
import monthly from '@/routers/report/monthly';
import budget from '@/routers/setting/budget';
import shiftschedule from '@/routers/information/shiftschedule';

// hrd
import employee_grade from '@/routers/setting/employee_grade';
import employee_level from '@/routers/setting/employee_level';
// import salary_component from '@/routers/setting/salary_component';
import attendance from '@/routers/hrd/attendance';
import cleanliness from '@/routers/hrd/cleanliness';
import sop_score from '@/routers/hrd/sop_score';
import payslip from '@/routers/hrd/payslip';
import duty_permission from '@/routers/hrd/duty_permission';
import part_warranty_claim from '@/routers/information/sparepart/part_warranty_claim';

// Containers
const DefaultContainer = () =>
    import ('@/containers/DefaultContainer')
const Login = () =>
    import ('@/views/auth/login')
const Page404 = () =>
    import ('@/views/pages/page_404')
const Page403 = () => import ('@/views/pages/page_403')
const Page500 = () =>
    import ('@/views/pages/page_500')
const Dashboard = () =>
    import ('@/views/pages/dashboard')
const ChangeProfile = () =>
    import ('@/views/auth/change_profile')
const ChangePassword = () =>
    import ('@/views/auth/change_password')
const Notification = () =>
    import ('@/views/pages/notification')
const Landing = () =>
    import ('@/views/pages/landing')
Vue.use(Router)

const router = new Router({
    mode: 'hash', // https://router.vuejs.org/api/#mode
    linkActiveClass: 'open active',
    scrollBehavior: () => ({ y: 0 }),
    routes: [{
            path: '/',
            name: 'Landing',
            component: Landing,
        },
        {
            path: '/',
            redirect: '/dashboard',
            name: 'home',
            component: DefaultContainer,
            meta: {
                label: "Home",
            },
            children: [{
                    path: 'dashboard',
                    name: 'Dashboard',
                    component: Dashboard,
                    meta: {
                        auth: true,
                        permission: {
                            link: "dashboard",
                            action: "",
                        }
                    }
                },{
                    path: '/notification',
                    name: 'notification',
                    component: Notification,
                }, {
                    path: 'change-profile',
                    name: 'Change Profile',
                    component: ChangeProfile,
                    meta: {
                        auth: true,
                        label: 'Edit Profil',
                        permission: {
                            link: "",
                        }
                    }
                }, {
                    path: 'change-password',
                    name: 'Change Password',
                    component: ChangePassword,
                    meta: {
                        auth: true,
                        label: 'Edit Password',
                        permission: {
                            link: "",
                        }
                    }
                },
                budget,
                role,
                user,
                media,
                color,
                stall,
                satuan,
                customer_type,
                branch,
                customer,
                supplier,
                vendor,
                brand,
                types,
                model,
                master_estimation,
                division_service,
                division_part,
                type_of_part,
                unique_part,
                asset_type,
                service,
                sparepart,
                asset,
                discount,
                wallet,
                estimation,
                work_order,
                work_order_facture,
                purchase_order,
                purchase_order_receive,
                purchase_order_facture,
                sales_order,
                sales_order_facture,
                delivery_schedule,
                cashflow,
                outcome,
                customer_deposit,
                outcome_facture,
                payment_method,
                stock_card,
                consumable,
                outcome_purpose,
                wallet_transaction,
                work_order_facture_recap,
                purchase_order_facture_recap,
                sales_order_facture_recap,
                coupon_service_recap,
                outcome_facture_recap,
                report_service_income,
                report_unit_enter,
                report_stock_sparepart,
                report_outcome,
                report_service,
                report_part,
                report_productivity,
                report_income,
                report_receive,
                report_customer_deposit,
                report_sales_order,
                report_purchase_order,
                report_supplier,
                report_stock_opname,
                report_order_part,
                report_unit_service,
                report_follow_up,
                daily,
                monthly,
                //salary_component,
                employee_grade,
                employee_level,
                attendance,
                cleanliness,
                sop_score,
                payslip,
                shiftschedule,
                duty_permission,
                part_warranty_claim,
            ]
        },
        {
            path: '/login',
            name: 'login',
            component: Login,
        },
        {
            path: '/404',
            name: 'page404',
            component: Page404,
        },
        {
            path: '/403',
            name: 'page403',
            component: Page403,
        },
        {
            path: '/500',
            name: 'page500',
            component: Page500,
        }
    ]
});

// router.beforeEach((to, from, next) => {
//     /* auth middleware */
//     if(store.state.user){
//         if(!store.state.user.id){
//             axios.get("auth/me").then(res => {
//                 store.dispatch('setUser', res.data.data);
//             });
//         }
//     }

//     if (to.matched.some(record => record.meta.auth)) {
//         //check page and action permission
//         if (to.matched.some(record => record.meta.permission)) {
//             let permission = to.meta.permission
//             if(permission.link){
//                 axios.post('auth/check-permission', {
//                     "link": permission.link,
//                     "action": permission.action
//                 }).then(resp => {
//                     store.commit('set_permission', resp.data.data)
//                     next();
//                 });
//             } else {
//                 next();
//             }
//         } else {
//             next();
//         }
//     } else {
//         next();
//     }
// });

router.beforeEach(async (to, from, next) => {
    const token = Vue.prototype.$cookies.get('token');

    // Jika ada token tapi user belum ada id, fetch user dulu
    if (token && (!store.state.user || !store.state.user.id)) {
        try {
            const res = await axios.get("auth/me");
            store.dispatch('setUser', res.data.data);
            // Tema + background milik user (satu helper, biar konsisten)
            applyUserTheme(res.data.data);
            cacheBackground(res.data.data, res.data.data.branch);
        } catch (e) {
            Vue.prototype.$cookies.remove('token');
            store.dispatch('logout');
            return next('/login');
        }
    }

    // Jika route butuh auth
    if (to.matched.some(record => record.meta.auth)) {
        if (!store.state.user || !store.state.user.id) {
            return next('/login');
        }
        // Kembalikan tampilan milik user, mis. sesudah keluar dari halaman publik
        // (landing / login) supaya tidak tertinggal gaya bawaan aplikasi.
        applyUserTheme(store.state.user);

        // Cek permission
        if (to.matched.some(record => record.meta.permission)) {
            let permission = to.meta.permission;
            if (permission.link) {
                try {
                    const resp = await axios.post('auth/check-permission', {
                        "link": permission.link,
                        "action": permission.action
                    });
                    store.commit('set_permission', resp.data.data);
                    return next();
                } catch (e) {
                    return next('/403');
                }
            } else {
                return next();
            }
        } else {
            return next();
        }
    } else {
        // Jika sudah login dan akses '/', redirect ke dashboard
        if (to.path === '/' && store.state.user && store.state.user.id) {
            return next('/dashboard');
        }
        // Landing & Login: pakai tampilan bawaan aplikasi,
        // tidak ikut Color Theme / Text Color / Table Color / Background user.
        if (isPublicPath(to.path)) {
            applyPublicTheme();
        }
        return next();
    }
});

export default router