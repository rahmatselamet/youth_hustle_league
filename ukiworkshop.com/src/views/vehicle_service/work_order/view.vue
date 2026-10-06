<template>
	<div>
		<ViewWoSa v-if="$store.state.permission.validate"/>
		<ViewWoForeman v-else-if="$store.state.permission.check"/>
		<ViewWoPartman v-else-if="$store.state.permission.setting_part"/>
		<ViewWoMechanic v-else-if="$store.state.permission.execute"/>
		<ViewWoAdmin v-else-if="$store.state.permission.admin"/>
		<ViewWoWorkshopHead v-else-if="$store.state.permission.reopen || $store.state.permission.return || $store.state.permission.read"/>
	</div>
</template>
<script>
	import ViewWoSa from './view/sa';
	import ViewWoForeman from './view/foreman';
	import ViewWoPartman from './view/partman';
	import ViewWoMechanic from './view/mechanic';
	import ViewWoWorkshopHead from './view/workshop_head';
	import ViewWoAdmin from './view/admin';

	export default {
		name: 'ViewWorkOrder',
		components: {
			ViewWoSa,
			ViewWoForeman,
			ViewWoPartman,
			ViewWoMechanic,
			ViewWoWorkshopHead,
			ViewWoAdmin,
		},
		data() {
			return {
				
			}
		},
	}
</script>
