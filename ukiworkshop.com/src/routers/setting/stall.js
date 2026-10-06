// stall
const Liststall = () => import('@/views/setting/stall/index')
const Formstall = () => import('@/views/setting/stall/form')

export default {
    path: 'stall',
    redirect: '/stall',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Stall'
    },
    children: [{
            path: '/',
            name: 'stall',
            component: Liststall,
            meta: {
                auth: true,
                label: 'Stall',
                permission: {
                    link: "stall",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addstall',
            component: Formstall,
            meta: {
                auth: true,
                label: 'Add Stall',
                permission: {
                    link: "stall",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editstall',
            component: Formstall,
            meta: {
                auth: true,
                label: 'Edit Stall',
                permission: {
                    link: "stall",
                    action: 'update'
                },
            }
        },
    ]
}