<template>
    <div class="animated fadeIn">
        <b-card>
            <div class="display-table full-width mb-2">
                <strong class="card-title">
                    {{$route.meta.label}}
                </strong>
                <b-button variant="primary" class="display-table-cell pull-right" @click="$refs.uploadmedia.show(config.search.parent_id)">
                    <i class="fa fa-file" /> Upload File
                </b-button>
                <b-button variant="primary" class="display-table-cell pull-right" @click="$refs.newfolder.show(config.search.parent_id)">
                    <i class="fa fa-folder" /> Buat Folder
                </b-button>
            </div>
            <b-row>
                <b-col sm="4" class="pull-right">
                    <div class="input-group">
                        <input type="text" placeholder="Pencarian judul..." v-model="config.search.key"
                            v-on:keyup.enter="get()" class="form-control form-control-sm" />
                        <div class="input-group-prepend">
                            <div class="input-group-text" v-on:click="get()">
                                <i class="fa fa-search"></i>
                            </div>
                        </div>
                    </div>
                </b-col>
                <b-col sm="8">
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
            <b-row style="margin-top:20px;width:100%;">
                <ResponseAlert ref="response" />
                <template v-if="config.total_data">
                    <template v-if="vars.list_type === 'column'">
                        <b-col v-for="(row, key) in config.rows" :key="key" sm="3">
                            <div class="box-media">
                                <i v-if="row.type === 'file'" title="Open" class="fa fa-download btn-action-card" style="right:60px;"
                                    @click="downloadFile(row)"></i>
                                <i v-if="row.type === 'folder'" title="Open" class="fa fa-eye btn-action-card" style="right:60px;"
                                    @click="openFolder(row)"></i>
                                <i v-if="row.type === 'file'" title="Edit" class="fa fa-pencil btn-action-card" style="right:35px;"
                                    @click="$refs.uploadmedia.show(row.parent_id, row.id)"></i>
                                <i v-if="row.type === 'folder'" title="Edit" class="fa fa-pencil btn-action-card" style="right:35px;"
                                    @click="$refs.newfolder.show(row.parent_id, row.id)"></i>
                                <i title="Delete" class="fa fa-trash btn-action-card" @click="destroy(row.id)"></i>
                                <div class="media-image" :style="'background-image:url('  + (row.type === 'file' ? (is_image_url(row.file) ? row.file : '/img/file.png') : '/img/folder.png') +')'" />
                                <p class="media-title">{{row.title.length > 32 ? String(row.title).substring(1,32) + '...' : row.title}}</p>
                            </div>
                        </b-col>
                    </template>
                    <template v-if="vars.list_type === 'row'">
                        <b-col sm="12">
                            <div v-for="(row, key) in config.rows" :key="key" class="col-md-12 row-border"  v-bind:class="{ 'active': Number(row.is_active) === 1}" @click="chooseMedia(row)">
                                <div class="d-flex">
                                    <div class="row-media-image" :style="'background-image:url('  + (row.type === 'file' ? (is_image_url(row.file) ? row.file : '/img/file.png') : '/img/folder.png') +')'" />
                                    <p class="ml-2 media-title mb-0">{{row.title.length > 150 ? String(row.title).substring(1,150) + '...' : row.title}}</p>
                                    <div class="row-action">
                                        <i v-if="row.type === 'file'" title="Open" class="fa fa-download btn-action-card" style="right:60px;"
                                            @click="downloadFile(row)"></i>
                                        <i v-if="row.type === 'folder'" title="Open" class="fa fa-eye btn-action-card" style="right:60px;"
                                            @click="openFolder(row)"></i>
                                        <i v-if="row.type === 'file'" title="Edit" class="fa fa-pencil btn-action-card" style="right:35px;"
                                            @click="$refs.uploadmedia.show(row.parent_id, row.id)"></i>
                                        <i v-if="row.type === 'folder'" title="Edit" class="fa fa-pencil btn-action-card" style="right:35px;"
                                            @click="$refs.newfolder.show(row.parent_id, row.id)"></i>
                                        <i title="Delete" class="fa fa-trash btn-action-card" @click="destroy(row.id)"></i>
                                    </div>
                                </div>
                            </div>
                        </b-col>
                    </template>
                    <b-col sm="12" class="mt-3">
                        <b-row>
                            <b-col sm="6">
                                <div class="pull-left table-information mt-25">
                                    <p>Menampilkan {{config.page}} sampai {{config.total_page}} dari total data {{config.total_data}}</p>
                                </div>
                            </b-col>
                            <b-col sm="6">
                                <div class="pull-right pagination mt-25">
                                    <b-pagination @change="gotoPage" :total-rows="config.total_data"
                                        v-model="config.page" :per-page="config.per_page">
                                    </b-pagination>
                                </div>
                            </b-col>
                        </b-row>
                    </b-col>
                </template>
                <b-col sm="12" v-else>
                    <b-alert show variant="light" class="text-center">
                        Belum ada data
                    </b-alert>
                </b-col>
            </b-row>
        </b-card>
        <UploadMedia ref="uploadmedia" @getMedia="get" />
        <NewFolder ref="newfolder" @getMedia="get" />
    </div>
</template>
<style>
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
    import table from '@/utils/table.js';
    import api from '@/utils/api.js';
    import ResponseAlert from '@/components/response_alert';
    import UploadMedia from './upload';
    import NewFolder from './folder';
    import { is_image_url } from '@/utils/helpers.js';
    export default {
        name: 'ListMedia',
        components: {
            ResponseAlert,
            UploadMedia,
            NewFolder,
        },
        data() {
            return {
                config: {
                    uri: this.$route.meta.permission.link,
                    api: api.media,
                    rows: [],
                    total_data: 0,
                    total_page: 0,
                    per_page: 20,
                    page: 1,
                    orderby: "id",
                    sort: "desc",
                    search: {
                        key: "",
                        parent_id: 0
                    },
                },
                vars: {
                    breadcrumb: [],
                    list_type: 'column',
                }
            }
        },
        created() {
            const _ = this;
            _.get();
        },
        methods: {
            is_image_url(url){
                return is_image_url(url);
            },
            get() {
                table.get(this.config)
            },
            downloadFile(media){
                window.open(media.file);
            },
            openFolder(folder){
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
            },
            gotoPage(page) {
                table.gotoPage(this.config, page)
            },
            destroy(id) {
                const _ = this;
                _.$dialog.confirm('Are you sure want to delete this data?', {
                        "okText": "Yes",
                        "cancelText": "No"
                    })
                    .then(() => {
                        _.$axios.delete(`${api.media}/${id}`)
                            .then(res => {
                                _.$refs.response.setResponse(res.data.message, 'success');
                                _.get()
                            })
                    }).catch((error) => _.$refs.response.setResponse(error.response.data.message, 'danger'));
            },
        },
    }
</script>