<template>
    <b-modal :id="'filemanager-' + name" size="xl" hide-footer hide-header>
        <template v-if="vars.page === 'list'">
            <b-card class="position-relative">
                <i class="fa fa-close btn-close-modal" @click="hide"></i>
                <h5>
                    Pilih File
                    <span class="text-muted size12">Pilih file-file yang sudah diupload sebelumnya.</span>
                </h5>
                <ul class="media-navigator">
                    <li :class="vars.page==='list' ? 'active' : ''"><a href="javascript:void(0)" @click="vars.page='list'">Lihat File</a></li>
                    <li :class="vars.page==='upload' ? 'active' : ''"><a href="javascript:void(0)" @click="vars.page='upload'; models.type='file';">Upload File</a></li>
                    <li :class="vars.page==='new_folder' ? 'active' : ''"><a href="javascript:void(0)" @click="vars.page='new_folder'; models.type='folder';">Buat Folder</a></li>
                </ul>
                <b-row class="mb-3">
                    <b-col sm="6">
                        <div class="input-group">
                            <input type="text" placeholder="Cari judul..." v-model="config.search.key"
                                v-on:keyup.enter="get()" class="form-control form-control-sm" />
                            <div class="input-group-prepend">
                                <div class="input-group-text" v-on:click="get()">
                                    <i class="fa fa-search"></i>
                                </div>
                            </div>
                        </div>
                    </b-col>
                    <b-col sm="6">
                        <button type="button" @click="vars.list_type==='row' ? vars.list_type='column' : vars.list_type='row'" class="btn btn-default btn-sm pull-right">
                            <i v-if="vars.list_type === 'column'" class="fa fa-navicon"></i>
                            <i v-if="vars.list_type === 'row'" class="fa fa-th"></i>
                        </button>
                    </b-col>
                    <b-col sm="12" v-if="vars.breadcrumb.length">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-new mb-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0)" @click="openFolder()">Home</a></li>
                                <template v-for="v,k in vars.breadcrumb">
                                    <li v-if="k+1 === vars.breadcrumb.length" :key="k" class="breadcrumb-item active">
                                        {{v.title}}
                                    </li>
                                    <li v-else :key="k" class="breadcrumb-item">
                                        <a href="javascript:void(0)" @click="openFolder(v)">{{v.title}}</a>
                                    </li>
                                </template>
                            </ol>
                        </nav>
                    </b-col>
                </b-row>
                <div v-if="vars.list_type === 'column'" id="media_list" class="srollable-list">
                    <b-row class="row-m-sm">
                        <template v-if="config.total_data">
                            <div v-for="(row, key) in config.rows" :key="key" class="mb-4 w-10">
                                <div class="box-media-clickable" v-bind:class="{ 'active': Number(row.is_active) === 1}" @click="chooseMedia(row)">
                                    <i v-if="Number(row.is_active) === 1" class="fa fa-check media-selected"></i>
                                    <div class="media-image" :style="'background-image:url(' + (row.type === 'file' ? (is_image_url(row.file) ? row.file : '/img/file.png') : '/img/folder.png') + ')'" />
                                    <p class="media-title">{{row.title.length > 12 ? String(row.title).substring(1,12) + '...' : row.title}}</p>
                                </div>
                            </div>
                        </template>
                        <b-col sm="12" v-else>
                            <b-alert show variant="light" class="text-center">
                                Tidak ada data
                            </b-alert>
                        </b-col>
                    </b-row>
                </div>

                <div v-if="vars.list_type === 'row'" id="media_list" class="srollable-list">
                    <b-row class="row-m-sm">
                        <template v-if="config.total_data">
                            <div v-for="(row, key) in config.rows" :key="key" class="col-md-12 row-clickable"  v-bind:class="{ 'active': Number(row.is_active) === 1}" @click="chooseMedia(row)">
                                <div class="d-flex">
                                    <div class="row-media-image" :style="'background-image:url(' + (row.type === 'file' ? (is_image_url(row.file) ? row.file : '/img/file.png') : '/img/folder.png') + ')'" />
                                    <p class="ml-2 media-title">{{row.title.length > 150 ? String(row.title).substring(1,150) + '...' : row.title}}</p>
                                </div>
                            </div>
                        </template>
                        <b-col sm="12" v-else>
                            <b-alert show variant="light" class="text-center">
                                Tidak ada data
                            </b-alert>
                        </b-col>
                    </b-row>
                </div>

                <template #footer>
                    <b-button v-if="vars.selectedFile.type === 'file'" type="button" 
                        variant="primary" 
                        class="btn-min-width border-radius-10 float-right" 
                        :disabled="vars.selectedFile ? false : true"
                        @click="sendMedia">
                        Pilih File
                    </b-button>
                    <b-button v-else type="button" 
                        variant="primary" 
                        class="btn-min-width border-radius-10 float-right" 
                        :disabled="vars.selectedFile ? false : true"
                        @click="openFolder(vars.selectedFile)">
                        Buka Folder
                    </b-button>
                </template>
            </b-card>
        </template>
        <template v-if="vars.page === 'upload'">
            <form class="form-horizontal" @submit.prevent="doUpload">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5>
                        Upload File
                    </h5>
                    <ul class="media-navigator">
                        <li :class="vars.page==='list' ? 'active' : ''"><a href="javascript:void(0)" @click="vars.page='list'">Lihat File</a></li>
                        <li :class="vars.page==='upload' ? 'active' : ''"><a href="javascript:void(0)" @click="vars.page='upload'; models.type='file';">Upload File</a></li>
                        <li :class="vars.page==='new_folder' ? 'active' : ''"><a href="javascript:void(0)" @click="vars.page='new_folder'; models.type='folder';">Buat Folder</a></li>
                    </ul>
                    <b-row class="mb-3">
                        <b-col sm="12" v-if="vars.breadcrumb.length">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-new mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)" @click="openFolder()">Home</a></li>
                                    <template v-for="v,k in vars.breadcrumb">
                                        <li v-if="k+1 === vars.breadcrumb.length" :key="k" class="breadcrumb-item active">
                                            {{v.title}}
                                        </li>
                                        <li v-else :key="k" class="breadcrumb-item">
                                            <a href="javascript:void(0)" @click="openFolder(v)">{{v.title}}</a>
                                        </li>
                                    </template>
                                </ol>
                            </nav>
                        </b-col>
                    </b-row>
                    <b-row>
                        <ResponseAlert ref="response" />
                        <b-col sm="12" class="mb-4">
                            <div class="box-file h-22vh" @dragover.prevent @drop.prevent @drop="dropFile" v-bind:class="{ 'is-invalid': errors.has('media')}">
                                <p class="mb-0 mr-2">Geser kesini atau</p>
                                <div class="image-input text-center">
                                    <label for="file-input" class="width-auto">
                                        <input id="file-input" 
                                            type="file" 
                                            accept="image/png, image/gif, image/jpeg, image/jpg, image/ico, video/mp4, video/x-m4v, application/vnd.openxmlformats-officedocument.wordprocessingml.document , application/pdf, video/*, audio/*"
                                            v-on:change="addMediaToModel" hidden />
                                        Pilih File 
                                    </label>
                                    <input type="hidden" v-model="models.file" v-validate="'required'" data-vv-name="media"/>
                                </div>
                            </div>
                        </b-col>
                        <template v-if="models.file">
                            <b-col sm="5">
                                <div class="border-image">
                                    <b-img v-if="is_image(models.file)" :src="getUrlOfFile(models.file)"/>
                                    <b-img v-else src="/img/file.png"/>
                                </div>
                                <p style="margin-top: 8px; font-size: 13px;text-align: right;">Ukuran : {{ file.size }} Kb</p>
                            </b-col>
                            <b-col sm="7">
                                <b-form-group v-bind:class="{ 'is-invalid': errors.has('title')}" label="Title">
                                    <b-form-input v-model="models.title" v-validate="'required'" data-vv-name="title">
                                    </b-form-input>
                                    <div v-if="errors.has('title')">
                                        <p class="text-danger">{{ errors.first('title') }}</p>
                                    </div>
                                </b-form-group>
                                <b-form-group label="Description">
                                        <b-form-textarea
                                            v-model="models.description"
                                            rows="3"
                                            max-rows="6">
                                        </b-form-textarea>
                                </b-form-group>
                            </b-col>
                        </template>
                    </b-row>
                    <template #footer>
                        <b-button 
                            type="submit" 
                            variant="primary" 
                            class="btn-min-width float-right  border-radius-10">
                            Save
                        </b-button>
                    </template>
                </b-card>
            </form>
        </template>
        <template v-if="vars.page === 'new_folder'">
            <form class="form-horizontal" @submit.prevent="createFolder">
                <b-card class="position-relative">
                    <i class="fa fa-close btn-close-modal" @click="hide"></i>
                    <h5>
                        Buat Folder
                    </h5>
                    <ul class="media-navigator">
                        <li :class="vars.page==='list' ? 'active' : ''"><a href="javascript:void(0)" @click="vars.page='list'">Lihat File</a></li>
                        <li :class="vars.page==='upload' ? 'active' : ''"><a href="javascript:void(0)" @click="vars.page='upload'; models.type='file';">Upload File</a></li>
                        <li :class="vars.page==='new_folder' ? 'active' : ''"><a href="javascript:void(0)" @click="vars.page='new_folder'; models.type='folder';">Buat Folder</a></li>
                    </ul>
                    <b-row class="mb-3">
                        <b-col sm="12" v-if="vars.breadcrumb.length">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-new mb-0">
                                    <li class="breadcrumb-item"><a href="javascript:void(0)" @click="openFolder()">Home</a></li>
                                    <template v-for="v,k in vars.breadcrumb">
                                        <li v-if="k+1 === vars.breadcrumb.length" :key="k" class="breadcrumb-item active">
                                            {{v.title}}
                                        </li>
                                        <li v-else :key="k" class="breadcrumb-item">
                                            <a href="javascript:void(0)" @click="openFolder(v)">{{v.title}}</a>
                                        </li>
                                    </template>
                                </ol>
                            </nav>
                        </b-col>
                    </b-row>
                    <b-row>
                        <ResponseAlert ref="response" />
                        <b-col sm="12">
                            <b-form-group v-bind:class="{ 'is-invalid': errors.has('title')}">
                                <b-form-input v-model="models.title" v-validate="'required'" placeholder="Nama Folder" data-vv-name="title">
                                </b-form-input>
                                <div v-if="errors.has('title')">
                                    <p class="text-danger">{{ errors.first('title') }}</p>
                                </div>
                            </b-form-group>
                        </b-col>
                    </b-row>
                    <template #footer>
                        <b-button 
                            type="submit" 
                            variant="primary" 
                            class="btn-min-width float-right  border-radius-10">
                            Save
                        </b-button>
                    </template>
                </b-card>
            </form>
        </template>
    </b-modal>
