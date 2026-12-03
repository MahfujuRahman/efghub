<template>
    <form novalidate class="grid gap-x-6 sm:grid-cols-2" @submit.prevent="submit">
        <Input v-model="form.name" title="name" field="name" input-id="contact-name" autocomplete="name" req>
            <template #title>Full name</template>
        </Input>

        <Input v-model="form.email" title="email" field="email" input-id="contact-email" type="email" autocomplete="email" req>
            <template #title>Email address</template>
        </Input>

        <Input v-model="form.phone" title="phone" field="phone" input-id="contact-phone" type="tel" autocomplete="tel">
            <template #title>Phone number (optional)</template>
        </Input>

        <Input v-model="form.subject" title="subject" field="subject" input-id="contact-subject" req>
            <template #title>Subject</template>
        </Input>

        <Textarea
            v-model="form.message"
            title="Your message"
            field="message"
            input-id="contact-message"
            col="sm:col-span-2"
            :rows="6"
            :maxlength="5000"
            req
        />

        <div class="flex flex-col gap-4 sm:col-span-2 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-muted">Please do not send passwords, card numbers or one-time codes.</p>
            <Button title="Send message" loading-text="Sending…" />
        </div>
    </form>
</template>

<script setup>
import { getCurrentInstance, reactive } from 'vue';
import CmsService from '@/services/cms.js';

const { proxy } = getCurrentInstance();

const emptyForm = () => ({ name: '', email: '', phone: '', subject: '', message: '' });

const form = reactive(emptyForm());

/**
 * POST /api/v1/contact through the global crud store(): it shows the spinner,
 * puts 422 errors under each field and toasts the server's thank-you message.
 */
async function submit() {
    const body = await proxy.store(CmsService.contactUrl, { ...form });

    if (body?.success === true) {
        Object.assign(form, emptyForm());
    }
}
</script>
