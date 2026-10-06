<template>
    <div class="d-flex mb-10" v-if="message">
        <b-alert show :variant="variant" class="w-100">
            <span v-html="formattedMessage"></span>
        </b-alert>
    </div>
</template>
<script>
    export default {
        name: 'ResponseAlert',
        data() {
            return {
                variant: '',
                message: ''
            }
        },
        computed: {
            formattedMessage() {
                // Ganti \n dengan <br>
                return this.message ? this.message.replace(/\n/g, '<br>') : '';
            }
        },
        methods: {
            setResponse(message,variant){
                const _ = this;
                _.variant = variant;
                _.message = message;
                window.scrollTo(0,0);
                setTimeout(() => _.message='', 10000);
            },
        },
    };
</script>