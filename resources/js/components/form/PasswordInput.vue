<template>
    <div :class="col || 'w-full'">
        <div class="mb-4">
            <label :for="elementId" class="mb-1.5 block text-sm font-medium text-heading">
                {{ title }}<span v-if="req" class="text-danger" aria-hidden="true"> *</span>
            </label>

            <div class="relative">
                <input
                    :id="elementId"
                    :type="visible ? 'text' : 'password'"
                    :name="fieldName"
                    :value="modelValue"
                    :required="req"
                    :autocomplete="autocomplete"
                    :aria-invalid="hasError ? 'true' : 'false'"
                    :aria-describedby="[hint ? `${elementId}-hint` : '', hasError ? errorId : ''].join(' ').trim() || undefined"
                    :class="[fieldClass(hasError), 'pr-11']"
                    @input="$emit('update:modelValue', $event.target.value)"
                />
                <button
                    type="button"
                    class="absolute inset-y-0 right-0 flex w-10 cursor-pointer items-center justify-center text-muted hover:text-heading focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    :aria-label="visible ? 'Hide password' : 'Show password'"
                    :aria-pressed="visible ? 'true' : 'false'"
                    @click="visible = !visible"
                >
                    <SiteIcon :name="visible ? 'eye-slash' : 'eye'" size="h-5 w-5" />
                </button>
            </div>

            <p v-if="hint" :id="`${elementId}-hint`" class="mt-1 text-xs text-muted">{{ hint }}</p>
            <Error v-if="hasError" :id="errorId" :message="errorMessage" />
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import SiteIcon from '@/components/site/SiteIcon.vue';
import { fieldClass, useFieldError } from '@/composables/useFieldError.js';

const props = defineProps({
    modelValue: { type: String, default: '' },
    title: { type: String, default: 'Password' },
    field: { type: String, default: 'password' },
    inputId: { type: String, default: null },
    hint: { type: String, default: '' },
    col: { type: String, default: '' },
    req: { type: Boolean, default: false },
    autocomplete: { type: String, default: 'current-password' },
});

defineEmits(['update:modelValue']);

const visible = ref(false);

const { fieldName, elementId, errorId, hasError, errorMessage } = useFieldError(
    () => props.field,
    () => props.inputId,
);
</script>
