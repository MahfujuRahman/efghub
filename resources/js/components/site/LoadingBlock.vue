<template>
    <div role="status" aria-live="polite" class="space-y-3">
        <span class="sr-only">{{ label }}</span>
        <div
            v-for="line in lines"
            :key="line"
            :class="lineClass(line)"
            class="bg-chip motion-safe:animate-pulse"
            aria-hidden="true"
        ></div>
    </div>
</template>

<script setup>
const props = defineProps({
    lines: { type: Number, default: 4 },
    label: { type: String, default: 'Loading…' },
});

/** First line reads as a heading, the last one is short like the end of a paragraph. */
const lineClass = (line) => {
    if (line === 1) {
        return 'h-7 w-2/3';
    }

    return line === props.lines ? 'h-4 w-1/2' : 'h-4 w-full';
};
</script>
