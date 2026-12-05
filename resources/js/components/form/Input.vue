<template>
    <div :class="colClass">
        <div class="mb-4">
            <label v-if="title" :for="elementId" class="mb-1.5 block text-sm font-medium text-heading">
                <slot name="title">{{ toTitleCase(title) }}</slot>
                <span v-if="req" class="text-danger" aria-hidden="true"> *</span>
            </label>

            <input
                :id="elementId"
                :type="type"
                :name="fieldName"
                :value="modelValue"
                :placeholder="placeholderText"
                :disabled="disabled"
                :readonly="readonly"
                :required="req"
                :autocomplete="autocomplete"
                :inputmode="inputmode"
                :maxlength="maxlength"
                :aria-invalid="hasError ? 'true' : 'false'"
                :aria-describedby="hasError ? errorId : undefined"
                :class="inputClass"
                @input="$emit('update:modelValue', $event.target.value)"
                @blur="$emit('customBlur')"
            />

            <FieldError v-if="hasError" :id="errorId" :message="errorMessage" />
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import FieldError from '@/components/Error.vue';
import { useValidationStore } from '@/stores/validationStore.js';

const props = defineProps({
    modelValue: { type: [String, Number], default: '' },
    title: { type: String, default: '' },
    inputId: { type: String, default: null },
    field: { type: String, default: '' },
    type: { type: String, default: 'text' },
    col: { type: String, default: '' },
    req: { type: Boolean, default: false },
    placeholder: { type: String, default: '' },
    disabled: { type: Boolean, default: false },
    readonly: { type: Boolean, default: false },
    autocomplete: { type: String, default: null },
    inputmode: { type: String, default: null },
    maxlength: { type: [String, Number], default: null },
});

defineEmits(['update:modelValue', 'customBlur']);

const validationStore = useValidationStore();

/** Uses the full dotted field name if the API reported it, otherwise its last segment. */
const fieldName = computed(() => {
    if (!props.field) {
        return '';
    }

    const shortKey = props.field.split('.').pop();

    if (validationStore.hasError(props.field)) {
        return props.field;
    }

    return validationStore.hasError(shortKey) ? shortKey : props.field;
});

/** One id for both the label's "for" and the input's "id". */
const elementId = computed(() => props.inputId || fieldName.value.replaceAll('.', '-') || undefined);
const errorId = computed(() => `${elementId.value ?? 'field'}-error`);

const hasError = computed(() => validationStore.hasError(fieldName.value));
const errorMessage = computed(() => validationStore.getErrors(fieldName.value) ?? '');

const colClass = computed(() => props.col || 'w-full');

const placeholderText = computed(() => props.placeholder || undefined);

const inputClass = computed(() => [
    'block w-full rounded-sm border bg-field px-3 py-2 text-sm text-body placeholder:text-faint',
    'focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:opacity-60',
    hasError.value
        ? 'border-danger focus:border-danger focus:ring-danger/30'
        : 'border-line-strong focus:border-accent focus:ring-accent/30',
]);

/** A field key ("full_name") becomes "Full Name"; a written label ("Date of birth") stays as it is. */
const toTitleCase = (text) => {
    if (!text) {
        return '';
    }

    if (text.includes(' ')) {
        return text;
    }

    return text
        .replace(/_/g, ' ')
        .replace(/([a-z])([A-Z])/g, '$1 $2')
        .replace(/\w\S*/g, (word) => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase());
};
</script>
