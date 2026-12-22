<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, ArrowUpRight, Braces, Database, Download, Layers3, MonitorSmartphone, ScanLine, Terminal } from 'lucide-vue-next';
import { about, contact, resume } from '@/routes';
import { index } from '@/routes/projects';
import PublicLayout from '@/layouts/PublicLayout.vue';
import Button from '@/components/ui/Button.vue';
import ProjectTile from '@/components/ProjectTile.vue';
import InquiryCTA from '@/components/InquiryCTA.vue';
import EmptyState from '@/components/EmptyState.vue';
import type { ProjectCard, Shared, Technology } from '@/types';

const props = defineProps<{ featured: ProjectCard[]; technologies: Technology[] }>();
const page = usePage<Shared>();
const profile = computed(() => page.props.profile);
const groupIcons = [Layers3, MonitorSmartphone, Database, ScanLine];
const groups = computed(() => {
    const byGroup = new Map<string, Technology[]>();
    for (const technology of props.technologies) {
        if (!byGroup.has(technology.group)) byGroup.set(technology.group, []);
        byGroup.get(technology.group)?.push(technology);
    }
    return Array.from(byGroup);
});
</script>

<template>
    <PublicLayout>
        <Head :title="profile?.name ?? 'Aloe Gel Fernandez'" />
        <section class="hero">
            <div class="container-shell hero-grid">
                <div class="hero-copy">
                    <div v-if="profile?.availability" class="status-pill">
                        <span :class="{ available: profile.available }" aria-hidden="true"></span>{{ profile.availability }}
                    </div>
                    <h1>{{ profile?.name ?? 'Aloe Gel Fernandez' }}</h1>
                    <p class="hero-role">{{ profile?.headline ?? 'Full-Stack Software Developer' }}</p>
                    <p v-if="profile?.intro" class="hero-intro muted">{{ profile.intro }}</p>
                    <div class="hero-actions">
                        <Button as-child><Link :href="index()">Explore projects <ArrowUpRight :size="17" aria-hidden="true"/></Link></Button>
                        <Button v-if="page.props.resumeAvailable" as-child variant="outline"><a :href="resume().url">Download résumé <Download :size="17" aria-hidden="true"/></a></Button>
                        <Button v-else as-child variant="outline"><Link :href="contact()">Contact me <ArrowRight :size="17" aria-hidden="true"/></Link></Button>
                    </div>
                </div>
                <div class="terminal-wrap">
                    <div class="terminal-window">
                        <div class="terminal-bar"><div class="terminal-dots" aria-hidden="true"><i></i><i></i><i></i></div><span><Terminal :size="14" aria-hidden="true"/> developer.ts</span><Braces :size="16" aria-hidden="true"/></div>
                        <div class="terminal-body">
                            <div><span class="terminal-number" aria-hidden="true">1</span><span class="code-key">const</span> <span class="code-name">developer</span> = {</div>
                            <div v-for="([group, skills], i) in groups.slice(0, 4)" :key="group"><span class="terminal-number" aria-hidden="true">{{ i + 2 }}</span>&nbsp;&nbsp;{{ JSON.stringify(group) }}: <span class="code-string">{{ JSON.stringify(skills.slice(0, 2).map(skill => skill.name).join(' · ')) }}</span>,</div>
                            <div><span class="terminal-number" aria-hidden="true">{{ Math.min(groups.length, 4) + 2 }}</span>};</div>
                        </div>
                        <div class="terminal-footer" aria-hidden="true"><span>TypeScript</span><span>UTF-8</span></div>
                    </div>
                </div>
            </div>
        </section>
        <div class="container-shell home-sections">
            <section aria-labelledby="featured-title">
                <div class="section-heading">
                    <div><p class="eyebrow">Selected work</p><h2 id="featured-title">Featured projects</h2></div>
                    <Link :href="index()" class="text-link">All projects <ArrowRight :size="16" aria-hidden="true"/></Link>
                </div>
                <div v-if="featured.length" class="card-grid" :class="{ 'featured-single': featured.length === 1 }"><ProjectTile v-for="project in featured" :key="project.id" :project="project"/></div>
                <EmptyState v-else title="Featured projects are coming soon"/>
            </section>
            <section aria-labelledby="stack-title">
                <div class="section-heading">
                    <div><p class="eyebrow">Technical skills</p><h2 id="stack-title">Tools I work with</h2></div>
                    <Link :href="about()" class="text-link">About me <ArrowRight :size="16" aria-hidden="true"/></Link>
                </div>
                <div v-if="groups.length" class="stack-grid">
                    <article v-for="([group, skills], i) in groups" :key="group" class="skill-panel panel">
                        <component :is="groupIcons[i % groupIcons.length]" class="accent" :size="23" aria-hidden="true"/>
                        <h3>{{ group }}</h3>
                        <div class="tags"><span v-for="skill in skills" :key="skill.id" class="tag">{{ skill.name }}</span></div>
                    </article>
                </div>
                <EmptyState v-else title="No skills listed yet"/>
            </section>
            <InquiryCTA />
        </div>
    </PublicLayout>
</template>
