import { createRouter, createWebHistory } from 'vue-router';
import { authGuard } from './guards.js';

import Home from '../views/home/Home.vue';
import NotFound from '../views/errors/NotFound.vue';

/**
 * Route meta flags:
 * - layout: 'Site' wraps the page in SiteLayout (default: a plain div)
 * - requiresAuth: only for a signed-in customer (redirects to /login)
 * - guest: only for signed-out visitors (redirects to /)
 */
const routes = [
    {
        path: '/',
        name: 'home',
        component: Home,
        meta: { layout: 'Site' },
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        component: NotFound,
        meta: { layout: 'Site' },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 };
    },
});

router.beforeEach(authGuard);

export default router;
