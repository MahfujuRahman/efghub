<template>
    <StepCard @submit="save">
        <section aria-labelledby="representatives-title">
            <h2 id="representatives-title" class="text-lg font-light text-heading">Authorised representatives</h2>
            <p class="mt-1 mb-5 text-sm text-muted">People who may act for the company. Add yourself first.</p>

            <div v-for="(person, index) in form.representatives" :key="`rep-${index}`" class="mb-4 border border-line px-4 pt-4 sm:px-5">
                <div class="mb-3 flex items-center justify-between">
                    <p class="text-sm font-medium text-heading">Representative {{ index + 1 }}</p>
                    <button v-if="form.representatives.length > 1" type="button" class="cursor-pointer text-sm text-muted hover:text-danger" @click="form.representatives.splice(index, 1)">
                        Remove
                    </button>
                </div>
                <div class="grid gap-x-6 sm:grid-cols-2">
                    <Input v-model="person.full_name" title="Full legal name" :field="`representatives.${index}.full_name`" :input-id="`rep-${index}-name`" req />
                    <Input v-model="person.role" title="Role" :field="`representatives.${index}.role`" :input-id="`rep-${index}-role`" placeholder="e.g. Director" req />
                    <DatePicker v-model="person.date_of_birth" title="Date of birth" :field="`representatives.${index}.date_of_birth`" :input-id="`rep-${index}-dob`" year-range="-100:+0" disable-future-dates req />
                    <CountrySelect v-model="person.nationality" title="Nationality" :field="`representatives.${index}.nationality`" :input-id="`rep-${index}-nationality`" req />
                    <Input v-model="person.email" title="Email" :field="`representatives.${index}.email`" :input-id="`rep-${index}-email`" type="email" col="sm:col-span-2" req />
                </div>
            </div>
            <button
                v-if="form.representatives.length < 10"
                type="button"
                class="mb-8 cursor-pointer text-sm font-medium text-accent hover:underline"
                @click="form.representatives.push(emptyRepresentative())"
            >
                + Add another representative
            </button>
        </section>

        <section aria-labelledby="owners-title" class="border-t border-line pt-6">
            <h2 id="owners-title" class="text-lg font-light text-heading">Beneficial owners</h2>
            <p class="mt-1 mb-5 text-sm text-muted">Everyone who owns or controls 25% or more of the company, directly or through other companies.</p>

            <div v-for="(owner, index) in form.owners" :key="`owner-${index}`" class="mb-4 border border-line px-4 pt-4 sm:px-5">
                <div class="mb-3 flex items-center justify-between">
                    <p class="text-sm font-medium text-heading">Owner {{ index + 1 }}</p>
                    <button v-if="form.owners.length > 1" type="button" class="cursor-pointer text-sm text-muted hover:text-danger" @click="form.owners.splice(index, 1)">Remove</button>
                </div>
                <div class="grid gap-x-6 sm:grid-cols-2">
                    <Input v-model="owner.full_name" title="Full legal name" :field="`owners.${index}.full_name`" :input-id="`owner-${index}-name`" req />
                    <Input
                        v-model="owner.ownership_percent"
                        title="Ownership (%)"
                        :field="`owners.${index}.ownership_percent`"
                        :input-id="`owner-${index}-percent`"
                        type="number"
                        inputmode="decimal"
                        req
                    />
                    <DatePicker v-model="owner.date_of_birth" title="Date of birth" :field="`owners.${index}.date_of_birth`" :input-id="`owner-${index}-dob`" year-range="-100:+0" disable-future-dates req />
                    <CountrySelect v-model="owner.nationality" title="Nationality" :field="`owners.${index}.nationality`" :input-id="`owner-${index}-nationality`" req />
                </div>
            </div>
            <p v-if="totalOwnership > 100" class="mb-3 text-sm text-danger" role="alert">The ownership adds up to more than 100%.</p>
            <button v-if="form.owners.length < 10" type="button" class="cursor-pointer text-sm font-medium text-accent hover:underline" @click="form.owners.push(emptyOwner())">
                + Add another owner
            </button>
        </section>
    </StepCard>
</template>

<script setup>
import DatePicker from '@/components/form/DatePicker.vue';
import { computed } from 'vue';
import { useAuthStore } from '@/stores/authStore.js';
import StepCard from './StepCard.vue';
import { filled, useStep } from './useStep.js';

const props = defineProps({ application: { type: Object, required: true } });
const emit = defineEmits(['saved', 'valid', 'go']);

const user = useAuthStore().user;
const emptyRepresentative = () => ({ full_name: '', role: '', date_of_birth: '', nationality: '', email: '' });
const emptyOwner = () => ({ full_name: '', ownership_percent: '', date_of_birth: '', nationality: '' });

const { form, save } = useStep(
    props,
    emit,
    'people',
    {
        representatives: [{ ...emptyRepresentative(), full_name: user?.name ?? '', email: user?.email ?? '' }],
        owners: [emptyOwner()],
    },
    (answers) =>
        answers.representatives.every((person) => filled(person.full_name, person.role, person.date_of_birth, person.nationality, person.email)) &&
        answers.owners.every((owner) => filled(owner.full_name, owner.ownership_percent, owner.date_of_birth, owner.nationality)) &&
        answers.owners.reduce((sum, owner) => sum + Number(owner.ownership_percent || 0), 0) <= 100,
);

const totalOwnership = computed(() => form.owners.reduce((sum, owner) => sum + Number(owner.ownership_percent || 0), 0));
</script>
