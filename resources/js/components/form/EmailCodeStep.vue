<template>
    <form novalidate @submit.prevent="submit">
        <h1 class="text-3xl font-light tracking-tight text-heading">Check your email</h1>
        <p class="mt-2 text-sm text-muted">{{ intro }}</p>

        <!-- The address the code went to -->
        <div class="mt-5 flex items-center gap-3 rounded-sm border border-line bg-section px-4 py-3">
            <SiteIcon name="envelope" class="text-muted" />
            <span class="min-w-0 flex-1 truncate text-sm font-medium text-heading" :title="email">{{ email }}</span>
            <button
                type="button"
                class="shrink-0 cursor-pointer rounded-sm px-2 py-1 text-sm font-medium text-accent hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                @click="$emit('change')"
            >
                Edit<span class="sr-only"> email address</span>
            </button>
        </div>

        <div class="mt-8">
            <CodeInput :model-value="modelValue" :input-id="inputId" :title="codeLabel" @update:model-value="$emit('update:modelValue', $event)" @complete="submit" />
        </div>

        <!-- Expiry and resend -->
        <div class="-mt-1 mb-6 flex flex-wrap items-center justify-between gap-x-4 gap-y-1 text-sm">
            <span class="inline-flex items-center gap-1.5 tabular-nums" :class="expiryTone" role="timer" aria-live="off">
                <SiteIcon name="clock" size="h-4 w-4" />
                {{ expired ? 'This code has expired' : `Code expires in ${clock(expiresIn)}` }}
            </span>
            <button
                v-if="resendIn === 0"
                type="button"
                class="cursor-pointer font-medium text-accent hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                @click="$emit('resend')"
            >
                {{ expired ? 'Send a new code' : 'Resend code' }}
            </button>
            <span v-else class="text-faint tabular-nums">Resend in {{ clock(resendIn) }}</span>
        </div>

        <p v-if="devCode" class="-mt-3 mb-5 text-xs text-faint">Local development: the code is {{ devCode }}</p>

        <Button :title="buttonTitle" loading-text="Checking…" col="w-full" class="[&>button]:w-full [&>button]:py-3" :disabled="expired" />

        <p class="mt-4 text-xs text-muted">Can't find the email? It can take a minute to arrive. Please also check your spam or junk folder.</p>
    </form>
</template>

<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import CodeInput from '@/components/form/CodeInput.vue';
import SiteIcon from '@/components/site/SiteIcon.vue';

/**
 * The "check your email" step of sign-up and password reset: where the code went, the
 * code boxes, how long the code is still valid, and when a new one may be sent. The
 * timers start again whenever sentCount changes (a new code was sent).
 */
const props = defineProps({
    modelValue: { type: String, default: '' },
    email: { type: String, required: true },
    intro: { type: String, required: true },
    inputId: { type: String, required: true },
    codeLabel: { type: String, default: 'Code from the email' },
    buttonTitle: { type: String, default: 'Continue' },
    devCode: { type: String, default: null },
    sentCount: { type: Number, default: 0 },
    validFor: { type: Number, default: 600 },
    resendAfter: { type: Number, default: 60 },
});

const emit = defineEmits(['update:modelValue', 'verify', 'resend', 'change']);

const sentAt = ref(Date.now());
const now = ref(Date.now());
const ticker = setInterval(() => (now.value = Date.now()), 1000);

const elapsed = computed(() => Math.max(0, Math.floor((now.value - sentAt.value) / 1000)));
const expiresIn = computed(() => Math.max(0, props.validFor - elapsed.value));
const resendIn = computed(() => Math.max(0, props.resendAfter - elapsed.value));
const expired = computed(() => expiresIn.value === 0);

const expiryTone = computed(() => {
    if (expired.value) {
        return 'text-danger';
    }

    return expiresIn.value <= 60 ? 'text-warning' : 'text-muted';
});

const clock = (seconds) => `${Math.floor(seconds / 60)}:${String(seconds % 60).padStart(2, '0')}`;

/** From the form (Enter or the button) or from the boxes once full; the boxes pass the code they just completed. */
function submit(completedCode) {
    const code = typeof completedCode === 'string' ? completedCode : props.modelValue;

    if (code.length === 6 && !expired.value) {
        emit('verify');
    }
}

watch(
    () => props.sentCount,
    () => {
        sentAt.value = Date.now();
        now.value = sentAt.value;
    },
);

onBeforeUnmount(() => clearInterval(ticker));
</script>
