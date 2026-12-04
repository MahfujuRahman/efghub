<template>
    <div>
        <header class="border-b border-line bg-section">
            <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
                <div class="relative pl-5">
                    <span class="absolute top-1 left-0 h-10 w-1 bg-accent" aria-hidden="true"></span>
                    <h1 class="text-3xl leading-tight font-light tracking-tight text-heading sm:text-5xl">Contact and support</h1>
                </div>
            </div>
        </header>

        <div class="mx-auto grid max-w-6xl gap-12 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-12 lg:gap-16">
            <section aria-labelledby="contact-form-heading" class="lg:col-span-7">
                <h2 id="contact-form-heading" class="text-2xl font-light tracking-tight text-heading">Send us a message</h2>
                <div class="mt-8">
                    <ContactForm />
                </div>
            </section>

            <aside aria-labelledby="contact-details-heading" class="lg:col-span-5">
                <div class="border-l-2 border-accent bg-section px-6 py-6 sm:px-8">
                    <h2 id="contact-details-heading" class="text-base font-semibold text-heading">Contact details</h2>

                    <LoadingBlock v-if="!site.loaded && !site.failed" :lines="4" class="mt-4" />

                    <p v-else-if="!hasDetails" class="mt-4 text-sm text-muted">Contact details are not available right now.</p>

                    <dl v-else class="mt-4 space-y-5 text-sm">
                        <div v-if="settings.contact_phone" class="flex gap-3">
                            <SiteIcon name="phone" class="mt-0.5 text-accent" />
                            <div>
                                <dt class="text-muted">Phone</dt>
                                <dd class="mt-0.5">
                                    <a :href="`tel:${phoneHref}`" class="text-heading hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-accent">
                                        {{ settings.contact_phone }}
                                    </a>
                                </dd>
                            </div>
                        </div>
                        <div v-if="settings.contact_email" class="flex gap-3">
                            <SiteIcon name="envelope" class="mt-0.5 text-accent" />
                            <div>
                                <dt class="text-muted">Email</dt>
                                <dd class="mt-0.5 break-all">
                                    <a
                                        :href="`mailto:${settings.contact_email}`"
                                        class="text-heading hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                                    >
                                        {{ settings.contact_email }}
                                    </a>
                                </dd>
                            </div>
                        </div>
                        <div v-if="settings.address" class="flex gap-3">
                            <SiteIcon name="map-pin" class="mt-0.5 text-accent" />
                            <div>
                                <dt class="text-muted">Address</dt>
                                <dd class="mt-0.5 text-heading">{{ settings.address }}</dd>
                            </div>
                        </div>
                        <div v-if="settings.office_hours" class="flex gap-3">
                            <SiteIcon name="clock" class="mt-0.5 text-accent" />
                            <div>
                                <dt class="text-muted">Office hours</dt>
                                <dd class="mt-0.5 text-heading">{{ settings.office_hours }}</dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <RouterLink
                    :to="{ name: 'faq' }"
                    class="mt-6 flex items-center justify-between border border-line px-6 py-4 text-sm text-heading hover:bg-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                >
                    Read the frequently asked questions
                    <SiteIcon name="chevron-right" size="h-4 w-4" class="text-faint" />
                </RouterLink>
            </aside>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';
import { useSiteStore } from '@/stores/siteStore.js';
import ContactForm from '@/components/site/ContactForm.vue';
import LoadingBlock from '@/components/site/LoadingBlock.vue';
import SiteIcon from '@/components/site/SiteIcon.vue';

/** Contact details from the general settings (loaded once by the site store) and the enquiry form. */
const site = useSiteStore();
const settings = computed(() => site.settings ?? {});

const hasDetails = computed(() =>
    Boolean(settings.value.contact_phone || settings.value.contact_email || settings.value.address || settings.value.office_hours),
);

const phoneHref = computed(() => (settings.value.contact_phone ?? '').replace(/[^\d+]/g, ''));
</script>
