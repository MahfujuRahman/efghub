<template>
    <div :class="colClass">
        <div class="mb-4">
            <label v-if="title" :for="elementId" class="mb-1.5 block text-sm font-medium text-heading">
                <slot name="title">{{ title }}</slot>
                <span v-if="req" class="text-danger" aria-hidden="true"> *</span>
            </label>

            <textarea
                :id="elementId"
                :name="field"
                :value="modelValue"
                :rows="rows"
                :maxlength="maxlength"
                :placeholder="placeholder || undefined"
                :disabled="disabled"
                :required="req"
                :aria-invalid="hasError ? 'true' : 'false'"
                :aria-describedby="hasError ? errorId : undefined"
                :class="textareaClass"
                @input="$emit('update:modelValue', $event.target.value)"
            ></textarea>

            <FieldError v-if="hasError" :id="errorId" :message="errorMessage" />
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import FieldError from '@/components/Error.vue';
import { useValidationStore } from '@/stores/validationStore.js';

/** Multi-line counterpart of Input.vue: same props, errors read from the validation store. */
const props = defineProps({
    modelValue: { type: String, default: '' },
    title: { type: String, default: '' },
    inputId: { type: String, default: null },
    field: { type: String, default: '' },
    col: { type: String, default: '' },
    rows: { type: Number, default: 5 },
    maxlength: { type: Number, default: null },
    req: { type: Boolean, default: false },
    placeholder: { type: String, default: '' },
    disabled: { type: Boolean, default: false },
});

defineEmits(['update:modelValue']);

const validationStore = useValidationStore();

const elementId = computed(() => props.inputId || props.field.replaceAll('.', '-') || undefined);
const errorId = computed(() => `${elementId.value ?? 'field'}-error`);

const hasError = computed(() => validationStore.hasError(props.field));
const errorMessage = computed(() => validationStore.getErrors(props.field) ?? '');

const colClass = computed(() => props.col || 'w-full');

const textareaClass = computed(() => [
    'block w-full rounded-sm border bg-field px-3 py-2 text-sm text-body placeholder:text-faint',
    'focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:opacity-60',
    hasError.value
        ? 'border-danger focus:border-danger focus:ring-danger/30'
        : 'border-line-strong focus:border-accent focus:ring-accent/30',
]);
</script>
