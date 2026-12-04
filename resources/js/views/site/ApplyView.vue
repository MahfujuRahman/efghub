<template>
    <div>
        <header class="border-b border-line bg-section">
            <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
                <div class="relative pl-5">
                    <span class="absolute top-1 left-0 h-10 w-1 bg-accent" aria-hidden="true"></span>
                    <h1 class="text-3xl leading-tight font-light tracking-tight text-heading sm:text-5xl">Open an account</h1>
                    <p class="mt-4 text-base text-muted sm:text-lg">Choose the type of account you would like to open.</p>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
            <ul class="grid gap-6 md:grid-cols-2">
                <li v-for="option in options" :key="option.key">
                    <RouterLink
                        :to="option.to"
                        class="group flex h-full items-start gap-5 border border-line-strong bg-card px-6 py-7 transition-colors hover:border-heading focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 sm:px-8"
                    >
                        <SiteIcon :name="option.icon" size="h-8 w-8" class="text-accent" />
                        <span class="flex-1">
                            <span class="block text-xl font-light text-heading">{{ option.title }}</span>
                            <span class="mt-1 block text-sm text-muted">{{ option.description }}</span>
                        </span>
                        <SiteIcon name="chevron-right" size="h-5 w-5" class="mt-1 text-faint transition-transform group-hover:translate-x-0.5" />
                    </RouterLink>
                </li>
            </ul>
        </div>
    </div>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import SiteIcon from '@/components/site/SiteIcon.vue';

/** Account type choice. The pre-check wizard is Phase 05; until then each option leads to its "How to open an account" page. */
const options = [
    {
        key: 'individual',
        title: 'Individual account',
        description: 'For private persons',
        icon: 'user',
        to: { name: 'individual-open-account' },
    },
    {
        key: 'corporate',
        title: 'Corporate account',
        description: 'For companies and organisations',
        icon: 'building',
        to: { name: 'corporate-open-account' },
    },
];
</script>
