<template>
    <section class="mx-auto max-w-6xl px-4 py-20 sm:px-6 sm:py-28">
        <div class="relative max-w-2xl pl-5">
            <span class="absolute top-1 left-0 h-10 w-1 bg-accent" aria-hidden="true"></span>
            <p class="text-sm font-semibold text-muted">Error 404</p>
            <h1 class="mt-2 text-3xl leading-tight font-light tracking-tight text-heading sm:text-5xl">Page not found</h1>
            <p class="mt-4 text-base text-muted">The page you are looking for does not exist or has moved.</p>

            <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                <RouterLink
                    :to="{ name: 'home' }"
                    class="inline-flex items-center justify-center bg-brand px-6 py-3 text-sm font-semibold text-on-accent hover:bg-heading/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    Back to home
                </RouterLink>
                <RouterLink
                    :to="{ name: 'contact' }"
                    class="inline-flex items-center justify-center border border-line-strong px-6 py-3 text-sm font-semibold text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    Help and contact
                </RouterLink>
            </div>
        </div>
    </section>
</template>

<script setup>
import { RouterLink } from 'vue-router';
</script>
