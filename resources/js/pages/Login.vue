<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, ShieldCheck } from 'lucide-vue-next';
import { home, login } from '@/routes';
import Button from '@/components/ui/Button.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';

const form = useForm({ email: '', password: '' });
function submit() {
    form.post(login().url, { onFinish: () => form.reset('password') });
}
</script>

<template>
    <Head title="Administrator sign-in"/>
    <main class="login-shell">
        <div class="flex justify-between gap-4 mb-6"><Link :href="home()" class="text-link"><ArrowLeft :size="17"/> Back to portfolio</Link><ThemeToggle/></div>
        <form class="panel form-panel" @submit.prevent="submit">
            <ShieldCheck :size="29" class="accent" aria-hidden="true"/>
            <h1 class="mt-4">Administrator sign-in</h1>
            <div class="field mt-6"><label for="login-email">Email</label><input id="login-email" v-model="form.email" type="email" autocomplete="username" required :aria-invalid="!!form.errors.email" :aria-describedby="form.errors.email ? 'login-email-error' : undefined"><p v-if="form.errors.email" id="login-email-error" class="error-text" role="alert">{{ form.errors.email }}</p></div>
            <div class="field mt-5"><label for="login-password">Password</label><input id="login-password" v-model="form.password" type="password" autocomplete="current-password" required :aria-invalid="!!form.errors.password" :aria-describedby="form.errors.password ? 'login-password-error' : undefined"><p v-if="form.errors.password" id="login-password-error" class="error-text" role="alert">{{ form.errors.password }}</p></div>
            <Button type="submit" class="mt-6 w-full" :disabled="form.processing">{{ form.processing ? 'Signing in…' : 'Sign in' }}</Button>
        </form>
    </main>
</template>
