import { defineStore } from 'pinia';
import ApplicationService from '../services/application.js';

/**
 * The account-opening journey. `draft` holds what is chosen before the customer has a
 * login (account type and pre-check answers) — in memory only, never in browser storage.
 * `application` is the customer's saved application from the API.
 */
export const useApplicationStore = defineStore('application', {
    state: () => ({
        draft: { type: null, precheck: {} },
        application: null,
        loaded: false,
    }),

    getters: {
        hasDraft: (state) => state.application?.status === 'draft',
    },

    actions: {
        startDraft(type, precheck) {
            this.draft = { type, precheck: { ...precheck } };
        },

        set(application) {
            this.application = application;
            this.loaded = true;
        },

        async load(force = false) {
            if (this.loaded && !force) {
                return this.application;
            }

            try {
                const response = await ApplicationService.current();
                this.set(response.data.data);
            } catch {
                this.application = null;
            }

            return this.application;
        },

        clear() {
            this.draft = { type: null, precheck: {} };
            this.application = null;
            this.loaded = false;
        },
    },
});
