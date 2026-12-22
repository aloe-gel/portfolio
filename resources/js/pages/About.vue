<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { Award, BriefcaseBusiness, Download, GraduationCap } from 'lucide-vue-next';
import { resume } from '@/routes';
import PublicLayout from '@/layouts/PublicLayout.vue';
import Button from '@/components/ui/Button.vue';
import EmptyState from '@/components/EmptyState.vue';
import InquiryCTA from '@/components/InquiryCTA.vue';
import type { Shared } from '@/types';

interface Credential { id: number; kind: string; title: string; organization: string; starts_on?: string; ends_on?: string; description?: string; url?: string }
defineProps<{ credentials: Credential[] }>();
const page = usePage<Shared>();
const sections = [
    { kind: 'Experience', label: 'Professional experience', icon: BriefcaseBusiness },
    { kind: 'Education', label: 'Education', icon: GraduationCap },
    { kind: 'Certification', label: 'Certifications', icon: Award },
];
function date(value?: string) {
    return value ? new Intl.DateTimeFormat('en', { month: 'short', year: 'numeric', timeZone: 'UTC' }).format(new Date(value + 'T00:00:00Z')) : '';
}
</script>

<template>
    <PublicLayout>
        <Head title="About" />
        <div class="container-shell page-shell">
            <header class="page-heading">
                <p class="eyebrow">About</p><h1>{{ page.props.profile?.name ?? 'Aloe Gel Fernandez' }}</h1>
                <p class="muted prose-text">{{ page.props.profile?.bio }}</p>
                <Button v-if="page.props.resumeAvailable" as-child variant="outline" class="mt-6">
                    <a :href="resume().url"><Download :size="17" aria-hidden="true"/> Download résumé</a>
                </Button>
            </header>
            <section v-for="section in sections" :key="section.kind" class="content-section">
                <h2><component :is="section.icon" :size="23" class="accent" aria-hidden="true"/> {{ section.label }}</h2>
                <ol v-if="credentials.some(record => record.kind === section.kind)" class="timeline">
                    <li v-for="record in credentials.filter(record => record.kind === section.kind)" :key="record.id" class="panel timeline-entry">
                        <p v-if="record.starts_on || record.ends_on" class="eyebrow">{{ [date(record.starts_on), date(record.ends_on)].filter(Boolean).join(' – ') }}</p>
                        <h3>{{ record.title }}</h3><p class="muted">{{ record.organization }}</p>
                        <p v-if="record.description" class="prose-text mt-3">{{ record.description }}</p>
                        <a v-if="record.url" :href="record.url" class="text-link mt-3">View reference</a>
                    </li>
                </ol>
                <EmptyState v-else :title="`No ${section.label.toLowerCase()} listed yet`"/>
            </section>
            <InquiryCTA />
        </div>
    </PublicLayout>
</template>
