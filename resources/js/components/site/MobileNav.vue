<template>
    <div class="lg:hidden">
        <button
            type="button"
            class="inline-flex cursor-pointer items-center justify-center p-2 text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            :aria-expanded="isOpen ? 'true' : 'false'"
            aria-controls="mobile-menu"
            :aria-label="isOpen ? 'Close menu' : 'Open menu'"
            @click="isOpen = !isOpen"
        >
            <SiteIcon :name="isOpen ? 'close' : 'menu'" size="h-6 w-6" />
        </button>

        <div
            v-show="isOpen"
            id="mobile-menu"
            class="absolute inset-x-0 top-full z-20 max-h-[calc(100vh-4rem)] overflow-y-auto border-y border-line bg-card"
        >
            <nav :aria-label="`${segmentName} menu`">
                <p class="px-4 pt-5 pb-2 text-xs font-semibold tracking-wider text-faint uppercase">{{ segmentName }}</p>
                <ul>
                    <li v-for="item in items" :key="item.label" class="border-b border-line">
                        <SmartLink
                            :href="item.url"
                            :aria-current="isActive(item) ? 'page' : undefined"
                            :class="[
                                'flex items-center justify-between border-l-2 px-4 py-3.5 text-sm focus:outline-none focus-visible:bg-chip',
                                isActive(item) ? 'border-accent font-medium text-heading' : 'border-transparent text-body',
                            ]"
                        >
                            {{ item.label }}
                            <SiteIcon name="chevron-right" size="h-4 w-4" class="text-faint" />
                        </SmartLink>
                    </li>
                </ul>
            </nav>

            <div class="flex flex-col gap-3 bg-section px-4 py-5 sm:flex-row">
                <RouterLink
                    :to="{ name: 'security' }"
                    class="inline-flex items-center justify-center gap-2 border border-line-strong bg-card px-4 py-2.5 text-sm font-medium text-heading focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                >
                    <SiteIcon name="shield" size="h-4 w-4" />
                    Security
                </RouterLink>
                <RouterLink
                    :to="{ name: 'contact' }"
                    class="inline-flex items-center justify-center border border-line-strong bg-card px-4 py-2.5 text-sm font-medium text-heading focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                >
                    Help and contact
                </RouterLink>
                <RouterLink
                    :to="{ name: auth.authenticated ? 'account' : 'login' }"
                    class="inline-flex items-center justify-center gap-2 bg-brand px-4 py-2.5 text-sm font-semibold text-on-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
                >
                    <SiteIcon :name="auth.authenticated ? 'user' : 'lock'" size="h-4 w-4" />
                    {{ auth.authenticated ? 'My account' : 'Login' }}
                </RouterLink>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import SiteIcon from './SiteIcon.vue';
import SmartLink from './SmartLink.vue';
import { segmentLabel } from '@/route/siteNavigation.js';
import { useActiveSegment } from '@/composables/useActiveSegment.js';
import { useAuthStore } from '@/stores/authStore.js';
import { useIsActiveLink, useMenu } from '@/composables/useMenu.js';

const route = useRoute();
const auth = useAuthStore();
const activeSegment = useActiveSegment();
const isOpen = ref(false);

// Admin → Website → Menus: "<segment> — header menu".
const items = useMenu(() => `${activeSegment.value}_main`);
const segmentName = computed(() => segmentLabel(activeSegment.value));
const isActive = useIsActiveLink();

watch(() => route.fullPath, () => {
    isOpen.value = false;
});

const onKeydown = (event) => {
    if (event.key === 'Escape') {
        isOpen.value = false;
    }
};

onMounted(() => document.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => document.removeEventListener('keydown', onKeydown));
</script>
