// Consumable
const ListAttendance =  () => import('@/views/hrd/attendance/index')
const FormAttendance =  () => import('@/views/hrd/attendance/form')
const ViewAttendance =  () => import('@/views/hrd/attendance/view')

export default {
    path: 'attendance',
    redirect: '/',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Attendance'
    },
    children: [
        {
            path: '/',
            name: 'attendance',
            component: ListAttendance,
            meta: {
                auth: true,
                label: 'Attendance',
                permission: {
                    link: "attendance",
                    action: ""
                }
            }
        },
        {
            path: 'add',
            name: 'addattendance',
            component: FormAttendance,
            meta: {
                auth: true,
                label: 'Add Attendance',
                permission: {
                    link: "attendance",
                    action: "create"
                }
            }
        },
        {
            path: 'view/:id',
            name: 'viewattendance',
            component: ViewAttendance,
            meta: {
                auth: true,
                label: 'View Attendance',
                permission: {
                    link: "attendance",
                    action: "read"
                },
            }
        },
        {
            path: 'edit/:id',
            name: 'editattendance',
            component: FormAttendance,
            meta: {
                auth: true,
                label: 'Edit Attendance',
                permission: {
                    link: "attendance",
                    action: "update"
                },
            }
        },
    ]
}