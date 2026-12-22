<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight, CodeXml, PanelTop } from 'lucide-vue-next';
import { show } from '@/routes/projects';
import type { ProjectCard } from '@/types';

defineProps<{ project: ProjectCard }>();
</script>

<template>
    <article class="project-tile panel">
        <div class="project-art">
            <img v-if="project.cover" :src="project.cover.url" :alt="project.cover.alt" loading="lazy" decoding="async">
            <div v-else class="project-placeholder" aria-hidden="true">
                <div class="mini-window">
                    <div class="window-top"><span></span><span></span><span></span><PanelTop :size="13" class="ml-auto"/></div>
                    <div class="mini-content"><CodeXml :size="42" stroke-width="1.5"/><div><i></i><i></i><i></i></div></div>
                </div>
            </div>
        </div>
        <div class="project-copy">
            <div class="eyebrow">{{ project.category }}</div>
            <h3><Link :href="show(project.slug)" class="project-link">{{ project.title }} <ArrowUpRight :size="19" aria-hidden="true"/></Link></h3>
            <p class="muted">{{ project.summary }}</p>
            <div class="tags" v-if="project.technologies.length">
                <span v-for="technology in project.technologies.slice(0, 6)" :key="technology.id" class="tag">{{ technology.name }}</span>
            </div>
        </div>
    </article>
</template>
