import api from './api.js';

export default {
    csrf() {
        return api.get('/sanctum/csrf-cookie');
    },
    me() {
        return api.get('/api/v1/me');
    },
};
