/**
 * Shared admin behaviour (social-cart-app helpers/core.js pattern, audit fixes applied):
 *  - `.axios_form`: AJAX submit, loading button, 422 errors under each field, toast, redirect;
 *  - `data-action` buttons handled by event delegation (no inline onclick, CSP-ready);
 *  - `window.confirmSubmission()` (SweetAlert2) for actions that need a yes;
 *  - session flash messages (`[data-flash]`) shown as toasts.
 */

const GENERIC_ERROR = 'Something went wrong. Please try again.';

/**
 * Ask before a destructive or important action. Resolves true when confirmed.
 */
export async function confirmSubmission(text = 'Please confirm this action.', confirmText = 'Yes, continue') {
    const result = await window.Swal.fire({
        title: 'Are you sure?',
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        focusCancel: true,
    });

    return result.isConfirmed === true;
}

window.confirmSubmission = confirmSubmission;

const setLoading = (form, loading) => {
    form.querySelectorAll('button[type="submit"]').forEach((button) => {
        button.disabled = loading;
        button.setAttribute('aria-busy', loading ? 'true' : 'false');
        button.querySelector('[data-loading-icon]')?.classList.toggle('hidden', !loading);
    });
};

const clearErrors = (form) => {
    form.querySelectorAll('[data-error-for]').forEach((element) => {
        element.textContent = '';
        element.classList.add('hidden');
    });
    form.querySelectorAll('[aria-invalid="true"]').forEach((input) => {
        input.removeAttribute('aria-invalid');
        input.classList.remove('border-danger');
        input.classList.add('border-line-strong');
    });
};

/**
 * Laravel 422 keys use dots for arrays (`items.0.name`); inputs use brackets (`items[0][name]`).
 */
const inputNameFor = (key) => key.split('.').map((part, index) => (index === 0 ? part : `[${part}]`)).join('');

const showErrors = (form, errors = {}) => {
    let firstInput = null;

    Object.entries(errors).forEach(([key, messages]) => {
        const message = Array.isArray(messages) ? messages[0] : String(messages);
        const errorElement = form.querySelector(`[data-error-for="${CSS.escape(key)}"]`);
        const input = form.querySelector(`[name="${CSS.escape(inputNameFor(key))}"]`);

        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.remove('hidden');
        }

        if (input) {
            input.setAttribute('aria-invalid', 'true');
            input.classList.remove('border-line-strong');
            input.classList.add('border-danger');
            firstInput ??= input;
        }
    });

    firstInput?.focus();
};

const goTo = (url, delay = 0) => {
    window.setTimeout(() => {
        if (url) {
            window.location.assign(url);
        } else {
            window.location.reload();
        }
    }, delay);
};

const submitAxiosForm = async (form) => {
    // Always the form's own method (POST); Laravel reads PUT/PATCH/DELETE from the @method field.
    const method = form.getAttribute('method')?.toUpperCase() ?? 'POST';

    setLoading(form, true);
    clearErrors(form);

    try {
        const { data: response } = await window.axios({
            url: form.getAttribute('action'),
            method,
            data: new FormData(form),
        });

        // Same rules as social-cart-app's core.js: toast type, then go to route / redirect_to (reload when empty).
        const type = response.type && response.flash_type === '' ? response.type : response.flash_type;

        if (response.status) {
            window.$toast(response.success ?? response.message, type);
            form.reset();
            goTo(response.route ?? response.redirect_to, response.delay);
        } else {
            window.$toast(response.error ?? response.message ?? GENERIC_ERROR, 'error');
        }
    } catch (error) {
        const status = error.response?.status;
        const body = error.response?.data ?? {};

        if (status === 422) {
            showErrors(form, body.errors);
            window.$toast(body.message || 'Please correct the highlighted fields.', 'error');
        } else if (status === 419) {
            window.$toast('Your session has expired. The page will reload.', 'warning');
            goTo(null, 1500);
        } else if (status === 401) {
            window.$toast(body.message || 'Please sign in again.', 'warning');
            goTo(null, 1500);
        } else {
            window.$toast(body.message || GENERIC_ERROR, 'error');
        }
    } finally {
        setLoading(form, false);
    }
};

