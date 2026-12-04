<template>
    <div>
        <HeroCard :banner="heroBanner" :loading="status === 'loading'" :fallback-title="site.siteName" fallback-image="/images/hero-individual.svg" />
        <HelpTiles segment="individual" />
        <ProductCards segment="individual" />
        <SegmentColumns />
        <FeatureBanners segment="individual" />
        <FraudNotice />
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useSiteStore } from '@/stores/siteStore.js';
import { useBanners } from '@/composables/useBanners.js';
import HeroCard from '@/components/site/HeroCard.vue';
import HelpTiles from '@/components/site/HelpTiles.vue';
import ProductCards from '@/components/site/ProductCards.vue';
import SegmentColumns from '@/components/site/SegmentColumns.vue';
import FeatureBanners from '@/components/site/FeatureBanners.vue';
import FraudNotice from '@/components/site/FraudNotice.vue';

/** Site home "/": the Individual segment home plus both segment columns. */
const site = useSiteStore();
const { banners, status } = useBanners('hero', 'individual');

const heroBanner = computed(() => banners.value[0] ?? null);
</script>
