<template>
    <b-modal id="newfolder" size="xl" hide-footer hide-header>
        <form class="form-horizontal" @submit.prevent="doUpload">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5 class="text-center">
                    {{ id === 0 ? 'Buat Folder' : 'Edit Folder' }}
                </h5>
                <b-row>
					<ResponseAlert ref="response" />
                    <template>
                        <b-col sm="12">
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('title')}">
                                <b-form-input v-model="models.title" v-validate="'required'" placeholder="Name Folder" data-vv-name="title">
                                </b-form-input>
                                <div v-if="errors.has('title')">
                                    <p class="text-danger">{{ errors.first('title') }}</p>
                                </div>
                            </b-form-group>
                        </b-col>
                    </template>
                </b-row>
                <template #footer>
                    <b-button type="submit" variant="primary" class="btn-min-width float-right size13">
                        Save
                    </b-button>
                    <b-button type="button" variant="light" class="btn-min-width float-right size13"
                        @click="hide">
                        Back
                    </b-button>
                </template>
            </b-card>
        </form>
    </b-modal>
</template>
<style>
    .card-footer{
        border-top: 0;
    }
</style>
<script>
    import api from '@/utils/api.js';
	import ResponseAlert from '@/components/response_alert';
    export default {
        name: 'newfolder',
		components: {
			ResponseAlert,
		},
        data() {
            return {
                id: 0,
                models: {
                    title: "",
                    type: "folder",
                    parent_id: 0,
                    description: "",
                    status: "aktif",
                    size: "",
                    file: ""
                },
                vars: {
                    
                }
            }
        },
        mounted() {
            
        },
        methods: {
            show(parent_id, id = 0) {
                const _ = this;
                _.reset();
                _.id = id;
                _.models.parent_id = parent_id;
                _.getById();
                _.$bvModal.show('newfolder');
            },
            hide() {
                this.$bvModal.hide('newfolder')
            },
            getById() {
				const _ = this;
				if (_.id) {
					_.$axios.get(`${api.media}/${_.id}`)
						.then(res => {
							const { data } = res.data;
							_.models.type = data.type;
							_.models.parent_id = data.parent_id;
							_.models.title = data.title;
							_.models.description = data.description;
							_.models.status = data.status;
							_.models.file = data.file;
							_.models.size = data.size;
						}).catch(() => _.$router.push({
							name: 'page404'
						}));
				}
			},
            reset(){
                this.models = {
                    title: "",
                    type: "folder",
                    parent_id: 0,
                    status: "aktif",
                    description: "",
                    size: "",
                    file: ""
                }
            },
            doUpload() {
                const _ = this;
                _.$validator.validate().then(valid => {
                    if (valid) {
                        let request = "";
                        if (_.id === 0) {
                            request = _.$axios.post(api.media + '/folder', _.models)
                        } else {
                            request = _.$axios.put(`${api.media}/${_.id}`, _.models);
                        }
                        request
                            .then(() => {
                                _.$emit('getMedia');
                                _.reset();
                                _.hide();
                            })
                            .catch(error => _.$refs.response.setResponse(error.response.data.message,
                                'danger'));
                    } else {
                        window.scrollTo(0, 0);
                    }
                });
            },
        },
    }
</script>