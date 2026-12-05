import { getCurrentInstance, reactive, watchEffect } from 'vue';
import ApplicationService from '@/services/application.js';

/**
 * Shared by the step forms: the answers (saved ones, else the defaults), "Next" enabled
 * only when every required answer is there, and saving with PUT .../steps/{step}.
 */
export function useStep(props, emit, step, defaults, isComplete) {
    const { proxy } = getCurrentInstance();
    const saved = props.application.data?.[step] ?? {};
    const form = reactive({ ...defaults, ...saved });

    // 'post': runs after the step component has finished setting up its own computed values.
    watchEffect(() => emit('valid', isComplete(form)), { flush: 'post' });

    async function save(extra = {}) {
        const body = await proxy.update(ApplicationService.stepUrl(props.application.id, step), { ...form, ...extra }, 'put');

        if (body?.success) {
            emit('saved', body.data);
        }

        return body;
    }

    return { form, save };
}

export const filled = (...values) => values.every((value) => value !== undefined && value !== null && String(value).trim() !== '');
