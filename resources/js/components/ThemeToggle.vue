<script setup lang="ts">
import { Moon, Sun } from 'lucide-vue-next';
import Button from './ui/Button.vue';

function toggle() {
    const dark = document.documentElement.classList.toggle('dark');
    try { localStorage.setItem('portfolio-theme', dark ? 'dark' : 'light'); } catch {}
}
</script>

<template>
    <Button variant="outline" size="icon" type="button" aria-label="Switch color theme" title="Switch color theme" @click="toggle">
        <Sun class="hidden dark:block" :size="17" aria-hidden="true" />
        <Moon class="dark:hidden" :size="17" aria-hidden="true" />
    </Button>
</template>
