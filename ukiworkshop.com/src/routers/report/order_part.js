const List = () => import("@/views/report/order_part/index");

export default {
  path: "report-order-part",
  redirect: "/report-order-part",
  component: {
    render(c) {
      return c("router-view");
    },
  },
  meta: {
    label: "Order Part Report",
  },
  children: [
    {
      path: "/",
      name: "report-order-part",
      component: List,
      meta: {
        auth: true,
        label: "Order Part Report",
        permission: {
          link: "report-order-part",
        },
      },
    },
  ],
};
