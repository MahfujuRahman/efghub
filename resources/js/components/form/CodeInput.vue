<template>
    <div class="mb-4">
        <p :id="`${inputId}-label`" class="mb-2 text-sm font-medium text-heading">{{ title }}</p>

        <div class="flex gap-2 sm:gap-3" role="group" :aria-labelledby="`${inputId}-label`" :aria-describedby="hasError ? errorId : undefined">
            <input
                v-for="(digit, index) in digits"
                :id="index === 0 ? inputId : undefined"
                :key="index"
                :ref="(element) => (boxes[index] = element)"
                :value="digit"
                type="text"
                inputmode="numeric"
                pattern="[0-9]*"
                :autocomplete="index === 0 ? 'one-time-code' : 'off'"
                :aria-label="`Digit ${index + 1} of ${length}`"
                :aria-invalid="hasError ? 'true' : 'false'"
                :class="[
                    'h-13 w-11 min-w-0 rounded-sm border bg-field text-center text-xl font-medium text-heading tabular-nums caret-accent sm:h-14 sm:w-12',
                    'transition-colors focus:outline-none focus:ring-2',
                    hasError
                        ? 'border-danger focus:border-danger focus:ring-danger/30'
                        : digit
                          ? 'border-heading/60 focus:border-accent focus:ring-accent/30'
                          : 'border-line-strong focus:border-accent focus:ring-accent/30',
                ]"
                @input="onInput(index, $event)"
                @keydown="onKeydown(index, $event)"
                @paste.prevent="onPaste(index, $event)"
                @focus="onFocus(index, $event)"
            />
        </div>

        <FieldError v-if="hasError" :id="errorId" :message="errorMessage" />
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import FieldError from '@/components/Error.vue';
import { useValidationStore } from '@/stores/validationStore.js';

/**
 * A one-time code as one box per digit: typing moves to the next box, Backspace to the
 * previous one, and a pasted or auto-filled code fills every box. Emits "complete" once
 * all digits are in.
 *
 * The code is kept here as well as in v-model: the page's copy only arrives on the next
 * render, and moving to the next box must already see the digit just typed.
 */
const props = defineProps({
    modelValue: { type: String, default: '' },
    inputId: { type: String, required: true },
    field: { type: String, default: 'code' },
    title: { type: String, default: 'Code' },
    length: { type: Number, default: 6 },
    autofocus: { type: Boolean, default: true },
});

const emit = defineEmits(['update:modelValue', 'complete']);
const validationStore = useValidationStore();
const boxes = ref([]);
const code = ref(props.modelValue);

const digits = computed(() => Array.from({ length: props.length }, (_, index) => code.value[index] ?? ''));
const errorId = computed(() => `${props.inputId}-error`);
const hasError = computed(() => validationStore.hasError(props.field));
const errorMessage = computed(() => validationStore.getErrors(props.field) ?? '');

function update(value) {
    // A new try: the message about the last code no longer applies.
    if (hasError.value) {
        delete validationStore.errors[props.field];
    }

    code.value = value.replace(/\D/g, '').slice(0, props.length);
    emit('update:modelValue', code.value);

    if (code.value.length === props.length) {
        emit('complete', code.value);
    }

    return code.value;
}

function focusBox(index) {
    boxes.value[Math.max(0, Math.min(index, props.length - 1))]?.focus();
}

/** Boxes fill from the left: a click on a later box goes to the first empty one. */
function onFocus(index, event) {
    if (index > code.value.length) {
        focusBox(code.value.length);

        return;
    }

    event.target.select();
}

/**
 * One box takes one digit (a digit typed over another replaces it); a whole code, as
 * filled in by the phone from the email, fills every box.
 */
function onInput(index, event) {
    const raw = event.target.value.replace(/\D/g, '');
    const isCode = raw.length > 2 || (raw.length === 2 && !digits.value[index]);

    if (isCode) {
        focusBox(update(code.value.slice(0, index) + raw).length);

        return;
    }

    const typed = raw.slice(-1);
    const next = digits.value.slice();
    next[index] = typed;
    event.target.value = typed;
    update(next.join(''));

    if (typed) {
        focusBox(index + 1);
    }
}

function onKeydown(index, event) {
    if (event.key === 'Backspace' && !digits.value[index] && index > 0) {
        event.preventDefault();
        const next = digits.value.slice();
        next[index - 1] = '';
        update(next.join(''));
        focusBox(index - 1);
    } else if (event.key === 'ArrowLeft') {
        event.preventDefault();
        focusBox(index - 1);
    } else if (event.key === 'ArrowRight') {
        event.preventDefault();
        focusBox(index + 1);
    }
}

function onPaste(index, event) {
    const pasted = (event.clipboardData?.getData('text') ?? '').replace(/\D/g, '');

    if (pasted) {
        focusBox(update(code.value.slice(0, index) + pasted).length);
    }
}

/** A change from the page: cleared after a wrong code, so start again in the first box. */
watch(
    () => props.modelValue,
    (value) => {
        if (value === code.value) {
            return;
        }

        code.value = value;

        if (value === '') {
            focusBox(0);
        }
    },
);

onMounted(() => {
    if (props.autofocus) {
        focusBox(code.value.length);
    }
});
</script>