</template>
<style>
    .modal-body{
        padding:0;
    }
    /* .modal-dialog {
        width: 100%;
        height: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0;
    }

    .modal-content {
        height: auto;
        min-height: 100%;
        border-radius: 0;
    } */
    .card{
        margin-bottom:0;
    }
    .card-footer {
        border-top: 0;
    }
    .btn-close-modal{
        top: 15px;
        right: 15px;
    }
    .row-m-sm{
        margin-right: -4px;
        margin-left: -4px;
    }
    .w-10{
        width: 10%;
        padding: 0 4px;
    }
    .breadcrumb-new{
        padding: 0;
        border: none;
        margin-top: 10px;
    }
    .breadcrumb-new li a{
        color: #161616;
        font-size: 13px;
    }
</style>
<script>
    import api from '@/utils/api.js';
    import table from '@/utils/table.js';
    import ResponseAlert from '@/components/response_alert';
    import { getUrlOfFile, is_image_url, is_image } from '@/utils/helpers.js';
    export default {
        name: 'Filemanager',
        components: {
            ResponseAlert,
        },
        props: {
            name: {
                type: String,
                default: 'modal'
            },
        },
        data() {
            return {
                config: {
                    uri: this.$route.meta.permission.link,
                    api: api.media,
                    rows: [],
                    total_data: 0,
                    total_page: 0,
                    per_page: 40,
                    page: 1,
                    orderby: "id",
                    sort: "desc",
                    search: {
                        key: "",
                        parent_id: 0,
                    },
                },
                models: {
                    status: "aktif",
                    title: "",
                    description: "",
                    file: "",
                    parent_id: 0,
                    type: 'file',
                },
                file:{
                    size: "",
                },
                vars: {
                    page: "list",
                    list_type: 'row',
                    FormData: new FormData(),
                    target: "",
                    selectedFile: "",
                    breadcrumb: [],
                }
            }
        },
        mounted(){
            
        },
        methods: {
            show(target) {
                const _ = this;
                _.vars.target = target;
                _.models.parent_id = 0;
                _.vars.selectedFile = "";
                _.config.search.parent_id = 0;
                _.$bvModal.show('filemanager-' + _.name);
                _.get();
                setTimeout(() => {
                    const listElm = document.querySelector('#media_list');
                    listElm.addEventListener('scroll', () => {
                        if(listElm.scrollTop + listElm.clientHeight >= listElm.scrollHeight) {
                            _.config.per_page += 20;
                            _.get();
                        }
                    });
                }, 1000);
            },
            is_image_url(url){
                return is_image_url(url);
            },
            is_image(url){
                return is_image(url);
            },
            hide() {
                this.$bvModal.hide('filemanager-' + this.name);
            },
            get() {
                const _ = this;
                table.get(_.config)
            },
            gotoPage(page) {
                table.gotoPage(this.config, page);
            },
            addMediaToModel(event) {
                const _ = this;
                _.models.file = event.target.files[0];
                _.models.title = _.models.file.name;
                _.file.size = Number(_.models.file.size / 1000).toFixed(1);
            },
            dropFile(e){
                const _ = this;
                _.models.file = e.dataTransfer.files[0];
                _.models.title = _.models.file.name;
                _.file.size = Number(_.models.file.size / 1000).toFixed(1);
            },
            unSelectMedia(excludeId){
                const _ = this;
                _.config.rows.map(v => {
                    if(v.id != excludeId){
                        v.is_active = 0;
                    }
                });
            },
            chooseMedia(media){
                const _ = this;
                media.is_active = true;
                _.unSelectMedia(media.id);
                _.vars.selectedFile = media;
            },
            openFolder(folder = null){
                const _ = this;
                if(folder){
                    _.config.search.parent_id = folder.id;
                    let is_exist = false;
                    const bc = [];
                    for(let i = 0; i < _.vars.breadcrumb.length; i++){
                        bc.push(_.vars.breadcrumb[i]);
                        if(_.vars.breadcrumb[i].id === folder.id && _.vars.breadcrumb[i].title === folder.title){
                            is_exist = true;
                            break;
                        }
                    }
                    if(is_exist){
                        _.vars.breadcrumb = bc;
                    } else {
                        _.vars.breadcrumb.push(folder);
                    }
                } else {
                    _.config.search.parent_id = 0;
                    _.vars.breadcrumb = [];
                }
                _.get();
                _.vars.selectedFile = "";
            },
            sendMedia(){
                const _ = this;
                this.$emit('selectMedia', _.vars.target, _.vars.selectedFile)
                _.hide();
            },
            // method form upload
            getUrlOfFile(file) {
				return getUrlOfFile(file);
			},
            doUpload() {
                const _ = this;
                _.models.parent_id = _.config.search.parent_id;
                _.vars.FormData = new FormData();
                for (const i in _.models) {
                    _.vars.FormData.append(i, _.models[i]);
                }
                _.$validator.validate().then(valid => {
                    if (valid) {
                        if(_.file.size > 5000){
                            _.$refs.response.setResponse("Maximal file size 5 Mb",'danger');
                        } else {
                            _.$axios.post(api.media, _.vars.FormData)
                                .then((resp) => {
                                    _.vars.page = 'list';
                                    _.config.page = 1;
                                    _.models.file = "";
                                    _.vars.selectedFile = resp.data.data;
                                    _.sendMedia();
                                })
                                .catch(error => _.$refs.response.setResponse(error.response.data.message,
                                    'danger'));
                        }
                    } else {
                        window.scrollTo(0, 0);
                    }
                });
            },
            createFolder() {
                const _ = this;
                _.$validator.validate().then(valid => {
                    if (valid) {
                        _.models.parent_id = _.config.search.parent_id;
                        _.$axios.post(api.media + '/folder', _.models)
                            .then(() => {
                                _.vars.page = 'list';
                                _.config.page = 1;
                                _.models.file = "";
                                _.models.title = "";
                                _.get();
                            })
                            .catch(error => _.$refs.response.setResponse(error.response.data.message,
                                    'danger'));
                    } else {
                        window.scrollTo(0, 0);
                    }
                });
            },
        },
    }
</script>
<style scoped>
.pagination ul{
    margin: auto;
}
</style>