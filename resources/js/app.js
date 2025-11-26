import '../css/app.css';
import './bootstrap';

import { createApp, h } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

// --- INICIO DE CONFIGURACIÓN VUETIFY ---
import 'vuetify/styles'; // Estilos CSS de Vuetify
import { createVuetify } from 'vuetify';
import * as components from 'vuetify/components';
import * as directives from 'vuetify/directives';

// MDI Icons (Material Design Icons)
import '@mdi/font/css/materialdesignicons.css';

const vuetify = createVuetify({
    components,
    directives,
    // Puedes personalizar el tema de Vuetify aquí si lo deseas
    theme: {
        themes: {
            light: {
                colors: {
                    primary: '#1976D2',
                    secondary: '#424242',
                    accent: '#82B1FF',
                    error: '#FF5252',
                    info: '#2196F3',
                    success: '#4CAF50',
                    warning: '#FFC107',
                },
            },
        },
    },
});
// --- FIN DE CONFIGURACIÓN VUETIFY ---

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin) // 1. Plugin de Inertia
            .use(ZiggyVue) // 2. Plugin de Ziggy para rutas Laravel
            .use(vuetify) // 3. Plugin de Vuetify (¡Agregado aquí!)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});
