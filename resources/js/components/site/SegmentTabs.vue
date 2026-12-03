<template>
    <!-- Desktop: links with a thin accent underline on the active segment -->
    <nav aria-label="Client segments" class="hidden self-stretch lg:flex">
        <ul class="flex items-stretch gap-6">
            <li v-for="segment in segments" :key="segment.key" class="flex">
                <RouterLink
                    :to="segment.to"
                    :aria-current="ariaCurrent(segment)"
                    :class="[
                        'flex items-center border-b-2 pt-0.5 text-sm transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-accent',
                        segment.key === activeSegment
                            ? 'border-accent font-medium text-heading'
                            : 'border-transparent text-muted hover:text-heading',
                    ]"
                >
                    {{ segment.label }}
                </RouterLink>
            </li>
        </ul>
    </nav>

    <!-- Mobile: a small dropdown next to the logo -->
    <div ref="mobileRoot" class="relative lg:hidden">
        <button
            type="button"
            class="inline-flex cursor-pointer items-center gap-1 py-2 text-sm whitespace-nowrap text-heading focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            :aria-expanded="isOpen ? 'true' : 'false'"
            aria-controls="segment-menu"
            @click="isOpen = !isOpen"
        >
            <span>{{ activeLabel }}</span>
            <SiteIcon name="chevron-down" size="h-4 w-4" :class="isOpen ? 'rotate-180' : ''" />
        </button>

        <ul
            v-show="isOpen"
            id="segment-menu"
            class="absolute left-0 top-full z-30 mt-1 min-w-48 border border-line bg-card py-1 shadow-sm"
        >
            <li v-for="segment in segments" :key="segment.key">
                <RouterLink
                    :to="segment.to"
                    :aria-current="ariaCurrent(segment)"
                    :class="[
                        'block border-l-2 px-4 py-2.5 text-sm focus:outline-none focus-visible:bg-chip',
                        segment.key === activeSegment ? 'border-accent font-medium text-heading' : 'border-transparent text-body hover:bg-chip',
                    ]"
                    @click="isOpen = false"
                >
                    {{ segment.label }}
                </RouterLink>
            </li>
        </ul>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import SiteIcon from './SiteIcon.vue';
import { segments, segmentLabel } from '@/route/siteNavigation.js';
import { useActiveSegment } from '@/composables/useActiveSegment.js';

const activeSegment = useActiveSegment();
const activeLabel = computed(() => segmentLabel(activeSegment.value));

const route = useRoute();

/** "page" on the segment home itself, "true" on the segment's inner pages. */
const ariaCurrent = (segment) => {
    if (segment.key !== activeSegment.value) {
        return undefined;
    }

    return route.name === segment.to.name ? 'page' : 'true';
};

const isOpen = ref(false);
const mobileRoot = ref(null);

watch(() => route.fullPath, () => {
    isOpen.value = false;
});

/** Closes the dropdown on Escape or a click outside it. */
const onKeydown = (event) => {
    if (event.key === 'Escape') {
        isOpen.value = false;
    }
};

const onDocumentClick = (event) => {
    if (isOpen.value && mobileRoot.value && !mobileRoot.value.contains(event.target)) {
        isOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('keydown', onKeydown);
    document.addEventListener('click', onDocumentClick);
});

onBeforeUnmount(() => {
    document.removeEventListener('keydown', onKeydown);
    document.removeEventListener('click', onDocumentClick);
});
</script>
