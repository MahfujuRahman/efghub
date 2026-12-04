import { computed, toValue } from 'vue';
import { useRoute } from 'vue-router';
import { useSiteStore } from '@/stores/siteStore.js';
import { fallbackMenus } from '@/route/siteNavigation.js';

/**
 * The links of one menu location (Admin → Website → Menus), e.g. 'individual_main'.
 * `location` may be a ref or getter. Uses the built-in menus only when the menus request failed.
 */
export function useMenu(location) {
    const site = useSiteStore();

    return computed(() => {
        const key = toValue(location);

        return site.menus ? site.menus[key] ?? [] : fallbackMenus[key] ?? [];
    });
}

/** Whether a menu link points at the page being shown (the site home "/" counts as the Individual overview). */
export function useIsActiveLink() {
    const route = useRoute();

    return (link) => link.url === route.path || (route.name === 'home' && link.url === '/individual');
}
