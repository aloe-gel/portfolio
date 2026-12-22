import type { DefineComponent } from 'vue';

const pages = import.meta.glob<{ default: DefineComponent }>('../pages/**/*.vue');

export async function resolvePage(name: string) {
    const load = pages[`../pages/${name}.vue`];
    if (!load) throw new Error(`Unknown Inertia page: ${name}`);
    return (await load()).default;
}
