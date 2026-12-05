import { computed } from 'vue';
import { useValidationStore } from '@/stores/validationStore.js';

/**
 * The 422 message for one field, the same way <Input> finds it: the full dotted name
 * first, then its last part.
 */
export function useFieldError(field, inputId) {
    const validationStore = useValidationStore();

    const fieldName = computed(() => {
        const name = typeof field === 'function' ? field() : field;

        if (!name || validationStore.hasError(name)) {
            return name || '';
        }

        const shortKey = name.split('.').pop();

        return validationStore.hasError(shortKey) ? shortKey : name;
    });

    const elementId = computed(() => (typeof inputId === 'function' ? inputId() : inputId) || fieldName.value.replaceAll('.', '-') || undefined);
    const errorId = computed(() => `${elementId.value ?? 'field'}-error`);
    const hasError = computed(() => validationStore.hasError(fieldName.value));
    const errorMessage = computed(() => validationStore.getErrors(fieldName.value) ?? '');

    return { fieldName, elementId, errorId, hasError, errorMessage };
}

export const fieldClass = (hasError) => [
    'block w-full rounded-sm border bg-field px-3 py-2 text-sm text-body placeholder:text-faint',
    'focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:opacity-60',
    hasError ? 'border-danger focus:border-danger focus:ring-danger/30' : 'border-line-strong focus:border-accent focus:ring-accent/30',
];
