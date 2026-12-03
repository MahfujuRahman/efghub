<template>
    <button
        type="button"
        class="inline-flex cursor-pointer items-center gap-1.5 text-sm text-muted hover:text-heading focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
        @click="scrollToTop"
    >
        Back to top
        <SiteIcon name="arrow-up" size="h-4 w-4" />
    </button>
</template>

<script setup>
import SiteIcon from './SiteIcon.vue';

/** Scrolls up (instantly when the visitor prefers reduced motion) and moves focus to the page content. */
const scrollToTop = () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    document.getElementById('main')?.focus({ preventScroll: true });
};
</script>
