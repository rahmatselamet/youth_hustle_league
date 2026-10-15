<template><form-partman-desktop v-bind="$props" /></template>
<script>
import FormPartmanDesktop from './partman2-desktop.vue';
export default { name: 'FormPartmanTablet', components: { FormPartmanDesktop }, props: FormPartmanDesktop.props };
</script>