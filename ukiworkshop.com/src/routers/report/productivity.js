const List = () => import('@/views/report/productivity/index')

export default {
    path: 'report-productivity',
    redirect: '/report-productivity',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Productivity Report'
    },
    children: [{
            path: '/',
            name: 'report-productivity',
            component: List,
            meta: {
                auth: true,
                label: 'Productivity Report',
                permission: {
                    link: "report-productivity",
                }
            }
        },
    ]
}