import axios from 'axios';
import router from '@/routers';
import { applyTheme, refreshBackground, cacheBackground } from '@/utils/theme.js';

const actions = {
    login({ commit }, userData){
        commit('authUser', userData);
        applyTheme(
            userData && userData.theme ? userData.theme : 'default',
            userData && userData.text_color ? userData.text_color : 'brand',
            userData && userData.table_color ? userData.table_color : 'theme'
        );
        refreshBackground(userData, userData && userData.branch, userData && userData.theme ? userData.theme : 'default');
        cacheBackground(userData, userData ? userData.branch : null);

        axios.defaults.headers.common['Authorization'] = `Bearer ${userData.token}`;
        router.push('/');
    },
    logout({ commit }){
        delete axios.defaults.headers.common['Authorization'];
        commit('logoutUser');
    },
    setUser({ commit }, user){
        commit('setUser', user);
    },
}

export default actions;