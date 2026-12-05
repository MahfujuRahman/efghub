<template>
    <StepCard intro="As shown in the commercial register." @submit="save">
        <div class="grid gap-x-6 sm:grid-cols-2">
            <Input v-model="form.company_name" title="Registered company name" field="company_name" input-id="company-name" autocomplete="organization" col="sm:col-span-2" req />
            <Input v-model="form.registration_number" title="Registration number" field="registration_number" input-id="company-number" req />
            <DatePicker v-model="form.incorporation_date" title="Date of incorporation" field="incorporation_date" input-id="company-date" year-range="-200:+0" disable-future-dates req />
            <CountrySelect v-model="form.country_of_incorporation" title="Country of incorporation" field="country_of_incorporation" input-id="company-country" :pinned="pinned" req />
            <Select v-model="form.legal_form" title="Legal form" field="legal_form" input-id="company-legal-form" :options="legalForms" req />
            <Textarea
                v-model="form.business_activity"
                title="What does the company do?"
                field="business_activity"
                input-id="company-activity"
                col="sm:col-span-2"
                :rows="3"
                :maxlength="1000"
                req
            />
            <Input v-model="form.phone" title="Company phone" field="phone" input-id="company-phone" type="tel" autocomplete="tel" req />
            <Input v-model="form.website" title="Website (optional)" field="website" input-id="company-website" type="url" placeholder="https://" />
        </div>
    </StepCard>
</template>

<script setup>
import DatePicker from '@/components/form/DatePicker.vue';
import { legalForms } from '../form.js';
import StepCard from './StepCard.vue';
import { filled, useStep } from './useStep.js';

const props = defineProps({ application: { type: Object, required: true } });
const emit = defineEmits(['saved', 'valid', 'go']);

const precheck = props.application.data?.precheck ?? {};
const pinned = [precheck.country_of_incorporation].filter(Boolean);

const { form, save } = useStep(
    props,
    emit,
    'company',
    {
        company_name: '',
        registration_number: '',
        country_of_incorporation: precheck.country_of_incorporation ?? '',
        incorporation_date: '',
        legal_form: precheck.legal_form ?? '',
        business_activity: '',
        website: '',
        phone: '',
    },
    (answers) => filled(answers.company_name, answers.registration_number, answers.country_of_incorporation, answers.incorporation_date, answers.legal_form, answers.business_activity, answers.phone),
);
</script>
