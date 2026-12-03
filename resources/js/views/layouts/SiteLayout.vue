<template>
    <div class="flex min-h-screen flex-col bg-page text-body">
        <a
            href="#main"
            class="sr-only z-50 bg-brand px-4 py-2 text-sm font-semibold text-on-accent focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:outline-none focus:ring-2 focus:ring-accent"
        >
            Skip to content
        </a>

        <SiteHeader />

        <main id="main" tabindex="-1" class="flex-1 focus:outline-none">
            <slot />
        </main>

        <div v-if="showPageTrail" class="border-t border-line bg-page">
            <div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <Breadcrumb />
                <BackToTop />
            </div>
        </div>

        <SiteFooter />
    </div>
</template>

<script setup>
import { computed, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useSiteStore } from '@/stores/siteStore.js';
import SiteHeader from '@/components/site/SiteHeader.vue';
import SiteFooter from '@/components/site/SiteFooter.vue';
import Breadcrumb from '@/components/site/Breadcrumb.vue';
import BackToTop from '@/components/site/BackToTop.vue';

const route = useRoute();
const site = useSiteStore();

/** "You are here" and "Back to top" on every page except the site home. */
const showPageTrail = computed(() => route.name !== 'home');

/** Uses the CMS favicon when one is uploaded. */
watch(
    () => site.faviconUrl,
    (url) => {
        if (!url) {
            return;
        }

        let link = document.querySelector('link[rel="icon"]');

        if (!link) {
            link = document.createElement('link');
            link.setAttribute('rel', 'icon');
            document.head.appendChild(link);
        }

        link.setAttribute('href', url);
    },
    { immediate: true },
);

onMounted(() => site.load());
</script>
