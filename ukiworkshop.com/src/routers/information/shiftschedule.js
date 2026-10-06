const List = () => import('@/views/information/shift_schedule/index.vue')
const Form = () => import('@/views/information/shift_schedule/form.vue')
const View = () => import('@/views/information/shift_schedule/view.vue')

export default {
   path: 'shift-schedule',
   redirect: '/shift-schedule',
   component: { render(c) { return c('router-view') } },
   meta: { label: 'Shift Schedule' },
   children: [
       {
           path: '/',
           name: 'shift-schedule',
           component: List,
           meta: {
               auth: true,
               label: 'Shift Schedule',
               permission: { link: "shift-schedule", action: 'read' }
           }
       },
       {
           path: 'add',
           name: 'add-shift-schedule',
           component: Form,
           meta: {
               auth: true,
               label: 'Add Shift Schedule',
               permission: { link: "shift-schedule", action: 'create' }
           }
       },
       {
           path: 'edit/:id',
           name: 'edit-shift-schedule',
           component: Form,
           meta: {
               auth: true,
               label: 'Edit Shift Schedule',
               permission: { link: "shift-schedule", action: 'update' }
           }
       },
       {
           path: 'view/:id',
           name: 'view-shift-schedule',
           component: View,
           meta: {
               auth: true,
               label: 'Shift Schedule Detail',
               permission: { link: "shift-schedule", action: 'read' }
           }
       },
   ]
}