// Employee grade
const ListEmployeeGrade = () => import('@/views/setting/employee_grade/index')
const FormEmployeeGrade = () => import('@/views/setting/employee_grade/form')

export default {
    path: 'employee-grade',
    redirect: '/employee-grade',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Employee Grade '
    },
    children: [{
            path: '/',
            name: 'employee-grade',
            component: ListEmployeeGrade,
            meta: {
                auth: true,
                label: 'Employee Grade',
                permission: {
                    link: "employee-grade",
                    action: ''
                }
            }
        },
        {
            path: 'add',
            name: 'addemployeegrade',
            component: FormEmployeeGrade,
            meta: {
                auth: true,
                label: 'Add Employee Grade ',
                permission: {
                    link: "employee-grade",
                    action: 'create'
                }
            }
        },
        {
            path: 'edit/:id',
            name: 'editemployeegrade',
            component: FormEmployeeGrade,
            meta: {
                auth: true,
                label: 'Edit Employee Grade ',
                permission: {
                    link: "employee-grade",
                    action: 'update'
                },
            }
        },
    ]
}