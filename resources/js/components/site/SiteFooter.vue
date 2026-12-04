<template>
    <footer class="border-t border-line bg-section">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                <nav v-for="column in columns" :key="column.title" :aria-label="column.title">
                    <h2 class="text-sm font-semibold text-heading">{{ column.title }}</h2>
                    <ul class="mt-4 space-y-2.5">
                        <li v-for="link in column.links" :key="`${link.label}-${link.url}`">
                            <SmartLink
                                :href="link.url"
                                class="text-sm text-muted hover:text-heading hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                            >
                                {{ link.label }}
                            </SmartLink>
                        </li>
                    </ul>
                </nav>
            </div>

            <div
                v-if="hasContactDetails || socialLinks.length"
                class="mt-10 flex flex-col gap-6 border-t border-line pt-8 md:flex-row md:items-start md:justify-between"
            >
                <address v-if="hasContactDetails" class="grid gap-2 text-sm not-italic text-muted sm:grid-cols-2 sm:gap-x-10">
                    <a
                        v-if="settings.contact_phone"
                        :href="`tel:${phoneHref}`"
                        class="inline-flex items-center gap-2 hover:text-heading focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    >
                        <SiteIcon name="phone" size="h-4 w-4" />
                        {{ settings.contact_phone }}
                    </a>
                    <a
                        v-if="settings.contact_email"
                        :href="`mailto:${settings.contact_email}`"
                        class="inline-flex items-center gap-2 break-all hover:text-heading focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    >
                        <SiteIcon name="envelope" size="h-4 w-4" />
                        {{ settings.contact_email }}
                    </a>
                    <span v-if="settings.address" class="inline-flex items-start gap-2">
                        <SiteIcon name="map-pin" size="h-4 w-4" class="mt-0.5" />
                        {{ settings.address }}
                    </span>
                    <span v-if="settings.office_hours" class="inline-flex items-center gap-2">
                        <SiteIcon name="clock" size="h-4 w-4" />
                        {{ settings.office_hours }}
                    </span>
                </address>

                <ul v-if="socialLinks.length" class="flex flex-wrap gap-x-5 gap-y-2" aria-label="Social media">
                    <li v-for="social in socialLinks" :key="social.key">
                        <SmartLink
                            :href="social.url"
                            class="text-sm text-muted hover:text-heading hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                        >
                            {{ social.label }}
                        </SmartLink>
                    </li>
                </ul>
            </div>

            <p v-if="settings.company_disclosure" class="mt-8 max-w-4xl border-t border-line pt-8 text-xs leading-relaxed text-muted">
                {{ settings.company_disclosure }}
            </p>

            <div class="mt-8 flex flex-col gap-3 border-t border-line pt-6 text-xs text-faint sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ currentYear }} {{ site.siteName }}</p>
                <nav v-if="legalLinks.length" aria-label="Legal">
                    <ul class="flex flex-wrap gap-x-6 gap-y-2">
                        <li v-for="link in legalLinks" :key="`${link.label}-${link.url}`">
                            <SmartLink
                                :href="link.url"
                                class="hover:text-heading hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                            >
                                {{ link.label }}
                            </SmartLink>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { computed } from 'vue';
import { useSiteStore } from '@/stores/siteStore.js';
import { footerColumns } from '@/route/siteNavigation.js';
import { useMenu } from '@/composables/useMenu.js';
import SiteIcon from './SiteIcon.vue';
import SmartLink from './SmartLink.vue';

const site = useSiteStore();
const currentYear = new Date().getFullYear();

// Links: Admin → Website → Menus ("Footer — … column", "Footer — legal links"). An empty column is hidden.
const columnMenus = footerColumns.map((column) => ({ title: column.title, links: useMenu(column.location) }));
const columns = computed(() => columnMenus.map((column) => ({ title: column.title, links: column.links.value })).filter((column) => column.links.length));
const legalLinks = useMenu('footer_legal');

const socialLabels = { linkedin: 'LinkedIn', x: 'X', facebook: 'Facebook', instagram: 'Instagram', youtube: 'YouTube' };

const settings = computed(() => site.settings ?? {});

const hasContactDetails = computed(() =>
    Boolean(settings.value.contact_phone || settings.value.contact_email || settings.value.address || settings.value.office_hours),
);

const phoneHref = computed(() => (settings.value.contact_phone ?? '').replace(/[^\d+]/g, ''));

const socialLinks = computed(() =>
    Object.entries(settings.value.social_links ?? {})
        .filter(([, url]) => typeof url === 'string' && /^https?:\/\//i.test(url))
        .map(([key, url]) => ({ key, url, label: socialLabels[key] ?? key })),
);
</script>
