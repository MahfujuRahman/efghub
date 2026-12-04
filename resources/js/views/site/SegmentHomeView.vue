<template>
    <div>
        <HeroCard :banner="heroBanner" :loading="status === 'loading'" :fallback-title="route.meta.title" :fallback-image="`/images/hero-${segment}.svg`" />
        <HelpTiles :segment="segment" />
        <ProductCards :segment="segment" />
        <FeatureBanners :segment="segment" />
        <FraudNotice />
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import { useBanners } from '@/composables/useBanners.js';
import HeroCard from '@/components/site/HeroCard.vue';
import HelpTiles from '@/components/site/HelpTiles.vue';
import ProductCards from '@/components/site/ProductCards.vue';
import FeatureBanners from '@/components/site/FeatureBanners.vue';
import FraudNotice from '@/components/site/FraudNotice.vue';

/** /individual and /corporate: the same view, the segment comes from the route meta. */
const route = useRoute();
const segment = computed(() => route.meta.segment || 'individual');

const { banners, status } = useBanners('hero', segment);

const heroBanner = computed(() => banners.value[0] ?? null);
</script>
