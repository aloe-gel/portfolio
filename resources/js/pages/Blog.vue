<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowUpRight } from 'lucide-vue-next';
import { show } from '@/routes/blog';
import PublicLayout from '@/layouts/PublicLayout.vue';
import EmptyState from '@/components/EmptyState.vue';
import Pagination from '@/components/Pagination.vue';
import type { Paginated, Post } from '@/types';
defineProps<{ posts: Paginated<Post> }>();
</script>

<template>
    <PublicLayout>
        <Head title="Writing"/>
        <div class="container-shell page-shell">
            <header class="page-heading"><h1>Writing</h1><p class="muted">Technical notes on software development.</p></header>
            <div v-if="posts.data.length" class="card-grid">
                <article v-for="post in posts.data" :key="post.id" class="panel service-card">
                    <h2>{{ post.title }}</h2><p class="muted">{{ post.excerpt }}</p>
                    <Link :href="show(post.slug)" class="text-link">Read article <ArrowUpRight :size="16"/></Link>
                </article>
            </div>
            <EmptyState v-else title="No articles published yet"/>
            <Pagination :items="posts"/>
        </div>
    </PublicLayout>
</template>
