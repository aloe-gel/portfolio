<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight } from 'lucide-vue-next';
import type { Paginated } from '@/types';
import Button from './ui/Button.vue';

defineProps<{ items: Paginated<unknown> }>();
</script>

<template>
    <nav v-if="items.last_page > 1" aria-label="Pagination" class="mt-8 flex flex-wrap items-center justify-between gap-4">
        <Button v-if="items.prev_page_url" as-child variant="outline" size="sm"><Link :href="items.prev_page_url"><ArrowLeft :size="15"/> Previous</Link></Button>
        <span v-else></span>
        <span class="muted text-sm">Page {{ items.current_page }} of {{ items.last_page }}</span>
        <Button v-if="items.next_page_url" as-child variant="outline" size="sm"><Link :href="items.next_page_url">Next <ArrowRight :size="15"/></Link></Button>
        <span v-else></span>
    </nav>
</template>
