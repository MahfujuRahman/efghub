<template>
    <div class="flex min-h-screen flex-col bg-section text-body">
        <!-- Application frame header: logo · product · Help -->
        <header class="border-b border-line bg-card">
            <div class="mx-auto flex h-16 max-w-5xl items-center justify-between gap-4 px-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-4">
                    <RouterLink :to="{ name: 'home' }" class="flex shrink-0 items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent">
                        <img v-if="site.logoUrl" :src="site.logoUrl" alt="" class="h-8 w-auto" />
                        <span :class="site.logoUrl ? 'sr-only lg:not-sr-only' : ''" class="text-base font-semibold text-heading">{{ site.siteName }}</span>
                    </RouterLink>
                    <span class="hidden h-6 border-l border-line lg:block" aria-hidden="true"></span>
                    <span class="truncate text-sm text-muted">{{ application?.type_label ?? 'Account' }} application</span>
                </div>
                <div class="flex items-center gap-5 text-sm">
                    <RouterLink :to="{ name: 'contact' }" class="inline-flex items-center gap-1.5 font-medium text-heading hover:text-accent">
                        <SiteIcon name="question" size="h-4 w-4" />
                        Help
                    </RouterLink>
                    <RouterLink :to="{ name: 'account' }" class="shrink-0 text-muted hover:text-heading">
                        <span class="sm:hidden">Exit</span>
                        <span class="hidden sm:inline">Save and exit</span>
                    </RouterLink>
                </div>
            </div>
            <div class="h-1 w-full bg-line" role="progressbar" aria-label="Application progress" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100">
                <div class="h-1 bg-accent transition-all duration-300" :style="{ width: `${progress}%` }"></div>
            </div>
        </header>

        <main id="main" class="flex-1 pb-28">
            <LoadingBlock v-if="!application" class="py-24" />

            <div v-else class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-10">
                <!-- Step list: on large screens a column, on phones a "step x of y" line -->
                <div class="grid gap-8 lg:grid-cols-12">
                    <nav aria-label="Application steps" class="hidden lg:col-span-3 lg:block">
                        <ol class="space-y-1 text-sm">
                            <li v-for="(stepKey, stepIndex) in steps" :key="stepKey">
                                <RouterLink
                                    v-if="stepIndex <= reachableIndex"
                                    :to="{ name: 'application', params: { step: stepKey } }"
                                    :aria-current="stepKey === step ? 'step' : undefined"
                                    :class="[
                                        'flex items-center gap-3 px-3 py-2',
                                        stepKey === step ? 'bg-card font-medium text-heading' : 'text-muted hover:text-heading',
                                    ]"
                                >
                                    <span
                                        :class="[
                                            'flex h-6 w-6 shrink-0 items-center justify-center rounded-full border text-xs',
                                            stepIndex < currentIndex || done(stepKey) ? 'border-accent bg-accent text-on-accent' : 'border-line-strong',
                                        ]"
                                    >
                                        <SiteIcon v-if="stepIndex < currentIndex || done(stepKey)" name="check" size="h-3.5 w-3.5" />
                                        <template v-else>{{ stepIndex + 1 }}</template>
                                    </span>
                                    {{ stepTitles[stepKey] }}
                                </RouterLink>
                                <span v-else class="flex items-center gap-3 px-3 py-2 text-faint">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-line text-xs">{{ stepIndex + 1 }}</span>
                                    {{ stepTitles[stepKey] }}
                                </span>
                            </li>
                        </ol>
                    </nav>

                    <section class="lg:col-span-9" :aria-labelledby="`step-${step}-title`">
                        <p class="text-sm text-muted">Step {{ currentIndex + 1 }} of {{ steps.length }}</p>
                        <h1 :id="`step-${step}-title`" class="mt-1 text-2xl font-light text-heading sm:text-3xl">{{ stepTitles[step] }}</h1>

                        <div class="mt-6">
                            <component :is="stepComponent" :application="application" @saved="onSaved" @saved-document="store.set($event)" @valid="valid = $event" @go="goTo" />
                        </div>
                    </section>
                </div>
            </div>
        </main>

        <!-- Sticky Back / Next bar -->
        <div v-if="application && step !== 'signature'" class="fixed inset-x-0 bottom-0 z-20 border-t border-line bg-card/95 backdrop-blur">
            <div class="mx-auto flex max-w-5xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
                <button
                    type="button"
                    :disabled="currentIndex === 0"
                    class="inline-flex cursor-pointer items-center gap-2 border border-line-strong px-5 py-2.5 text-sm font-semibold text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent disabled:invisible"
                    @click="goTo(steps[currentIndex - 1])"
                >
                    <SiteIcon name="arrow-left" size="h-4 w-4" />
                    Back
                </button>
                <button
                    type="submit"
                    form="step-form"
                    :disabled="!valid || isLoading"
                    class="inline-flex cursor-pointer items-center justify-center bg-brand px-8 py-2.5 text-sm font-semibold text-on-accent hover:bg-heading/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {{ isLoading ? 'Saving…' : 'Next' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import { storeToRefs } from 'pinia';
