import { useAuthStore } from '../stores/authStore.js';

/**
 * Checks the session only for pages that care about it (requiresAuth or guest),
 * so public pages never call /api/v1/me.
 */
export async function authGuard(to) {
    if (!to.meta.requiresAuth && !to.meta.guest) {
        return true;
    }

    const auth = useAuthStore();

    if (!auth.checked) {
        await auth.fetchUser();
    }

    if (to.meta.requiresAuth && !auth.authenticated) {
        return { path: '/login', query: { redirect: to.fullPath } };
    }

    if (to.meta.guest && auth.authenticated) {
        return { name: 'account' };
    }

    return true;
}
