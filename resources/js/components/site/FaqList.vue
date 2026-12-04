<template>
    <ul class="border-t border-line-strong">
        <li v-for="faq in faqs" :key="faq.id" class="border-b border-line">
            <details class="group">
                <summary
                    class="flex cursor-pointer list-none items-start justify-between gap-6 py-5 text-base text-heading hover:text-accent focus:outline-none focus-visible:ring-2 focus-visible:ring-accent [&::-webkit-details-marker]:hidden"
                >
                    <span>{{ faq.question }}</span>
                    <SiteIcon name="chevron-down" size="h-5 w-5" class="mt-0.5 text-faint transition-transform group-open:rotate-180" />
                </summary>

                <!-- Answer HTML is sanitised on save by the server (App\Support\SafeHtml). -->
                <div :class="[cmsContentClass, 'pr-10 pb-6']" v-html="faq.answer"></div>
            </details>
        </li>
    </ul>
</template>

<script setup>
import SiteIcon from './SiteIcon.vue';
import { cmsContentClass } from './cmsContentClass.js';

/** FAQ accordion built on native <details>: keyboard and screen-reader support for free. */
defineProps({
    faqs: { type: Array, default: () => [] },
});
</script>
