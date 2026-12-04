<template>
    <div>
        <header class="border-b border-line bg-section">
            <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
                <div class="relative pl-5">
                    <span class="absolute top-1 left-0 h-10 w-1 bg-accent" aria-hidden="true"></span>
                    <h1 class="text-3xl leading-tight font-light tracking-tight text-heading sm:text-5xl">Frequently asked questions</h1>
                </div>

                <nav v-if="groups.length > 1" aria-label="FAQ topics" class="mt-8">
                    <ul class="flex flex-wrap gap-2">
                        <li v-for="group in groups" :key="group.key">
                            <a
                                :href="`#faq-${group.key}`"
                                class="inline-flex border border-line-strong bg-card px-4 py-2 text-sm text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                            >
                                {{ group.label }}
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </header>

        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
            <div class="max-w-3xl">
                <LoadingBlock v-if="status === 'loading'" :lines="6" />

                <ErrorBlock v-else-if="status === 'error'" @retry="load" />

                <p v-else-if="groups.length === 0" class="text-base text-muted">
                    There are no questions here yet.
                    <RouterLink :to="{ name: 'contact' }" class="text-accent underline underline-offset-2 hover:text-accent-hover">
                        Contact us
                    </RouterLink>
                    if you need help.
                </p>

                <template v-else>
                    <section
                        v-for="group in groups"
                        :id="`faq-${group.key}`"
                        :key="group.key"
                        :aria-labelledby="`faq-${group.key}-heading`"
                        class="scroll-mt-6 not-first:mt-14"
                    >
                        <h2 :id="`faq-${group.key}-heading`" class="mb-4 text-2xl font-light tracking-tight text-heading">
                            {{ group.label }}
                        </h2>
                        <FaqList :faqs="group.faqs" />
                    </section>
                </template>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { RouterLink } from 'vue-router';
import CmsService from '@/services/cms.js';
import ErrorBlock from '@/components/site/ErrorBlock.vue';
import FaqList from '@/components/site/FaqList.vue';
import LoadingBlock from '@/components/site/LoadingBlock.vue';

/** Category order and labels on the page (docs/api/cms.md categories). */
const categories = [
    { key: 'individual', label: 'Individual clients' },
    { key: 'corporate', label: 'Corporate clients' },
    { key: 'security', label: 'Security' },
    { key: 'deposits', label: 'Deposits' },
];

const faqs = ref([]);
const status = ref('loading');

/** All active FAQs in one request, grouped by category in the order above; unknown categories go last. */
const groups = computed(() => {
    const known = categories
        .map((category) => ({ ...category, faqs: faqs.value.filter((faq) => faq.category === category.key) }))
        .filter((group) => group.faqs.length > 0);

    const knownKeys = categories.map((category) => category.key);
    const others = faqs.value.filter((faq) => !knownKeys.includes(faq.category));

    return others.length ? [...known, { key: 'other', label: 'Other questions', faqs: others }] : known;
});

async function load() {
    status.value = 'loading';

    try {
        const response = await CmsService.faqs();
        const data = response.data?.data;
        faqs.value = Array.isArray(data) ? data : [];
        status.value = 'ready';
    } catch {
        status.value = 'error';
    }
}

onMounted(load);
</script>
