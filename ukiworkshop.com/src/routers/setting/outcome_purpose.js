// outcome-purpose
const ListOutcomePurpose = () => import('@/views/setting/outcome_purpose/index')
const FormOutcomePurpose = () => import('@/views/setting/outcome_purpose/form')

export default {
    path: 'outcome-purpose',
    redirect: '/outcome-purpose',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Outcome Purpose'
    },
    children: [{
            path: '/',
            name: 'outcome-purpose',
            component: ListOutcomePurpose,
            meta: {
                auth: true,
                label: 'Outcome Purpose',
                permission: {
                    link: "outcome-purpose",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addOutcomePurpose',
            component: FormOutcomePurpose,
            meta: {
                auth: true,
                label: 'Add Outcome Purpose',
                permission: {
                    link: "outcome-purpose",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editOutcomePurpose',
            component: FormOutcomePurpose,
            meta: {
                auth: true,
                label: 'Edit Outcome Purpose',
                permission: {
                    link: "outcome-purpose",
                    action: 'update'
                },
            }
        },
    ]
}