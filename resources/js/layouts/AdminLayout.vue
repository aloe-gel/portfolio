<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowUpRight, LayoutDashboard, LogOut, PanelLeft } from 'lucide-vue-next';
import { home, logout } from '@/routes';
import { dashboard } from '@/routes/admin';
import { index } from '@/routes/admin/content';
import ThemeToggle from '@/components/ThemeToggle.vue';
import FlashToast from '@/components/FlashToast.vue';
import Button from '@/components/ui/Button.vue';
import type { Shared } from '@/types';

const page = usePage<Shared>();
function active(url: string) {
    const current = page.url.split('?')[0];
    return current === url || (url !== '/admin' && current.startsWith(url + '/'));
}
</script>

<template>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <Link class="brand" :href="dashboard()"><span class="brand-icon"><PanelLeft :size="19" aria-hidden="true"/></span> Portfolio studio</Link>
            <nav class="admin-nav" aria-label="Administration">
                <Link :href="dashboard()" :aria-current="active(dashboard().url) ? 'page' : undefined"><LayoutDashboard :size="16"/> Overview</Link>
                <Link v-for="resource in page.props.adminResources" :key="resource.key" :href="index(resource.key)" :aria-current="active(index(resource.key).url) ? 'page' : undefined">{{ resource.label }}</Link>
            </nav>
        </aside>
        <div class="admin-area">
            <div class="admin-top">
                <Link :href="home()" class="text-link">View site <ArrowUpRight :size="15"/></Link>
                <div class="flex items-center gap-2"><ThemeToggle/><Button as-child variant="outline" size="sm"><Link :href="logout()" as="button" method="post"><LogOut :size="16"/> Sign out</Link></Button></div>
            </div>
            <main id="main-content" class="admin-content" tabindex="-1"><slot/></main>
        </div>
    </div>
    <FlashToast/>
</template>
