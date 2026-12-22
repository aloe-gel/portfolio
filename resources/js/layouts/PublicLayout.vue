<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowUpRight, CodeXml, Menu, X } from 'lucide-vue-next';
import { home, about, contact, services } from '@/routes';
import { index as projectIndex } from '@/routes/projects';
import { index as blogIndex } from '@/routes/blog';
import Button from '@/components/ui/Button.vue';
import ThemeToggle from '@/components/ThemeToggle.vue';
import FlashToast from '@/components/FlashToast.vue';
import type { Shared } from '@/types';

const page = usePage<Shared>();
const expanded = ref(false);
const nav = computed(() => [
    { label: 'Home', url: home().url },
    { label: 'About', url: about().url },
    { label: 'Projects', url: projectIndex().url },
    { label: 'Services', url: services().url },
    ...(page.props.site?.blog_enabled ? [{ label: 'Writing', url: blogIndex().url }] : []),
]);
const path = computed(() => page.url.split('?')[0]);
const active = (url: string) => path.value === url || (url !== '/' && path.value.startsWith(url + '/'));
watch(() => page.url, () => { expanded.value = false; });
</script>

<template>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="site-header" @keydown.esc="expanded = false">
        <div class="container-shell header-inner">
            <Link :href="home()" class="brand" :aria-label="`${page.props.profile?.name ?? 'Aloe Gel Fernandez'}, home`">
                <span class="brand-icon"><CodeXml :size="20" aria-hidden="true"/></span>
                <span>{{ page.props.profile?.name ?? 'Aloe Gel Fernandez' }}</span>
            </Link>
            <nav aria-label="Main navigation" class="primary-nav">
                <Link v-for="item in nav" :key="item.url" :href="item.url" :aria-current="active(item.url) ? 'page' : undefined">{{ item.label }}</Link>
            </nav>
            <div class="flex items-center gap-2.5">
                <ThemeToggle />
                <Button as-child variant="outline" size="sm" class="hidden md:inline-flex">
                    <Link :href="contact()">Let's talk <ArrowUpRight :size="15" aria-hidden="true"/></Link>
                </Button>
                <Button class="md:hidden" variant="outline" size="icon" type="button" aria-controls="mobile-nav" :aria-expanded="expanded" :aria-label="expanded ? 'Close menu' : 'Open menu'" @click="expanded = !expanded">
                    <X v-if="expanded" :size="18"/><Menu v-else :size="18"/>
                </Button>
            </div>
        </div>
        <nav v-if="expanded" id="mobile-nav" aria-label="Mobile navigation" class="mobile-nav md:hidden">
            <Link v-for="item in nav" :key="item.url" :href="item.url" :aria-current="active(item.url) ? 'page' : undefined" @click="expanded = false">{{ item.label }}</Link>
            <Link :href="contact()" @click="expanded = false">Contact</Link>
        </nav>
    </header>
    <main id="main-content" tabindex="-1"><slot/></main>
    <footer class="site-footer">
        <div class="container-shell footer-inner">
            <div>
                <Link :href="home()" class="brand"><span class="brand-icon"><CodeXml :size="18"/></span>{{ page.props.profile?.name ?? 'Aloe Gel Fernandez' }}</Link>
                <p class="muted mt-3 text-sm">{{ page.props.profile?.headline }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-x-6 gap-y-3 text-sm">
                <a v-for="link in page.props.socials" :key="link.id" :href="link.url" class="text-link">{{ link.label }} <ArrowUpRight :size="14" aria-hidden="true"/></a>
                <Link :href="contact()" class="text-link">Contact <ArrowUpRight :size="14" aria-hidden="true"/></Link>
            </div>
        </div>
    </footer>
    <FlashToast />
</template>
