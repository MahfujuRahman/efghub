<template>
    <div class="flex min-h-screen flex-col bg-page text-body">
        <header class="border-b border-line bg-card">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
                <RouterLink :to="{ name: 'home' }" class="text-lg font-semibold text-heading">
                    {{ appName }}
                </RouterLink>

                <nav aria-label="Main">
                    <RouterLink
                        to="/login"
                        class="inline-flex items-center rounded-sm bg-accent px-4 py-2 text-sm font-medium text-on-accent hover:bg-accent-hover"
                    >
                        Login
                    </RouterLink>
                </nav>
            </div>
        </header>

        <main id="main" class="flex-1">
            <slot />
        </main>

        <footer class="border-t border-line bg-section">
            <div class="mx-auto max-w-6xl px-4 py-6 text-sm text-muted sm:px-6">
                &copy; {{ currentYear }} {{ appName }}
            </div>
        </footer>
    </div>
</template>

<script setup>
import { RouterLink } from 'vue-router';

const appName = document.querySelector('meta[name="application-name"]')?.content || '';
const currentYear = new Date().getFullYear();
</script>
