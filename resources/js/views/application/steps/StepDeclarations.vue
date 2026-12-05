<template>
    <StepCard intro="We ask these questions to meet our legal duties against money laundering. Placeholder questions until the client's compliance advisers confirm them." @submit="save">
        <div class="grid gap-x-6 sm:grid-cols-2">
            <Select
                v-model="form.source_of_funds"
                :title="isCorporate ? 'Main source of the company’s funds' : 'Main source of your funds'"
                field="source_of_funds"
                input-id="declarations-source"
                :options="sourcesOfFunds"
                req
            />
            <Select
                v-model="form.expected_monthly_deposits"
                title="Expected deposits per month"
                field="expected_monthly_deposits"
                input-id="declarations-deposits"
                :options="monthlyDeposits"
                req
            />
            <CountrySelect
                v-model="form.tax_residence"
                :title="isCorporate ? 'Country where the company pays tax' : 'Country where you pay tax'"
                field="tax_residence"
                input-id="declarations-tax"
                :pinned="pinned"
                col="sm:col-span-2"
                req
            />
            <RadioGroup
                v-model="form.is_pep"
                :title="isCorporate ? 'Is any representative or owner a politically exposed person?' : 'Are you a politically exposed person?'"
                field="is_pep"
                :options="[
                    { value: 'no', label: 'No' },
                    { value: 'yes', label: 'Yes' },
                ]"
                col="sm:col-span-2"
                inline
                req
            />
            <p class="-mt-2 mb-6 text-xs text-muted sm:col-span-2">
                For example a head of state, minister, member of parliament, senior judge or military officer, or a close family member or associate of one.
            </p>
            <Checkbox v-model="form.confirm_true" field="confirm_true" input-id="declarations-confirm" col="sm:col-span-2">
                I confirm that the information I have given is true and complete, and I will tell you if it changes.
            </Checkbox>
        </div>
    </StepCard>
</template>

<script setup>
import { monthlyDeposits, sourcesOfFunds } from '../form.js';
import StepCard from './StepCard.vue';
import { filled, useStep } from './useStep.js';

const props = defineProps({ application: { type: Object, required: true } });
const emit = defineEmits(['saved', 'valid', 'go']);

const isCorporate = props.application.type === 'corporate';
const data = props.application.data ?? {};
const country = isCorporate ? data.company?.country_of_incorporation : data.personal?.country_of_residence;
const pinned = [country].filter(Boolean);

const { form, save } = useStep(
    props,
    emit,
    'declarations',
    { source_of_funds: '', expected_monthly_deposits: '', is_pep: '', tax_residence: country ?? '', confirm_true: false },
    (answers) => filled(answers.source_of_funds, answers.expected_monthly_deposits, answers.is_pep, answers.tax_residence) && answers.confirm_true === true,
);
</script>
