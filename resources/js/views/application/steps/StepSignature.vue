<template>
    <div>
        <LoadingBlock v-if="!agreement && !loadError" class="py-16" />
        <ErrorBlock v-else-if="loadError" :message="loadError" @retry="loadAgreement" />

        <form v-else novalidate class="border border-line bg-card px-5 py-6 sm:px-8 sm:py-8" @submit.prevent="submit">
            <h2 class="text-lg font-light text-heading">{{ agreement.title }}</h2>
            <p class="mt-1 text-xs text-muted">Version {{ agreement.version }}</p>

            <div
                ref="scrollBox"
                tabindex="0"
                :class="[cmsContentClass, '!text-sm']"
                class="mt-4 max-h-80 overflow-y-auto border border-line bg-section px-4 py-4 text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-accent sm:px-6"
                aria-label="Account agreement text"
                @scroll="checkRead"
                v-html="agreement.content"
            ></div>
            <p class="mt-2 text-xs" :class="form.agreement_read ? 'text-success' : 'text-muted'">
                {{ form.agreement_read ? 'You have read the whole agreement.' : 'Please scroll to the end of the agreement to continue.' }}
            </p>

            <div class="mt-6">
                <Checkbox v-model="form.consent" field="consent" input-id="signature-consent">{{ agreement.consent_text }}</Checkbox>
            </div>

            <div class="grid gap-x-6 sm:grid-cols-2">
                <Input v-model="form.signer_name" title="Type your full name" field="signer_name" input-id="signature-name" autocomplete="name" req />
            </div>

            <fieldset class="mb-2">
                <legend class="mb-1.5 text-sm font-medium text-heading">Draw your signature <span class="text-danger" aria-hidden="true">*</span></legend>
                <SignaturePad v-model="form.signature" :has-error="!!signatureError" />
                <Error :message="signatureError" />
            </fieldset>

            <div v-if="missingError" class="mt-4 flex gap-3 border-l-2 border-warning bg-section px-4 py-3" role="alert">
                <SiteIcon name="warning" class="mt-0.5 text-warning" />
                <p class="text-sm">Some answers or documents are missing. <button type="button" class="cursor-pointer font-medium text-accent underline" @click="emit('go', 'review')">Go to the review</button></p>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 border-t border-line pt-6 sm:flex-row sm:items-center sm:justify-between">
                <button
                    type="button"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 border border-line-strong px-5 py-2.5 text-sm font-semibold text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    @click="emit('go', 'review')"
                >
                    <SiteIcon name="arrow-left" size="h-4 w-4" />
                    Back
                </button>
                <Button title="Sign and submit" loading-text="Submitting…" :disabled="!canSubmit" />
            </div>
        </form>
    </div>
</template>

<script setup>
import { computed, getCurrentInstance, nextTick, onMounted, reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import SiteIcon from '@/components/site/SiteIcon.vue';
import LoadingBlock from '@/components/site/LoadingBlock.vue';
import ErrorBlock from '@/components/site/ErrorBlock.vue';
import SignaturePad from '@/components/application/SignaturePad.vue';
import { cmsContentClass } from '@/components/site/cmsContentClass.js';
import ApplicationService from '@/services/application.js';
import { useApplicationStore } from '@/stores/applicationStore.js';
import { useValidationStore } from '@/stores/validationStore.js';

/** Read the agreement to the end, consent, type the name, draw the signature — then sign and submit in one request. */
const props = defineProps({ application: { type: Object, required: true } });
const emit = defineEmits(['saved', 'valid', 'go']);

const { proxy } = getCurrentInstance();
const router = useRouter();
const applicationStore = useApplicationStore();
const validation = useValidationStore();

const agreement = ref(null);
const loadError = ref('');
const scrollBox = ref(null);
const form = reactive({ agreement_read: false, consent: false, signer_name: '', signature: '' });

const canSubmit = computed(() => form.agreement_read && form.consent && form.signer_name.trim() !== '' && form.signature !== '');
const signatureError = computed(() => validation.getErrors('signature') ?? '');
const missingError = computed(() => validation.hasError('missing'));

function checkRead() {
    const box = scrollBox.value;

    if (box && box.scrollTop + box.clientHeight >= box.scrollHeight - 8) {
        form.agreement_read = true;
    }
}

async function loadAgreement() {
    loadError.value = '';

    try {
        const response = await ApplicationService.agreement(props.application.id);
        agreement.value = response.data.data;
        await nextTick();
        checkRead();
    } catch (error) {
        loadError.value = error.response?.data?.message ?? 'The agreement could not be loaded.';
    }
}

async function submit() {
    const body = await proxy.store(ApplicationService.submitUrl(props.application.id), { ...form, agreement_version: agreement.value.version });

    if (body?.success) {
        applicationStore.set(body.data);
        router.push({ name: 'account', query: { submitted: '1' } });
    } else if (body?.errors?.agreement_version) {
        // A new agreement text: read it and consent to it again.
        form.agreement_read = false;
        form.consent = false;
        await loadAgreement();
    }
}

onMounted(loadAgreement);
</script>
