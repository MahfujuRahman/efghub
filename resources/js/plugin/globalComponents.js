import Button from '../components/form/Button.vue';
import Error from '../components/Error.vue';
import Input from '../components/form/Input.vue';

/** Components every Vue page can use without importing them. */
const components = {
    Button,
    Error,
    Input,
};

export default {
    install(app) {
        Object.entries(components).forEach(([name, component]) => {
            app.component(name, component);
        });
    },
};
