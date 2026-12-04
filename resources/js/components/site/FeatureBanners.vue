<template>
    <div>
        <div v-if="status === 'loading'" class="border-t border-line">
            <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
                <LoadingBlock :lines="4" />
            </div>
        </div>

        <div v-else-if="status === 'error'" class="border-t border-line">
            <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
                <ErrorBlock @retry="reload" />
            </div>
        </div>

        <template v-else>
            <FeatureRow
                v-for="(banner, index) in banners"
                :key="banner.id"
                :banner="banner"
                :reversed="index % 2 === 1"
                :shaded="index % 2 === 0"
                :fallback-image="index % 2 === 0 ? '/images/feature-a.svg' : '/images/feature-b.svg'"
            />
        </template>
    </div>
</template>

<script setup>
import { toRef } from 'vue';
import ErrorBlock from './ErrorBlock.vue';
import FeatureRow from './FeatureRow.vue';
import LoadingBlock from './LoadingBlock.vue';
import { useBanners } from '@/composables/useBanners.js';

/** Alternating image + text rows from the "feature" banners of a segment. Nothing is shown when there are none. */
const props = defineProps({
    segment: { type: String, required: true },
});

const { banners, status, reload } = useBanners('feature', toRef(props, 'segment'));
</script>
