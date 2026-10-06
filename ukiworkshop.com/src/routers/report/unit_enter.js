const List = () => import('@/views/report/unit_enter/index')

export default {
    path: 'report-unit-enter',
    redirect: '/report-unit-enter',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Unit Entry Report'
    },
    children: [{
            path: '/',
            name: 'report-unit-enter',
            component: List,
            meta: {
                auth: true,
                label: 'Unit Entry Report',
                permission: {
                    link: "report-unit-enter",
                }
            }
        },
    ]
}