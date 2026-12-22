<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { home } from '@/routes';
import PublicLayout from '@/layouts/PublicLayout.vue';
import Button from '@/components/ui/Button.vue';
const props = defineProps<{ status: number }>();
const messages: Record<number, string> = { 403: 'Access denied', 404: 'Page not found', 419: 'Session expired', 429: 'Too many requests', 500: 'Something went wrong', 503: 'Temporarily unavailable' };
const title = messages[props.status] ?? 'Something went wrong';
</script>
<template>
    <PublicLayout>
        <Head :title="title"/>
        <div class="container-shell page-shell">
            <h1>{{ title }}</h1>
            <p v-if="status === 429" class="muted mt-3">Wait a minute and try again.</p>
            <Button as-child class="mt-8"><Link :href="home()">Return home</Link></Button>
        </div>
    </PublicLayout>
</template>
