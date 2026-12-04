<template>
    <section v-if="tiles.length" aria-labelledby="help-tiles-heading" class="bg-page">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24">
            <h2 id="help-tiles-heading" class="text-3xl font-light tracking-tight text-heading sm:text-4xl">{{ heading }}</h2>

            <ul class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <li v-for="tile in tiles" :key="`${tile.label}-${tile.url}`">
                    <SmartLink
                        :href="tile.url"
                        class="group flex h-full items-center gap-4 border border-line bg-card px-6 py-6 shadow-sm shadow-black/5 transition duration-200 hover:-translate-y-0.5 hover:border-line-strong hover:shadow-lg hover:shadow-black/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    >
                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-accent/10 text-accent transition-colors group-hover:bg-accent group-hover:text-on-accent">
                            <SiteIcon :name="tile.icon || 'document'" size="h-6 w-6" />
                        </span>
                        <span class="flex-1 text-base font-medium text-heading">{{ tile.label }}</span>
                        <SiteIcon name="chevron-right" size="h-4 w-4" class="text-accent transition-transform group-hover:translate-x-1" />
                    </SmartLink>
                </li>
            </ul>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import SiteIcon from './SiteIcon.vue';
import { useSiteStore } from '@/stores/siteStore.js';
import SmartLink from './SmartLink.vue';
import { useMenu } from '@/composables/useMenu.js';

const props = defineProps({
    segment: { type: String, default: 'individual' },
});

// Heading: Admin → Website → Home page; tiles: Admin → Website → Menus ("<segment> — help tiles").
const site = useSiteStore();
const heading = computed(() => site.settings?.help_heading || 'How can we help?');

const tiles = useMenu(() => (props.segment === 'corporate' ? 'corporate_help' : 'individual_help'));
</script>
