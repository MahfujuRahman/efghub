<template>
    <div class="grid flex-1 bg-card lg:grid-cols-[minmax(0,1fr)_26rem] xl:grid-cols-[minmax(0,1fr)_30rem]">
        <!-- The form -->
        <div class="flex justify-center px-4 py-10 sm:px-6 sm:py-14 lg:py-20">
            <div class="w-full max-w-md">
                <slot />
            </div>
        </div>

        <!-- Security and help panel -->
        <aside class="border-t border-line bg-brand px-4 py-10 text-on-accent sm:px-6 lg:border-t-0 lg:px-12 lg:py-20" aria-labelledby="security-panel-heading">
            <div class="mx-auto max-w-md lg:mx-0">
                <SiteIcon name="shield" size="h-8 w-8" class="text-on-accent/80" />
                <h2 id="security-panel-heading" class="mt-5 text-2xl font-light tracking-tight">Your security comes first</h2>

                <dl class="mt-8 space-y-6 text-sm">
                    <div v-for="point in points" :key="point.title" class="border-l border-on-accent/25 pl-4">
                        <dt class="font-medium">{{ point.title }}</dt>
                        <dd class="mt-1 text-on-accent/70">{{ point.text }}</dd>
                    </div>
                </dl>

                <div v-if="contactPhone || officeHours" class="mt-10 border-t border-on-accent/20 pt-6 text-sm">
                    <p class="text-on-accent/70">Questions? Call us</p>
                    <a v-if="contactPhone" :href="`tel:${contactPhone.replace(/\s+/g, '')}`" class="mt-1 block text-lg font-light hover:underline">{{ contactPhone }}</a>
                    <p v-if="officeHours" class="mt-0.5 text-on-accent/70">{{ officeHours }}</p>
                </div>

                <RouterLink :to="{ name: 'security' }" class="mt-8 inline-flex items-center gap-1.5 text-sm text-on-accent/90 underline-offset-4 hover:underline">
                    How we protect your account
                    <SiteIcon name="chevron-right" size="h-4 w-4" />
                </RouterLink>
            </div>
        </aside>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import SiteIcon from '@/components/site/SiteIcon.vue';
import { useSiteStore } from '@/stores/siteStore.js';

/** Login, password reset and sign-up: the form on the left, a security and help panel on the right. */
const site = useSiteStore();

const contactPhone = computed(() => site.settings?.contact_phone);
const officeHours = computed(() => site.settings?.office_hours);

const points = [
    { title: 'Check the address', text: 'Before you log in, make sure the address bar shows our own website.' },
    { title: 'We never ask for your password', text: 'Nobody from our bank will ask for your password or a code by phone, email or chat.' },
    { title: 'Protected against guessing', text: 'After 5 wrong passwords, logging in is paused for 15 minutes.' },
];
</script>
