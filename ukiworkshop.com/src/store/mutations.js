
import VueCookies from 'vue-cookies';

let mutations = {
    setUser(state, user) {
        state.user = user;
    },
    authUser(state, user) {
        state.user = user.user;
        VueCookies.set('token', user.token);
        VueCookies.set('branchId', user.branch_id);
    },
    logoutUser(state) {
        state.user = {};
        VueCookies.remove('token');
        VueCookies.remove('branchId');
    },
    set_spinner(state,boolean){
        state.spinner = boolean;
    },
    set_permission(state, data) {
        state.permission = data
    },
}
export default mutations;
