<template>
    <AuthSplit>
        <h1 class="text-3xl font-light tracking-tight text-heading">Log in</h1>
        <p class="mt-2 text-sm text-muted">Continue your application or check its status.</p>

        <form class="mt-8" novalidate @submit.prevent="login">
            <Input v-model="form.email" field="email" input-id="login-email" type="email" autocomplete="username" title="email" req>
                <template #title>Email address</template>
            </Input>
            <PasswordInput v-model="form.password" input-id="login-password" req />

            <div class="-mt-1 mb-6 text-right text-sm">
                <RouterLink :to="{ name: 'forgot-password' }" class="text-accent hover:underline">Forgot your password?</RouterLink>
            </div>

            <Button title="Log in" loading-text="Logging in…" col="w-full" class="[&>button]:w-full [&>button]:py-3" />
        </form>

        <div class="mt-10 border-t border-line pt-6">
            <p class="text-sm text-heading">New customer?</p>
            <p class="mt-1 text-sm text-muted">You create your login when you open an account online.</p>
            <RouterLink
                :to="{ name: 'apply' }"
                class="mt-4 inline-flex w-full items-center justify-center rounded-sm border border-line-strong px-6 py-3 text-sm font-medium text-heading hover:bg-chip focus:outline-none focus-visible:ring-2 focus-visible:ring-accent"
            >
                Open an account
            </RouterLink>
        </div>
    </AuthSplit>
</template>

<script setup>
import { getCurrentInstance, reactive } from 'vue';
import { RouterLink, useRoute, useRouter } from 'vue-router';
import AuthSplit from '@/components/site/AuthSplit.vue';
import AuthService from '@/services/auth.js';
import { useAuthStore } from '@/stores/authStore.js';
import { useApplicationStore } from '@/stores/applicationStore.js';

const route = useRoute();
const router = useRouter();
const { proxy } = getCurrentInstance();
const auth = useAuthStore();
const applicationStore = useApplicationStore();

const form = reactive({ email: '', password: '' });

/** After login: back to the page that asked for it, else the draft application, else the account page. */
async function login() {
    await AuthService.csrf();
    const body = await proxy.store(AuthService.loginUrl, { ...form });

    if (!body?.success) {
        form.password = '';

        return;
    }

    auth.user = body.data.user;
    auth.authenticated = true;
    auth.checked = true;

    const redirect =
        typeof route.query.redirect === 'string' && route.query.redirect.startsWith('/') && !route.query.redirect.startsWith('//')
            ? route.query.redirect
            : null;

    if (redirect) {
        router.push(redirect);

        return;
    }

    const application = await applicationStore.load(true);
    router.push({ name: application?.status === 'draft' ? 'application' : 'account' });
}
</script>
