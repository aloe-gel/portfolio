<script setup lang="ts">
import { onBeforeUnmount, ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Search } from 'lucide-vue-next';
import { index } from '@/routes/projects';
import PublicLayout from '@/layouts/PublicLayout.vue';
import ProjectTile from '@/components/ProjectTile.vue';
import EmptyState from '@/components/EmptyState.vue';
import Pagination from '@/components/Pagination.vue';
import Button from '@/components/ui/Button.vue';
import type { Paginated, ProjectCard, Technology } from '@/types';

interface Filters { q: string; category: string; technology: string }
const props = defineProps<{ projects: Paginated<ProjectCard>; filters: Filters; categories: string[]; technologies: Technology[] }>();
const filters = ref({ ...props.filters });
const loading = ref(false);
const stopStart = router.on('start', () => { loading.value = true; });
const stopFinish = router.on('finish', () => { loading.value = false; });

onBeforeUnmount(() => { stopStart(); stopFinish(); });
watch(() => props.filters, values => { filters.value = { ...values }; });
function search() {
    const query = Object.fromEntries(Object.entries(filters.value).filter(([, value]) => value.trim() !== ''));
    router.get(index().url, query, { preserveState: true, preserveScroll: true });
}
</script>

<template>
    <PublicLayout>
        <Head title="Projects" />
        <div class="container-shell page-shell">
            <header class="page-heading"><p class="eyebrow">Portfolio</p><h1>Projects</h1><p class="muted">Explore the applications I’ve built and how I approached them.</p></header>
            <form class="filter-bar panel" aria-label="Filter projects" @submit.prevent="search">
                <label class="field"><span>Search</span><input v-model="filters.q" type="search" maxlength="100" placeholder="Search projects"></label>
                <label class="field"><span>Category</span><select v-model="filters.category"><option value="">All categories</option><option v-for="category in categories" :key="category">{{ category }}</option></select></label>
                <label class="field"><span>Technology</span><select v-model="filters.technology"><option value="">All technologies</option><option v-for="technology in technologies" :key="technology.id" :value="String(technology.id)">{{ technology.name }}</option></select></label>
                <Button type="submit" :disabled="loading"><Search :size="17" aria-hidden="true"/> Search</Button>
            </form>
            <div class="mt-8" :aria-busy="loading">
                <div v-if="loading" class="card-grid" role="status" aria-label="Loading projects"><div v-for="n in 3" :key="n" class="skeleton h-72 rounded-2xl"></div></div>
                <div v-else-if="projects.data.length" class="card-grid"><ProjectTile v-for="project in projects.data" :key="project.id" :project="project"/></div>
                <EmptyState v-else title="No projects found" description="Try a different search or remove your filters."><Button as-child variant="outline" size="sm"><Link :href="index()">Clear filters</Link></Button></EmptyState>
                <Pagination v-if="!loading" :items="projects"/>
            </div>
        </div>
    </PublicLayout>
</template>
