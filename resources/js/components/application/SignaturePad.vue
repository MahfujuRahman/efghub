<template>
    <div>
        <div :class="['relative border bg-white', hasError ? 'border-danger' : 'border-line-strong']">
            <canvas
                ref="canvas"
                class="block h-44 w-full cursor-crosshair touch-none"
                role="img"
                aria-label="Signature area: draw your signature with your finger, a pen or the mouse"
                @pointerdown="startStroke"
                @pointermove="drawStroke"
                @pointerup="endStroke"
                @pointerleave="endStroke"
                @pointercancel="endStroke"
            ></canvas>
            <span class="pointer-events-none absolute right-4 bottom-10 left-4 border-b border-dashed border-line-strong" aria-hidden="true"></span>
            <span v-if="empty" class="pointer-events-none absolute inset-0 flex items-center justify-center text-sm text-faint">Sign here</span>
        </div>
        <div class="mt-2 flex items-center justify-between">
            <p class="text-xs text-muted">Use your finger, a pen or the mouse.</p>
            <button type="button" class="cursor-pointer text-sm font-medium text-accent hover:underline disabled:opacity-50" :disabled="empty" @click="clear">
                Clear
            </button>
        </div>
    </div>
</template>

<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';

/** Drawn signature on a canvas. Emits a PNG data URL, or '' when cleared. */
defineProps({
    hasError: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue']);

const canvas = ref(null);
const empty = ref(true);
let context = null;
let drawing = false;

function setupCanvas() {
    const element = canvas.value;
    const ratio = window.devicePixelRatio || 1;
    const { width, height } = element.getBoundingClientRect();

    element.width = Math.round(width * ratio);
    element.height = Math.round(height * ratio);
    context = element.getContext('2d');
    context.scale(ratio, ratio);
    context.lineWidth = 2.2;
    context.lineCap = 'round';
    context.lineJoin = 'round';
    context.strokeStyle = '#0b2545';
}

function point(event) {
    const rect = canvas.value.getBoundingClientRect();

    return { x: event.clientX - rect.left, y: event.clientY - rect.top };
}

function startStroke(event) {
    drawing = true;
    canvas.value.setPointerCapture?.(event.pointerId);
    const { x, y } = point(event);
    context.beginPath();
    context.moveTo(x, y);
    context.lineTo(x + 0.1, y + 0.1);
    context.stroke();
}

function drawStroke(event) {
    if (!drawing) {
        return;
    }

    const { x, y } = point(event);
    context.lineTo(x, y);
    context.stroke();
}

function endStroke() {
    if (!drawing) {
        return;
    }

    drawing = false;
    empty.value = false;
    emit('update:modelValue', canvas.value.toDataURL('image/png'));
}

function clear() {
    context.clearRect(0, 0, canvas.value.width, canvas.value.height);
    empty.value = true;
    emit('update:modelValue', '');
}

/** A resize clears the drawing (the canvas size changes), so ask for it again. */
function onResize() {
    setupCanvas();
    empty.value = true;
    emit('update:modelValue', '');
}

onMounted(() => {
    setupCanvas();
    window.addEventListener('resize', onResize);
});

onBeforeUnmount(() => window.removeEventListener('resize', onResize));
</script>
