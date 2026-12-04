import { ref, toValue, watch } from 'vue';
import CmsService from '../services/cms.js';

/**
 * Active banners for one position ('hero' | 'feature' | 'card') and segment, reloaded when
 * the segment changes (the same view serves /individual and /corporate).
 * status: 'loading' | 'ready' | 'error'.
 */
export function useBanners(position, segment) {
    const banners = ref([]);
    const status = ref('loading');
    let requestId = 0;

    async function load() {
        const currentRequest = ++requestId;
        status.value = 'loading';

        try {
            const response = await CmsService.banners({ position, segment: toValue(segment) });

            if (currentRequest !== requestId) {
                return;
            }

            const data = response.data?.data;
            banners.value = Array.isArray(data) ? data : [];
            status.value = 'ready';
        } catch {
            if (currentRequest !== requestId) {
                return;
            }

            banners.value = [];
            status.value = 'error';
        }
    }

    watch(() => toValue(segment), load, { immediate: true });

    return { banners, status, reload: load };
}
