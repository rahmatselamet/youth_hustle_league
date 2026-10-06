<template>
  <div class="animated fadeIn">
    <b-card>
      <div class="display-table full-width mb-2">
        <strong class="card-title">{{ $route.meta.label }}</strong>
      </div>
      <ResponseAlert ref="response" />
      <b-row>
        <div class="col-sm-12 mb-3">
          <b-row class="mb-4">
            <div class="col-md-3">
              <div class="input-group group-transparent">
                <input
                  type="text"
                  placeholder="Search Barcode..."
                  v-model="config.search.barcode"
                  v-on:keyup.enter="getParts()"
                  class="form-control form-control-sm"
                />
                <div class="input-group-prepend">
                  <div class="input-group-text" v-on:click="getParts()">
                    <i class="fa fa-search"></i>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-3">
              <div class="text-center">
                <a href="javascript:void(0)" class="btn btn-default btn-sm text-dark w-100" @click="$refs.part.show()">
                  <i class="fa fa-search mr-2" />Search Part
                </a>
              </div>
              <div class="my-1 cursor-pointer" @click="$refs.part.show()"></div>
            </div>
          </b-row>
          <template v-if="part.id">
            <b-row>
              <b-col md="2" class="mb-2 text-center">
                <b-img v-if="part.photo" :src="part.photo" thumbnail/>
              </b-col>
              <b-col md="10" class="mb-2 mx-auto">
                <h5>{{part.part_name}}</h5>
                <div class="row">
                  <b-form-group class="col-md-3" label="Barcode">
                    {{ part.barcode }}
                  </b-form-group>
                  <b-form-group class="col-md-3" label="Division">
                    {{ part.division ? part.division.name : "-" }}
                  </b-form-group>
                  <b-form-group class="col-md-3" label="Sub Division">
                    {{ part.sub_division ? part.sub_division.name : "-" }}
                  </b-form-group>
                  <b-form-group class="col-md-3" label="Grade">
                    {{ part.grade }}
                  </b-form-group>
                </div>
                <div class="row">
                  <b-form-group class="col-md-3" label="Base Price">
                    {{ part.hpp | currency }}
                  </b-form-group>
                  <b-form-group class="col-md-3" label="Sell Price">
                    {{ part.price | currency }}
                  </b-form-group>
                  <b-form-group class="col-md-3" label="Partshop Price">
                    {{ part.price_partshop | currency }}
                  </b-form-group>
                  <b-form-group class="col-md-3" label="Workshop Price">
                    {{ part.price_workshop | currency }}
                  </b-form-group>
                </div>
              </b-col>
            </b-row>
            <b-row>
              <div class="col-md-12 mb-3">
                <b-row>
                  <template v-if="config.search.part_id">
                   
                  </template>
                </b-row>
              </div>
              <b-col sm="12">
                <b-row>
                  <b-col md="2" class="my-2">
                    <b-form-group label="Start Date">
                      <input type="date" v-model="config.search.start_date" @change="get"
                        class="form-control" />
                    </b-form-group>
                  </b-col>
                  <b-col md="2" class="my-2">
                    <b-form-group label="End Date">
                      <input type="date" v-model="config.search.end_date" @change="get"
                        class="form-control" />
                    </b-form-group>
                  </b-col>
                  <b-col md="3" class="my-2">
                    <b-form-group label="Subject">
                      <div class="input-group group-transparent">
                        <input
                          type="text"
                          placeholder="Search Subject..."
                          v-model="config.search.subject"
                          @input="filterRows"
                          class="form-control"
                        />
                        <div class="input-group-prepend">
                          <div class="input-group-text" @click="filterRows">
                            <i class="fa fa-search"></i>
                          </div>
                        </div>
                      </div>
                    </b-form-group>
                  </b-col>
                  <p class="col-md-5 d-flex align-items-end justify-content-end">Starting Balance :&nbsp;<b>{{config.beginning_stock | decimalCurrency}}</b></p>
                </b-row>
              </b-col>
              <b-col sm="12">
                <div class="table-responsive table-brown">
                  <table class="table b-table table-striped">
                    <thead v-if="config.total_data">
                      <tr>
                        <th v-for="(row, key) in config.headers" :width="row.width" :key="key" :class="row.class + ' text-white'">
                          {{row.title}}
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <template v-if="config.total_data">
                        <tr v-for="(row, key) in config.rows" :key="key">
                          <td>{{row.created_at | formatDate}}</td>
                          <td><b>
                                <a href="javascript:void(0);" @click="showDocument(row)">
                                  {{row.display_reference_number || row.reference_number}}
                                </a>
                              </b>
                          </td>
                          <td>{{row.subject}}</td>
                          <td>{{row.reference_module_display}}</td>
                          <td align="right">{{(row.type == 'D' ? row.qty : 0) | decimalCurrency}}</td>
                          <td align="right">{{(row.type == 'K' ? row.qty : 0) | decimalCurrency}}</td>
                          <td align="right">{{row.stock | decimalCurrency}}</td>
                        </tr>
                      </template>
                      <tr v-if="!config.total_data">
                        <td :colspan="config.headers.length" align="center"
                          class="text-info-dark no-border"> No available data. </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </b-col>
              <b-col v-if="config.total_data" sm="12">
                <p class="text-right">Final Stock : <b>{{config.final_stock | decimalCurrency}}</b></p>
              </b-col>
            </b-row>
          </template>
        </div>
      </b-row>
    </b-card>
    <PartModal ref="part" @selectPart="selectPart"/>
    <b-modal id="viewDocModal" size="xl" hide-footer hide-header>
			<iframe v-if="config.reference_link" :src="config.reference_link" width="100%" height="700"
				frameBorder="0"></iframe>
		</b-modal>
  </div>
