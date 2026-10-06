// supplier
const Listsupplier = () => import('@/views/information/supplier/index')
const Formsupplier = () => import('@/views/information/supplier/form')
const Viewsupplier = () => import('@/views/information/supplier/view')
export default {
    path: 'supplier',
    redirect: '/supplier',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Supplier'
    },
    children: [{
            path: '/',
            name: 'supplier',
            component: Listsupplier,
            meta: {
                auth: true,
                label: 'Supplier',
                permission: {
                    link: "supplier",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addsupplier',
            component: Formsupplier,
            meta: {
                auth: true,
                label: 'Add Supplier',
                permission: {
                    link: "supplier",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editsupplier',
            component: Formsupplier,
            meta: {
                auth: true,
                label: 'Edit Supplier',
                permission: {
                    link: "supplier",
                    action: 'update'
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewsupplier',
            component: Viewsupplier,
            meta: {
                auth: true,
                label: 'View Supplier',
                permission: {
                    link: "supplier",
                    action: 'read'
                },
            }
        },
    ]
}