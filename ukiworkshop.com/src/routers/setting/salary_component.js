// salary-component
const Listsalary_component = () => import('@/views/setting/salary-component/index')
const Formsalary_component = () => import('@/views/setting/salary-component/form')

export default {
    path: 'salary-component',
    redirect: '/salary-component',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Salary Component'
    },
    children: [{
            path: '/',
            name: 'salary-component',
            component: Listsalary_component,
            meta: {
                auth: true,
                label: 'Salary Component',
                permission: {
                    link: "salary-component",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addsalary-component',
            component: Formsalary_component,
            meta: {
                auth: true,
                label: 'Add Salary Component',
                permission: {
                    link: "salary-component",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editsalary-component',
            component: Formsalary_component,
            meta: {
                auth: true,
                label: 'Edit Salary Component',
                permission: {
                    link: "salary-component",
                    action: 'update'
                },
            }
        },
    ]
}