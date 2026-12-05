<template>
    <div class="mx-auto w-full max-w-5xl px-4 py-10 sm:px-6 sm:py-14">
        <!-- One question per screen -->
        <div v-if="question && !stopped" class="mx-auto max-w-2xl">
            <p class="mb-3 text-sm text-muted">{{ typeInfo.title }} · Before you start</p>
            <form class="border border-line bg-card" novalidate @submit.prevent="next">
                <div
                    class="h-1 w-full bg-line"
                    role="progressbar"
                    aria-label="Pre-check progress"
                    :aria-valuenow="progress"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div class="h-1 bg-accent transition-all duration-300" :style="{ width: `${progress}%` }"></div>
                </div>

                <div class="px-6 py-8 sm:px-8">
                    <p class="text-xs text-muted">Question {{ index + 1 }} of {{ questions.length }}</p>
                    <h1 :id="`${question.key}-question`" class="mt-1 text-xl leading-snug font-light text-heading sm:text-2xl">{{ question.question }}</h1>
                    <p v-if="question.help" class="mt-2 text-sm text-muted">{{ question.help }}</p>

                    <div class="mt-6">
                        <CountrySelect
                            v-if="question.kind === 'country'"
                            v-model="answers[question.key]"
                            :input-id="`precheck-${question.key}`"
                            :pinned="pinnedCountries"
                            :field="`precheck.${question.key}`"
                        />
                        <RadioGroup
                            v-else-if="question.kind === 'choice'"
                            v-model="answers[question.key]"
                            :options="question.options"
                            :field="`precheck.${question.key}`"
                        />
                        <RadioGroup
                            v-else
                            v-model="answers[question.key]"
                            :options="[
                                { value: true, label: question.yesLabel ?? 'Yes' },
                                { value: false, label: question.noLabel ?? 'No' },
                            ]"
                            :field="`precheck.${question.key}`"
                        />
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-line px-6 py-4 sm:px-8">
                    <button
                        type="button"
                        :disabled="index === 0"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-sm border border-line-strong px-5 py-2.5 text-sm font-semibold text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent disabled:invisible"
                        @click="index--"
                    >
                        <SiteIcon name="arrow-left" size="h-4 w-4" />
                        Back
                    </button>
                    <button
                        type="submit"
                        :disabled="!answered"
                        class="inline-flex cursor-pointer items-center justify-center rounded-sm bg-brand px-8 py-2.5 text-sm font-semibold text-on-accent hover:bg-heading/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Next
                    </button>
                </div>
            </form>
        </div>

        <!-- An answer that stops the online application -->
        <div v-else-if="stopped" class="mx-auto max-w-2xl" role="status">
            <p class="mb-3 text-sm text-muted">{{ typeInfo.title }} · Before you start</p>
            <div class="border border-line bg-card">
                <div class="px-6 py-8 sm:px-8">
                    <h1 class="text-xl font-light text-heading sm:text-2xl">{{ stopped.title }}</h1>
                    <p class="mt-4 flex gap-3 border border-line bg-section px-4 py-3 text-sm text-body">
                        <SiteIcon name="info" class="text-info" />
                        {{ stopped.text }}
                    </p>
                </div>
                <div class="flex flex-col-reverse gap-3 border-t border-line px-6 py-4 sm:flex-row sm:justify-between sm:px-8">
                    <button
                        type="button"
                        class="inline-flex cursor-pointer items-center justify-center rounded-sm border border-line-strong px-5 py-2.5 text-sm font-semibold text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                        @click="stopped = null"
                    >
                        Change my answer
                    </button>
                    <RouterLink
                        :to="{ name: 'contact' }"
                        class="inline-flex items-center justify-center rounded-sm bg-brand px-6 py-2.5 text-sm font-semibold text-on-accent hover:bg-heading/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    >
                        Contact us
                    </RouterLink>
                </div>
            </div>
        </div>

        <!-- Summary: the steps ahead and what to have ready -->
        <div v-else>
            <p class="mb-3 text-sm text-muted">{{ typeInfo.title }} · Ready to start</p>
            <div class="grid gap-6 lg:grid-cols-12">
                <div class="border border-line bg-card lg:col-span-7">
                    <div class="px-6 py-8 sm:px-8">
                        <h1 class="text-xl font-light text-heading sm:text-2xl">Open your {{ typeInfo.short.toLowerCase() }} account in a few steps</h1>
                        <ol class="mt-6">
                            <li v-for="(step, stepIndex) in summary" :key="step.title" class="relative flex gap-4 pb-6 last:pb-0">
                                <span
                                    v-if="stepIndex < summary.length - 1"
                                    class="absolute top-7 left-3 h-[calc(100%-1.75rem)] w-px bg-line"
                                    aria-hidden="true"
                                ></span>
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full border border-line-strong text-xs text-heading">
                                    {{ stepIndex + 1 }}
                                </span>
                                <span>
                                    <span class="block text-sm font-medium text-heading">{{ step.title }}</span>
                                    <span class="mt-0.5 block text-sm text-muted">{{ step.text }}</span>
                                </span>
                            </li>
                        </ol>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-line px-6 py-4 sm:px-8">
                        <button
                            type="button"
                            class="inline-flex cursor-pointer items-center gap-2 rounded-sm border border-line-strong px-5 py-2.5 text-sm font-semibold text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                            @click="index = questions.length - 1"
                        >
                            <SiteIcon name="arrow-left" size="h-4 w-4" />
                            Back
                        </button>
                        <button
                            type="button"
                            :disabled="starting"
                            class="inline-flex cursor-pointer items-center justify-center rounded-sm bg-brand px-8 py-2.5 text-sm font-semibold text-on-accent hover:bg-heading/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 disabled:opacity-60"
                            @click="start"
                        >
                            {{ starting ? 'Please wait…' : 'Start application' }}
                        </button>
                    </div>
                </div>

                <aside class="border border-line bg-card lg:col-span-5 lg:self-start">
                    <h2 class="border-b border-line px-6 py-4 text-base font-medium text-heading">What you need</h2>
                    <ul class="space-y-2.5 px-6 py-4 text-sm text-body">
                        <li v-for="item in needs" :key="item" class="flex gap-2.5">
                            <SiteIcon name="check" size="h-4 w-4" class="mt-0.5 text-accent" />
                            {{ item }}
                        </li>
                    </ul>
                    <p class="border-t border-line px-6 py-4 text-xs text-muted">
                        You can stop at any time: your answers are saved after each step and you can continue later by logging in.
                    </p>
                </aside>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, getCurrentInstance, reactive, ref, watch } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import SiteIcon from '@/components/site/SiteIcon.vue';
