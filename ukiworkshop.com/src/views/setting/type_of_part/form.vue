<template>
    <form class="form-horizontal" @submit.prevent="save">
        <div class="animated fadeIn">
            <b-card>
                <div class="display-table full-width mb-2">
                    <strong class="card-title">{{$route.meta.label}}</strong>
                </div>
                <ResponseAlert ref="response" />
                <b-row>
                    <b-col md="6" class="mb-2 mx-auto">
                        <b-form-group label="Division">
                            <select v-model="models.division_parent_id" v-validate="'required'" data-vv-name="Division" class="form-control">
                                <option value="">-- Select Division --</option>
                                <option v-for="d in masters.division_parents" :key="d.id" :value="d.id">{{ d.name }}</option>
                            </select>
                            <div v-if="errors.has('Division')">
                                <p class="text-danger">{{ errors.first('Division') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('Sub Division')}" label="Sub Division">
                            <select v-model="models.division_id" v-validate="'required'" data-vv-name="Sub Division" class="form-control">
                                <option value="">-- Select Sub Division --</option>
                                <option v-for="v in filteredSubDivisions" :key="v.id" :value="v.id">
                                    {{v.name}}
                                </option>
                            </select>
                            <div v-if="errors.has('Sub Division')">
                                <p class="text-danger">{{ errors.first('Sub Division') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('Name')}" label="Name">
                            <b-form-input v-model="models.name" v-validate="'required'" data-vv-name="Name" />
                            <div v-if="errors.has('Name')">
                                <p class="text-danger">{{ errors.first('Name') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('Other Name')}" label="Other Name">
                            <b-form-input v-model="models.other_name" v-validate="'max:255'" data-vv-name="Other Name" />
                            <div v-if="errors.has('Other Name')">
                                <p class="text-danger">{{ errors.first('Other Name') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group label="Status">
                            <div class="col-sm-12 no-padding">
                                <label class="radio-inline no-padding">
                                    <input type="radio" v-model="models.status" value="Active">
                                    <span class="badge badge-success">Active</span>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" v-model="models.status" value="Inactive">
                                    <span class="badge badge-danger">Inactive</span>
                                </label>
                            </div>
                        </b-form-group>
                    </b-col>
                </b-row>
                <template #footer>
                    <div class="d-flex justify-content-between align-items-center">
						<div>
                            <!-- <button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)"> -->
                            <button type="button" variant="light" class="btn-action text-muted" @click="handleBack">
                                <i class="fa fa-arrow-left mr-2"></i>
                                Back
                            </button>
                        </div>
                        <div>
                            <b-button type="submit" variant="primary" class="btn-min-width float-right">
                                <i class="fa fa-save mr-2"></i>
                                Save
                            </b-button>
                        </div>
                    </div>
                </template>
            </b-card>
        </div>
    </form>
</template>
<script>
import api from '@/utils/api.js'
import ResponseAlert from '@/components/response_alert';

export default {
    name: 'FormTypeOfPart',
    components: { ResponseAlert },
    props: {
        defaultDivisionId: { type: [String, Number], default: '' },
        defaultSubDivisionId: { type: [String, Number], default: '' }
    },
    data() {
        return {
            config: {
                uri: this.$route.meta.permission.link,
            },
            models: {
                division_parent_id: "",
                division_id: "",
                name: "",
                other_name: "",
                status: "Active",
                branch_id: this.$cookies.get('branchId'),
            },
            masters: {
                division_parents: [],
                divisions: []
            }
        }
    },
    watch: {
        defaultDivisionId: {
            immediate: true,
            handler(val) {
                if (val) this.models.division_parent_id = val;
            }
        },
        defaultSubDivisionId: {
            immediate: true,
            handler(val) {
                if (val) this.models.division_id = val;
            }
        }
    },
    computed: {
        filteredSubDivisions() {
            return this.masters.divisions.filter(v => v.parent_id === this.models.division_parent_id);
        }
    },
    created() {
        this.getDivisions().then(() => {
            this.getById();
        });
    },
    methods: {
        getById() {
            const _ = this;
            if (_.$route.params.id) {
                _.$axios.get(`${api.type_of_part}/${_.$route.params.id}`)
                    .then(res => {
                        const { data } = res.data;
                        Object.keys(_.models).forEach(v => {
                            if (data[v] !== undefined) _.models[v] = data[v];
                        });

                        // Cari parent_id dari division yang dipilih
                        const selectedDivision = _.masters.divisions.find(d => d.id === data.division_id);
                        if (selectedDivision) {
                            _.models.division_parent_id = selectedDivision.parent_id;
                        }
                    }).catch(() => _.$router.push({ name: 'page404' }));
            }
        },
        getDivisions() {
            const _ = this;
            return _.$axios.get(`${api.division}`, {
                params: {
                    orderby: 'name',
                    sort: 'asc',
                    per_page: 'All'
                }
            })
            .then(res => {
                // Jika API tidak support array, lakukan filter manual
                let divisions = res.data.data.data || res.data.data;
                if (!Array.isArray(divisions)) divisions = [];
                _.masters.division_parents = divisions.filter(v => v.parent_id === 0 && v.type === 'part');
                _.masters.divisions = divisions;
                // _.masters.division_parents = divisions.filter(v => v.id == 8 || v.id == 9); // filter haanya other dan tyres
                // _.masters.divisions = divisions.filter(v => v.parent_id == 8 || v.parent_id == 9);
            });
        },
        save() {
            const _ = this;
            _.$validator.validate().then(valid => {
                if (valid) {
                    let request = "";
                    if (!_.$route.params.id) {
                        request = _.$axios.post(api.type_of_part, _.models);
                    } else {
                        request = _.$axios.post(`${api.type_of_part}/${_.$route.params.id}`, _.models);
                    }
                    request
                        .then(() => {
                            this.$emit('saved');
                          if (this.$listeners.close) {
                            this.$emit('close');
                          } else {
                            this.$router.push({ name: this.config.uri });
                          }
                        })
                        .catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
                } else {
                    window.scrollTo(0, 0);
                }
            });
        },
        handleBack() {
            if (this.$listeners && this.$listeners.close) {
                this.$emit('close');
            } else {
                this.$router.go(-1);
            }
        },
    }
}
</script>