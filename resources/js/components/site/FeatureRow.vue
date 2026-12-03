<template>
    <section :class="['border-t border-line', shaded ? 'bg-section' : 'bg-page']">
        <div
            :class="[
                'mx-auto grid max-w-6xl items-center gap-8 px-4 py-14 sm:px-6 sm:py-20',
                hasImage ? 'md:grid-cols-2 md:gap-16' : '',
            ]"
        >
            <img
                v-if="hasImage"
                :src="banner.image_url"
                alt=""
                loading="lazy"
                :class="['aspect-[4/3] w-full object-cover', reversed ? 'md:order-2' : '']"
            />

            <div :class="hasImage ? '' : 'max-w-3xl'">
                <h2 class="text-2xl font-light tracking-tight text-heading sm:text-3xl">{{ banner.title }}</h2>
                <p v-if="banner.subtitle" class="mt-4 text-base leading-relaxed text-muted">{{ banner.subtitle }}</p>

                <SmartLink
                    v-if="banner.button_text && banner.link_url"
                    :href="banner.link_url"
                    class="mt-8 inline-flex items-center gap-2 border border-line-strong bg-card px-6 py-3 text-sm font-semibold text-heading transition-colors hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    {{ banner.button_text }}
                    <SiteIcon name="chevron-right" size="h-4 w-4" />
                </SmartLink>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import SiteIcon from './SiteIcon.vue';
import SmartLink from './SmartLink.vue';

/** One image + text block from a "feature" banner; the parent alternates side and background. */
const props = defineProps({
    banner: { type: Object, required: true },
    reversed: { type: Boolean, default: false },
    shaded: { type: Boolean, default: false },
});

const hasImage = computed(() => Boolean(props.banner.image_url));
</script>
