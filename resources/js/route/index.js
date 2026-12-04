import { createRouter, createWebHistory } from 'vue-router';
import { authGuard } from './guards.js';
import { applyPageMeta } from './pageMeta.js';

import HomeView from '../views/site/HomeView.vue';
import SegmentHomeView from '../views/site/SegmentHomeView.vue';
import CmsPageView from '../views/site/CmsPageView.vue';
import FaqView from '../views/site/FaqView.vue';
import ContactView from '../views/site/ContactView.vue';
import ApplyView from '../views/site/ApplyView.vue';
import LoginPlaceholderView from '../views/site/LoginPlaceholderView.vue';
import NotFound from '../views/errors/NotFound.vue';

/**
 * Route meta flags:
 * - layout: 'Site' wraps the page in SiteLayout (default: a plain div)
 * - segment: 'individual' | 'corporate' | null (shared page: keeps the last segment's menu)
 * - pageKey: key for GET /api/v1/seo-meta/{pageKey}
 * - slug: CMS page slug for CmsPageView (GET /api/v1/pages/{slug})
 * - title: page title in the browser tab and the breadcrumb
 * - requiresAuth: only for a signed-in customer (redirects to /login)
 * - guest: only for signed-out visitors (redirects to /)
 */
const sitePage = (path, name, component, meta) => ({
    path,
    name,
    component,
    meta: { layout: 'Site', segment: null, pageKey: name, ...meta },
});

const routes = [
    sitePage('/', 'home', HomeView, { segment: 'individual', title: 'Home' }),
    sitePage('/individual', 'individual', SegmentHomeView, { segment: 'individual', title: 'Individual clients' }),
    sitePage('/corporate', 'corporate', SegmentHomeView, { segment: 'corporate', title: 'Corporate clients' }),
    sitePage('/individual/services', 'individual-services', CmsPageView, {
        segment: 'individual',
        slug: 'individual-services',
        title: 'Services and accounts',
    }),
    sitePage('/corporate/services', 'corporate-services', CmsPageView, {
        segment: 'corporate',
        slug: 'corporate-services',
        title: 'Services and accounts',
    }),
    sitePage('/individual/open-account', 'individual-open-account', CmsPageView, {
        segment: 'individual',
        slug: 'individual-open-account',
        title: 'How to open an account',
    }),
    sitePage('/corporate/open-account', 'corporate-open-account', CmsPageView, {
        segment: 'corporate',
        slug: 'corporate-open-account',
        title: 'How to open an account',
    }),
    sitePage('/about', 'about', CmsPageView, { slug: 'about', title: 'About us' }),
    sitePage('/contact', 'contact', ContactView, { title: 'Contact and support' }),
    sitePage('/faq', 'faq', FaqView, { title: 'FAQs' }),
    sitePage('/security', 'security', CmsPageView, { slug: 'security', title: 'Security' }),
    sitePage('/privacy', 'privacy', CmsPageView, { slug: 'privacy', title: 'Privacy policy' }),
    sitePage('/terms', 'terms', CmsPageView, { slug: 'terms', title: 'Terms and conditions' }),
    sitePage('/install', 'install', CmsPageView, { slug: 'install-app', title: 'Install the app' }),
    sitePage('/apply', 'apply', ApplyView, { title: 'Open an account' }),
    sitePage('/login', 'login', LoginPlaceholderView, { title: 'Login' }),
    sitePage('/:pathMatch(.*)*', 'not-found', NotFound, { pageKey: null, title: 'Page not found' }),
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) {
            return savedPosition;
        }

        return { top: 0 };
    },
});

router.beforeEach(authGuard);
router.afterEach(applyPageMeta);

export default router;
