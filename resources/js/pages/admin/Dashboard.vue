<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowUpRight, Download, Eye, Mail, Users } from 'lucide-vue-next';
import { index } from '@/routes/admin/content';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { Shared } from '@/types';

defineProps<{ stats: Record<string, number> }>();
const page = usePage<Shared>();
const icons = [Users, Eye, Download, Mail];
</script>

<template>
    <AdminLayout>
        <Head title="Dashboard"/>
        <header class="page-heading"><p class="eyebrow">Portfolio studio</p><h1>Overview</h1><p class="muted">Site activity over the last 30 days.</p></header>
        <div class="stats-grid">
            <article v-for="([label, value], i) in Object.entries(stats)" :key="label" class="panel stat-card">
                <component :is="icons[i]" :size="21" class="accent" aria-hidden="true"/>
                <p class="muted">{{ label }}</p><p class="stat-value">{{ value.toLocaleString('en') }}</p>
            </article>
        </div>
        <section class="content-section mt-10">
            <h2>Manage content</h2>
            <div class="admin-shortcuts">
                <Link v-for="resource in page.props.adminResources" :key="resource.key" :href="index(resource.key)" class="panel">{{ resource.label }} <ArrowUpRight :size="16" class="accent" aria-hidden="true"/></Link>
            </div>
        </section>
    </AdminLayout>
</template>
