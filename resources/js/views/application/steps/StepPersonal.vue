<template>
    <StepCard intro="As shown on your passport or ID card." @submit="save">
        <div class="grid gap-x-6 sm:grid-cols-2">
            <Input v-model="form.full_name" title="Full legal name" field="full_name" input-id="personal-full-name" autocomplete="name" col="sm:col-span-2" req />
            <DatePicker v-model="form.date_of_birth" title="Date of birth" field="date_of_birth" input-id="personal-dob" year-range="-100:+0" disable-future-dates req />
            <Input v-model="form.mobile" title="Mobile number" field="mobile" input-id="personal-mobile" type="tel" autocomplete="tel" placeholder="+44 20 0000 0000" req />
            <CountrySelect v-model="form.nationality" title="Nationality" field="nationality" input-id="personal-nationality" :pinned="pinned" req />
            <CountrySelect v-model="form.country_of_residence" title="Country of residence" field="country_of_residence" input-id="personal-residence" :pinned="pinned" req />
            <Input v-model="form.occupation" title="Occupation" field="occupation" input-id="personal-occupation" autocomplete="organization-title" col="sm:col-span-2" req />
        </div>
    </StepCard>
</template>

<script setup>
import DatePicker from '@/components/form/DatePicker.vue';
import { useAuthStore } from '@/stores/authStore.js';
import StepCard from './StepCard.vue';
import { filled, useStep } from './useStep.js';

const props = defineProps({ application: { type: Object, required: true } });
const emit = defineEmits(['saved', 'valid', 'go']);

const precheck = props.application.data?.precheck ?? {};
const pinned = [precheck.nationality, precheck.country_of_residence].filter(Boolean);

const { form, save } = useStep(
    props,
    emit,
    'personal',
    {
        full_name: useAuthStore().user?.name ?? '',
        date_of_birth: '',
        nationality: precheck.nationality ?? '',
        country_of_residence: precheck.country_of_residence ?? '',
        mobile: '',
        occupation: '',
    },
    (answers) => filled(answers.full_name, answers.date_of_birth, answers.nationality, answers.country_of_residence, answers.mobile, answers.occupation),
);
</script>
