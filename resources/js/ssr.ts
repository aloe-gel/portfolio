import { createInertiaApp } from '@inertiajs/vue3';
import createServer from '@inertiajs/vue3/server';
import { renderToString } from '@vue/server-renderer';
import { createSSRApp, h, type App as VueApp } from 'vue';
import { resolvePage } from '@/lib/pages';

createServer(page => {
    let app: VueApp;

    return createInertiaApp({
        page,
        resolve: resolvePage,
        title: (title) => title && title !== 'Aloe Gel Fernandez' ? `${title} | Aloe Gel Fernandez` : 'Aloe Gel Fernandez',
        setup: ({ App, props, plugin }) => {
            app = createSSRApp({ render: () => h(App, props) }).use(plugin);
            return app;
        },
        // Inertia 2's Vue adapter interpolates the nested render result before
        // awaiting it. Render the app first, then serialize the hydration root.
        async render() {
            const html = await renderToString(app);

            return renderToString(createSSRApp({
                render: () => h('div', { id: 'app', 'data-page': JSON.stringify(page), innerHTML: html }),
            }));
        },
    });
});
