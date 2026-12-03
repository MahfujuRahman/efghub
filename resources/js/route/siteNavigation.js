/**
 * Website navigation: labels and targets only. Menus map to routes, so they live
 * in code; every page's content comes from the CMS API.
 */

export const segments = [
    { key: 'individual', label: 'Individual clients', to: { name: 'individual' } },
    { key: 'corporate', label: 'Corporate clients', to: { name: 'corporate' } },
];

/** Second header row, one menu per segment. */
export const mainMenus = {
    individual: [
        { label: 'Overview', to: { name: 'individual' } },
        { label: 'Services and accounts', to: { name: 'individual-services' } },
        { label: 'How to open an account', to: { name: 'individual-open-account' } },
        { label: 'Security', to: { name: 'security' } },
        { label: 'FAQs', to: { name: 'faq' } },
        { label: 'About us', to: { name: 'about' } },
    ],
    corporate: [
        { label: 'Overview', to: { name: 'corporate' } },
        { label: 'Services and accounts', to: { name: 'corporate-services' } },
        { label: 'How to open an account', to: { name: 'corporate-open-account' } },
        { label: 'Security', to: { name: 'security' } },
        { label: 'FAQs', to: { name: 'faq' } },
        { label: 'About us', to: { name: 'about' } },
    ],
};

/** "How can we help?" tiles on the home and segment pages. */
export const helpTiles = {
    individual: [
        { label: 'Open an account', icon: 'user', to: { name: 'apply' } },
        { label: 'Services and accounts', icon: 'card', to: { name: 'individual-services' } },
        { label: 'How to open an account', icon: 'document', to: { name: 'individual-open-account' } },
        { label: 'Security', icon: 'shield', to: { name: 'security' } },
        { label: 'FAQs', icon: 'question', to: { name: 'faq' } },
        { label: 'Contact and support', icon: 'envelope', to: { name: 'contact' } },
    ],
    corporate: [
        { label: 'Open a business account', icon: 'building', to: { name: 'apply' } },
        { label: 'Services and accounts', icon: 'card', to: { name: 'corporate-services' } },
        { label: 'How to open an account', icon: 'document', to: { name: 'corporate-open-account' } },
        { label: 'Security', icon: 'shield', to: { name: 'security' } },
        { label: 'FAQs', icon: 'question', to: { name: 'faq' } },
        { label: 'Contact and support', icon: 'envelope', to: { name: 'contact' } },
    ],
};

/** Footer link columns (Help · Individual · Corporate · Company). */
export const footerColumns = [
    {
        title: 'Help',
        links: [
            { label: 'Contact and support', to: { name: 'contact' } },
            { label: 'FAQs', to: { name: 'faq' } },
            { label: 'Security', to: { name: 'security' } },
            { label: 'Install the app', to: { name: 'install' } },
        ],
    },
    {
        title: 'Individual clients',
        links: [
            { label: 'Overview', to: { name: 'individual' } },
            { label: 'Services and accounts', to: { name: 'individual-services' } },
            { label: 'How to open an account', to: { name: 'individual-open-account' } },
        ],
    },
    {
        title: 'Corporate clients',
        links: [
            { label: 'Overview', to: { name: 'corporate' } },
            { label: 'Services and accounts', to: { name: 'corporate-services' } },
            { label: 'How to open an account', to: { name: 'corporate-open-account' } },
        ],
    },
    {
        title: 'Company',
        links: [
            { label: 'About us', to: { name: 'about' } },
            { label: 'Open an account', to: { name: 'apply' } },
            { label: 'Login', to: { name: 'login' } },
        ],
    },
];

export const legalLinks = [
    { label: 'Privacy policy', to: { name: 'privacy' } },
    { label: 'Terms and conditions', to: { name: 'terms' } },
];

export function segmentLabel(key) {
    return segments.find((segment) => segment.key === key)?.label ?? '';
}
