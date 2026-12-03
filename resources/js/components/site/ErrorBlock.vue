<template>
    <div role="alert" class="flex flex-col gap-4 border-l-2 border-warning bg-section px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-start gap-3">
            <SiteIcon name="warning" class="mt-0.5 text-warning" />
            <div>
                <p class="text-sm font-semibold text-heading">{{ title }}</p>
                <p v-if="message" class="mt-1 text-sm text-muted">{{ message }}</p>
            </div>
        </div>

        <button
            v-if="retryable"
            type="button"
            class="inline-flex shrink-0 cursor-pointer items-center gap-2 border border-line-strong bg-card px-4 py-2 text-sm font-medium text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2"
            @click="$emit('retry')"
        >
            <SiteIcon name="retry" size="h-4 w-4" />
            Try again
        </button>
    </div>
</template>

<script setup>
import SiteIcon from './SiteIcon.vue';

defineProps({
    title: { type: String, default: 'This content could not be loaded.' },
    message: { type: String, default: 'Please check your connection and try again.' },
    retryable: { type: Boolean, default: true },
});

defineEmits(['retry']);
</script>
