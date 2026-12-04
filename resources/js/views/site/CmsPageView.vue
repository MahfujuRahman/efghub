<template>
    <CmsPage :slug="route.meta.slug" :fallback-title="route.meta.title" />
</template>

<script setup>
import { useRoute } from 'vue-router';
import CmsPage from '@/components/site/CmsPage.vue';

/** Any page whose text is a CMS page; the slug comes from the route meta. */
const route = useRoute();
</script>
