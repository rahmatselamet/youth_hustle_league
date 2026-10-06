const List = () => import('@/views/report/part/index')

export default {
    path: 'report-part',
    redirect: '/report-part',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Part Report'
    },
    children: [{
            path: '/',
            name: 'report-part',
            component: List,
            meta: {
                auth: true,
                label: 'Part Report',
                permission: {
                    link: "report-part",
                }
            }
        },
    ]
}