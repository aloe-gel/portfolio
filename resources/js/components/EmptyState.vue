<script setup lang="ts">
import { FolderOpen } from 'lucide-vue-next';
defineProps<{ title: string; description?: string }>();
</script>

<template>
    <div class="empty-state panel">
        <FolderOpen class="accent" :size="28" aria-hidden="true"/>
        <h2 class="text-lg font-semibold">{{ title }}</h2>
        <p v-if="description" class="muted">{{ description }}</p>
        <slot/>
    </div>
</template>
