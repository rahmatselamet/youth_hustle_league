// sparepart
const Listsparepart = () => import('@/views/information/sparepart/index')
const Formsparepart = () => import('@/views/information/sparepart/form')
const Viewsparepart = () => import('@/views/information/sparepart/view')

export default {
    path: 'sparepart',
    redirect: '/sparepart',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Sparepart'
    },
    children: [{
            path: '/',
            name: 'sparepart',
            component: Listsparepart,
            meta: {
                auth: true,
                label: 'Sparepart',
                permission: {
                    link: "sparepart",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addsparepart',
            component: Formsparepart,
            meta: {
                auth: true,
                label: 'Add Sparepart',
                permission: {
                    link: "sparepart",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editsparepart',
            component: Formsparepart,
            meta: {
                auth: true,
                label: 'Edit Sparepart',
                permission: {
                    link: "sparepart",
                    action: 'update'
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewsparepart',
            component: Viewsparepart,
            meta: {
                auth: true,
                label: 'View Sparepart',
                permission: {
                    link: "sparepart",
                    action: 'read'
                },
            }
        },
    ]
}