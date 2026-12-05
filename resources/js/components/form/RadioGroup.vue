<template>
    <fieldset :class="col || 'w-full'" :aria-describedby="hasError ? errorId : undefined">
        <div class="mb-4">
            <legend v-if="title" class="mb-1.5 block text-sm font-medium text-heading">
                {{ title }}<span v-if="req" class="text-danger" aria-hidden="true"> *</span>
            </legend>

            <div :class="inline ? 'flex flex-wrap gap-3' : 'grid gap-2'">
                <label
                    v-for="option in options"
                    :key="String(option.value)"
                    :class="[
                        'flex cursor-pointer items-center gap-3 border px-4 py-3 text-sm transition-colors',
                        modelValue === option.value ? 'border-accent bg-accent/5 text-heading' : 'border-line-strong text-body hover:bg-hover',
                        hasError ? 'border-danger' : '',
                    ]"
                >
                    <input
                        type="radio"
                        :name="name"
                        :value="option.value"
                        :checked="modelValue === option.value"
                        class="h-4 w-4 shrink-0 accent-accent"
                        @change="$emit('update:modelValue', option.value)"
                    />
                    {{ option.label }}
                </label>
            </div>

            <Error v-if="hasError" :id="errorId" :message="errorMessage" />
        </div>
    </fieldset>
</template>

<script setup>
import { computed } from 'vue';
import { useFieldError } from '@/composables/useFieldError.js';

/** Bordered radio rows: the whole row is the click target (good on phones). */
const props = defineProps({
    modelValue: { type: [String, Boolean, Number], default: null },
    options: { type: Array, required: true },
    title: { type: String, default: '' },
    field: { type: String, default: '' },
    col: { type: String, default: '' },
    req: { type: Boolean, default: false },
    inline: { type: Boolean, default: false },
});

defineEmits(['update:modelValue']);

const { fieldName, errorId, hasError, errorMessage } = useFieldError(() => props.field);
const name = computed(() => fieldName.value || `radio-${Math.random().toString(36).slice(2)}`);
</script>
