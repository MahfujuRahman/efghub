import axios from 'axios';

/**
 * The one axios instance used by the SPA (social-cart-app services/api.js).
 * No Content-Type default, so FormData uploads (KYC documents) keep their files.
 * On 401 the user is sent to the login page; nothing is kept in localStorage.
 */
const api = axios.create({
    baseURL: '/',
    withCredentials: true,
    headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});

api.interceptors.response.use(
    (response) => response,
    (error) => {
        // /api/v1/me is the guard's "am I signed in?" check: a 401 there is an answer, not an expired session.
        const isSessionCheck = error.config?.url?.endsWith('/api/v1/me');

        if (error.response?.status === 401 && !isSessionCheck && window.location.pathname !== '/login') {
            window.location.assign('/login');
        }

        return Promise.reject(error);
    },
);

export default api;
