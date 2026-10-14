<template><form-sa-desktop v-bind="$props" /></template>
<script>
import FormSaDesktop from './sa2-desktop.vue';
export default { name: 'FormSaMobile', components: { FormSaDesktop }, props: FormSaDesktop.props };
</script>