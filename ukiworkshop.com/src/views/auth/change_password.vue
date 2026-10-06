<template>
	<form class="form-horizontal" @submit.prevent="save">
		<div class="animated fadeIn">
			<b-card>
				<div class="display-table full-width mb-2">
					<strong class="card-title">{{$route.meta.label}}</strong>
				</div>
				<ResponseAlert ref="response" />
				<b-row>
					<b-col sm="12">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Old Password')}" label="Old Password">
							<b-form-input type="password" 
								v-model="models.old_password" 
								v-validate="'required'"
								data-vv-name="Old Password">
							</b-form-input>
							<div v-if="errors.has('Old Password')">
								<p class="text-danger">{{ errors.first('Old Password') }}</p>
							</div>
						</b-form-group>
					</b-col>
					<b-col sm="12">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('New Password')}" label="New Password">
							<b-form-input 
								type="password" 
								v-model="models.password" 
								v-validate="'required|min:6'"
								data-vv-name="New Password">
							</b-form-input>
							<div v-if="errors.has('New Password')">
								<p class="text-danger">{{ errors.first('New Password') }}</p>
							</div>
						</b-form-group>
					</b-col>
					<b-col sm="12">
						<b-form-group v-bind:class="{ 'is-invalid': errors.has('Password Confirmation')}"
							label="Password Confirmation">
							<b-form-input 
								type="password" 
								v-model="models.password_confirmation" 
								v-validate="'required'"
								data-vv-name="Password Confirmation">
							</b-form-input>
							<div v-if="errors.has('Password Confirmation')">
								<p class="text-danger">{{ errors.first('Password Confirmation') }}</p>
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
<script>
	import ResponseAlert from '@/components/response_alert';
	export default {
		name: 'ChangePassword',
		components: {
			ResponseAlert,
		},
		data() {
			return {
				models: {}
			}
		},
		methods: {
			save() {
				let _ = this
				_.$validator.validate().then(valid => {
					if (valid) {
						_.$axios
						.put('auth/change-password', _.models)
						.then(res => {
							_.$refs.response.setResponse(res.data.message, 'success');
							location.reload();
						}).catch(error => _.$refs.response.setResponse(error.response.data.message, 'danger'));
					}else{
						window.scrollTo(0,0);
					}
				});
			}
		}
	}
</script>