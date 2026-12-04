import { defineStore } from 'pinia';
import AuthService from '../services/auth.js';

/**
 * Not persisted on purpose: customer data must not stay in browser storage
 * on a shared phone or PC. The session is checked with /api/v1/me instead.
 */
export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: null,
        authenticated: false,
        checked: false,
    }),

    actions: {
        async fetchUser() {
            try {
                const response = await AuthService.me();
                this.user = response.data.data;
                this.authenticated = true;
            } catch {
                this.user = null;
                this.authenticated = false;
            } finally {
                this.checked = true;
            }
        },

        clear() {
            this.user = null;
            this.authenticated = false;
            this.checked = false;
        },
    },
});
