import '../css/app.css';
import '@fontsource-variable/inter';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePage } from '@/lib/pages';
import { createApp, createSSRApp, h } from 'vue';

createInertiaApp({
    resolve: resolvePage,
    title: (title) => title && title !== 'Aloe Gel Fernandez' ? `${title} | Aloe Gel Fernandez` : 'Aloe Gel Fernandez',
    setup({ el, App, props, plugin }) {
        const factory = el.hasChildNodes() ? createSSRApp : createApp;
        factory({ render: () => h(App, props) }).use(plugin).mount(el);
    },
    progress: { color: '#818cf8' },
});
