<template>
    <div :class="['border bg-card px-4 py-4 sm:px-5', missing ? 'border-danger' : 'border-line']">
        <div class="flex flex-wrap items-start gap-4">
            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden border border-line bg-section">
                <img v-if="previewUrl" :src="previewUrl" alt="" class="h-full w-full object-cover" />
                <SiteIcon v-else :name="document ? 'document' : type === 'selfie' ? 'user' : 'upload'" size="h-6 w-6" class="text-faint" />
            </div>

            <div class="min-w-0 flex-1 basis-48">
                <p class="text-sm font-medium text-heading">
                    {{ label }}
                    <span v-if="optional" class="font-normal text-muted">(optional)</span>
                </p>
                <p v-if="hint" class="mt-0.5 text-xs text-muted">{{ hint }}</p>
                <p v-if="document" class="mt-2 flex items-center gap-1.5 text-xs text-success">
                    <SiteIcon name="check" size="h-4 w-4" />
                    <span class="truncate">{{ document.name }} · {{ formatSize(document.size) }}</span>
                </p>
                <div v-if="progress !== null" class="mt-2 h-1.5 w-full bg-line" role="progressbar" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100">
                    <div class="h-1.5 bg-accent transition-all" :style="{ width: `${progress}%` }"></div>
                </div>
                <p v-if="error" class="mt-2 text-xs text-danger" role="alert">{{ error }}</p>
            </div>

            <div class="flex w-full flex-wrap gap-2 sm:w-auto">
                <label
                    class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 border border-line-strong px-3 py-2 text-sm font-medium text-heading hover:bg-chip focus-within:ring-2 focus-within:ring-accent sm:flex-none md:hidden"
                >
                    <SiteIcon name="camera" size="h-4 w-4" />
                    {{ document ? 'Retake' : 'Take photo' }}
                    <input type="file" class="sr-only" accept="image/jpeg,image/png" :capture="type === 'selfie' ? 'user' : 'environment'" @change="pick" />
                </label>
                <label
                    class="inline-flex flex-1 cursor-pointer items-center justify-center gap-2 border border-line-strong px-3 py-2 text-sm font-medium text-heading hover:bg-chip focus-within:ring-2 focus-within:ring-accent sm:flex-none"
                >
                    <SiteIcon name="upload" size="h-4 w-4" />
                    {{ document ? 'Replace' : 'Upload file' }}
                    <input type="file" class="sr-only" :accept="type === 'selfie' ? 'image/jpeg,image/png' : 'image/jpeg,image/png,application/pdf'" @change="pick" />
                </label>
                <button
                    v-if="document && removable"
                    type="button"
                    class="inline-flex cursor-pointer items-center justify-center border border-line-strong px-3 py-2 text-muted hover:bg-chip hover:text-danger focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
                    :aria-label="`Remove ${label}`"
                    @click="remove"
                >
                    <SiteIcon name="trash" size="h-4 w-4" />
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onBeforeUnmount, ref, watch } from 'vue';
import SiteIcon from '@/components/site/SiteIcon.vue';
import api from '@/services/api.js';
import ApplicationService from '@/services/application.js';

/**
 * One KYC upload: camera on phones (front camera for the selfie), file picker everywhere,
 * a preview of the stored file, upload progress, replace and remove.
 */
const props = defineProps({
    applicationId: { type: Number, required: true },
    type: { type: String, required: true },
    label: { type: String, required: true },
    hint: { type: String, default: '' },
    document: { type: Object, default: null },
    optional: { type: Boolean, default: false },
    removable: { type: Boolean, default: true },
    missing: { type: Boolean, default: false },
});

const emit = defineEmits(['updated']);

const MAX_BYTES = 10 * 1024 * 1024;
const progress = ref(null);
const error = ref('');
const previewUrl = ref(null);

const formatSize = (bytes) => (bytes > 1024 * 1024 ? `${(bytes / 1024 / 1024).toFixed(1)} MB` : `${Math.max(1, Math.round(bytes / 1024))} KB`);

/** The stored file is private: fetch it with the session and show it from a local blob URL. */
async function loadPreview() {
    revokePreview();

    if (!props.document || !props.document.mime?.startsWith('image/')) {
        return;
    }

    try {
        const response = await api.get(ApplicationService.documentUrl(props.applicationId, props.document.id), { responseType: 'blob' });
        previewUrl.value = URL.createObjectURL(response.data);
    } catch {
        previewUrl.value = null;
    }
}

function revokePreview() {
    if (previewUrl.value) {
        URL.revokeObjectURL(previewUrl.value);
        previewUrl.value = null;
    }
}

async function pick(event) {
    const file = event.target.files?.[0];
    event.target.value = '';
    error.value = '';

    if (!file) {
        return;
    }

    if (file.size > MAX_BYTES) {
        error.value = 'This file is larger than 10 MB. Please choose a smaller one.';

        return;
    }

    progress.value = 0;

    try {
        const response = await ApplicationService.uploadDocument(props.applicationId, props.type, file, (event) => {
            progress.value = event.total ? Math.round((event.loaded / event.total) * 100) : null;
        });
        emit('updated', response.data.data);
    } catch (failure) {
        const errors = failure.response?.data?.errors;
        error.value = errors?.file?.[0] ?? errors?.document_type?.[0] ?? failure.response?.data?.message ?? 'The upload did not work. Please try again.';
    } finally {
        progress.value = null;
    }
}

async function remove() {
    try {
        const response = await ApplicationService.deleteDocument(props.applicationId, props.document.id);
        emit('updated', response.data.data);
    } catch {
        error.value = 'The document could not be removed. Please try again.';
    }
}

watch(() => props.document?.id, loadPreview, { immediate: true });
onBeforeUnmount(revokePreview);
</script>
