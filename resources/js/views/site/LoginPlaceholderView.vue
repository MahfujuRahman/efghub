<template>
    <section class="mx-auto grid max-w-6xl gap-12 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-12 lg:gap-16">
        <div class="lg:col-span-6 xl:col-span-5">
            <h1 class="text-3xl font-light tracking-tight text-heading sm:text-4xl">Login</h1>
            <p class="mt-3 text-base text-muted">Online sign-in opens soon.</p>

            <div class="mt-10 flex flex-col gap-3 border-t border-line pt-6 sm:flex-row">
                <RouterLink
                    :to="{ name: 'apply' }"
                    class="inline-flex items-center justify-center bg-brand px-6 py-3 text-sm font-semibold text-on-accent hover:bg-heading/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    Open an account
                </RouterLink>
                <RouterLink
                    :to="{ name: 'contact' }"
                    class="inline-flex items-center justify-center border border-line-strong px-6 py-3 text-sm font-semibold text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    Help and contact
                </RouterLink>
            </div>
        </div>

        <aside class="lg:col-span-5 lg:col-start-8">
            <div class="border-l-2 border-accent bg-section px-6 py-6 sm:px-8">
                <h2 class="flex items-center gap-2 text-base font-semibold text-heading">
                    <SiteIcon name="shield" size="h-5 w-5" class="text-accent" />
                    Security
                </h2>
                <RouterLink
                    :to="{ name: 'security' }"
                    class="mt-4 inline-flex items-center gap-1.5 text-sm text-heading hover:text-accent hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                >
                    How we protect your account
                    <SiteIcon name="chevron-right" size="h-4 w-4" />
                </RouterLink>
            </div>
        </aside>
    </section>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import SiteIcon from '@/components/site/SiteIcon.vue';

/** Placeholder until customer sign-in (Phase 04): no form, no credentials collected. */
</script>
