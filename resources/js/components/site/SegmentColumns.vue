<template>
    <section aria-labelledby="segment-columns-heading" class="border-t border-line bg-section">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24">
            <h2 id="segment-columns-heading" class="text-3xl font-light tracking-tight text-heading sm:text-4xl">{{ heading }}</h2>

            <div class="mt-10 grid gap-8 md:grid-cols-2">
                <article v-for="column in columns" :key="column.key" class="flex flex-col overflow-hidden border border-line bg-card shadow-sm shadow-black/5">
                    <img :src="`/images/hero-${column.key}.svg`" alt="" loading="lazy" class="h-44 w-full object-cover" />

                    <div class="flex flex-1 flex-col p-6 sm:p-8">
                        <h3 class="flex items-center gap-3 text-2xl font-light text-heading">
                            <SiteIcon :name="column.icon" size="h-6 w-6" class="text-accent" />
                            {{ column.label }}
                        </h3>

                        <ul v-if="column.links.length" class="mt-5 border-t border-line-strong">
                            <li v-for="link in column.links" :key="`${link.label}-${link.url}`" class="border-b border-line">
                                <SmartLink
                                    :href="link.url"
                                    class="group flex items-center justify-between py-3.5 text-sm text-heading hover:text-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                                >
                                    {{ link.label }}
                                    <SiteIcon name="chevron-right" size="h-4 w-4" class="text-accent transition-transform group-hover:translate-x-1" />
                                </SmartLink>
                            </li>
                        </ul>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import { useSiteStore } from '@/stores/siteStore.js';
import SiteIcon from './SiteIcon.vue';
import SmartLink from './SmartLink.vue';
import { segments } from '@/route/siteNavigation.js';
import { useMenu } from '@/composables/useMenu.js';

// Heading: Admin → Website → Home page; links: the first three of each header menu (Admin → Website → Menus).
const site = useSiteStore();
const heading = computed(() => site.settings?.services_heading || 'Services for every client');

const icons = { individual: 'user', corporate: 'building' };

const menus = { individual: useMenu('individual_main'), corporate: useMenu('corporate_main') };

/** One column per segment: the first three links of its header menu. */
const columns = computed(() =>
    segments.map((segment) => ({
        key: segment.key,
        label: segment.label,
        icon: icons[segment.key],
        links: menus[segment.key].value.slice(0, 3),
    })),
);
</script>
