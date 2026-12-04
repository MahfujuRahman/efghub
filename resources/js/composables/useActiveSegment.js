import { computed, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useSiteStore } from '../stores/siteStore.js';

/**
 * The segment whose tab and menu the header shows: the route's own segment, or
 * for shared pages (About, FAQ, …) the segment the visitor was last in.
 */
export function useActiveSegment() {
    const route = useRoute();
    const site = useSiteStore();

    watch(
        () => route.meta.segment,
        (segment) => site.setSegment(segment),
        { immediate: true },
    );

    return computed(() => route.meta.segment || site.lastSegment);
}
