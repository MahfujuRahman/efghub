import './bootstrap.js';
import './pwa.js';

import { createApp } from 'vue';
import { createPinia } from 'pinia';
import App from './App.vue';
import router from './route/index.js';
import globalComponents from './plugin/globalComponents.js';
import crud from './mixins/crud.js';

const mountElement = document.getElementById('app');

if (mountElement) {
    const app = createApp(App);

    app.use(createPinia());
    app.use(router);
    app.use(globalComponents);
    app.use(crud);

    app.config.globalProperties.$toast = window.$toast;
    app.config.globalProperties.$swal = window.Swal;

    app.mount(mountElement);
}
