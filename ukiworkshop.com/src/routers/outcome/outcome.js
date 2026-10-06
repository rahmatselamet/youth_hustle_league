// Consumable
const ListOutcome = () => import('@/views/outcome/outcome/index')
const FormOutcome = () => import('@/views/outcome/outcome/form')
const ViewOutcome = () => import('@/views/outcome/outcome/view')

export default {
    path: 'outcome',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Outcome'
    },
    children: [
        {
            path: '/',
            name: 'outcome',
            component: ListOutcome,
            meta: {
                auth: true,
                label: 'Outcome',
                permission: {
                    link: "outcome",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addoutcome',
            component: FormOutcome,
            meta: {
                auth: true,
                label: 'Add Outcome',
                permission: {
                    link: "outcome",
                    action: "create"
                }
            }
        },
        {
            path: 'view/:id',
            name: 'viewOutcome',
            component: ViewOutcome,
            meta: {
                auth: true,
                label: 'View Outcome',
                permission: {
                    link: "outcome",
                    action: "read"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editOutcome',
            component: FormOutcome,
            meta: {
                auth: true,
                label: 'Edit Outcome',
                permission: {
                    link: "outcome",
                    action: "update"
                },
            }
        },
    ]
}