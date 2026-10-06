// division_part
const Listdivision_part = () => import('@/views/setting/division_part/index')
const Formdivision_part = () => import('@/views/setting/division_part/form')

export default {
    path: 'division-part',
    redirect: '/division-part',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Part Division'
    },
    children: [{
            path: '/',
            name: 'division-part',
            component: Listdivision_part,
            meta: {
                auth: true,
                label: 'Part Division',
                permission: {
                    link: "division-part",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'adddivision_part',
            component: Formdivision_part,
            meta: {
                auth: true,
                label: 'Add Part Division',
                permission: {
                    link: "division-part",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editdivision_part',
            component: Formdivision_part,
            meta: {
                auth: true,
                label: 'Edit Part Division',
                permission: {
                    link: "division-part",
                    action: 'update'
                },
            }
        },
    ]
}