<template>
    <form class="form-horizontal" @submit.prevent="save">
        <div class="animated fadeIn">
            <b-card>
                <div class="display-table full-width mb-2">
                    <strong class="card-title">{{$route.meta.label}}</strong>
                </div>
                <ResponseAlert ref="response" />
                <b-row>
                    <b-col sm="4" class="mb-2">
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('name')}" label="Name">
                            <b-form-input v-model="models.name" v-validate="'required'" data-vv-name="name" />
                            <div v-if="errors.has('name')">
                                <p class="text-danger">{{ errors.first('name') }}</p>
                            </div>
                        </b-form-group>
                        <b-form-group label="Status">
                            <div class="col-sm-12 no-padding">
                                <label class="radio-inline no-padding">
                                    <input type="radio" v-model="models.status" value="active">
                                    <span class="badge badge-success">Active</span>
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" v-model="models.status" value="inactive">
                                    <span class="badge badge-danger">Inactive</span>
                                </label>
                            </div>
                        </b-form-group>
                    </b-col>
                    <b-col sm="8" class="mb-2">
                        <b-form-group v-bind:class="{ 'is-invalid': errors.has('menu')}" label="Select Menu">
                            <input type="hidden" v-model="models.menus" v-validate="'required'" data-vv-name="menu"/>
                            <div v-if="errors.has('menu')">
                                <p class="text-danger">{{ errors.first('menu') }}</p>
                            </div>
                            <TreeMenu :items="masters.menu" @select-all="selectAll" />
                        </b-form-group>
                    </b-col>
                </b-row>
                <template #footer>
					<div class="d-flex justify-content-between align-items-center">
						<div>
							<button type="button" variant="light" class="btn-action text-muted" @click="$router.go(-1)">
								<i class="fa fa-arrow-left mr-2"/>
								Back
							</button>
						</div>
						<div>
							<b-button type="submit" variant="primary" class="btn-min-width float-right">
								<i class="fa fa-save mr-2"/>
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
	import api from '@/utils/api.js';
	import ResponseAlert from '@/components/response_alert';
	import TreeMenu from '@/components/TreeMenu.vue';

	export default {
		name: 'FormRole',
		components: {
			ResponseAlert,
			TreeMenu
		},
		data() {
			return {
				config: {
					uri: this.$route.meta.permission.link,
				},
				models: {
					name: "",
					status: "active",
					menus: [],
				},
				masters: {
					menu: []
				}
			}
		},
		created() {
			const _ = this
			_.getById();
		},
		methods: {
			async getById() {
				const _ = this;
				try {
					if (_.$route.params.id) {
						const request = await _.$axios.get(`${api.role}/${_.$route.params.id}`);
						const { data } = request.data
						_.models.name = data.name;
						_.models.status = data.status;
						_.models.menus = data.menus;
					}
					_.getMenu();
				} catch (error) {
					_.$router.push({ name: 'page404' });
				}
				
			},
			getMenu() {
    			const _ = this
    			_.$axios.get(api.role + '/all-menu', {
        			params: {
            			orderby: 'sequence',
            			sort: 'asc'
        			}
    			}).then(res => {
        			const master_menus = res.data.data;

        			// Fungsi recursive untuk merge actions dan is_select
        			function mergeMenus(masterMenus, selectedMenus) {
            			masterMenus.forEach(menu => {
                			// Cari menu yang sudah di-select di role
                			const selected = selectedMenus.find(a => a.menu_id == menu.id);
                			if (selected) {
                    			// Merge actions
                    			let masterActions = menu.actions;
                    			let roleActions = selected.actions;
                    			masterActions.forEach(ma => {
                        			let found = roleActions.find(ra => ra.name === ma.name);
                        			if (found) {
                            			ma.is_select = found.is_select;
                        			}
                    			});
                			}
                			// Recursive untuk children
                			if (menu.children && menu.children.length) {
                    			mergeMenus(menu.children, selectedMenus);
                			}
            			});
        			}

        			// Hapus menu lama agar tidak double
        			_.masters.menu = [];

        			if(_.models.menus.length){
            			// Merge is_select ke semua level
            			mergeMenus(master_menus, _.models.menus);
        			}
        			_.masters.menu = master_menus;
    			});
			}, // <--- Tambahkan koma dan tutup kurung kurawal di sini!
			selectAll(v){
    			v.actions.map( v_a => {
        			v_a.is_select = 1;
    			});
			},
			selectAll(v){
				v.actions.map( v_a => {
					v_a.is_select = 1;
				});
			},
			setMenuBeforeSave() {
    			const _ = this;
    			_.models.menus = [];

    			// Helper rekursif
    			function collectMenus(menu, parentSelected = false) {
        			let isSelected = menu.actions && menu.actions.some(a => a.is_select == 1);
        			let hasSelectedChild = false;

        			// Cek children
        			if (menu.children && menu.children.length) {
            			menu.children.forEach(child => {
                			if (collectMenus(child, isSelected || parentSelected)) {
                    			hasSelectedChild = true;
                			}
            			});
        			}

        			// Jika menu ini atau child-nya ada yang dipilih, masukkan ke models.menus
        			if (isSelected || hasSelectedChild) {
            			// Hindari double insert
            			if (!_.models.menus.find(m => m.id === menu.id)) {
                			_.models.menus.push({
                	    		id: menu.id,
                    			actions: menu.actions,
                    			// tambahkan menu_id jika backend butuh
                    			menu_id: menu.id
                			});
            			}
            			return true;
        			}
        			return false;
    			}

    			_.masters.menu.forEach(menu => {
        			collectMenus(menu);
    			});
			},
			save() {
				const _ = this;
				_.setMenuBeforeSave();
				_.$validator.validate().then(valid => {
					if (valid) {
						let request = "";
						if (!_.$route.params.id) {
							request = _.$axios.post(api.role, _.models);
						} else {
							request = _.$axios.put(`${api.role}/${_.$route.params.id}`, _.models);
						}
						request
							.then(() => _.$router.push({
								name: _.config.uri
							}))
							.catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			}
		}
	}
</script>