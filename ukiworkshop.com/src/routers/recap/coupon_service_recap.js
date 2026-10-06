// Coupon Service
const ListCouponServiceRecap = () => import('@/views/recap/coupon_service_recap/index')
const FormCouponServiceRecap = () => import('@/views/recap/coupon_service_recap/form')
const ViewCouponServiceRecap = () => import('@/views/recap/coupon_service_recap/view')

export default {
    path: 'coupon-service-recap',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Coupon Service Recap'
    },
    children: [{
            path: '/',
            name: 'coupon-service-recap',
            component: ListCouponServiceRecap,
            meta: {
                auth: true,
                label: 'Coupon Service Recap',
                permission: {
                    link: "coupon-service-recap",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addCouponServiceRecap',
            component: FormCouponServiceRecap,
            meta: {
                auth: true,
                label: 'Add Coupon Service Recap',
                permission: {
                    link: "coupon-service-recap",
                    action: "create"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editCouponServiceRecap',
            component: FormCouponServiceRecap,
            meta: {
                auth: true,
                label: 'Edit Coupon Service Recap',
                permission: {
                    link: "coupon-service-recap",
                    action: "update"
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewCouponServiceRecap',
            component: ViewCouponServiceRecap,
            meta: {
                auth: true,
                label: 'View Coupon Service Recap',
                permission: {
                    link: "coupon-service-recap",
                    action: "read"
                },
            }
        },
    ]
}