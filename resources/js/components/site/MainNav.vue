<template>
    <nav :aria-label="`${segmentName} menu`" class="hidden border-t border-line lg:block">
        <ul class="mx-auto flex max-w-6xl items-stretch gap-8 px-6">
            <li v-for="item in items" :key="item.label" class="flex">
                <RouterLink
                    :to="item.to"
                    :aria-current="isActive(item) ? 'page' : undefined"
                    :class="[
                        'flex items-center border-b-2 py-3.5 text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-accent',
                        isActive(item) ? 'border-accent text-heading' : 'border-transparent text-muted hover:text-heading',
                    ]"
                >
                    {{ item.label }}
                </RouterLink>
            </li>
        </ul>
    </nav>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import { mainMenus, segmentLabel } from '@/route/siteNavigation.js';
import { useActiveSegment } from '@/composables/useActiveSegment.js';

const route = useRoute();
const activeSegment = useActiveSegment();

const items = computed(() => mainMenus[activeSegment.value] ?? []);
const segmentName = computed(() => segmentLabel(activeSegment.value));

/** The site home "/" belongs to the Individual overview item. */
const isActive = (item) => item.to.name === route.name || (route.name === 'home' && item.to.name === 'individual');
</script>