</template>

<script>
import api from "@/utils/api.js";
import ResponseAlert from "@/components/response_alert";
import PartModal from '@/components/modals/part';
import moment from 'moment';

export default {
    name: "ListStockCard",
    components: {
        ResponseAlert,
        PartModal,
    },
    data() {
        return {
            config: {
                uri: this.$route.meta.permission.link,
                api: api.inventory,
                beginning_stock: 0,
                rows: [],
                all_rows: [],
                total_data: 0,
                per_page: "All",
                orderby: "created_at",
                sort: "asc",
                search: {
                    branch_id: this.$cookies.get('branchId'),
                    start_date: moment().add(-29, 'days').format('YYYY-MM-DD'),
                    end_date: moment().format('YYYY-MM-DD'),
                    part_id: "",
                    barcode: "",
                    subject: "",
                },
                headers: [{
                    title: "Date",
                    value: false,
                    class: "text-left",
                    width: "15%",
                }, {
                    title: "Document Code",
                    value: false,
                    class: "text-left",
                    width: "15%",
                }, {
                    title: "Subject",
                    value: false,
                    class: "text-left",
                    width: "12%",
                }, {
                    title: "Type",
                    value: false,
                    class: "text-left",
                    width: "12%",
                }, {
                    title: "In",
                    value: false,
                    class: "text-right",
                    width: "12%",
                }, {
                    title: "Out",
                    value: false,
                    class: "text-right",
                    width: "12%",
                }, {
                    title: "Stock",
                    value: false,
                    class: "text-right",
                    width: "12%",
                }],
                reference_link: ""
            },
            part: {}
        };
    },
    created() {

    },
    methods: {
        getParts() {
            const _ = this;
            _.$axios
                .get(`${api.part}`, {
                    params: {
                        barcode: _.config.search.barcode
                    }
                })
                .then((res) => {
                    const resp = res.data.data;
                    if (resp.total > 0) {
                        _.part = resp.data[0];
                        _.config.search.part_id = _.part.id;
                        _.get();
                    } else {
                        _.$refs.response.setResponse("Part not found", 'danger')
                    }
                });
        },
        selectPart(target, part) {
            this.part = part;
            this.config.search.part_id = part.id;
            this.get();
        },
        filterRows() {
          const subject = (this.config.search.subject || "").toLowerCase().trim();

          if (!subject) {
              this.config.rows = this.config.all_rows.slice();
          } else {
              this.config.rows = this.config.all_rows.filter((row) => {
                  return ((row.subject || "").toLowerCase()).includes(subject);
              });
          }

          this.config.total_data = this.config.rows.length;
        },
        // get() {
        //     const _ = this;
        //     if (moment(_.config.search.end_date).diff(moment(_.config.search.start_date), "days") <= 548) {
        //         const params = {
        //             per_page: _.config.per_page,
        //             orderby: _.config.orderby,
        //             sort: _.config.sort,
        //         };

        //         const search = _.config.search
        //         _.$axios.get(_.config.api, {
        //             params: Object.assign(params, search)
        //         }).then(res => {
        //             const { data } = res.data;
        //             _.config.rows = data.result;
        //             _.config.total_data = data.result.length;
        //             _.config.beginning_stock = parseFloat(data.beginning_stock);
        //             _.config.final_stock = parseFloat(data.final_stock);

        //             _.config.rows.map((v, k) => {
        //                 v.qty = parseFloat(v.qty);
        //                 if (k === 0) {
        //                     v.stock = (v.type === 'K') ? _.config.beginning_stock - v.qty : _.config.beginning_stock + v.qty;
        //                 } else {
        //                     v.stock = (v.type === 'K') ? _.config.rows[k - 1].stock - v.qty : _.config.rows[k - 1].stock + v.qty;
        //                 }
        //             });
        //         }).catch((error) => console.log(error));
        //     } else {
        //         alert("You can not get data more than 1,5 year between start date and date")
        //     }
        // },
        get() {
          const _ = this;
          if (moment(_.config.search.end_date).diff(moment(_.config.search.start_date), "days") <= 548) {
              const params = {
                  per_page: _.config.per_page,
                  orderby: _.config.orderby,
                  sort: _.config.sort,
              };

              const search = Object.assign({}, _.config.search);
              delete search.subject;

              _.$axios.get(_.config.api, {
                  params: Object.assign(params, search)
              }).then(res => {
                  const { data } = res.data;
                  const rows = data.result;

                  _.config.beginning_stock = parseFloat(data.beginning_stock);
                  _.config.final_stock = parseFloat(data.final_stock);

                  rows.map((v, k) => {
                      v.qty = parseFloat(v.qty);
                      if (k === 0) {
                          v.stock = (v.type === 'K') ? _.config.beginning_stock - v.qty : _.config.beginning_stock + v.qty;
                      } else {
                          v.stock = (v.type === 'K') ? rows[k - 1].stock - v.qty : rows[k - 1].stock + v.qty;
                      }
                  });

                  _.config.all_rows = rows;
                  _.filterRows();
              }).catch((error) => console.log(error));
          } else {
              alert("You can not get data more than 1,5 year between start date and date")
          }
        },
        showDocument(row) {
            const _ = this;
            _.config.reference_link = row.reference_link;
            _.$bvModal.show('viewDocModal');
        }
    },
};
</script>
