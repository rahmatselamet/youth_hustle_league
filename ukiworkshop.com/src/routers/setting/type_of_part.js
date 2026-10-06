export default {
    path: 'type-of-part',
    redirect: '/type-of-part',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Type of Part'
    },
    children: [{
            path: '/',
            name: 'type-of-part',
            component: () => import('@/views/setting/type_of_part/index.vue'),
            meta: {
                auth: true,
                label: 'Type of Part',
                permission: {
                    link: "type-of-part",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addtype_of_part',
            component: () => import('@/views/setting/type_of_part/form.vue'),
            meta: {
                auth: true,
                label: 'Add Type of Part',
                permission: {
                    link: "type-of-part",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'edittype_of_part',
            component: () => import('@/views/setting/type_of_part/form.vue'),
            meta: {
                auth: true,
                label: 'Edit Type of Part',
                permission: {
                    link: "type-of-part",
                    action: 'update'
                },
            }
        },
    ]
}