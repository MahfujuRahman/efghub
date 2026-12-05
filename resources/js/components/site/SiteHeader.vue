<template>
    <header class="relative border-b border-line bg-card">
        <!-- Row 1: logo · segment tabs · Security · Help and contact · Login -->
        <div class="mx-auto flex h-16 max-w-6xl items-stretch justify-between gap-4 px-4 sm:px-6">
            <div class="flex min-w-0 items-center gap-4 lg:gap-10">
                <RouterLink
                    :to="{ name: 'home' }"
                    class="flex min-w-0 items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                >
                    <img v-if="site.logoUrl" :src="site.logoUrl" alt="" class="h-9 w-auto max-w-40 shrink-0 object-contain" />
                    <span v-else class="h-6 w-1 shrink-0 bg-accent" aria-hidden="true"></span>
                    <span :class="['truncate text-lg font-semibold tracking-tight text-heading', site.logoUrl ? 'sr-only sm:not-sr-only' : '']">{{ site.siteName }}</span>
                </RouterLink>

                <span class="hidden h-5 w-px bg-line-strong lg:block" aria-hidden="true"></span>

                <SegmentTabs />
            </div>

            <div class="flex items-center gap-2">
                <nav aria-label="Service" class="hidden items-center gap-2 lg:flex">
                    <RouterLink
                        :to="{ name: 'security' }"
                        :aria-current="route.name === 'security' ? 'page' : undefined"
                        class="inline-flex items-center gap-2 border border-line-strong px-4 py-2 text-sm font-medium text-heading transition-colors hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    >
                        <SiteIcon name="shield" size="h-4 w-4" />
                        Security
                    </RouterLink>
                    <RouterLink
                        :to="{ name: 'contact' }"
                        :aria-current="route.name === 'contact' ? 'page' : undefined"
                        class="inline-flex items-center border border-line-strong px-4 py-2 text-sm font-medium text-heading transition-colors hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    >
                        Help and contact
                    </RouterLink>
                </nav>

                <RouterLink
                    :to="{ name: auth.authenticated ? 'account' : 'login' }"
                    :aria-current="['login', 'account'].includes(route.name) ? 'page' : undefined"
                    class="hidden items-center gap-2 bg-brand px-5 py-2 text-sm font-semibold text-on-accent transition-colors hover:bg-heading/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 sm:inline-flex"
                >
                    <SiteIcon :name="auth.authenticated ? 'user' : 'lock'" size="h-4 w-4" />
                    {{ auth.authenticated ? 'My account' : 'Login' }}
                </RouterLink>

                <MobileNav />
            </div>
        </div>

        <!-- Row 2: the active segment's main menu -->
        <MainNav />
    </header>
</template>

<script setup>
import { RouterLink, useRoute } from 'vue-router';
import { useSiteStore } from '@/stores/siteStore.js';
import { useAuthStore } from '@/stores/authStore.js';
import SegmentTabs from './SegmentTabs.vue';
import MainNav from './MainNav.vue';
import MobileNav from './MobileNav.vue';
import SiteIcon from './SiteIcon.vue';

const route = useRoute();
const site = useSiteStore();
/** Signed in (known after login or a guarded page): the Login button becomes "My account". */
const auth = useAuthStore();
</script>
