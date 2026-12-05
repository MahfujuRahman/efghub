import api from './api.js';

/** Customer sign-up, login and forgot password (docs/api/auth.md). */
export default {
    csrf() {
        return api.get('/sanctum/csrf-cookie');
    },
    me() {
        return api.get('/api/v1/me');
    },
    sendCodeUrl: '/api/v1/auth/register/send-code',
    verifyCodeUrl: '/api/v1/auth/register/verify-code',
    registerUrl: '/api/v1/auth/register',
    loginUrl: '/api/v1/auth/login',
    forgotUrl: '/api/v1/auth/password/forgot',
    verifyResetUrl: '/api/v1/auth/password/verify',
    resetUrl: '/api/v1/auth/password/reset',
    logout() {
        return api.post('/api/v1/auth/logout');
    },
};
