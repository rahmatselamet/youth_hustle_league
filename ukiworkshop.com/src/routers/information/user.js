// user
const Listuser = () => import('@/views/information/user/index')
const Formuser = () => import('@/views/information/user/form')
const Viewuser =  () => import('@/views/information/user/view')

export default {
    path: 'user',
    redirect: '/user',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Employee'
    },
    children: [{
            path: '/',
            name: 'user',
            component: Listuser,
            meta: {
                auth: true,
                label: 'Employee',
                permission: {
                    link: "user",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'adduser',
            component: Formuser,
            meta: {
                auth: true,
                label: 'Add Employee',
                permission: {
                    link: "user",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'edituser',
            component: Formuser,
            meta: {
                auth: true,
                label: 'Edit Employee',
                permission: {
                    link: "user",
                    action: 'update'
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewuser',
            component: Viewuser,
            meta: {
                auth: true,
                label: 'Employee Detail',
                permission: {
                    link: "user",
                    action: 'read'
                },
            }
        },
    ]
}