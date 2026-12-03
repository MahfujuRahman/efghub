// x-form.media-selector: preview of the picked image, drag & drop onto the upload box, and the ✕ button
// that discards a newly picked file or deletes the saved image (after a confirm) through the box's
// data-delete-route (social-cart-app media-selector.js + core.js getImagePreview, no inline onchange).

const showPreview = (zone, input) => {
    const img = document.getElementById(zone.dataset.previewId);

    if (!img) {
        return;
    }

    const defaultSrc = img.dataset.default || '';
    const file = input.files && input.files[0];

    if (!file) {
        img.src = zone.dataset.savedSrc || defaultSrc;
        return;
    }

    if (!file.type.startsWith('image/') || file.type === 'image/svg+xml') {
        window.$toast('Please select a PNG, JPG or WEBP image.', 'error');
        input.value = '';
        img.src = zone.dataset.savedSrc || defaultSrc;
        return;
    }

    const reader = new FileReader();
    reader.onload = (event) => {
        img.src = event.target.result;
    };
    reader.readAsDataURL(file);
};

const initDropzone = (zone) => {
    const input = zone.querySelector('input[type="file"]');
    if (!input) return;

    const removeBtn = zone.querySelector('.media-remove');
    const img = zone.querySelector('img.uploaded-media');

    ['dragenter', 'dragover'].forEach((type) => {
        zone.addEventListener(type, (e) => {
            e.preventDefault();
            zone.classList.add('border-accent');
        });
    });
    ['dragleave', 'dragend', 'drop'].forEach((type) => {
        zone.addEventListener(type, (e) => {
            e.preventDefault();
            zone.classList.remove('border-accent');
        });
    });
    zone.addEventListener('drop', (e) => {
        if (e.dataTransfer && e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });

    const hasSaved = () => !!zone.dataset.savedSrc;
    // A saved image can only be removed when the form gives a delete route (branding logo/favicon);
    // otherwise the ✕ would only clear the preview and the image would stay on the website.
    const canRemoveSaved = () => hasSaved() && !!zone.dataset.deleteRoute;

    // Back to the empty prompt (transparent placeholder), no server call.
    const clearToEmpty = () => {
        input.value = '';
        if (img) {
            img.src = img.dataset.default || '';
        }
        if (removeBtn) removeBtn.style.display = 'none';
    };

    // Edit mode: a saved image shows the ✕ straight away.
    if (removeBtn && canRemoveSaved()) removeBtn.style.display = 'flex';

    input.addEventListener('change', () => {
        showPreview(zone, input);
        if (removeBtn && input.files && input.files.length) {
            removeBtn.style.display = 'flex';
        }
    });

    if (!removeBtn) return;

    removeBtn.addEventListener('click', async (e) => {
        e.preventDefault(); // inside the <label>: don't open the file picker
        e.stopPropagation();

        // 1. A freshly picked, unsaved file: just discard it.
        if (input.files && input.files.length) {
            input.value = '';
            if (hasSaved()) {
                if (img) img.src = zone.dataset.savedSrc;
                removeBtn.style.display = canRemoveSaved() ? 'flex' : 'none';
            } else {
                clearToEmpty();
            }
            return;
        }

        // 2. The saved image: confirm, then delete it on the server.
        if (zone.dataset.deleteRoute && hasSaved()) {
            if (!(await window.confirmSubmission('This image will be removed.', 'Yes, remove it'))) return;

            try {
                const { data: res } = await window.axios.delete(zone.dataset.deleteRoute);
                if (res.status) {
                    delete zone.dataset.savedSrc; // used up: nothing left to delete
                    clearToEmpty();
                    window.$toast(res.message, res.flash_type || 'success');
                } else {
                    window.$toast(res.message || 'Could not remove the image.', 'error');
                }
            } catch (err) {
                window.$toast(err.response?.data?.message || 'Could not remove the image.', 'error');
            }
            return;
        }

        // 3. Nothing saved, nothing picked.
        clearToEmpty();
    });
};

const initMediaSelectors = () => document.querySelectorAll('.media-dropzone').forEach(initDropzone);

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMediaSelectors);
} else {
    initMediaSelectors();
}
