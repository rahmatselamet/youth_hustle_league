// branch
const Listbranch = () => import('@/views/setting/branch/index')
const Formbranch = () => import('@/views/setting/branch/form')
const Viewbranch = () => import('@/views/setting/branch/view')

export default {
    path: 'branch',
    redirect: '/branch',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Branch Office'
    },
    children: [{
            path: '/',
            name: 'branch',
            component: Listbranch,
            meta: {
                auth: true,
                label: 'Branch Office',
                permission: {
                    link: "branch",
                    action: "",
                }
            }
        },
        {
            path: 'add',
            name: 'addbranch',
            component: Formbranch,
            meta: {
                auth: true,
                label: 'Add Branch Office',
                permission: {
                    link: "branch",
                    action: "create",
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editbranch',
            component: Formbranch,
            meta: {
                auth: true,
                label: 'Edit Branch Office',
                permission: {
                    link: "branch",
                    action: "update",
                },
            }
        },
        {
            path: 'view/:id',
            name: 'viewbranch',
            component: Viewbranch,
            meta: {
                auth: true,
                label: 'View Branch',
                permission: {
                    link: "branch",
                    action: "read",
                },
            }
        },
    ]
}