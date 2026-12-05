<template>
    <AuthSplit>
        <p class="text-sm text-muted">{{ typeTitle }} · Create your login</p>

        <div class="mt-4">
            <StepProgress :steps="stageLabels" :current="stage" label="Sign-up progress" />
        </div>

        <!-- 1. Email -->
        <form v-if="stage === 1" class="mt-10" novalidate @submit.prevent="sendCode">
            <h1 class="text-3xl font-light tracking-tight text-heading">What is your email address?</h1>
            <p class="mt-2 mb-8 text-sm text-muted">We will send you a confirmation code. You will also log in with this email.</p>
            <Input v-model="form.email" field="email" input-id="signup-email" type="email" autocomplete="email" title="email" req>
                <template #title>Email address</template>
            </Input>
            <Button title="Send code" loading-text="Sending…" col="w-full" class="mt-2 [&>button]:w-full [&>button]:py-3" />
            <p class="mt-6 text-sm text-muted">
                Already have a login?
                <RouterLink :to="{ name: 'login' }" class="font-medium text-accent hover:underline">Log in</RouterLink>
            </p>
        </form>

        <!-- 2. Code -->
        <EmailCodeStep
            v-else-if="stage === 2"
            v-model="form.code"
            class="mt-10"
            input-id="signup-code"
            intro="Enter the 6-digit code we sent to the email below to confirm that it is yours."
            code-label="Confirmation code"
            button-title="Confirm email"
            :email="form.email"
            :dev-code="devCode"
            :sent-count="sentCount"
            @verify="verifyCode"
            @resend="sendCode"
            @change="changeEmail"
        />

        <!-- 3. Name, password, terms -->
        <form v-else class="mt-10" novalidate @submit.prevent="register">
            <h1 class="text-3xl font-light tracking-tight text-heading">Create your login</h1>
            <p class="mt-2 mb-8 text-sm text-muted">Your email is confirmed. Choose a password to protect your application.</p>
            <Input v-model="form.name" field="name" input-id="signup-name" autocomplete="name" title="name" req>
                <template #title>Full legal name</template>
            </Input>
            <PasswordInput
                v-model="form.password"
                input-id="signup-password"
                autocomplete="new-password"
                hint="At least 10 characters with upper and lower case letters, a number and a symbol."
                req
            />
            <PasswordInput
                v-model="form.password_confirmation"
                title="Repeat password"
                field="password_confirmation"
                input-id="signup-password-confirmation"
                autocomplete="new-password"
                req
            />
            <Checkbox v-model="form.accept_terms" field="accept_terms" input-id="signup-terms">
                I accept the
                <RouterLink :to="{ name: 'terms' }" target="_blank" class="text-accent underline">terms and conditions</RouterLink>
                and have read the
                <RouterLink :to="{ name: 'privacy' }" target="_blank" class="text-accent underline">privacy policy</RouterLink>.
            </Checkbox>
            <Button title="Create login and continue" loading-text="Creating…" col="w-full" class="mt-4 [&>button]:w-full [&>button]:py-3" />
        </form>
    </AuthSplit>
</template>

<script setup>
import { computed, getCurrentInstance, onMounted, reactive, ref } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import EmailCodeStep from '@/components/form/EmailCodeStep.vue';
import StepProgress from '@/components/site/StepProgress.vue';
import AuthSplit from '@/components/site/AuthSplit.vue';
import AuthService from '@/services/auth.js';
import { useAuthStore } from '@/stores/authStore.js';
import { useApplicationStore } from '@/stores/applicationStore.js';
import { accountTypes } from '@/views/application/form.js';

/**
 * /apply/:type/account — email → code → name, password and terms. Needs the pre-check
 * answers from the step before (kept in memory), so a page reload starts the pre-check again.
 */
const route = useRoute();
const router = useRouter();
const { proxy } = getCurrentInstance();
const auth = useAuthStore();
const applicationStore = useApplicationStore();

const stage = ref(1);
const devCode = ref(null);
const verifyToken = ref(null);
const form = reactive({ email: '', code: '', name: '', password: '', password_confirmation: '', accept_terms: false });

const typeTitle = computed(() => accountTypes[route.params.type]?.title ?? '');
const stageLabels = ['Your email', 'Confirm email', 'Login details'];

const sentCount = ref(0);

function changeEmail() {
    form.code = '';
    stage.value = 1;
}

onMounted(() => {
    if (applicationStore.draft.type !== route.params.type) {
        router.replace({ name: 'apply-type', params: { type: route.params.type } });
    }
});

async function sendCode() {
    await AuthService.csrf();
    const body = await proxy.store(AuthService.sendCodeUrl, { email: form.email });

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

    const body = await proxy.store(AuthService.verifyCodeUrl, { email: form.email, code: form.code });

    if (body?.success) {
        verifyToken.value = body.data.verify_token;
        stage.value = 3;
    } else {
        form.code = '';
    }
}

async function register() {
    const body = await proxy.store(AuthService.registerUrl, {
        email: form.email,
        verify_token: verifyToken.value,
        name: form.name,
        password: form.password,
        password_confirmation: form.password_confirmation,
        accept_terms: form.accept_terms,
        account_type: applicationStore.draft.type,
        precheck: applicationStore.draft.precheck,
    });

    if (body?.success) {
        auth.user = body.data.user;
        auth.authenticated = true;
        auth.checked = true;
        applicationStore.loaded = false;
        router.push({ name: 'application' });
    } else if (body?.errors?.email && stage.value === 3) {
        stage.value = 1;
    }
}
</script>
