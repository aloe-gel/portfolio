<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { ArrowUpRight, Send } from 'lucide-vue-next';
import { send } from '@/routes/contact';
import PublicLayout from '@/layouts/PublicLayout.vue';
import Button from '@/components/ui/Button.vue';
import type { Service, Shared } from '@/types';

const props = defineProps<{ services: Service[]; budgets: string[]; selectedService: string }>();
const page = usePage<Shared>();
const form = useForm({
    name: '', email: '',
    service: props.services.some(service => service.title === props.selectedService) ? props.selectedService : '',
    budget: '', message: '', website: '',
});
function submit() {
    form.post(send().url, { preserveScroll: true, onSuccess: () => form.reset() });
}
</script>

<template>
    <PublicLayout>
        <Head title="Contact"/>
        <div class="container-shell page-shell">
            <div class="contact-grid">
                <header class="page-heading">
                    <p class="eyebrow">Contact</p><h1>Let’s talk about your project.</h1>
                    <p class="muted">Share what you’re building, what you need, and any timeline you have in mind.</p>
                    <p v-if="page.props.profile?.availability" class="status-pill mt-6"><span :class="{ available: page.props.profile.available }"></span>{{ page.props.profile.availability }}</p>
                    <div class="mt-6 flex flex-wrap gap-4"><a v-for="link in page.props.socials" :key="link.id" :href="link.url" class="text-link">{{ link.label }} <ArrowUpRight :size="15"/></a></div>
                </header>
                <form class="panel form-panel" @submit.prevent="submit">
                    <div v-if="page.props.flash?.success" role="status" class="notice mb-5">{{ page.props.flash.success }}</div>
                    <p v-if="Object.keys(form.errors).length" role="alert" class="error-text mb-4">Review the highlighted fields and try again.</p>
                    <div class="form-grid">
                        <div class="field"><label for="inquiry-name">Name</label><input id="inquiry-name" v-model="form.name" autocomplete="name" required maxlength="120" :aria-invalid="!!form.errors.name" :aria-describedby="form.errors.name ? 'error-name' : undefined"><span v-if="form.errors.name" id="error-name" class="error-text">{{ form.errors.name }}</span></div>
                        <div class="field"><label for="inquiry-email">Email</label><input id="inquiry-email" v-model="form.email" type="email" autocomplete="email" required maxlength="254" :aria-invalid="!!form.errors.email" :aria-describedby="form.errors.email ? 'error-email' : undefined"><span v-if="form.errors.email" id="error-email" class="error-text">{{ form.errors.email }}</span></div>
                        <div class="field"><label for="inquiry-service">Service</label><select id="inquiry-service" v-model="form.service" required :aria-invalid="!!form.errors.service" :aria-describedby="form.errors.service ? 'error-service' : undefined"><option value="" disabled>Select a service</option><option v-for="service in services" :key="service.id">{{ service.title }}</option></select><span v-if="form.errors.service" id="error-service" class="error-text">{{ form.errors.service }}</span></div>
                        <div class="field"><label for="inquiry-budget">Budget (USD)</label><select id="inquiry-budget" v-model="form.budget" required :aria-invalid="!!form.errors.budget" :aria-describedby="form.errors.budget ? 'error-budget' : undefined"><option value="" disabled>Select a budget</option><option v-for="budget in budgets" :key="budget">{{ budget }}</option></select><span v-if="form.errors.budget" id="error-budget" class="error-text">{{ form.errors.budget }}</span></div>
                        <div class="field sm:col-span-2"><label for="inquiry-message">Project details</label><textarea id="inquiry-message" v-model="form.message" rows="6" required minlength="20" maxlength="5000" :aria-invalid="!!form.errors.message" :aria-describedby="form.errors.message ? 'error-message' : undefined"></textarea><span v-if="form.errors.message" id="error-message" class="error-text">{{ form.errors.message }}</span></div>
                    </div>
                    <div hidden aria-hidden="true"><label for="inquiry-website">Leave blank</label><input id="inquiry-website" v-model="form.website" tabindex="-1" autocomplete="off"></div>
                    <p v-if="!services.length" class="muted mt-5 text-sm">Project inquiries are temporarily unavailable.</p>
                    <Button type="submit" class="mt-6" :disabled="form.processing || !services.length"><Send :size="16" aria-hidden="true"/> {{ form.processing ? 'Sending…' : 'Send inquiry' }}</Button>
                </form>
            </div>
        </div>
    </PublicLayout>
</template>
