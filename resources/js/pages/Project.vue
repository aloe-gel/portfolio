<script setup lang="ts">
import { Deferred, Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowUpRight, GitFork, Github, Star } from 'lucide-vue-next';
import { index } from '@/routes/projects';
import Button from '@/components/ui/Button.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import InquiryCTA from '@/components/InquiryCTA.vue';
import type { ProjectCard, Screenshot } from '@/types';

type Detail = ProjectCard & { problem?: string; solution?: string; responsibilities?: string; results?: string; live_url?: string };
defineProps<{ project: Detail; screenshots: Screenshot[]; hasRepository: boolean; repository?: { url: string; name: string; stars: number; forks: number; language?: string } | null }>();
const sections = { problem: 'Business problem', solution: 'Solution', responsibilities: 'Responsibilities', results: 'Results' } as const;
</script>

<template>
    <PublicLayout>
        <Head :title="project.title"/>
        <div class="container-shell page-shell">
            <Link :href="index()" class="text-link mb-8"><ArrowLeft :size="16"/> All projects</Link>
            <header class="page-heading">
                <p class="eyebrow">{{ project.category }}</p><h1>{{ project.title }}</h1><p class="muted">{{ project.summary }}</p>
                <div class="tags mt-5"><span v-for="tech in project.technologies" :key="tech.id" class="tag">{{ tech.name }}</span></div>
                <Button v-if="project.live_url" variant="outline" as-child class="mt-5"><a :href="project.live_url">Visit project <ArrowUpRight :size="16"/></a></Button>
            </header>
            <section v-if="screenshots.length" class="content-section">
                <h2>Project screenshots</h2>
                <div class="card-grid"><figure v-for="image in screenshots" :key="image.id" class="panel screenshot"><img :src="image.url" :alt="image.alt" loading="lazy" decoding="async"><figcaption>{{ image.alt }}</figcaption></figure></div>
            </section>
            <section v-for="(label, key) in sections" v-show="project[key]" :key="key" class="content-section reading-width">
                <h2>{{ label }}</h2><p class="muted prose-text">{{ project[key] }}</p>
            </section>
            <div v-if="hasRepository" class="content-section">
                <Deferred data="repository">
                    <template #fallback><div class="skeleton h-20 max-w-xl rounded-2xl" role="status" aria-label="Loading repository statistics"></div></template>
                    <section v-if="repository" class="panel repo-panel" aria-label="GitHub repository">
                        <Github :size="24" class="accent" aria-hidden="true"/>
                        <a :href="repository.url" class="text-link">{{ repository.name }} <ArrowUpRight :size="15"/></a>
                        <span class="inline-flex items-center gap-1.5 muted" aria-label="Stars"><Star :size="16"/> {{ repository.stars }}</span>
                        <span class="inline-flex items-center gap-1.5 muted" aria-label="Forks"><GitFork :size="16"/> {{ repository.forks }}</span>
                        <span v-if="repository.language" class="tag">{{ repository.language }}</span>
                    </section>
                </Deferred>
            </div>
            <InquiryCTA/>
        </div>
    </PublicLayout>
</template>
