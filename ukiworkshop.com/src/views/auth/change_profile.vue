<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col sm="2" class="mb-2">
						<div class="image-input">
							<b-img :src="getUrlOfFile(vars.photo)" thumbnail class="mb-2"/>
							<label for="file-input">
								<input 
									id="file-input" 
									type="file" 
									accept="image/png, image/gif, image/jpeg, image/jpg"
									v-on:change="AddPhoto" hidden/>
								<i class="fa fa-plus"></i> Upload
							</label>
						</div>
					</b-col>
					<b-col sm="10" class="mb-2">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Name')}" label="Name">
							<b-form-input v-model="models.name" v-validate="'required'" data-vv-name="Name">
							</b-form-input>
							<div v-if="errors.has('Name')">
								<p class="text-danger">{{ errors.first('Name') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('phone')}" label="Phone">
							<b-form-input type="text" v-model="models.phone" v-validate="'required'"
								data-vv-name="phone"></b-form-input>
							<div v-if="errors.has('phone')">
								<p class="text-danger">{{ errors.first('phone') }}</p>
							</div>
						</b-form-group>
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('email')}" label="Email">
							<b-form-input type="email" v-model="models.email" v-validate="'required|email'"
								data-vv-name="email"></b-form-input>
							<div v-if="errors.has('email')">
								<p class="text-danger">{{ errors.first('email') }}</p>
							</div>
						</b-form-group>
						<!-- ================= COLOR THEME (bebas) ================= -->
						<b-form-group label="Color Theme">
							<UkiColorPicker
								v-model="models.theme"
								:default-hex="'#b94d1f'"
								:default-alpha="0.8"
								@change="onThemeColorChange"
							/>
						</b-form-group>

						<!-- ================= TEXT COLOR ================= -->
						<b-form-group label="Text Color" class="mt-3">
							<div class="theme-swatches">
								<div
									class="theme-swatch"
									:class="{ active: isTextAuto }"
									@click="selectTextColor('brand')"
									title="Ikut warna Color Theme"
								>
									<img :src="textAutoIcon" class="swatch-icon" alt="Theme" />
									<span class="swatch-name">Theme</span>
								</div>
							</div>
							<div class="mt-2">
								<UkiColorPicker
									v-model="models.text_color"
									:default-hex="textSeedHex"
									:default-alpha="0.85"
									@change="onTextColorChange"
								/>
							</div>
						</b-form-group>

						<!-- ================= TABLE COLOR ================= -->
						<b-form-group label="Table Color" class="mt-3">
							<div class="theme-swatches">
								<div
									class="theme-swatch"
									:class="{ active: isTableAuto }"
									@click="selectTableColor('theme')"
									title="Ikut warna Color Theme"
								>
									<img :src="tableAutoIcon" class="swatch-icon" alt="Theme" />
									<span class="swatch-name">Theme</span>
								</div>
							</div>
							<div class="mt-2">
								<UkiColorPicker
									v-model="models.table_color"
									:default-hex="tableSeedHex"
									:default-alpha="0.85"
									@change="onTableColorChange"
								/>
							</div>
						</b-form-group>
						<!-- ================= BACKGROUND ================= -->
						<b-form-group label="Background" class="mt-3">
							<UkiBackgroundEditor
								v-if="!models.background_inherit"
								:type="models.background_type"
								:value="models.background_value"
								:image-path="models.background_image"
								:blur="models.background_blur"
								:overlay="models.background_overlay"
								:allow-branch="true"
								:inherit="models.background_inherit"
								:branch-label="branchLabel"
								@change="onBackgroundChange"
							/>
							<div v-else class="d-flex align-items-center">
								<div class="theme-swatch active mr-2" title="With Branch Background">
									<i class="fa fa-sitemap"></i>
								</div>
								<div>
									<div class="text-muted size12">{{ branchLabel || '-' }}</div>
									<button type="button" class="btn btn-sm btn-light" @click="overrideBackground">
										<i class="fa fa-pencil"></i> Self Customize
									</button>
								</div>
							</div>
						</b-form-group>
					</b-col>
				</b-row>
				<template #footer>
					<b-button type="submit" variant="primary" class="btn-min-width float-right">
						Save
					</b-button>
				</template>
			</b-card>
		</div>
	</form>