import SiteIcon from '@/components/site/SiteIcon.vue';
import LoadingBlock from '@/components/site/LoadingBlock.vue';
import { useApplicationStore } from '@/stores/applicationStore.js';
import { useLoadingStore } from '@/stores/loadingStore.js';
import { useSiteStore } from '@/stores/siteStore.js';
import { useValidationStore } from '@/stores/validationStore.js';
import { stepTitles } from './form.js';
import StepPersonal from './steps/StepPersonal.vue';
import StepCompany from './steps/StepCompany.vue';
import StepAddress from './steps/StepAddress.vue';
import StepPeople from './steps/StepPeople.vue';
import StepDocuments from './steps/StepDocuments.vue';
import StepDeclarations from './steps/StepDeclarations.vue';
import StepReview from './steps/StepReview.vue';
import StepSignature from './steps/StepSignature.vue';

/**
 * /application/:step? — the application shell: own header with Help, progress bar,
 * step list, and a sticky Back / Next bar. Each step renders <form id="step-form"> and
 * saves itself; Next submits that form.
 */
const route = useRoute();
const router = useRouter();
const site = useSiteStore();
const store = useApplicationStore();
const validation = useValidationStore();
const { isLoading } = storeToRefs(useLoadingStore());

const components = {
    personal: StepPersonal,
    company: StepCompany,
    address: StepAddress,
    people: StepPeople,
    documents: StepDocuments,
    declarations: StepDeclarations,
    review: StepReview,
    signature: StepSignature,
};

const valid = ref(false);
const application = computed(() => store.application);
const steps = computed(() => application.value?.steps ?? []);

/**
 * The furthest step the customer may open: the one after the last saved step. Review
 * saves nothing, so from Review the signature step is open too.
 */
const reachableIndex = computed(() => {
    const saved = steps.value.indexOf(application.value?.current_step);

    if (saved === -1) {
        return 0;
    }

    return steps.value[saved] === 'review' ? saved + 1 : saved;
});

const step = computed(() => {
    const wanted = route.params.step;
    const index = steps.value.indexOf(wanted);

    return index !== -1 && index <= reachableIndex.value ? wanted : steps.value[reachableIndex.value];
});

const currentIndex = computed(() => steps.value.indexOf(step.value));
const stepComponent = computed(() => components[step.value]);
const progress = computed(() => (steps.value.length ? Math.round(((currentIndex.value + 1) / steps.value.length) * 100) : 0));
const done = (stepKey) => Object.keys(application.value?.data?.[stepKey] ?? {}).length > 0;

function goTo(stepKey) {
    validation.clear();
    router.push({ name: 'application', params: { step: stepKey } });
}

/**
 * After a save the server's current_step is the next step to do: the following one, or
 * back to the furthest step reached (Review) when an earlier step was edited.
 */
function onSaved(updated) {
    const saved = step.value;
    store.set(updated);

    if (updated.current_step && updated.current_step !== saved) {
        goTo(updated.current_step);
    }
}

watch(step, () => {
    valid.value = false;
    window.scrollTo({ top: 0 });
});

onMounted(async () => {
    site.load();

    const loaded = await store.load(true);

    if (!loaded) {
        router.replace({ name: 'apply' });
    } else if (loaded.status !== 'draft') {
        router.replace({ name: 'account' });
    }
});
</script>
