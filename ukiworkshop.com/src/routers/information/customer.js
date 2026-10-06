// customer
const Listcustomer = () => import('@/views/information/customer/index')
const Formcustomer = () => import('@/views/information/customer/form')
const Viewcustomer = () => import('@/views/information/customer/view')

export default {
    path: 'customer',
    redirect: '/customer',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Customer'
    },
    children: [{
            path: '/',
            name: 'customer',
            component: Listcustomer,
            meta: {
                auth: true,
                label: 'Customer',
                permission: {
                    link: "customer",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addcustomer',
            component: Formcustomer,
            meta: {
                auth: true,
                label: 'Add Customer',
                permission: {
                    link: "customer",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editcustomer',
            component: Formcustomer,
            meta: {
                auth: true,
                label: 'Edit Customer',
                permission: {
                    link: "customer",
                    action: 'update'
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewcustomer',
            component: Viewcustomer,
            meta: {
                auth: true,
                label: 'View Customer',
                permission: {
                    link: "customer",
                    action: 'read'
                },
            }
        },
    ]
}