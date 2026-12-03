<template>
    <nav aria-label="Breadcrumb" class="text-sm">
        <span class="text-muted">You are here:</span>
        <ol class="ml-1.5 inline-flex flex-wrap items-center gap-x-1.5 gap-y-1">
            <li v-for="(crumb, index) in crumbs" :key="crumb.label" class="inline-flex items-center gap-1.5">
                <SiteIcon v-if="index > 0" name="chevron-right" size="h-3 w-3" class="text-faint" />
                <RouterLink
                    v-if="crumb.to"
                    :to="crumb.to"
                    class="text-muted underline-offset-2 hover:text-heading hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                >
                    {{ crumb.label }}
                </RouterLink>
                <span v-else aria-current="page" class="text-heading">{{ crumb.label }}</span>
            </li>
        </ol>
    </nav>
</template>

<script setup>
import { computed } from 'vue';
import { RouterLink, useRoute } from 'vue-router';
import SiteIcon from './SiteIcon.vue';
import { segments } from '@/route/siteNavigation.js';

const route = useRoute();

/** Home › [segment home] › current page. The segment step only for pages inside a segment. */
const crumbs = computed(() => {
    const items = [{ label: 'Home', to: { name: 'home' } }];
    const segment = segments.find((item) => item.key === route.meta.segment);

    if (segment && segment.to.name !== route.name) {
        items.push({ label: segment.label, to: segment.to });
    }

    items.push({ label: route.meta.title || '', to: null });

    return items;
});
</script>
