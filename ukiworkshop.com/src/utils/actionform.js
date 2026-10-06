export default {
    destroy($self) {
        let _ = $self
        _.$dialog.confirm('Yakin akan menghapus data?', {
                "okText": "Ya",
                "cancelText": "Tidak"
            })
            .then(function(dialog) {
                _.$axios.delete(_.config.api + '/delete', {
                    params: { 'id': _.$route.params.id }
                }).then(res => {
                    _.$router.push({
                        name: _.config.uri,
                        params: {
                            'variant': (res.data.status) ? 'success' : 'danger',
                            'message': res.data.message
                        }
                    })
                })
            }).catch(function() {
                // cancel
            });
    },
    approve($self) {
        let _ = $self
        _.$dialog.confirm('Yakin akan menyetujui data?', {
                "okText": "Ya",
                "cancelText": "Tidak"
            })
            .then(function(dialog) {
                _.$axios.post(_.config.api + '/approve', { 'id': _.$route.params.id })
                    .then(res => {
                        _.$router.push({
                            name: _.config.uri,
                            params: {
                                'variant': (res.data.status) ? 'success' : 'danger',
                                'message': res.data.message
                            }
                        })
                    })
            }).catch(function() {
                // cancel
            });
    },
    do_void($self) {
        let _ = $self
        _.$dialog.confirm('Yakin akan melakukan void?', {
                "okText": "Ya",
                "cancelText": "Tidak"
            })
            .then(function(dialog) {
                _.$axios.post(_.config.api + '/void', { 'id': _.$route.params.id })
                    .then(res => {
                        _.$router.push({
                            name: _.config.uri,
                            params: {
                                'variant': (res.data.status) ? 'success' : 'danger',
                                'message': res.data.message
                            }
                        })
                    })
            }).catch(function() {
                // cancel
            });
    },
    doPrint($self) {
        let _ = $self
        _.$axios.get(_.config.api + '/getprint', {
            params: _.params.print
        }).then(res => {
            if (res.data.status) {
                window.open(res.data.data.url)
            }
        })
    }
}