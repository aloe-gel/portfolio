<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { index } from '@/routes/blog';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { Post } from '@/types';
defineProps<{ post: Post & { body: string } }>();
</script>

<template>
    <PublicLayout>
        <Head :title="post.title"/>
        <article class="container-shell page-shell">
            <Link :href="index()" class="text-link mb-8"><ArrowLeft :size="16"/> All articles</Link>
            <header class="page-heading"><h1>{{ post.title }}</h1><p class="muted">{{ post.excerpt }}</p></header>
            <p class="prose-text reading-width">{{ post.body }}</p>
        </article>
    </PublicLayout>
</template>
