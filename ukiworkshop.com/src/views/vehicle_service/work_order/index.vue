<template>
	<div>
        <template v-if="$store.state.permission.setting_part || $store.state.permission.execute">
            <IndexPartman v-if="$store.state.permission.setting_part"/>
            <IndexMechanic v-if="$store.state.permission.execute"/>
        </template>
		<IndexNonPartman v-else/>
	</div>
</template>
<script>
	import IndexNonPartman from './list/non_partman';
	import IndexPartman from './list/partman';
	import IndexMechanic from './list/mechanic.vue';

	export default {
		name: 'ListWorkOrder',
		components: {
			IndexNonPartman,
			IndexPartman,
            IndexMechanic,
		},
		data() {
			return {
				
			}
		},
	}
</script>
