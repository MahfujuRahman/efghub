<template>
    <RouterLink v-if="isInternal" :to="href">
        <slot />
    </RouterLink>
    <a v-else-if="isExternal" :href="href" :target="opensNewTab ? '_blank' : undefined" :rel="opensNewTab ? 'noopener noreferrer' : undefined">
        <slot />
    </a>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink } from 'vue-router';

/**
 * Link for a URL that comes from the CMS: site paths ("/apply") use the router,
 * http(s), mailto and tel links are plain anchors, anything else (e.g. "javascript:")
 * is not rendered.
 */
const props = defineProps({
    href: { type: String, default: '' },
});

const trimmedHref = computed(() => (props.href ?? '').trim());

// A site path, but not "//host" or "/\host" (browsers read a backslash as a slash).
const isInternal = computed(() => /^\/(?![\/\\])/.test(trimmedHref.value));

const isExternal = computed(() => /^(https?:|mailto:|tel:)/i.test(trimmedHref.value));

const opensNewTab = computed(() => {
    if (!/^https?:/i.test(trimmedHref.value)) {
        return false;
    }

    try {
        return new URL(trimmedHref.value).origin !== window.location.origin;
    } catch {
        return false;
    }
});

const href = computed(() => trimmedHref.value);
</script>
