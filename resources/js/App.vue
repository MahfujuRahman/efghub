<template>
    <component :is="layout">
        <RouterView />
    </component>
</template>

<script setup>
import { computed } from 'vue';
import { RouterView, useRoute } from 'vue-router';
import SiteLayout from './views/layouts/SiteLayout.vue';
import SecureLayout from './views/layouts/SecureLayout.vue';

const route = useRoute();

const layout = computed(() => {
    switch (route.meta.layout) {
        case 'Site':
            return SiteLayout;
        case 'Secure':
            return SecureLayout;
        default:
            return 'div';
    }
});
</script>
