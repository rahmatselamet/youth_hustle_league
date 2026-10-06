import axios from "axios";

const table = {
  get(config) {
    const params = {
      per_page: config.per_page,
      page: config.page,
      orderby: config.orderby,
      sort: config.sort,
    };

    if (config.approval) {
      params.approval = config.approval;
    }

    if (config.status_charge_part) {
      params.status_charge_part = config.status_charge_part;
    }

    const search = config.search;
    axios
      .get(config.api, {
        params: Object.assign(params, search),
      })
      .then((res) => {
        const { total, data, last_page } = res.data.data;

        if (config.pagination_type == "scroll") {
          config.rows.push.apply(config.rows, data);
        } else {
          config.rows = data;
        }
        config.total_data = total;
        config.total_page = last_page;

        if (config.total_all !== undefined) {
          config.total_all = (res.data.total) ? res.data.total : {};
        }
      })
      .catch((error) => console.log(error));
  },
  getNoPaginate(config) {
    const params = {
      orderby: config.orderby,
      sort: config.sort,
    };

    if (config.approval) {
      params.approval = config.approval;
    }

    if (config.status_charge_part) {
      params.status_charge_part = config.status_charge_part;
    }

    const search = config.search;
    axios
      .get(config.api, {
        params: Object.assign(params, search),
      })
      .then((res) => {
        const { data } = res.data;
        config.rows = data;
      })
      .catch((error) => console.log(error));
  },
  sort: (config, orderby) => {
    const elm = document.getElementById(orderby);
    elm.classList.remove("fa-sort", "fa-sort-" + config.sort);
    config.orderby = orderby;
    config.sort = config.sort === "asc" ? "desc" : "asc";
    elm.classList.add("fa-sort-" + config.sort);
    table.get(config);
  },
  gotoPage(config, page) {
    config.page = page;
    table.get(config);
  },
};

export default table;
