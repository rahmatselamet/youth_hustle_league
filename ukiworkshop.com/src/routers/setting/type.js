// type
const Listtype = () => import('@/views/setting/type/index')
const Formtype = () => import('@/views/setting/type/form')

export default {
    path: 'type',
    redirect: '/type',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Type'
    },
    children: [{
            path: '/',
            name: 'type',
            component: Listtype,
            meta: {
                auth: true,
                label: 'Type',
                permission: {
                    link: "type",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addtype',
            component: Formtype,
            meta: {
                auth: true,
                label: 'Add Type',
                permission: {
                    link: "type",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'edittype',
            component: Formtype,
            meta: {
                auth: true,
                label: 'Edit Type',
                permission: {
                    link: "type",
                    action: 'update'
                },
            }
        },
    ]
}