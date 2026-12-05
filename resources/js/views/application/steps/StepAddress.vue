<template>
    <StepCard :intro="isCorporate ? 'The registered address of the company.' : 'Where you live. It must match your proof of address.'" @submit="save">
        <div class="grid gap-x-6 sm:grid-cols-2">
            <Input v-model="form.line1" title="Street and number" field="line1" input-id="address-line1" autocomplete="address-line1" col="sm:col-span-2" req />
            <Input v-model="form.line2" title="Apartment, floor, c/o (optional)" field="line2" input-id="address-line2" autocomplete="address-line2" col="sm:col-span-2" />
            <Input v-model="form.postal_code" title="Postal code" field="postal_code" input-id="address-postal" autocomplete="postal-code" req />
            <Input v-model="form.city" title="Town or city" field="city" input-id="address-city" autocomplete="address-level2" req />
            <CountrySelect v-model="form.country" title="Country" field="country" input-id="address-country" :pinned="pinned" col="sm:col-span-2" req />
        </div>
    </StepCard>
</template>

<script setup>
import StepCard from './StepCard.vue';
import { filled, useStep } from './useStep.js';

const props = defineProps({ application: { type: Object, required: true } });
const emit = defineEmits(['saved', 'valid', 'go']);

const isCorporate = props.application.type === 'corporate';
const precheck = props.application.data?.precheck ?? {};
const country = isCorporate ? props.application.data?.company?.country_of_incorporation ?? precheck.country_of_incorporation : props.application.data?.personal?.country_of_residence ?? precheck.country_of_residence;
const pinned = [country].filter(Boolean);

const { form, save } = useStep(props, emit, 'address', { line1: '', line2: '', city: '', postal_code: '', country: country ?? '' }, (answers) =>
    filled(answers.line1, answers.city, answers.postal_code, answers.country),
);
</script>
