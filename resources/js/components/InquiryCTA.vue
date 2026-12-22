<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowUpRight } from 'lucide-vue-next';
import { contact } from '@/routes';
import Button from './ui/Button.vue';
</script>

<template>
    <section class="cta panel">
        <div><h2>Have a project in mind?</h2><p class="muted">Tell me what you’re building and where you need a hand.</p></div>
        <Button as-child><Link :href="contact()">Get in touch <ArrowUpRight :size="17" aria-hidden="true"/></Link></Button>
    </section>
</template>
