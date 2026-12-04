import { defineStore } from 'pinia';
import CmsService from '../services/cms.js';

const fallbackSiteName = document.querySelector('meta[name="application-name"]')?.content || '';

/** One shared request, so the layout and the router hook never load the same data twice. */
let pendingLoad = null;

/**
 * Branding, general settings and menus for the public website, loaded once per visit.
 * Kept in memory only (no browser storage).
 */
export const useSiteStore = defineStore('site', {
    state: () => ({
        branding: null,
        settings: null,
        menus: null,
        loaded: false,
        failed: false,
        lastSegment: 'individual',
    }),

    getters: {
        siteName: (state) => state.branding?.site_name || fallbackSiteName,
        logoUrl: (state) => state.branding?.logo_url || null,
        faviconUrl: (state) => state.branding?.favicon_url || null,
    },

    actions: {
        load() {
            if (this.loaded) {
                return Promise.resolve();
            }

            if (!pendingLoad) {
                pendingLoad = Promise.allSettled([CmsService.branding(), CmsService.generalSettings(), CmsService.menus()])
                    .then(([branding, settings, menus]) => {
                        this.branding = branding.status === 'fulfilled' ? branding.value.data?.data ?? null : null;
                        this.settings = settings.status === 'fulfilled' ? settings.value.data?.data ?? null : null;
                        // Menus fall back to the built-in links (useMenu) when this fails, so it does not count as a failure.
                        this.menus = menus.status === 'fulfilled' ? menus.value.data?.data ?? null : null;
                        this.failed = branding.status === 'rejected' || settings.status === 'rejected';
                        this.loaded = !this.failed;
                    })
                    .finally(() => {
                        pendingLoad = null;
                    });
            }

            return pendingLoad;
        },

        setSegment(segment) {
            if (segment === 'individual' || segment === 'corporate') {
                this.lastSegment = segment;
            }
        },
    },
});
