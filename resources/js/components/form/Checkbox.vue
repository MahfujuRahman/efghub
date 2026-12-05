<template>
    <div :class="col || 'w-full'">
        <div class="mb-4">
            <label :for="elementId" class="flex cursor-pointer items-start gap-3 text-sm text-body">
                <input
                    :id="elementId"
                    type="checkbox"
                    :name="fieldName"
                    :checked="modelValue"
                    :aria-invalid="hasError ? 'true' : 'false'"
                    :aria-describedby="hasError ? errorId : undefined"
                    class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer rounded-sm border-line-strong accent-accent"
                    @change="$emit('update:modelValue', $event.target.checked)"
                />
                <span><slot /></span>
            </label>
            <Error v-if="hasError" :id="errorId" :message="errorMessage" />
        </div>
    </div>
</template>

<script setup>
import { useFieldError } from '@/composables/useFieldError.js';

const props = defineProps({
    modelValue: { type: Boolean, default: false },
    field: { type: String, default: '' },
    inputId: { type: String, default: null },
    col: { type: String, default: '' },
});

defineEmits(['update:modelValue']);

const { fieldName, elementId, errorId, hasError, errorMessage } = useFieldError(
    () => props.field,
    () => props.inputId,
);
</script>