document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.classList.contains('axios_form')) {
        return;
    }

    event.preventDefault();
    await submitAxiosForm(form);
});

const actions = {
    'toggle-password': (button) => {
        const input = document.getElementById(button.dataset.target);

        if (!input) {
            return;
        }

        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', show ? 'true' : 'false');

        const showIcon = button.querySelector('[data-icon-show]');
        const hideIcon = button.querySelector('[data-icon-hide]');

        if (showIcon && hideIcon) {
            showIcon.classList.toggle('hidden', show);
            hideIcon.classList.toggle('hidden', !show);
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        } else {
            button.textContent = show ? 'Hide' : 'Show';
        }
    },
};

// Demo login box on the sign-in page (APP_ENV=local only): fill the form with the demo Super Administrator.
actions['fill-demo-login'] = (button) => {
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    if (email && password) {
        email.value = button.dataset.email ?? '';
        password.value = button.dataset.password ?? '';
        password.focus();
    }
};

// DataTable row buttons (social-cart-app deleteItem / changeStatus, no inline onclick): x-action renders
// <button data-action="delete-item|change-status" data-url="…">. Both confirm first; the status change is a POST.
const runRowAction = async (button, request, confirmText, confirmButtonText) => {
    const url = button.dataset.url;

    if (!url) {
        window.$toast('The action address is missing.', 'error');
        return;
    }

    if (!(await confirmSubmission(confirmText, confirmButtonText))) {
        return;
    }

    try {
        const { data: response } = await request(url);
        window.$toast(response.message, response.flash_type || (response.status ? 'success' : 'error'));
        goTo(response.redirect_to, response.delay);
    } catch (error) {
        window.$toast(error.response?.data?.message || GENERIC_ERROR, 'error');
    }
};

actions['delete-item'] = (button) => runRowAction(button, (url) => window.axios.delete(url), "You won't be able to revert this!", 'Yes, delete it');

actions['change-status'] = (button) => runRowAction(button, (url) => window.axios.post(url), 'You want to change the status.', 'Yes, change it');

// Filter panel above a DataTable (x-filter-panel): open/close it. Filtering itself is in dataTable/datatables-tailwind.js.
actions['toggle-filter'] = () => {
    const filterSection = document.querySelector('.filterSection');

    if (!filterSection) {
        return;
    }

    if (filterSection.classList.contains('show')) {
        filterSection.style.maxHeight = `${filterSection.scrollHeight}px`;
        filterSection.style.opacity = '1';
        requestAnimationFrame(() => {
            filterSection.style.maxHeight = '0';
            filterSection.style.opacity = '0';
        });
        filterSection.addEventListener('transitionend', () => filterSection.classList.remove('show'), { once: true });
    } else {
        filterSection.classList.add('show');
        filterSection.style.maxHeight = `${filterSection.scrollHeight}px`;
        filterSection.style.opacity = '1';
        filterSection.addEventListener('transitionend', () => {
            filterSection.style.maxHeight = 'none';
        }, { once: true });
    }
};

window.adminActions = actions;

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-action]');
    const handler = button ? actions[button.dataset.action] : undefined;

    if (handler) {
        event.preventDefault();
        handler(button, event);
    }
});

// Caps Lock warning under password fields marked data-caps-check (social-cart-app login page).
['keydown', 'keyup'].forEach((eventName) => {
    document.addEventListener(eventName, (event) => {
        const input = event.target;

        if (!(input instanceof HTMLInputElement) || input.dataset.capsCheck === undefined || typeof event.getModifierState !== 'function') {
            return;
        }

        input.closest('form')?.querySelector('[data-caps-warning]')?.classList.toggle('hidden', !event.getModifierState('CapsLock'));
    });
});

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-flash]').forEach((element) => {
        window.$toast(element.textContent.trim(), element.dataset.flash);
    });
});
