<template>
    <StepCard @submit="save">
        <section aria-labelledby="id-details-title">
            <h2 id="id-details-title" class="text-lg font-light text-heading">{{ isCorporate ? 'Your ID as representative' : 'Your ID document' }}</h2>
            <p class="mt-1 mb-5 text-sm text-muted">The document must be valid and show your photo.</p>
            <div class="grid gap-x-6 sm:grid-cols-2">
                <Select v-model="form.id_type" title="Type of document" field="id_type" input-id="documents-id-type" :options="idTypes" req />
                <Input v-model="form.id_number" title="Document number" field="id_number" input-id="documents-id-number" req />
                <CountrySelect v-model="form.id_issuing_country" title="Issuing country" field="id_issuing_country" input-id="documents-id-country" :pinned="pinned" req />
                <DatePicker v-model="form.id_expiry_date" title="Valid until" field="id_expiry_date" input-id="documents-id-expiry" year-range="+0:+20" disable-past-dates req />
            </div>
        </section>

        <section aria-labelledby="uploads-title" class="mt-4 border-t border-line pt-6">
            <h2 id="uploads-title" class="text-lg font-light text-heading">Upload</h2>
            <p class="mt-1 mb-5 text-sm text-muted">JPG, PNG or PDF, up to 10 MB each. On a phone you can take the photos directly. Our team checks every document by hand.</p>

            <div class="grid gap-3">
                <DocumentUpload
                    v-for="item in required"
                    :key="item.type"
                    :application-id="application.id"
                    :type="item.type"
                    :label="item.label"
                    :hint="documentHints[item.type]"
                    :document="documentOf(item.type)"
                    :missing="showMissing && !documentOf(item.type)"
                    @updated="emit('saved-document', $event)"
                />
                <DocumentUpload
                    v-for="other in others"
                    :key="`other-${other.id}`"
                    :application-id="application.id"
                    type="other"
                    label="Other supporting document"
                    :document="other"
                    optional
                    @updated="emit('saved-document', $event)"
                />
                <DocumentUpload
                    v-if="others.length < 5"
                    :key="`other-new-${others.length}`"
                    :application-id="application.id"
                    type="other"
                    label="Other supporting document"
                    hint="Anything else that helps us check your application."
                    optional
                    @updated="emit('saved-document', $event)"
                />
            </div>
            <p v-if="showMissing && missingCount" class="mt-3 text-sm text-danger" role="alert">Please upload every required document.</p>
        </section>
    </StepCard>
</template>

<script setup>
import DatePicker from '@/components/form/DatePicker.vue';
import { computed, ref } from 'vue';
import DocumentUpload from '@/components/application/DocumentUpload.vue';
import { documentHints, idTypes } from '../form.js';
import StepCard from './StepCard.vue';
import { filled, useStep } from './useStep.js';

const props = defineProps({ application: { type: Object, required: true } });
const emit = defineEmits(['saved', 'valid', 'go', 'saved-document']);

const isCorporate = props.application.type === 'corporate';
const nationality = props.application.data?.personal?.nationality ?? props.application.data?.precheck?.nationality;
const pinned = [nationality].filter(Boolean);
const showMissing = ref(false);

const documentOf = (type) => props.application.documents.find((document) => document.document_type === type) ?? null;
const others = computed(() => props.application.documents.filter((document) => document.document_type === 'other'));

/** Which files are needed depends on the ID type chosen here (no back side for a passport). */
const required = computed(() => {
    const list = props.application.required_documents.filter((item) => item.type !== 'id_back');

    if (form.id_type && form.id_type !== 'passport') {
        const front = list.findIndex((item) => item.type === 'id_front');
        list.splice(front + 1, 0, { type: 'id_back', label: 'ID document — back' });
    }

    return list;
});

const missingCount = computed(() => required.value.filter((item) => !documentOf(item.type)).length);

const { form, save: saveStep } = useStep(
    props,
    emit,
    'documents',
    { id_type: '', id_number: '', id_issuing_country: nationality ?? '', id_expiry_date: '' },
    (answers) => filled(answers.id_type, answers.id_number, answers.id_issuing_country, answers.id_expiry_date) && missingCount.value === 0,
);

function save() {
    showMissing.value = true;

    return saveStep();
}
</script>
