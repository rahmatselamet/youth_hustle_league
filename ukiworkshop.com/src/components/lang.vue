<template>
    <select class="form-control form-control-sm w-25" v-model="lang" @change="changeLanguage">
        <option value="id">Bahasa Indonesia</option>
        <option value="en">English</option>
    </select>
</template>
<script>
export default {
	name: 'Lang',
    props: {
        size: {
            type: String,
            default: 'md',
        },
    },
	data() {
        return {
            lang: 'id',
        }
    },
    mounted(){
        this.lang = localStorage.getItem('lang');
    },
    methods: {
        changeLanguage(){
            localStorage.setItem('lang', this.lang);
            location.reload();
        }
    }
}
</script>