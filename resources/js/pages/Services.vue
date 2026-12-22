<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowUpRight, CodeXml, Monitor, Smartphone, Workflow, ScanLine } from 'lucide-vue-next';
import { contact } from '@/routes';
import PublicLayout from '@/layouts/PublicLayout.vue';
import InquiryCTA from '@/components/InquiryCTA.vue';
import EmptyState from '@/components/EmptyState.vue';
import type { Service } from '@/types';

defineProps<{ services: Service[] }>();
const icons = [CodeXml, Monitor, Smartphone, Workflow, ScanLine];
</script>

<template>
    <PublicLayout>
        <Head title="Services"/>
        <div class="container-shell page-shell">
            <header class="page-heading"><p class="eyebrow">Freelance development</p><h1>Services</h1><p class="muted">Software development for new projects, existing applications, and workflows that need automation.</p></header>
            <div v-if="services.length" class="card-grid">
                <article v-for="(service, i) in services" :key="service.id" class="panel service-card">
                    <component :is="icons[i % icons.length]" :size="26" class="accent" aria-hidden="true"/>
                    <h2>{{ service.title }}</h2><p class="muted">{{ service.description }}</p>
                    <Link :href="contact({ query: { service: service.title } })" class="text-link">Discuss this service <ArrowUpRight :size="16"/></Link>
                </article>
            </div>
            <EmptyState v-else title="No services listed yet"/>
            <InquiryCTA/>
        </div>
    </PublicLayout>
</template>
