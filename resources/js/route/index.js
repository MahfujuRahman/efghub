import { createRouter, createWebHistory } from 'vue-router';
import { authGuard } from './guards.js';
import { applyPageMeta } from './pageMeta.js';

import HomeView from '../views/site/HomeView.vue';
import SegmentHomeView from '../views/site/SegmentHomeView.vue';
import CmsPageView from '../views/site/CmsPageView.vue';
import FaqView from '../views/site/FaqView.vue';
import ContactView from '../views/site/ContactView.vue';
import ApplyView from '../views/site/ApplyView.vue';
import PrecheckView from '../views/application/PrecheckView.vue';
import SignUpView from '../views/auth/SignUpView.vue';
import LoginView from '../views/auth/LoginView.vue';
import ForgotPasswordView from '../views/auth/ForgotPasswordView.vue';
import AccountView from '../views/account/AccountView.vue';
import NotFound from '../views/errors/NotFound.vue';

/**
 * Route meta flags:
 * - segment: 'individual' | 'corporate' | null (shared page: keeps the last segment's menu)
 * - pageKey: key for GET /api/v1/seo-meta/{pageKey}
 * - slug: CMS page slug for CmsPageView (GET /api/v1/pages/{slug})
 * - title: page title in the browser tab and the breadcrumb
 * - requiresAuth: only for a signed-in customer (redirects to /login)
 * - guest: only for signed-out visitors (redirects to /account)
 * - layout: 'Site' (website menus), 'Secure' (plain frame for login, account opening and the customer area), null: a plain div
 * - frameLabel: the label next to the logo in the Secure frame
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
    sitePage('/apply', 'apply', ApplyView, { layout: 'Secure', frameLabel: 'Account opening', title: 'Open an account' }),
    sitePage('/apply/:type(individual|corporate)', 'apply-type', PrecheckView, { layout: 'Secure', frameLabel: 'Account opening', pageKey: 'apply', title: 'Open an account' }),
    sitePage('/apply/:type(individual|corporate)/account', 'apply-account', SignUpView, {
        layout: 'Secure',
        frameLabel: 'Account opening',
        pageKey: 'apply',
        title: 'Create your login',
        guest: true,
    }),
    sitePage('/login', 'login', LoginView, { layout: 'Secure', frameLabel: 'Login', title: 'Login', guest: true }),
    sitePage('/forgot-password', 'forgot-password', ForgotPasswordView, {
        layout: 'Secure',
        frameLabel: 'Login',
        pageKey: 'login',
        title: 'Reset your password',
        guest: true,
    }),
    sitePage('/account', 'account', AccountView, { layout: 'Secure', frameLabel: 'Customer area', pageKey: null, title: 'My account', requiresAuth: true }),
    {
        // The application shell has its own header (no site layout).
        path: '/application/:step?',
        name: 'application',
        // Loaded on demand: the application steps carry the jQuery UI date picker.
        component: () => import('../views/application/ApplicationView.vue'),
        meta: { layout: null, segment: null, pageKey: null, title: 'Your application', requiresAuth: true },
    },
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
