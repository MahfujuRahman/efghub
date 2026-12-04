import api from './api.js';

const V1 = '/api/v1';

/**
 * Public website content (docs/api/cms.md). Every call returns the axios promise;
 * the payload is in response.data.data (ApiController envelope).
 */
export default {
    branding() {
        return api.get(`${V1}/branding`);
    },
    generalSettings() {
        return api.get(`${V1}/settings/general`);
    },
    page(slug) {
        return api.get(`${V1}/pages/${encodeURIComponent(slug)}`);
    },
    faqs(category = null) {
        return api.get(`${V1}/faqs`, { params: category ? { category } : {} });
    },
    banners({ position, segment = null }) {
        return api.get(`${V1}/banners`, { params: segment ? { position, segment } : { position } });
    },
    menus() {
        return api.get(`${V1}/menus`);
    },
    seoMeta(pageKey) {
        return api.get(`${V1}/seo-meta/${encodeURIComponent(pageKey)}`);
    },
    /**
     * POST target of the contact form. The form submits it through the global crud
     * store(url, data) helper, which handles the spinner, 422 field errors and toast.
     */
    contactUrl: `${V1}/contact`,
};
