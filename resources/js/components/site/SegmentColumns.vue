<template>
    <section aria-labelledby="segment-columns-heading" class="border-t border-line bg-section">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-20">
            <h2 id="segment-columns-heading" class="text-2xl font-light tracking-tight text-heading sm:text-3xl">Services for every client</h2>

            <div class="mt-8 grid gap-10 md:grid-cols-2 md:gap-16">
                <div v-for="column in columns" :key="column.key">
                    <h3 class="flex items-center gap-3 text-xl font-light text-heading">
                        <SiteIcon :name="column.icon" size="h-6 w-6" class="text-accent" />
                        {{ column.label }}
                    </h3>

                    <ul class="mt-5 border-t border-line-strong">
                        <li v-for="link in column.links" :key="link.label" class="border-b border-line">
                            <RouterLink
                                :to="link.to"
                                class="group flex items-center justify-between py-3.5 text-sm text-heading hover:text-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                            >
                                {{ link.label }}
                                <SiteIcon name="chevron-right" size="h-4 w-4" class="text-faint group-hover:text-accent" />
                            </RouterLink>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import SiteIcon from './SiteIcon.vue';
import { mainMenus, segments } from '@/route/siteNavigation.js';

const icons = { individual: 'user', corporate: 'building' };

/** One column per segment: its overview, services and how-to-open pages. */
const columns = segments.map((segment) => ({
    key: segment.key,
    label: segment.label,
    icon: icons[segment.key],
    links: mainMenus[segment.key].slice(0, 3),
}));
</script>
