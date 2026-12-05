<template>
    <div :class="col || 'w-full'">
        <div class="mb-4">
            <label v-if="title" :for="elementId" class="mb-1.5 block text-sm font-medium text-heading">
                {{ title }}<span v-if="req" class="text-danger" aria-hidden="true"> *</span>
            </label>

            <select
                :id="elementId"
                :name="fieldName"
                :value="modelValue ?? ''"
                :required="req"
                :disabled="disabled"
                :autocomplete="autocomplete"
                :aria-invalid="hasError ? 'true' : 'false'"
                :aria-describedby="hasError ? errorId : undefined"
                :class="[fieldClass(hasError), 'select-field']"
                @change="$emit('update:modelValue', $event.target.value)"
            >
                <option value="" disabled>{{ placeholder }}</option>
                <option v-for="option in options" :key="option.value" :value="option.value">{{ option.label }}</option>
            </select>

            <p v-if="hint && !hasError" class="mt-1 text-xs text-muted">{{ hint }}</p>
            <Error v-if="hasError" :id="errorId" :message="errorMessage" />
        </div>
    </div>
</template>

<script setup>
import { fieldClass, useFieldError } from '@/composables/useFieldError.js';

/** A native select with the site's field style and the API's 422 message under it. */
const props = defineProps({
    modelValue: { type: [String, Number], default: '' },
    options: { type: Array, required: true },
    title: { type: String, default: '' },
    field: { type: String, default: '' },
    inputId: { type: String, default: null },
    placeholder: { type: String, default: 'Please choose' },
    hint: { type: String, default: '' },
    col: { type: String, default: '' },
    req: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    autocomplete: { type: String, default: null },
});

defineEmits(['update:modelValue']);

const { fieldName, elementId, errorId, hasError, errorMessage } = useFieldError(
    () => props.field,
    () => props.inputId,
);
</script>
