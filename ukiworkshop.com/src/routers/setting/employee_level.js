// Employee level
const ListEmployeeLevel = () => import('@/views/setting/employee_level/index')
const FormEmployeeLevel = () => import('@/views/setting/employee_level/form')

export default {
    path: 'employee-level',
    redirect: '/employee-level',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Employee Level '
    },
    children: [{
            path: '/',
            name: 'employee-level',
            component: ListEmployeeLevel,
            meta: {
                auth: true,
                label: 'Employee Level',
                permission: {
                    link: "employee-level",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addemployeelevel',
            component: FormEmployeeLevel,
            meta: {
                auth: true,
                label: 'Add Employee Level ',
                permission: {
                    link: "employee-level",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editemployeelevel',
            component: FormEmployeeLevel,
            meta: {
                auth: true,
                label: 'Edit Employee Level ',
                permission: {
                    link: "employee-level",
                    action: 'update'
                },
            }
        },
    ]
}