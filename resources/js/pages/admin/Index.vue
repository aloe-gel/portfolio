<script setup lang="ts">
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Plus, Search, Trash2 } from 'lucide-vue-next';
import { create, destroy, edit, index } from '@/routes/admin/content';
import AdminLayout from '@/layouts/AdminLayout.vue';
import Button from '@/components/ui/Button.vue';
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue';
import EmptyState from '@/components/EmptyState.vue';
import Pagination from '@/components/Pagination.vue';
import type { Paginated } from '@/types';

type Row = { id: number; updated_at: string; [key: string]: string | number };
const props = defineProps<{ label: string; resource: string; display: string; search: string; rows: Paginated<Row> }>();
const q = ref(props.search);
const pending = ref<Row | null>(null);
const dialogOpen = ref(false);
const error = ref('');
watch(() => [props.resource, props.search], () => { q.value = props.search; pending.value = null; dialogOpen.value = false; error.value = ''; });
function search() {
    router.get(index(props.resource).url, q.value.trim() ? { q: q.value.trim() } : {}, { preserveScroll: true, preserveState: true });
}
function remove() {
    const row = pending.value;
    pending.value = null;
    if (!row) return;
    router.delete(destroy([props.resource, row.id]).url, { preserveScroll: true, onError: () => { error.value = 'The record could not be deleted.'; } });
}
function selectDelete(row: Row) {
    pending.value = row;
    dialogOpen.value = true;
}
</script>

<template>
    <AdminLayout>
        <Head :title="label"/>
        <header class="admin-heading"><h1>{{ label }}</h1><Button as-child><Link :href="create(resource)"><Plus :size="17"/> Add record</Link></Button></header>
        <form class="flex items-end gap-3 mb-6" @submit.prevent="search">
            <label class="field grow max-w-sm"><span>Search records</span><input v-model="q" type="search" maxlength="100"></label>
            <Button type="submit" variant="outline"><Search :size="16"/> Search</Button>
        </form>
        <p v-if="error" class="error-text mb-3" role="alert">{{ error }}</p>
        <div v-if="rows.data.length" class="panel table-wrap">
            <table>
                <thead><tr><th scope="col">Record</th><th scope="col" class="hidden sm:table-cell">Updated</th><th scope="col">Actions</th></tr></thead>
                <tbody>
                    <tr v-for="row in rows.data" :key="row.id">
                        <th scope="row">{{ row[display] }}</th><td class="hidden sm:table-cell muted">{{ row.updated_at.slice(0, 10) }}</td>
                        <td><div class="flex justify-end gap-2">
                            <Button as-child variant="ghost" size="icon"><Link :href="edit([resource, row.id])" :aria-label="`Edit ${row[display]}`"><Pencil :size="17"/></Link></Button>
                            <Button variant="ghost" size="icon" type="button" :aria-label="`Delete ${row[display]}`" @click="selectDelete(row)"><Trash2 :size="17"/></Button>
                        </div></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <EmptyState v-else :title="q ? 'No matching records' : 'No records yet'"/>
        <Pagination :items="rows"/>
        <ConfirmDialog v-model:open="dialogOpen" title="Delete this record?" :description="resource === 'projects' ? 'This permanently deletes the project and its screenshots.' : 'This permanently deletes the selected record.'" @confirm="remove"/>
    </AdminLayout>
</template>
