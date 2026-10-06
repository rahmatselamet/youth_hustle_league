const List = () => import('@/views/report/follow_up/index')

export default {
    path: 'report-follow-up',
    redirect: '/report-follow-up',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Follow Up Report'
    },
    children: [{
        path: '/',
        name: 'report-follow-up',
        component: List,
        meta: {
            auth: true,
            label: 'Follow Up Report',
            permission: {
                link: "report-follow-up",
            }
        }
    }]
}