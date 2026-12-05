<template>
    <AuthSplit>
        <StepProgress :steps="stageLabels" :current="stage" label="Password reset progress" />

        <!-- 1. Email -->
        <form v-if="stage === 1" class="mt-10" novalidate @submit.prevent="sendCode">
            <h1 class="text-3xl font-light tracking-tight text-heading">Forgot your password?</h1>
            <p class="mt-2 mb-8 text-sm text-muted">Enter the email you log in with. If it has an account, we will send it a 6-digit code.</p>
            <Input v-model="form.email" field="email" input-id="forgot-email" type="email" autocomplete="username" title="email" req>
                <template #title>Email address</template>
            </Input>
            <Button title="Send code" loading-text="Sending…" col="w-full" class="mt-2 [&>button]:w-full [&>button]:py-3" />
        </form>

        <!-- 2. Code -->
        <EmailCodeStep
            v-else-if="stage === 2"
            v-model="form.code"
            class="mt-10"
            input-id="forgot-code"
            intro="Enter the 6-digit code we sent to the email below. A code is only sent if this email has a login with us."
            :email="form.email"
            :dev-code="devCode"
            :sent-count="sentCount"
            @verify="verifyCode"
            @resend="sendCode"
            @change="changeEmail"
        />

        <!-- 3. New password -->
        <form v-else class="mt-10" novalidate @submit.prevent="reset">
            <h1 class="text-3xl font-light tracking-tight text-heading">Choose a new password</h1>
            <p class="mt-2 mb-8 text-sm text-muted">You will be logged out on every other device.</p>
            <PasswordInput
                v-model="form.password"
                title="New password"
                input-id="reset-password"
                autocomplete="new-password"
                hint="At least 10 characters with upper and lower case letters, a number and a symbol."
                req
            />
            <PasswordInput
                v-model="form.password_confirmation"
                title="Repeat new password"
                field="password_confirmation"
                input-id="reset-password-confirmation"
                autocomplete="new-password"
                req
            />
            <Button title="Change password" loading-text="Saving…" col="w-full" class="mt-2 [&>button]:w-full [&>button]:py-3" />
        </form>

        <p class="mt-12 border-t border-line pt-6 text-sm text-muted">
            Remembered your password?
            <RouterLink :to="{ name: 'login' }" class="font-medium text-accent hover:underline">Log in</RouterLink>
        </p>
    </AuthSplit>
</template>

<script setup>
import { getCurrentInstance, reactive, ref } from 'vue';
import { RouterLink, useRouter } from 'vue-router';
import EmailCodeStep from '@/components/form/EmailCodeStep.vue';
import StepProgress from '@/components/site/StepProgress.vue';
import AuthSplit from '@/components/site/AuthSplit.vue';
import AuthService from '@/services/auth.js';

/** /forgot-password — email → code → new password. */
const router = useRouter();
const { proxy } = getCurrentInstance();

const stage = ref(1);
const devCode = ref(null);
const resetToken = ref(null);
const form = reactive({ email: '', code: '', password: '', password_confirmation: '' });
const stageLabels = ['Your email', 'Code', 'New password'];

const sentCount = ref(0);

function changeEmail() {
    form.code = '';
    stage.value = 1;
}

async function sendCode() {
    await AuthService.csrf();
    const body = await proxy.store(AuthService.forgotUrl, { email: form.email });

    if (body?.success) {
        devCode.value = body.data?.dev_code ?? null;
        form.code = '';
        stage.value = 2;
        sentCount.value++;
    }
}

async function verifyCode() {
    if (form.code.length !== 6) {
        return;
    }

    const body = await proxy.store(AuthService.verifyResetUrl, { email: form.email, code: form.code });

    if (body?.success) {
        resetToken.value = body.data.reset_token;
        stage.value = 3;
    } else {
        form.code = '';
    }
}

async function reset() {
    const body = await proxy.store(AuthService.resetUrl, { email: form.email, reset_token: resetToken.value, password: form.password, password_confirmation: form.password_confirmation });

    if (body?.success) {
        router.push({ name: 'login' });
    } else if (body?.errors?.reset_token) {
        stage.value = 1;
    }
}
</script>
