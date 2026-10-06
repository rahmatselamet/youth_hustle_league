// budget
const ListBudget = () => import("@/views/setting/budget/index");
const FormBudget = () => import("@/views/setting/budget/form");

export default {
  path: "forecast",
  redirect: "/forecast",
  component: {
    render(c) {
      return c("router-view");
    },
  },
  meta: {
    label: "Forecast",
  },
  children: [
    {
      path: "/",
      name: "forecast",
      component: ListBudget,
      meta: {
        auth: true,
        label: "Forecast",
        permission: {
          link: "forecast",
          action: "",
        },
      },
    },
    {
      path: "add",
      name: "addForecast",
      component: FormBudget,
      meta: {
        auth: true,
        label: "Add Forecast",
        permission: {
          link: "forecast",
          action: "create",
        },
      },
    },
    {
      path: "edit/:id",
      name: "editForecast",
      component: FormBudget,
      meta: {
        auth: true,
        label: "Edit Forecast",
        permission: {
          link: "forecast",
          action: "update",
        },
      },
    },
  ],
};
