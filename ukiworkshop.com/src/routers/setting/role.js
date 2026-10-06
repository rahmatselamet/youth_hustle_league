// role
const Listrole = () => import('@/views/setting/role/index')
const Formrole = () => import('@/views/setting/role/form')

export default {
    path: 'role',
    redirect: '/role',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Position'
    },
    children: [{
            path: '/',
            name: 'role',
            component: Listrole,
            meta: {
                auth: true,
                label: 'Position',
                permission: {
                    link: "role",
                    action: "",
                }
            }
        },
        {
            path: 'add',
            name: 'addrole',
            component: Formrole,
            meta: {
                auth: true,
                label: 'Add Position',
                permission: {
                    link: "role",
                    action: "create",
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editrole',
            component: Formrole,
            meta: {
                auth: true,
                label: 'Edit Position',
                permission: {
                    link: "role",
                    action: "update",
                },
            }
        },
    ]
}