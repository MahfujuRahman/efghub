<template>
    <div class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
        <div class="mb-6">
            <h1 class="text-2xl font-light tracking-tight text-heading sm:text-3xl">Account opening</h1>
            <p class="mt-1 text-sm text-muted">The status of your application and the documents you gave us.</p>
        </div>

        <LoadingBlock v-if="!store.loaded" class="py-16" />

        <!-- No application yet -->
        <div v-else-if="!application" class="border border-line bg-card px-6 py-8 sm:px-8">
            <h2 class="text-lg font-medium text-heading">No application yet</h2>
            <p class="mt-1 text-sm text-muted">Open an individual or corporate account online. It takes about 15 minutes.</p>
            <RouterLink
                :to="{ name: 'apply' }"
                class="mt-5 inline-flex rounded-sm bg-brand px-5 py-2.5 text-sm font-semibold text-on-accent hover:bg-heading/90"
            >
                Open an account
            </RouterLink>
        </div>

        <div v-else class="grid gap-6 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-8">
                <div v-if="justSubmitted" class="flex items-start gap-3 border border-success/30 bg-card px-5 py-4" role="status">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-success text-on-accent">
                        <SiteIcon name="check" size="h-3.5 w-3.5" />
                    </span>
                    <div class="text-sm">
                        <p class="font-medium text-heading">Application submitted</p>
                        <p class="mt-0.5 text-muted">
                            We have sent a confirmation to
                            {{ auth.user?.email }}. Please keep your reference {{ application.reference }}.
                        </p>
                    </div>
                </div>

                <!-- Application summary and progress -->
                <section class="border border-line bg-card" aria-labelledby="application-heading">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-line px-5 py-4 sm:px-6">
                        <div>
                            <h2 id="application-heading" class="text-base font-medium text-heading">{{ application.type_label }} application</h2>
                            <p class="mt-0.5 text-sm text-muted" :class="{ 'font-mono': application.reference }">
                                {{ application.reference ?? 'Not submitted yet' }}
                            </p>
                        </div>
                        <p class="inline-flex items-center gap-2 text-sm font-medium" :class="tone.text">
                            <span class="h-2 w-2 rounded-full" :class="tone.dot" aria-hidden="true"></span>
                            {{ statusText }}
                        </p>
                    </div>

                    <div class="px-5 py-6 sm:px-6">
                        <ol class="grid gap-4 sm:grid-cols-4 sm:gap-0" aria-label="Progress">
                            <li v-for="(stage, index) in stages" :key="stage.title" class="relative flex gap-3 sm:block sm:pr-4">
                                <!-- connector line on wide screens -->
                                <span
                                    v-if="index < stages.length - 1"
                                    class="absolute top-3 left-6 hidden h-px w-[calc(100%-1.5rem)] sm:block"
                                    :class="index < stageIndex ? 'bg-accent' : 'bg-line'"
                                    aria-hidden="true"
                                ></span>
                                <span
                                    class="relative z-10 flex h-6 w-6 shrink-0 items-center justify-center rounded-full border text-xs font-medium"
                                    :class="stageCircle(index)"
                                >
                                    <SiteIcon v-if="index < stageIndex" name="check" size="h-3.5 w-3.5" />
                                    <template v-else>{{ index + 1 }}</template>
                                </span>
                                <div class="sm:mt-3">
                                    <p class="text-sm" :class="index <= stageIndex ? 'font-medium text-heading' : 'text-muted'">
                                        {{ stage.title }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-muted">
                                        {{ stage.note }}
                                    </p>
                                </div>
                            </li>
                        </ol>

                        <p class="mt-6 border-t border-line pt-5 text-sm text-body">
                            {{ statusMessage }}
                        </p>

                        <RouterLink
                            v-if="application.status === 'draft'"
                            :to="{ name: 'application' }"
                            class="mt-5 inline-flex rounded-sm bg-brand px-5 py-2.5 text-sm font-semibold text-on-accent hover:bg-heading/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                        >
                            Continue your application
                        </RouterLink>
                    </div>

                    <dl class="grid border-t border-line text-sm sm:grid-cols-2">
                        <div
                            v-for="fact in facts"
                            :key="fact.label"
                            class="border-b border-line px-5 py-3 last:border-b-0 sm:px-6 sm:odd:border-r sm:[&:nth-last-child(-n+2)]:border-b-0"
                        >
                            <dt class="text-xs text-muted">
                                {{ fact.label }}
                            </dt>
                            <dd class="mt-0.5 text-heading">
                                {{ fact.value }}
                            </dd>
                        </div>
                    </dl>
                </section>

                <!-- Signed agreement -->
                <section v-if="application.signature" class="border border-line bg-card" aria-labelledby="agreement-heading">
                    <h2 id="agreement-heading" class="border-b border-line px-5 py-4 text-base font-medium text-heading sm:px-6">Signed agreement</h2>
                    <div class="flex flex-wrap items-center justify-between gap-4 px-5 py-4 sm:px-6">
                        <div class="flex items-center gap-3">
                            <SiteIcon name="document" class="text-muted" />
                            <div class="text-sm">
                                <p class="text-heading">Account agreement</p>
                                <p class="text-xs text-muted">
                                    Signed by
                                    {{ application.signature.signer_name }}
                                    on
                                    {{ formatDate(application.signature.signed_at) }}
                                </p>
                            </div>
                        </div>
                        <a
                            v-if="application.signature.has_pdf"
                            :href="signedCopyUrl"
                            class="inline-flex items-center gap-2 text-sm font-medium text-accent hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                        >
                            <SiteIcon name="download" size="h-4 w-4" />
                            Download PDF
                        </a>
                    </div>
                </section>

                <!-- Documents -->
                <section v-if="application.documents.length" class="border border-line bg-card" aria-labelledby="documents-heading">
                    <h2 id="documents-heading" class="border-b border-line px-5 py-4 text-base font-medium text-heading sm:px-6">Documents</h2>
                    <table class="w-full text-left text-sm">
                        <thead class="hidden border-b border-line text-xs text-muted sm:table-header-group">
                            <tr>
                                <th scope="col" class="px-6 py-2.5 font-medium">Document</th>
                                <th scope="col" class="px-3 py-2.5 font-medium">Uploaded</th>
                                <th scope="col" class="px-6 py-2.5 text-right font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            <tr
                                v-for="document in application.documents"
                                :key="document.id"
                                class="flex flex-wrap items-center justify-between gap-x-4 px-5 py-3 sm:table-row sm:px-0 sm:py-0"
                            >
                                <td class="sm:px-6 sm:py-3">
                                    <p class="text-heading">
                                        {{ document.label }}
                                    </p>
                                    <p class="max-w-[16rem] truncate text-xs text-muted">
                                        {{ document.name }}
                                    </p>
                                </td>
                                <td class="hidden text-muted sm:table-cell sm:px-3 sm:py-3">
                                    {{ formatDay(document.uploaded_at) }}
                                </td>
                                <td class="sm:px-6 sm:py-3 sm:text-right">
                                    <span class="inline-flex items-center gap-1.5 text-xs" :class="documentTone(document.status).text">
                                        <span class="h-1.5 w-1.5 rounded-full" :class="documentTone(document.status).dot" aria-hidden="true"></span>
                                        {{ document.status === 'pending' ? 'Being checked' : document.status_label }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </section>
            </div>

            <aside class="space-y-6 lg:col-span-4">
                <section class="border border-line bg-card" aria-labelledby="details-heading">
                    <h2 id="details-heading" class="border-b border-line px-5 py-4 text-base font-medium text-heading">Your details</h2>
                    <dl class="space-y-3 px-5 py-4 text-sm">
                        <div>
                            <dt class="text-xs text-muted">Name</dt>
                            <dd class="text-heading">
                                {{ auth.user?.name }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Email</dt>
                            <dd class="break-all text-heading">
                                {{ auth.user?.email }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">Customer number</dt>
                            <dd class="font-mono text-heading">
                                {{ auth.user?.customer_number ?? '—' }}
                            </dd>
                        </div>
                    </dl>
                </section>

                <section class="border border-line bg-card" aria-labelledby="contact-heading">
                    <h2 id="contact-heading" class="border-b border-line px-5 py-4 text-base font-medium text-heading">Questions about your application?</h2>
                    <div class="space-y-3 px-5 py-4 text-sm">
                        <p v-if="contact.phone" class="flex items-center gap-2.5">
                            <SiteIcon name="phone" size="h-4 w-4" class="text-muted" />
                            <a :href="`tel:${contact.phone.replace(/\s+/g, '')}`" class="text-heading hover:text-accent">{{ contact.phone }}</a>
                        </p>
                        <p v-if="contact.email" class="flex items-center gap-2.5">
                            <SiteIcon name="envelope" size="h-4 w-4" class="text-muted" />
                            <a :href="`mailto:${contact.email}`" class="break-all text-heading hover:text-accent">{{ contact.email }}</a>
                        </p>
                        <p v-if="contact.hours" class="flex items-center gap-2.5 text-muted">
                            <SiteIcon name="clock" size="h-4 w-4" />
                            {{ contact.hours }}
                        </p>
                        <p v-if="application.reference" class="text-xs text-muted">Please quote your reference {{ application.reference }}.</p>
                    </div>
                </section>

                <div class="flex gap-3 px-1 text-xs text-muted">
                    <SiteIcon name="shield" size="h-4 w-4" class="shrink-0" />
                    <p>We will never ask for your password or a one-time code by phone, email or chat.</p>
                </div>
            </aside>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import SiteIcon from '@/components/site/SiteIcon.vue';
import LoadingBlock from '@/components/site/LoadingBlock.vue';
import ApplicationService from '@/services/application.js';
import { useAuthStore } from '@/stores/authStore.js';
import { useApplicationStore } from '@/stores/applicationStore.js';
import { useSiteStore } from '@/stores/siteStore.js';

/** /account — the customer area before an account is open: application status, documents, signed agreement. */
const route = useRoute();
const auth = useAuthStore();
const store = useApplicationStore();
const site = useSiteStore();

const application = computed(() => store.application);
const status = computed(() => application.value?.status);
const justSubmitted = computed(() => route.query.submitted === '1' && status.value === 'submitted');
const signedCopyUrl = computed(() => ApplicationService.signedCopyUrl(application.value.id));

const contact = computed(() => ({ phone: site.settings?.contact_phone, email: site.settings?.contact_email, hours: site.settings?.office_hours }));

/** The customer sees "Under review" from the moment they submit. */
const statusText = computed(() => (['submitted', 'resubmitted', 'under_review'].includes(status.value) ? 'Under review' : application.value?.status_label));

const tone = computed(
    () =>
        ({
            draft: { text: 'text-muted', dot: 'bg-faint' },
            more_information_required: { text: 'text-warning', dot: 'bg-warning' },
            approved: { text: 'text-success', dot: 'bg-success' },
            declined: { text: 'text-danger', dot: 'bg-danger' },
        })[status.value] ?? { text: 'text-info', dot: 'bg-info' },
);

/** Where the application is: 0 submit, 1 review, 2 decision, 3 account opened. */
const stageIndex = computed(() => {
    if (status.value === 'draft') {
        return 0;
    }

    if (status.value === 'approved') {
        return 3;
    }

    return status.value === 'declined' ? 2 : 1;
});

const stages = computed(() => [
    {
        title: status.value === 'draft' ? 'Complete and submit' : 'Application submitted',
        note: application.value?.submitted_at ? formatDay(application.value.submitted_at) : 'In progress',
    },
    { title: 'Review by our team', note: status.value === 'more_information_required' ? 'Information needed' : 'Usually 2–3 business days' },
    { title: 'Decision', note: status.value === 'declined' ? 'Declined' : status.value === 'approved' ? 'Approved' : 'By email' },
    { title: 'Account opened', note: 'Shown here' },
]);

function stageCircle(index) {
    if (index < stageIndex.value) {
        return 'border-accent bg-accent text-on-accent';
    }

    if (index === stageIndex.value) {
        return status.value === 'declined' ? 'border-danger bg-card text-danger' : 'border-accent bg-card text-accent';
    }

    return 'border-line-strong bg-card text-faint';
}

const statusMessage = computed(
    () =>
        ({
            draft: 'Your answers are saved. Continue where you stopped; you can sign and submit once every step is complete.',
            more_information_required: 'We need a little more information. Please check your email for what to send.',
            approved: 'Your application is approved. We are opening your account and will email you when it is ready.',
            declined: 'We are sorry, we cannot open an account for you. We have sent you an email with more information.',
            on_hold: 'Your application is on hold. We will contact you.',
        })[status.value] ?? 'Our team is checking your answers and documents by hand. We will email you as soon as there is news, or if we need anything else.',
);

const facts = computed(() => [
    { label: 'Started', value: formatDay(application.value.created_at) },
    { label: 'Account type', value: application.value.type_label },
    { label: 'Submitted', value: application.value.submitted_at ? formatDate(application.value.submitted_at) : 'Not yet' },
    { label: 'Expected decision', value: application.value.submitted_at ? 'Within 2–3 business days' : '—' },
]);

function documentTone(documentStatus) {
    return (
        {
            accepted: { text: 'text-success', dot: 'bg-success' },
            rejected: { text: 'text-danger', dot: 'bg-danger' },
            replacement_requested: { text: 'text-warning', dot: 'bg-warning' },
        }[documentStatus] ?? { text: 'text-muted', dot: 'bg-faint' }
    );
}

const formatDate = (iso) => new Date(iso).toLocaleString('en-GB', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
const formatDay = (iso) => (iso ? new Date(iso).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }) : '—');

onMounted(() => store.load(true));
</script>
