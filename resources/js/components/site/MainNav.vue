<template>
    <nav :aria-label="`${segmentName} menu`" class="hidden border-t border-line lg:block">
        <ul class="mx-auto flex max-w-6xl items-stretch gap-8 px-6">
            <li v-for="item in items" :key="item.label" class="flex">
                <SmartLink
                    :href="item.url"
                    :aria-current="isActive(item) ? 'page' : undefined"
                    :class="[
                        'flex items-center border-b-2 py-3.5 text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-accent',
                        isActive(item) ? 'border-accent text-heading' : 'border-transparent text-muted hover:text-heading',
                    ]"
                >
                    {{ item.label }}
                </SmartLink>
            </li>
        </ul>
    </nav>
</template>

<script setup>
import { computed } from 'vue';
import SmartLink from './SmartLink.vue';
import { segmentLabel } from '@/route/siteNavigation.js';
import { useActiveSegment } from '@/composables/useActiveSegment.js';
import { useIsActiveLink, useMenu } from '@/composables/useMenu.js';

const activeSegment = useActiveSegment();

// Admin → Website → Menus: "<segment> — header menu".
const items = useMenu(() => `${activeSegment.value}_main`);
const segmentName = computed(() => segmentLabel(activeSegment.value));
const isActive = useIsActiveLink();
</script>
