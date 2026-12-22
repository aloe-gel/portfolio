<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from 'lucide-vue-next';
import { index, store, update } from '@/routes/admin/content';
import AdminLayout from '@/layouts/AdminLayout.vue';
import Button from '@/components/ui/Button.vue';

interface Field { name: string; label: string; type: string; options: string[] }
type Value = string | number | boolean | number[] | File | null;
const props = defineProps<{
    resource: string; label: string; singleton: boolean; record: Record<string, Value>; fields: Field[];
    technologies: { id: number; label: string }[]; projects: { id: number; label: string }[];
    filePreview: string | null;
}>();
const title = computed(() => props.singleton ? props.label : props.record.id ? `Edit ${props.label.toLowerCase()}` : `Add record · ${props.label}`);
const initial: Record<string, Value> = {};
for (const field of props.fields) {
    initial[field.name] = props.record[field.name] ?? ({
        checkbox: false, number: 0, technologies: [], file: null,
    } as Record<string, Value>)[field.type] ?? '';
}
const form = useForm({ values: initial });
function value(name: string) { return String(form.values[name] ?? ''); }
function hasTechnology(id: number) {
    const selected = form.values.technology_ids;
    return Array.isArray(selected) && selected.includes(id);
}
function toggleTechnology(id: number) {
    const selected = form.values.technology_ids;
    if (Array.isArray(selected)) {
        form.values.technology_ids = selected.includes(id) ? selected.filter(item => item !== id) : [...selected, id];
    }
}
function error(name: string) {
    const errors = form.errors as Record<string, string>;
    return errors[name] || errors[Object.keys(errors).find(key => key.startsWith(name + '.')) ?? ''];
}
function submit() {
    const id = Number(props.record.id);
    form.transform(({ values }) => ({ ...values, ...(id && !props.singleton ? { _method: 'put' } : {}) }))
        .post(id && !props.singleton ? update([props.resource, id]).url : store(props.resource).url,
            { preserveScroll: true, forceFormData: true });
}
</script>

<template>
    <AdminLayout>
        <Head :title="title"/>
        <Link v-if="!singleton" :href="index(resource)" class="text-link mb-6"><ArrowLeft :size="17"/> {{ label }}</Link>
        <header class="admin-heading"><h1>{{ title }}</h1></header>
        <form class="panel form-panel max-w-3xl" @submit.prevent="submit">
            <div v-if="filePreview" class="mb-5">
                <img v-if="resource === 'screenshots'" :src="filePreview" :alt="String(record.alt)" class="max-h-60 rounded-lg object-contain">
                <a v-else :href="filePreview" class="text-link">Download current PDF</a>
            </div>
            <p v-if="Object.keys(form.errors).length" role="alert" class="error-text mb-5">Review the highlighted fields and try again.</p>
            <div class="grid gap-5">
                <div v-for="field in fields" :key="field.name" class="field">
                    <fieldset v-if="field.type === 'technologies'" :aria-describedby="error(field.name) ? field.name + '-error' : undefined">
                        <legend>{{ field.label }}</legend>
                        <div v-if="technologies.length" class="mt-2 flex flex-wrap gap-x-5 gap-y-2">
                            <label v-for="tech in technologies" :key="tech.id" class="check-label"><input type="checkbox" :checked="hasTechnology(tech.id)" @change="toggleTechnology(tech.id)"> {{ tech.label }}</label>
                        </div>
                        <p v-else class="muted mt-2 text-sm">Add technologies before assigning them to this project.</p>
                    </fieldset>
                    <label v-else-if="field.type === 'checkbox'" class="check-label"><input :id="field.name" v-model="form.values[field.name]" type="checkbox" :aria-describedby="error(field.name) ? field.name + '-error' : undefined"> {{ field.label }}</label>
                    <template v-else>
                        <label :for="field.name">{{ field.label }}</label>
                        <textarea v-if="field.type === 'textarea'" :id="field.name" :value="value(field.name)" rows="4" :aria-invalid="!!error(field.name)" :aria-describedby="error(field.name) ? field.name + '-error' : undefined" @input="form.values[field.name] = ($event.target as HTMLTextAreaElement).value"></textarea>
                        <select v-else-if="field.type === 'select' || field.type === 'projects'" :id="field.name" :value="value(field.name)" :aria-invalid="!!error(field.name)" :aria-describedby="error(field.name) ? field.name + '-error' : undefined" @change="form.values[field.name] = ($event.target as HTMLSelectElement).value">
                            <option value="">Select an option</option>
                            <option v-for="option in field.options" :key="option">{{ option }}</option>
                            <template v-if="field.type === 'projects'"><option v-for="project in projects" :key="project.id" :value="project.id">{{ project.label }}</option></template>
                        </select>
                        <input v-else-if="field.type === 'file'" :id="field.name" type="file" :accept="resource === 'resumes' ? '.pdf' : '.jpg,.jpeg,.png,.webp'" :aria-invalid="!!error(field.name)" :aria-describedby="error(field.name) ? field.name + '-error' : undefined" @change="form.values[field.name] = ($event.target as HTMLInputElement).files?.[0] ?? null">
                        <input v-else :id="field.name" :type="field.type" :value="value(field.name)" :aria-invalid="!!error(field.name)" :aria-describedby="error(field.name) ? field.name + '-error' : undefined" @input="form.values[field.name] = ($event.target as HTMLInputElement).value">
                    </template>
                    <p v-if="error(field.name)" :id="field.name + '-error'" class="error-text">{{ error(field.name) }}</p>
                </div>
            </div>
            <progress v-if="form.progress" class="mt-5 w-full" :value="form.progress.percentage" max="100" aria-label="Upload progress"></progress>
            <Button class="mt-6" type="submit" :disabled="form.processing"><Save :size="17"/> {{ form.processing ? 'Saving…' : 'Save changes' }}</Button>
        </form>
    </AdminLayout>
</template>
