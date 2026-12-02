<template>
    <div :class="colClass">
        <button
            :type="type"
            :class="buttonClass"
            :disabled="isBusy || disabled"
            :aria-busy="isBusy ? 'true' : 'false'"
        >
            <span v-if="isBusy" class="flex items-center justify-center gap-2">
                <svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path
                        class="opacity-75"
                        fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                    />
                </svg>
                {{ loadingText }}
            </span>

            <template v-else>
                <slot>{{ title }}</slot>
            </template>
        </button>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { storeToRefs } from 'pinia';
import { useLoadingStore } from '@/stores/loadingStore.js';

const props = defineProps({
    title: { type: String, default: 'Submit' },
    type: { type: String, default: 'submit' },
    variant: {
        type: String,
        default: 'primary',
        validator: (value) => ['primary', 'secondary'].includes(value),
    },
    loadingText: { type: String, default: 'Please wait…' },
    col: { type: String, default: '' },
    disabled: { type: Boolean, default: false },
});

const { isLoading } = storeToRefs(useLoadingStore());

/** Shows the spinner and blocks double submits while a crud request is in progress. */
const isBusy = computed(() => isLoading.value);

const colClass = computed(() => props.col || 'inline-block');

const variantClasses = {
    primary: 'bg-accent text-on-accent hover:bg-accent-hover',
    secondary: 'border border-line-strong text-heading hover:bg-chip',
};

const buttonClass = computed(() => [
    'inline-flex items-center justify-center rounded-sm px-6 py-2 text-sm font-medium transition-colors duration-150',
    'focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2',
    'disabled:cursor-not-allowed disabled:opacity-60',
    variantClasses[props.variant] ?? variantClasses.primary,
    props.disabled || isBusy.value ? '' : 'cursor-pointer',
]);
</script>
