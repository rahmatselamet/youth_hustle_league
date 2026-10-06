// customer_type
const Listcustomer_type = () => import('@/views/setting/customer_type/index')
const Formcustomer_type = () => import('@/views/setting/customer_type/form')

export default {
    path: 'customer-type',
    redirect: '/customer-type',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Customer Type'
    },
    children: [{
            path: '/',
            name: 'customer-type',
            component: Listcustomer_type,
            meta: {
                auth: true,
                label: 'Customer Type',
                permission: {
                    link: "customer-type",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addcustomer_type',
            component: Formcustomer_type,
            meta: {
                auth: true,
                label: 'Add Customer Type',
                permission: {
                    link: "customer-type",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editcustomer_type',
            component: Formcustomer_type,
            meta: {
                auth: true,
                label: 'Edit Customer Type',
                permission: {
                    link: "customer-type",
                    action: 'update'
                },
            }
        },
    ]
}