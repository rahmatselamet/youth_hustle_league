export default {
    path: 'unique-part',
    component: {
        render(c) { return c('router-view') }
    },
    meta: {
        label: 'Unique Part'
    },
    children: [
        {
            path: '/',
            name: 'unique-part',
            component: () => import('@/views/information/sparepart/unique_part/index.vue'),
            meta: {
                auth: true,
                label: 'Unique Part',
                permission: {
                    link: "unique-part",
                    action: ''
                }
            }
        },
        // Tambahkan child lain jika perlu (add/edit)
    ]
}