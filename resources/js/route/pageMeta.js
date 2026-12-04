import { START_LOCATION } from 'vue-router';
import CmsService from '../services/cms.js';
import { useSiteStore } from '../stores/siteStore.js';

/** Bumped on every navigation so a slow SEO answer never overwrites a newer page. */
let navigationId = 0;

function setMetaDescription(content) {
    let tag = document.querySelector('meta[name="description"]');

    if (!tag) {
        tag = document.createElement('meta');
        tag.setAttribute('name', 'description');
        document.head.appendChild(tag);
    }

    tag.setAttribute('content', content);
}

/**
 * router.afterEach: "<route title> · <site name>", then the CMS SEO meta for the
 * route's pageKey when one is set. The first page keeps the server-rendered
 * description unless the CMS has one (the Blade shell fills it for crawlers).
 */
export async function applyPageMeta(to, from) {
    const currentNavigation = ++navigationId;
    const isFirstPage = from === START_LOCATION;
    const site = useSiteStore();

    await site.load();

    if (currentNavigation !== navigationId) {
        return;
    }

    document.title = [to.meta.title, site.siteName].filter(Boolean).join(' · ');

    let seo = null;

    if (to.meta.pageKey) {
        try {
            const response = await CmsService.seoMeta(to.meta.pageKey);
            seo = response.data?.data ?? null;
        } catch {
            seo = null;
        }
    }

    if (currentNavigation !== navigationId) {
        return;
    }

    if (seo?.meta_title) {
        document.title = seo.meta_title;
    }

    if (seo?.meta_description) {
        setMetaDescription(seo.meta_description);
    } else if (!isFirstPage) {
        setMetaDescription('');
    }
}