</template>
<style scoped>
.theme-swatches { display: flex; flex-wrap: wrap; gap: 12px; }
.theme-swatch {
	display: flex; align-items: center; justify-content: center;
	width: 96px; height: 56px; border-radius: 8px; cursor: pointer;
	border: 2px solid #e8e8e8; background: #ffffff;
	transition: border 0.2s, transform 0.2s; user-select: none;
}
.theme-swatch.active {
	border: 3px solid var(--uki-brand-solid, #bb3e08); transform: translateY(-3px);
	box-shadow: 0 4px 12px 0 rgba(31,38,135,0.15);
}
.swatch-color {
	display: inline-block; width: 22px; height: 22px; border-radius: 50%;
	border: 1px solid #ffffff; margin-right: 6px;
	box-sizing: border-box;   /* biar border 3px tidak membesarkan bulatan */
	flex: 0 0 auto;           /* biar tidak gepeng di dalam flex */
}
.swatch-icon {
    display: inline-block; width: 22px; height: 22px; border-radius: 50%;
    border: 1px solid #ffffff; margin-right: 6px;
    object-fit: cover;
}
.swatch-name { font-size: 12px; font-weight: 600; color: #555555; }
</style>
<script>
	import store from '@/store/store.js';
	import api from '@/utils/api.js';
	import { getUrlOfFile } from '@/utils/helpers.js';
	import { applyTheme, TEXT_OPTIONS, TABLE_OPTIONS } from '@/utils/theme.js';
	import UkiColorPicker from '@/components/uki_color_picker';
	import UkiBackgroundEditor from '@/components/uki_background_editor';
	import { resolveBranchBackground, backgroundImageUrl, refreshBackground, cacheBackground } from '@/utils/theme.js';
	import ResponseAlert from '@/components/response_alert';
	export default {
		name: 'ChangeProfile',
		components: {
			ResponseAlert,
			UkiColorPicker,
			UkiBackgroundEditor,
		},
		data() {
			return {
				models: {
					name: "",
					phone: "",
					email: "",
					photo: "",
					theme: "default",       // 'default' atau '+#hex[aa]'
					text_color: "brand",    // 'brand' atau '+#hex[aa]'
					table_color: "theme",   // 'theme' atau '+#hex[aa]'
					background_inherit: true,
					background_type: null,      // null | 'theme' | 'color' | 'image'
					background_value: "",       // '+#hex[aa]' kalau type = color
					background_image: "",       // path relatif file kalau type = image
					background_blur: false,
					background_overlay: 0,
					background_file: null,      // File object, dikirim terpisah (bukan di loop)
				},
				vars: {
					FormData: new FormData(),
					photo: "",
				},
				textAutoIcon: '/img/icon/color_wheel.png',
				tableAutoIcon: '/img/icon/color_wheel.png',
				backgroundPreviewUrl: '',
			}
		},
		computed: {
			// Text Color: masih mode auto?
			isTextAuto() {
				return String(this.models.text_color || '').charAt(0) !== '+';
			},
			// Table Color: masih mode auto?
			isTableAuto() {
				return String(this.models.table_color || '').charAt(0) !== '+';
			},
			// seed warna default picker Text = warna tema sekarang
			textSeedHex() {
				return this.extractHex(this.models.theme, '#b94d1f');
			},
			// seed warna default picker Table = warna tema sekarang
			tableSeedHex() {
				return this.extractHex(this.models.theme, '#b94d1f');
			},
			// nama branch user (untuk label opsi "ikut branch")
			branchLabel() {
				const b = this.user && this.user.branch ? this.user.branch : null;
				return b ? (b.name || '') : '';
			},
			// config background branch (untuk preview di komponen)
			branchBackground() {
				const b = this.user && this.user.branch ? this.user.branch : null;
				return resolveBranchBackground(b);
			},
			branchBackgroundImageUrl() {
				const cfg = this.branchBackground;
				return (cfg && cfg.type === 'image') ? backgroundImageUrl(cfg.image) : '';
			},
			branchBackgroundColor() {
				const cfg = this.branchBackground;
				return (cfg && cfg.value) ? cfg.value : '';
			},
		},
		created() {
			const _ = this;
			_.getUser();
		},
		methods: {
			getUser() {
				const _ = this;
				_.$axios.get('/auth/me')
					.then(res => {
						const { data } = res.data;
						// simpan user lengkap supaya branch bisa diakses oleh preview
            			_.user = data;
						_.models.name = data.name;
						_.models.email = data.email;
						_.models.phone = data.phone;
						_.vars.photo = data.photo;
						_.models.theme = data.theme || 'default';
						_.models.text_color = data.text_color || 'brand';
						_.models.table_color = data.table_color || 'theme';
						_.models.background_inherit = (data.background_inherit === null || data.background_inherit === undefined) ? true : !!data.background_inherit;
						_.models.background_type = data.background_type || null;
						_.models.background_value = data.background_value || '';
						_.models.background_image = data.background_image || '';
						_.models.background_blur = !!data.background_blur;
						_.models.background_overlay = Number(data.background_overlay) || 0;
						
						applyTheme(_.models.theme, _.models.text_color, _.models.table_color);
						refreshBackground(_.models, _.user && _.user.branch, _.models.theme);
					})
					.catch(() => store.dispatch('logout'));
			},
			AddPhoto(event) {
				const _ = this;
				_.models.photo = event.target.files[0];
				_.vars.photo = event.target.files[0];
				//console.log(_.vars.photo);
			},
			getUrlOfFile(file) {
				return getUrlOfFile(file);
			},
			save() {
				const _ = this;
				// _.vars.FormData = new FormData();
				// for (const i in _.models) {
				// 	if(_.models[i]){
				// 		_.vars.FormData.append(i, _.models[i]);
				// 	}
				// }
				_.vars.FormData = new FormData();
				for (const i in _.models) {
					if (i === 'background_file') continue;              // dikirim terpisah
					if (i === 'background_inherit') {                   // selalu kirim (boolean)
						_.vars.FormData.append(i, _.models[i] ? 1 : 0);
						continue;
					}
					if (i === 'background_blur') {                      // selalu kirim (boolean)
						_.vars.FormData.append(i, _.models[i] ? 1 : 0);
						continue;
					}
					if (i === 'background_type') {
						_.vars.FormData.append(i, _.models[i] ? _.models[i] : '');
						continue;
					}
					if(_.models[i]){
						_.vars.FormData.append(i, _.models[i]);
					}
				}
				// file background (kalau user upload baru)
				if (_.models.background_file) {
					_.vars.FormData.append('background_image', _.models.background_file);
				}
				_.$validator.validate().then(valid => {
					if (valid) {
						_.$axios.post('/auth/change-profile', _.vars.FormData)
							.then(res => {
								_.$refs.response.setResponse(res.data.message, 'success');
							cacheBackground({
								background_inherit: _.models.background_inherit,
								background_type: _.models.background_type,
								background_value: _.models.background_value,
								background_image: _.backgroundPreviewUrl ? '' : _.models.background_image,
								background_blur: _.models.background_blur,
								background_overlay: _.models.background_overlay
							}, (_.user && _.user.branch) ? _.user.branch : null);
								location.reload();
							}).catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					} else {
						window.scrollTo(0, 0);
					}
				});
			},
			// ambil hex dari nilai yang disimpan (baik keyword maupun custom)
			extractHex(val, fallback) {
				const s = String(val || '');
				if (s.charAt(0) === '+') {
					const h = s.slice(1, 8);
					return /^#[0-9a-fA-F]{6}$/.test(h) ? h.toLowerCase() : fallback;
				}
				if (s === 'brand' || s === 'default') return fallback;
				const opt = TEXT_OPTIONS.concat(TABLE_OPTIONS).find(o => o.key === s);
				return opt ? opt.hex : fallback;
			},
			// user selesai geser picker Color Theme
			onThemeColorChange() {
				this.models.theme = this.models.theme || 'default';
				this.refreshTheme();
			},
			onTextColorChange() {
				this.models.text_color = this.models.text_color || 'brand';
				this.refreshTheme();
			},
			onTableColorChange() {
				this.models.table_color = this.models.table_color || 'theme';
				this.refreshTheme();
			},
			refreshTheme() {
				applyTheme(this.models.theme, this.models.text_color, this.models.table_color);
				refreshBackground(this.models, this.user && this.user.branch, this.models.theme);
			},
			// user mau ubah background sendiri (keluar dari mode ikut branch)
			overrideBackground() {
  				this.models.background_inherit = false;
  				this.models.background_type = this.models.background_type || 'color';
	  			this.predictBackground();
  			},
			// dipanggil tiap komponen background berubah
			onBackgroundChange(payload) {
				const _ = this;
				_.models.background_inherit = !!payload.inherit;
				_.models.background_blur = !!payload.blur;
				_.models.background_overlay = Number(payload.overlay) || 0;

				if (payload.inherit) {
					_.models.background_type = null;
					_.models.background_value = '';
					_.models.background_image = '';
					_.models.background_file = null;
					refreshBackground(_.models, _.user && _.user.branch, _.models.theme);
					return;
				}

				_.models.background_type = payload.type;
				_.models.background_value = payload.value || '';

				if (payload.file) {
					_.models.background_file = payload.file;
					// preview lokal: pakai data URL (objectURL tidak bisa dipakai di CSS)
					const reader = new FileReader();
					reader.onload = () => {
						_.backgroundPreviewUrl = reader.result;
						_.predictBackground();
					};
					reader.readAsDataURL(payload.file);
				} else {
					_.models.background_file = null;
					if (_.models.background_type !== 'image' || payload.removed) {
						_.models.background_image = payload.removed ? '' : _.models.background_image;
					}
					if (payload.removed) {
						_.backgroundPreviewUrl = '';
					}
					_.predictBackground();
				}
			},
			// terapkan background ke tampilan (preview) memakai nilai geform
			predictBackground() {
				const _ = this;
				const u = Object.assign({}, _.models, {
					background_image: _.backgroundPreviewUrl ? '' : _.models.background_image
				});
				refreshBackground(u, _.user && _.user.branch, _.models.theme, _.backgroundPreviewUrl);
			},
			selectTextColor(key) {
				this.models.text_color = key;
				this.refreshTheme();
			},
			selectTableColor(key) {
				this.models.table_color = key;
				this.refreshTheme();
			},
		}
	}
</script>