import ApplicationService from '@/services/application.js';
import { useAuthStore } from '@/stores/authStore.js';
import { useApplicationStore } from '@/stores/applicationStore.js';
import { accountTypes, precheckQuestions, summarySteps } from './form.js';

/** /apply/individual and /apply/corporate: pre-check questions, then the summary stepper. */
const route = useRoute();
const router = useRouter();
const { proxy } = getCurrentInstance();
const auth = useAuthStore();
const applicationStore = useApplicationStore();

const type = computed(() => route.params.type);
const typeInfo = computed(() => accountTypes[type.value]);
const questions = computed(() => precheckQuestions[type.value]);
const summary = computed(() => summarySteps[type.value]);

const index = ref(0);
const stopped = ref(null);
const starting = ref(false);
const answers = reactive({});

const question = computed(() => questions.value[index.value] ?? null);
const answered = computed(() => question.value && answers[question.value.key] !== undefined && answers[question.value.key] !== '');
const progress = computed(() => Math.round(((Math.min(index.value, questions.value.length) + 1) / (questions.value.length + 1)) * 100));
const pinnedCountries = computed(() => Object.values(answers).filter((value) => typeof value === 'string' && /^[A-Z]{2}$/.test(value)));

const needs = computed(() =>
    type.value === 'individual'
        ? ['A valid passport, ID card or driving licence', 'A phone or computer with a camera for a selfie', 'A proof of address from the last 3 months', 'About 15 minutes']
        : [
              'The commercial register extract and articles of association',
              'A proof of the company address',
              'Details of the representatives and beneficial owners',
              'Your own ID and a selfie as representative',
          ],
);

/** A new segment or type starts the questions again. */
watch(
    type,
    () => {
        index.value = 0;
        stopped.value = null;
        Object.keys(answers).forEach((key) => delete answers[key]);
    },
    { immediate: true },
);

function next() {
    if (!answered.value) {
        return;
    }

    if (question.value.stopWhen !== undefined && answers[question.value.key] === question.value.stopWhen) {
        stopped.value = question.value.stop;

        return;
    }

    index.value++;
    window.scrollTo({ top: 0 });
}

/**
 * A visitor goes on to create their login; a signed-in customer starts the application directly.
 */
async function start() {
    applicationStore.startDraft(type.value, answers);

    if (!auth.checked) {
        await auth.fetchUser();
    }

    if (!auth.authenticated) {
        router.push({ name: 'apply-account', params: { type: type.value } });

        return;
    }

    starting.value = true;
    const body = await proxy.store(ApplicationService.startUrl, { account_type: type.value, precheck: { ...answers } });
    starting.value = false;

    if (body?.success) {
        applicationStore.set(body.data);
        router.push({ name: 'application' });
    } else if (body?.errors?.account_type) {
        router.push({ name: 'application' });
    }
}
</script>
