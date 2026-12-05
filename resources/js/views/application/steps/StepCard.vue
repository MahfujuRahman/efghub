<template>
    <form id="step-form" novalidate class="border border-line bg-card px-5 py-6 sm:px-8 sm:py-8" @submit.prevent="$emit('submit')">
        <p v-if="intro" class="mb-6 text-sm text-muted">{{ intro }}</p>
        <slot />
    </form>
</template>

<script setup>
/** The white card every step's form sits in. Its id lets the sticky "Next" button submit it. */
defineProps({
    intro: { type: String, default: '' },
});

defineEmits(['submit']);
</script>
