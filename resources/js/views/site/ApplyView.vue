<template>
    <div class="mx-auto w-full max-w-4xl px-4 py-10 sm:px-6 sm:py-14">
        <h1 class="text-2xl font-light tracking-tight text-heading sm:text-3xl">Open an account</h1>
        <p class="mt-1 text-sm text-muted">Choose the account you would like to open. The application is online and takes about 15 minutes.</p>

        <ul class="mt-8 grid gap-4 md:grid-cols-2">
            <li v-for="option in options" :key="option.key">
                <RouterLink
                    :to="option.to"
                    class="group flex h-full flex-col border border-line bg-card transition-colors hover:border-line-strong focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                >
                    <span class="flex-1 px-6 py-6">
                        <span class="flex items-center gap-3">
                            <SiteIcon :name="option.icon" size="h-6 w-6" class="text-muted" />
                            <span class="text-lg font-medium text-heading">{{ option.title }}</span>
                        </span>
                        <span class="mt-2 block text-sm text-muted">{{ option.description }}</span>
                        <span class="mt-5 block text-xs text-muted">You will need</span>
                        <span v-for="need in option.needs" :key="need" class="mt-1.5 flex gap-2 text-sm text-body">
                            <span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-faint" aria-hidden="true"></span>
                            {{ need }}
                        </span>
                    </span>
                    <span class="flex items-center justify-between border-t border-line px-6 py-4 text-sm font-medium text-accent">
                        Start application
                        <SiteIcon name="chevron-right" size="h-4 w-4" class="transition-transform group-hover:translate-x-0.5" />
                    </span>
                </RouterLink>
            </li>
        </ul>

        <p class="mt-8 text-sm text-muted">
            Already started an application?
            <RouterLink :to="{ name: 'login' }" class="font-medium text-accent hover:underline">Log in to continue</RouterLink>
        </p>
    </div>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import SiteIcon from '@/components/site/SiteIcon.vue';

/** Account type choice: each option starts its pre-check questions (Phase 04). */
const options = [
    {
        key: 'individual',
        title: 'Individual account',
        description: 'For private persons',
        needs: ['A passport, ID card or driving licence', 'A proof of address from the last 3 months', 'A phone or computer with a camera for a selfie'],
        icon: 'user',
        to: { name: 'apply-type', params: { type: 'individual' } },
    },
    {
        key: 'corporate',
        title: 'Corporate account',
        description: 'For companies and organisations',
        needs: ['The commercial register extract', 'Details of the representatives and beneficial owners', 'Your own ID as the person applying'],
        icon: 'building',
        to: { name: 'apply-type', params: { type: 'corporate' } },
    },
];
</script>
