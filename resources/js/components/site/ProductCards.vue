<template>
    <section v-if="status === 'ready' && banners.length" aria-labelledby="product-cards-heading" class="bg-page">
        <div class="mx-auto max-w-6xl px-4 pb-16 sm:px-6 sm:pb-24">
            <h2 id="product-cards-heading" class="text-3xl font-light tracking-tight text-heading sm:text-4xl">{{ heading }}</h2>

            <div class="mt-12 grid gap-x-12 gap-y-12 md:grid-cols-3">
                <article v-for="banner in banners" :key="banner.id" class="group/card flex flex-col">
                    <div v-if="banner.image_url" class="mb-6 aspect-[4/3] overflow-hidden bg-section shadow-sm shadow-black/5">
                        <img
                            :src="banner.image_url"
                            alt=""
                            loading="lazy"
                            class="h-full w-full object-cover transition-transform duration-500 group-hover/card:scale-105"
                        />
                    </div>
                    <h3 class="text-2xl font-light tracking-tight text-heading">{{ banner.title }}</h3>
                    <p v-if="banner.subtitle" class="mt-3 flex-1 text-base leading-relaxed text-muted">{{ banner.subtitle }}</p>

                    <SmartLink
                        v-if="banner.button_text && banner.link_url"
                        :href="banner.link_url"
                        class="group mt-6 inline-flex items-center gap-2 text-sm font-semibold text-heading hover:text-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    >
                        {{ banner.button_text }}
                        <SiteIcon name="chevron-right" size="h-4 w-4" class="text-accent transition-transform group-hover:translate-x-1" />
                    </SmartLink>
                </article>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed, toRef } from 'vue';
import SiteIcon from './SiteIcon.vue';
import SmartLink from './SmartLink.vue';
import { useBanners } from '@/composables/useBanners.js';
import { useSiteStore } from '@/stores/siteStore.js';

/**
 * "Advice and products": three text columns from the "card" banners of a segment.
 * Heading: Admin → Settings → General (products_heading). Nothing is shown when there are none.
 */
const props = defineProps({
    segment: { type: String, required: true },
});

const site = useSiteStore();
const { banners, status } = useBanners('card', toRef(props, 'segment'));
const heading = computed(() => site.settings?.products_heading || 'Advice and products');
</script>
