let getters = {
    user(state) {
        return state.user
    },
    isAuthenticated(state) {
        return state.user.key.token !== null
    }
}

export default getters