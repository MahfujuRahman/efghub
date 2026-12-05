<template>
    <div :class="col || 'w-full'">
        <div ref="root" class="relative mb-4">
            <label v-if="title" :id="`${elementId}-label`" :for="elementId" class="mb-1.5 block text-sm font-medium text-heading">
                {{ title }}<span v-if="req" class="text-danger" aria-hidden="true"> *</span>
            </label>

            <input
                :id="elementId"
                ref="input"
                :value="open ? query : selectedName"
                type="text"
                role="combobox"
                autocomplete="off"
                :name="fieldName"
                :placeholder="open && selectedName ? selectedName : placeholder"
                :aria-expanded="open ? 'true' : 'false'"
                :aria-controls="`${elementId}-list`"
                :aria-activedescendant="open && filtered[active] ? `${elementId}-${filtered[active].code}` : undefined"
                :aria-invalid="hasError ? 'true' : 'false'"
                :aria-describedby="hasError ? errorId : undefined"
                :class="[fieldClass(hasError), 'select-field']"
                @focus="openList"
                @click="openList"
                @input="onInput"
                @keydown.down.prevent="move(1)"
                @keydown.up.prevent="move(-1)"
                @keydown.enter.prevent="choose(filtered[active])"
                @keydown.esc="close"
                @keydown.tab="close"
            />

            <ul
                v-show="open"
                :id="`${elementId}-list`"
                role="listbox"
                :aria-labelledby="`${elementId}-label`"
                class="absolute z-30 mt-1 max-h-64 w-full overflow-y-auto border border-line-strong bg-card py-1 shadow-lg"
            >
                <li
                    v-for="(country, index) in filtered"
                    :id="`${elementId}-${country.code}`"
                    :key="country.code"
                    role="option"
                    :aria-selected="country.code === modelValue ? 'true' : 'false'"
                    :class="[
                        'flex cursor-pointer items-center justify-between px-3 py-2 text-sm',
                        index === active ? 'bg-chip text-heading' : 'text-body',
                        index === pinned.length - 1 && !query ? 'border-b border-line' : '',
                    ]"
                    @mousedown.prevent="choose(country)"
                    @mousemove="active = index"
                >
                    {{ country.name }}
                    <SiteIcon v-if="country.code === modelValue" name="check" size="h-4 w-4" class="text-accent" />
                </li>
                <li v-if="filtered.length === 0" class="px-3 py-2 text-sm text-muted">No country found</li>
            </ul>

            <p v-if="hint && !hasError" class="mt-1 text-xs text-muted">{{ hint }}</p>
            <Error v-if="hasError" :id="errorId" :message="errorMessage" />
        </div>
    </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import SiteIcon from '@/components/site/SiteIcon.vue';
import { countries, countryName } from '@/views/application/countries.js';
import { fieldClass, useFieldError } from '@/composables/useFieldError.js';

/**
 * Searchable country list (combobox). Type to filter; arrows and Enter choose.
 * `pinned` codes (for example the country already given) are listed first.
 */
const props = defineProps({
    modelValue: { type: String, default: '' },
    title: { type: String, default: '' },
    field: { type: String, default: '' },
    inputId: { type: String, default: null },
    placeholder: { type: String, default: 'Search for a country' },
    hint: { type: String, default: '' },
    col: { type: String, default: '' },
    req: { type: Boolean, default: false },
    pinned: { type: Array, default: () => [] },
});

const emit = defineEmits(['update:modelValue']);

const { fieldName, elementId, errorId, hasError, errorMessage } = useFieldError(
    () => props.field,
    () => props.inputId,
);

const root = ref(null);
const input = ref(null);
const query = ref('');
const open = ref(false);
const active = ref(0);

const selectedName = computed(() => (props.modelValue ? countryName(props.modelValue) : ''));

const pinnedCountries = computed(() => props.pinned.map((code) => countries.find((country) => country.code === code)).filter(Boolean));
const pinned = computed(() => pinnedCountries.value);

const filtered = computed(() => {
    const term = query.value.trim().toLowerCase();

    if (!term) {
        const pinnedCodes = pinned.value.map((country) => country.code);

        return [...pinned.value, ...countries.filter((country) => !pinnedCodes.includes(country.code))];
    }

    return countries.filter((country) => country.name.toLowerCase().includes(term) || country.code.toLowerCase() === term);
});

function openList() {
    open.value = true;
    active.value = Math.max(0, filtered.value.findIndex((country) => country.code === props.modelValue));
}

function close() {
    open.value = false;
    query.value = '';
}

function onInput(event) {
    query.value = event.target.value;
    open.value = true;
    active.value = 0;
}

function move(step) {
    if (!open.value) {
        openList();

        return;
    }

    active.value = Math.min(Math.max(active.value + step, 0), filtered.value.length - 1);
    document.getElementById(`${elementId.value}-${filtered.value[active.value]?.code}`)?.scrollIntoView({ block: 'nearest' });
}

function choose(country) {
    if (!country) {
        return;
    }

    emit('update:modelValue', country.code);
    close();
}

function onOutside(event) {
    if (root.value && !root.value.contains(event.target)) {
        close();
    }
}

onMounted(() => document.addEventListener('mousedown', onOutside));
onBeforeUnmount(() => document.removeEventListener('mousedown', onOutside));
</script>
