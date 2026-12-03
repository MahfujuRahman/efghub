<template>
    <section aria-labelledby="fraud-notice-heading" class="border-t border-line bg-page">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
            <div class="flex flex-col gap-4 border-l-2 border-warning bg-section px-6 py-6 sm:flex-row sm:items-start sm:justify-between sm:px-8">
                <div class="flex items-start gap-4">
                    <SiteIcon name="warning" size="h-7 w-7" class="shrink-0 text-warning" />
                    <div>
                        <h2 id="fraud-notice-heading" class="text-lg font-light text-heading sm:text-xl">Be aware of fraud</h2>
                        <p v-if="notice" class="mt-2 max-w-2xl whitespace-pre-line text-sm leading-relaxed text-muted">{{ notice }}</p>
                    </div>
                </div>

                <RouterLink
                    :to="{ name: 'security' }"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-heading hover:text-accent hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                >
                    How to protect yourself
                    <SiteIcon name="chevron-right" size="h-4 w-4" />
                </RouterLink>
            </div>
        </div>
    </section>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import { useSiteStore } from '../../stores/siteStore.js';
import SiteIcon from './SiteIcon.vue';

// The advice text is edited in Admin → Settings → General (fraud_notice).
const site = useSiteStore();
const notice = computed(() => site.settings?.fraud_notice || '');
</script>
