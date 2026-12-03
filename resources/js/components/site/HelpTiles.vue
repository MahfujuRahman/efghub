<template>
    <section aria-labelledby="help-tiles-heading" class="bg-page">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20">
            <h2 id="help-tiles-heading" class="text-2xl font-light tracking-tight text-heading sm:text-3xl">How can we help?</h2>

            <ul class="mt-8 grid gap-px border border-line bg-line sm:grid-cols-2 lg:grid-cols-3">
                <li v-for="tile in tiles" :key="tile.label" class="flex bg-card">
                    <RouterLink
                        :to="tile.to"
                        class="group flex w-full items-center gap-4 px-6 py-6 transition-colors hover:bg-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-inset"
                    >
                        <SiteIcon :name="tile.icon" size="h-7 w-7" class="text-accent" />
                        <span class="flex-1 text-base text-heading">{{ tile.label }}</span>
                        <SiteIcon name="chevron-right" size="h-4 w-4" class="text-faint transition-transform group-hover:translate-x-0.5" />
                    </RouterLink>
                </li>
            </ul>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import SiteIcon from './SiteIcon.vue';
import { helpTiles } from '@/route/siteNavigation.js';

const props = defineProps({
    segment: { type: String, default: 'individual' },
});

const tiles = computed(() => helpTiles[props.segment] ?? helpTiles.individual);
</script>
