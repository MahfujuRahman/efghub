<template>
    <p v-if="message" :id="id" role="alert" class="mt-1 text-sm text-danger">
        {{ message }}
    </p>
</template>

<script setup>
defineProps({
    id: { type: String, default: null },
    message: { type: String, default: '' },
});
</script>
