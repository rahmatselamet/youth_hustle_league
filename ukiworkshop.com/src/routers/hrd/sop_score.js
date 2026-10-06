// Consumable
const Listsop_score =  () => import('@/views/hrd/sop_score/index')
const Formsop_score =  () => import('@/views/hrd/sop_score/form')
const Viewsop_score =  () => import('@/views/hrd/sop_score/view')

export default {
    path: 'sop-score',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'SOP Score'
    },
    children: [
        {
            path: '/',
            name: 'sop-score',
            component: Listsop_score,
            meta: {
                auth: true,
                label: 'SOP Score',
                permission: {
                    link: "sop-score",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addsop-score',
            component: Formsop_score,
            meta: {
                auth: true,
                label: 'Add SOP Score',
                permission: {
                    link: "sop-score",
                    action: "create"
                }
            }
        },
        {
            path: 'view/:id',
            name: 'viewsop-score',
            component: Viewsop_score,
            meta: {
                auth: true,
                label: 'View SOP Score',
                permission: {
                    link: "sop-score",
                    action: "read"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editsop-score',
            component: Formsop_score,
            meta: {
                auth: true,
                label: 'Edit SOP Score',
                permission: {
                    link: "sop-score",
                    action: "update"
                },
            }
        },
    ]
}