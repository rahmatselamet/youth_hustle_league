<template>
	<div>
		<FormSa v-if="$store.state.permission.validate"/>
		<FormPartman v-if="$store.state.permission.setting_part"/>
	</div>
</template>
<script>
	import FormSa from './form/sa2';
	import FormPartman from './form/partman2';

	export default {
		name: 'FormWorkOrder',
		components: {
			FormSa,
			FormPartman,
		},
		data() {
			return {
				
			}
		},
	}
</script>
