<template>
    <div :class="colClass">
        <div class="mb-4">
            <label v-if="title" :for="inputId" class="mb-1.5 block text-sm font-medium text-heading">
                <slot name="title">{{ toTitleCase(title) }}</slot>
                <span v-if="req" class="text-danger" aria-hidden="true"> *</span>
            </label>

            <div class="relative flex items-center">
                <input
                    :id="inputId"
                    ref="datepicker"
                    :name="field"
                    type="text"
                    autocomplete="off"
                    inputmode="none"
                    :value="modelValue"
                    :placeholder="placeholder"
                    :readonly="readonly"
                    :disabled="disabled"
                    :required="req"
                    :aria-invalid="hasError ? 'true' : 'false'"
                    :aria-describedby="hasError ? errorId : undefined"
                    :class="inputClass"
                    @change="$emit('update:modelValue', $event.target.value)"
                />
                <span class="pointer-events-none absolute top-1/2 right-3 -translate-y-1/2 text-faint">
                    <SiteIcon name="calendar" size="h-5 w-5" />
                </span>
            </div>

            <FieldError v-if="hasError" :id="errorId" :message="errorMessage" />
        </div>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import FieldError from '@/components/Error.vue';
import SiteIcon from '@/components/site/SiteIcon.vue';
import { useValidationStore } from '@/stores/validationStore.js';

// jQuery UI date picker, as in social-cart-app (jQuery UI 1.13.2 on a global jQuery).
import '@/assets/admin/public/datepicker/jquery.js';
import '@/assets/admin/public/datepicker/jquery-ui.css';
import '@/assets/admin/public/datepicker/jquery-ui.js';

/**
 * social-cart-app's DatePicker. The date is kept as yyyy-mm-dd, the format the API
 * rules and the review page use; a date typed by hand is kept as well.
 */
const props = defineProps({
    modelValue: { type: String, default: '' },
    inputId: { type: String, default: null },
    title: { type: String, default: '' },
    field: { type: String, required: true },
    col: { type: String, default: '' },
    req: { type: Boolean, default: false },
    disabled: { type: Boolean, default: false },
    readonly: { type: Boolean, default: false },
    dateFormat: { type: String, default: 'yy-mm-dd' },
    changeMonth: { type: Boolean, default: true },
    changeYear: { type: Boolean, default: true },
    yearRange: { type: String, default: '-100:+5' },
    placeholder: { type: String, default: 'yyyy-mm-dd' },
    disableFutureDates: { type: Boolean, default: false },
    disablePastDates: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue']);
const validationStore = useValidationStore();
const datepicker = ref(null);
let $picker = null;

/** Uses the full dotted field name if the API reported it, otherwise its last segment. */
const normalizedField = computed(() => {
    const shortKey = props.field.split('.').pop();

    if (validationStore.hasError(props.field)) {
        return props.field;
    }

    return validationStore.hasError(shortKey) ? shortKey : props.field;
});

const inputId = computed(() => props.inputId || `date-${props.field.replaceAll('.', '-')}`);
const errorId = computed(() => `${inputId.value}-error`);
const errorMessage = computed(() => validationStore.getErrors(normalizedField.value) ?? '');
const hasError = computed(() => validationStore.hasError(normalizedField.value));

const colClass = computed(() => props.col || 'w-full');

const inputClass = computed(() => [
    'block w-full cursor-pointer rounded-sm border bg-field py-2 pr-10 pl-3 text-sm text-body placeholder:text-faint',
    'focus:outline-none focus:ring-2 disabled:cursor-not-allowed disabled:opacity-60',
    hasError.value ? 'border-danger focus:border-danger focus:ring-danger/30' : 'border-line-strong focus:border-accent focus:ring-accent/30',
]);

onMounted(() => {
    if (!datepicker.value) {
        return;
    }

    $picker = window.jQuery(datepicker.value).datepicker({
        showOn: 'focus',
        dateFormat: props.dateFormat,
        changeMonth: props.changeMonth,
        changeYear: props.changeYear,
        yearRange: props.yearRange,
        onSelect: (date) => emit('update:modelValue', date),
        minDate: props.disablePastDates ? 0 : null,
        maxDate: props.disableFutureDates ? 0 : null,
    });
});

onBeforeUnmount(() => {
    if ($picker) {
        $picker.datepicker('destroy');
        $picker = null;
    }
});

/** A field key ("date_of_birth") becomes "Date Of Birth"; a written label stays as it is. */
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
