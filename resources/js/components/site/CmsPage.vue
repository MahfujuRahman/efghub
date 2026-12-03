<template>
    <article>
        <header class="border-b border-line bg-section">
            <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
                <div class="relative pl-5">
                    <span class="absolute top-1 left-0 h-10 w-1 bg-accent" aria-hidden="true"></span>
                    <h1 class="text-3xl leading-tight font-light tracking-tight text-heading sm:text-5xl">{{ heading }}</h1>
                    <p v-if="updatedAt" class="mt-4 text-sm text-muted">
                        Last updated <time :datetime="page.updated_at">{{ updatedAt }}</time>
                    </p>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
            <div class="max-w-3xl">
                <LoadingBlock v-if="status === 'loading'" :lines="6" />

                <ErrorBlock
                    v-else-if="status === 'missing'"
                    title="This page is not available yet."
                    message="Please come back later or contact us if you need this information now."
                    :retryable="false"
                />

                <ErrorBlock v-else-if="status === 'error'" @retry="load" />

                <!-- Content is sanitised on save by the server (App\Support\SafeHtml). -->
                <div v-else :class="cmsContentClass" v-html="page.content"></div>

                <slot />
            </div>
        </div>
    </article>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import CmsService from '@/services/cms.js';
import ErrorBlock from './ErrorBlock.vue';
import LoadingBlock from './LoadingBlock.vue';
import { cmsContentClass } from './cmsContentClass.js';

/** A CMS page by slug (GET /api/v1/pages/{slug}): title as the page's h1, HTML content below. */
const props = defineProps({
    slug: { type: String, required: true },
    fallbackTitle: { type: String, default: '' },
});

const page = ref(null);
const status = ref('loading');
let requestId = 0;

const heading = computed(() => page.value?.title || props.fallbackTitle);

const updatedAt = computed(() => {
    if (!page.value?.updated_at) {
        return '';
    }

    const date = new Date(page.value.updated_at);

    return Number.isNaN(date.getTime())
        ? ''
        : date.toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' });
});

async function load() {
    const currentRequest = ++requestId;
    status.value = 'loading';
    page.value = null;

    try {
        const response = await CmsService.page(props.slug);

        if (currentRequest !== requestId) {
            return;
        }

        page.value = response.data?.data ?? null;
        status.value = page.value ? 'ready' : 'missing';
    } catch (error) {
        if (currentRequest !== requestId) {
            return;
        }

        status.value = error.response?.status === 404 ? 'missing' : 'error';
    }
}

watch(() => props.slug, load, { immediate: true });
</script>
