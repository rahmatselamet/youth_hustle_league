// brand
const Listbrand = () => import('@/views/setting/brand/index')
const Formbrand = () => import('@/views/setting/brand/form')

export default {
    path: 'brand',
    redirect: '/brand',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Manufacturer'
    },
    children: [{
            path: '/',
            name: 'brand',
            component: Listbrand,
            meta: {
                auth: true,
                label: 'Manufacturer',
                permission: {
                    link: "brand",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addbrand',
            component: Formbrand,
            meta: {
                auth: true,
                label: 'Add Manufacturer',
                permission: {
                    link: "brand",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editbrand',
            component: Formbrand,
            meta: {
                auth: true,
                label: 'Edit Manufacturer',
                permission: {
                    link: "brand",
                    action: 'update'
                },
            }
        },
    ]
}