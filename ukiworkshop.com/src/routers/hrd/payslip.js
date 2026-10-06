// Consumable
const Listpayslip =  () => import('@/views/hrd/payslip/index')
const Formpayslip =  () => import('@/views/hrd/payslip/form')
const Viewpayslip =  () => import('@/views/hrd/payslip/view')

export default {
    path: 'payslip',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Payslip'
    },
    children: [
        {
            path: '/',
            name: 'payslip',
            component: Listpayslip,
            meta: {
                auth: true,
                label: 'Payslip',
                permission: {
                    link: "payslip",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addpayslip',
            component: Formpayslip,
            meta: {
                auth: true,
                label: 'Generate Payslip',
                permission: {
                    link: "payslip",
                    action: "create"
                }
            }
        },
        {
            path: 'view/:id',
            name: 'viewpayslip',
            component: Viewpayslip,
            meta: {
                auth: true,
                label: 'View Payslip',
                permission: {
                    link: "payslip",
                    action: "read"
                },
            }
        },
    ]
}