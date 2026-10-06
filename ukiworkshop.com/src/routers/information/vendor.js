// vendor
const Listvendor = () => import('@/views/information/vendor/index')
const Formvendor = () => import('@/views/information/vendor/form')
const ViewVendor = () => import('@/views/information/vendor/view')

export default {
    path: 'vendor',
    redirect: '/vendor',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Vendor'
    },
    children: [{
            path: '/',
            name: 'vendor',
            component: Listvendor,
            meta: {
                auth: true,
                label: 'Vendor',
                permission: {
                    link: "vendor",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addvendor',
            component: Formvendor,
            meta: {
                auth: true,
                label: 'Add Vendor',
                permission: {
                    link: "vendor",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editvendor',
            component: Formvendor,
            meta: {
                auth: true,
                label: 'Edit Vendor',
                permission: {
                    link: "vendor",
                    action: 'update'
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewVendor',
            component: ViewVendor,
            meta: {
                auth: true,
                label: 'View Vendor',
                permission: {
                    link: "vendor",
                    action: 'read'
                },
            }
        },
    ]
}