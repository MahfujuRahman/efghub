/**
 * Website navigation. The links themselves are edited in Admin → Website → Menus and come
 * from GET /api/v1/menus (siteStore); `fallbackMenus` is only used if that request fails,
 * so the site never shows without navigation. Segments map to routes, so they stay in code.
 */

export const segments = [
    { key: 'individual', label: 'Individual clients', to: { name: 'individual' } },
    { key: 'corporate', label: 'Corporate clients', to: { name: 'corporate' } },
];

/** Footer link columns, in order; each shows the links of one menu location. */
export const footerColumns = [
    { title: 'Help', location: 'footer_help' },
    { title: 'Individual clients', location: 'footer_individual' },
    { title: 'Corporate clients', location: 'footer_corporate' },
    { title: 'Company', location: 'footer_company' },
];

const link = (label, url, icon = null) => ({ label, url, icon });

/** The starting menus (same as database/seeders/MenuSeeder.php). */
export const fallbackMenus = {
    individual_main: [
        link('Overview', '/individual'),
        link('Services and accounts', '/individual/services'),
        link('How to open an account', '/individual/open-account'),
        link('Security', '/security'),
        link('FAQs', '/faq'),
        link('About us', '/about'),
    ],
    corporate_main: [
        link('Overview', '/corporate'),
        link('Services and accounts', '/corporate/services'),
        link('How to open an account', '/corporate/open-account'),
        link('Security', '/security'),
        link('FAQs', '/faq'),
        link('About us', '/about'),
    ],
    individual_help: [
        link('Open an account', '/apply', 'user'),
        link('Services and accounts', '/individual/services', 'card'),
        link('How to open an account', '/individual/open-account', 'document'),
        link('Security', '/security', 'shield'),
        link('FAQs', '/faq', 'question'),
        link('Contact and support', '/contact', 'envelope'),
    ],
    corporate_help: [
        link('Open a business account', '/apply', 'building'),
        link('Services and accounts', '/corporate/services', 'card'),
        link('How to open an account', '/corporate/open-account', 'document'),
        link('Security', '/security', 'shield'),
        link('FAQs', '/faq', 'question'),
        link('Contact and support', '/contact', 'envelope'),
    ],
    footer_help: [link('Contact and support', '/contact'), link('FAQs', '/faq'), link('Security', '/security'), link('Install the app', '/install')],
    footer_individual: [link('Overview', '/individual'), link('Services and accounts', '/individual/services'), link('How to open an account', '/individual/open-account')],
    footer_corporate: [link('Overview', '/corporate'), link('Services and accounts', '/corporate/services'), link('How to open an account', '/corporate/open-account')],
    footer_company: [link('About us', '/about'), link('Open an account', '/apply'), link('Login', '/login')],
    footer_legal: [link('Privacy policy', '/privacy'), link('Terms and conditions', '/terms')],
};

export function segmentLabel(key) {
    return segments.find((segment) => segment.key === key)?.label ?? '';
}
