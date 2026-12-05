<template>
    <div class="flex min-h-screen flex-col bg-section text-body">
        <a
            href="#main"
            class="sr-only z-50 bg-brand px-4 py-2 text-sm font-semibold text-on-accent focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:outline-none focus:ring-2 focus:ring-accent"
        >
            Skip to content
        </a>

        <!-- Plain frame for login, account opening and the customer area: no marketing menus -->
        <header class="border-b border-line bg-card">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-4">
                    <RouterLink
                        :to="{ name: 'home' }"
                        class="flex shrink-0 items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    >
                        <img v-if="site.logoUrl" :src="site.logoUrl" alt="" class="h-8 w-auto" />
                        <span :class="site.logoUrl ? 'sr-only sm:not-sr-only' : ''" class="text-base font-semibold text-heading">{{ site.siteName }}</span>
                    </RouterLink>
                    <span v-if="route.meta.frameLabel" class="hidden h-6 border-l border-line sm:block" aria-hidden="true"></span>
                    <span v-if="route.meta.frameLabel" class="hidden items-center gap-1.5 text-sm text-muted sm:flex">
                        <SiteIcon name="lock" size="h-4 w-4" />
                        {{ route.meta.frameLabel }}
                    </span>
                </div>

                <div class="flex items-center gap-5 text-sm">
                    <div v-if="auth.authenticated" class="hidden text-right leading-tight md:block">
                        <p class="font-medium text-heading">{{ auth.user?.name }}</p>
                        <p class="text-xs text-muted">Customer no. {{ auth.user?.customer_number ?? '—' }}</p>
                    </div>
                    <RouterLink :to="{ name: 'contact' }" class="inline-flex items-center gap-1.5 text-heading hover:text-accent">
                        <SiteIcon name="question" size="h-4 w-4" />
                        Help
                    </RouterLink>
                    <button
                        v-if="auth.authenticated"
                        type="button"
                        class="cursor-pointer rounded-sm border border-line-strong px-3 py-1.5 font-medium text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                        @click="logout"
                    >
                        Log out
                    </button>
                    <RouterLink v-else-if="route.meta.frameLabel !== 'Login'" :to="{ name: 'login' }" class="text-muted hover:text-heading">Log in</RouterLink>
                </div>
            </div>
        </header>

        <main id="main" tabindex="-1" class="flex flex-1 flex-col focus:outline-none">
            <slot />
        </main>

        <footer class="border-t border-line bg-card">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-4 text-xs text-muted sm:px-6">
                <p>&copy; {{ year }} {{ site.siteName }}</p>
                <nav aria-label="Legal" class="flex flex-wrap gap-x-5 gap-y-1">
                    <RouterLink :to="{ name: 'security' }" class="hover:text-heading">Security</RouterLink>
                    <RouterLink :to="{ name: 'privacy' }" class="hover:text-heading">Privacy policy</RouterLink>
                    <RouterLink :to="{ name: 'terms' }" class="hover:text-heading">Terms and conditions</RouterLink>
                </nav>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import SiteIcon from '@/components/site/SiteIcon.vue';
import AuthService from '@/services/auth.js';
import { useAuthStore } from '@/stores/authStore.js';
import { useApplicationStore } from '@/stores/applicationStore.js';
import { useSiteStore } from '@/stores/siteStore.js';

const route = useRoute();
const router = useRouter();
const site = useSiteStore();
const auth = useAuthStore();
const applicationStore = useApplicationStore();
const year = new Date().getFullYear();

async function logout() {
    await AuthService.logout();
    auth.clear();
    applicationStore.clear();
    router.push({ name: 'home' });
}

onMounted(() => {
    site.load();

    if (!auth.checked) {
        auth.fetchUser();
    }
});
</script>
