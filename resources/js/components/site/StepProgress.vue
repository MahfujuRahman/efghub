<template>
    <div>
        <p class="text-sm">
            <span class="font-medium text-heading">Step {{ current }} of {{ steps.length }}</span>
            <span class="text-muted"> · {{ steps[current - 1] }}</span>
        </p>

        <ol class="mt-3 grid gap-1.5" :style="{ gridTemplateColumns: `repeat(${steps.length}, minmax(0, 1fr))` }" :aria-label="label">
            <li v-for="(step, index) in steps" :key="step" :aria-current="index + 1 === current ? 'step' : undefined">
                <span class="block h-1 rounded-full transition-colors duration-300" :class="index + 1 <= current ? 'bg-accent' : 'bg-line'" aria-hidden="true"></span>
                <span class="mt-2 hidden items-center gap-1 text-xs sm:flex" aria-hidden="true" :class="index + 1 === current ? 'font-medium text-heading' : 'text-muted'">
                    <SiteIcon v-if="index + 1 < current" name="check" size="h-3.5 w-3.5" class="text-accent" />
                    {{ step }}
                </span>
                <span class="sr-only">{{ step }} {{ statusText(index + 1) }}</span>
            </li>
        </ol>
    </div>
</template>

<script setup>
import SiteIcon from '@/components/site/SiteIcon.vue';

/** A slim segmented progress bar for short multi-step forms, with the step names under it. */
const props = defineProps({
    steps: { type: Array, required: true },
    current: { type: Number, required: true },
    label: { type: String, default: 'Progress' },
});

function statusText(stepNumber) {
    if (stepNumber < props.current) {
        return '(completed)';
    }

    return stepNumber === props.current ? '(current step)' : '';
}
</script>
