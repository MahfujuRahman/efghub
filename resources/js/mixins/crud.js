import api from '../services/api.js';
import { useLoadingStore } from '../stores/loadingStore.js';
import { useValidationStore } from '../stores/validationStore.js';

const genericErrorMessage = 'Something went wrong. Please try again.';

/**
 * Global store(url, data) and update(url, data, method) helpers.
 *
 * Reads the API envelope { success, message, data, meta }. A 422 puts the
 * errors into the validation store so <Input> shows them under each field.
 * Never reloads or redirects: the caller decides what happens next.
 */
async function submit(url, data, method) {
    const loading = useLoadingStore();
    const validation = useValidationStore();

    validation.clear();
    loading.setIsLoadingTrue();

    try {
        const response = await api.request({ url, method, data });
        const body = response.data ?? {};

        if (body.success === true) {
            if (body.message) {
                window.$toast(body.message, 'success');
            }

            return body;
        }

        window.$toast(body.message || genericErrorMessage, 'error');

        return body;
    } catch (error) {
        if (error.response?.status === 422) {
            validation.setErrors(error.response.data?.errors);
            window.$toast(error.response.data?.message || 'Please check the highlighted fields.', 'error');
        } else {
            window.$toast(error.response?.data?.message || genericErrorMessage, 'error');
        }

        return error.response?.data ?? null;
    } finally {
        loading.setIsLoadingFalse();
    }
}

export default {
    install(app) {
        app.config.globalProperties.store = (url, data) => submit(url, data, 'post');

        app.config.globalProperties.update = (url, data, method = 'put') => submit(url, data, method);
    },
};
