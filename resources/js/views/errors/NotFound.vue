<template>
    <section class="mx-auto max-w-6xl px-4 py-24 text-center sm:px-6">
        <p class="text-sm font-semibold text-accent">404</p>
        <h1 class="mt-2 text-3xl font-semibold text-heading">Page not found</h1>
        <p class="mt-4 text-base text-muted">The page you are looking for does not exist or has moved.</p>
        <RouterLink
            :to="{ name: 'home' }"
            class="mt-8 inline-flex items-center rounded-sm bg-accent px-6 py-2 text-sm font-medium text-on-accent hover:bg-accent-hover"
        >
            Back to home
        </RouterLink>
    </section>
</template>

<script setup>
import { RouterLink } from 'vue-router';
</script>
