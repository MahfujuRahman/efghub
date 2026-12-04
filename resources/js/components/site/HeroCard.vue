<template>
    <section :class="['relative', hasImage ? 'bg-section' : 'bg-brand']" :aria-busy="loading ? 'true' : 'false'">
        <img
            v-if="hasImage"
            :src="imageUrl"
            alt=""
            class="h-56 w-full object-cover sm:absolute sm:inset-0 sm:h-full"
            fetchpriority="high"
        />

        <div :class="['relative mx-auto max-w-6xl', hasImage ? 'sm:px-6 sm:py-24 lg:py-36' : 'px-4 py-12 sm:px-6 sm:py-24 lg:py-36']">
            <div class="relative bg-card px-6 py-8 shadow-xl shadow-black/20 sm:max-w-xl sm:px-10 sm:py-12">
                <span class="absolute top-8 left-0 h-14 w-1 bg-accent sm:top-10" aria-hidden="true"></span>

                <LoadingBlock v-if="loading" :lines="3" />

                <template v-else>
                    <component :is="headingTag" class="text-3xl leading-tight font-light tracking-tight text-heading sm:text-5xl lg:text-6xl">
                        {{ title }}
                    </component>

                    <p v-if="banner?.subtitle" class="mt-4 text-base leading-relaxed text-muted sm:text-lg">
                        {{ banner.subtitle }}
                    </p>

                    <SmartLink
                        v-if="banner?.button_text && banner?.link_url"
                        :href="banner.link_url"
                        class="mt-8 inline-flex items-center gap-2 bg-brand px-6 py-3 text-sm font-semibold text-on-accent transition-colors hover:bg-heading/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                    >
                        {{ banner.button_text }}
                        <SiteIcon name="chevron-right" size="h-4 w-4" />
                    </SmartLink>

                    <slot />
                </template>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import LoadingBlock from './LoadingBlock.vue';
import SiteIcon from './SiteIcon.vue';
import SmartLink from './SmartLink.vue';

/**
 * Hero band with a white card on the left (thin accent bar, light large title,
 * subtitle, filled button). Uses the banner image as background, then the built-in
 * artwork, then the brand colour.
 */
const props = defineProps({
    banner: { type: Object, default: null },
    fallbackTitle: { type: String, default: '' },
    loading: { type: Boolean, default: false },
    headingTag: { type: String, default: 'h1' },
    // Shown until an image is uploaded for the hero banner (Admin → Banners).
    fallbackImage: { type: String, default: '' },
});

const imageUrl = computed(() => props.banner?.image_url || props.fallbackImage);
const hasImage = computed(() => Boolean(imageUrl.value));
const title = computed(() => props.banner?.title || props.fallbackTitle);
</script>
