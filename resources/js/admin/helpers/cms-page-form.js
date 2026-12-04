// CMS page form (resources/views/admin/cms/page/partials/form.blade.php): the address follows the title until it is
// typed by hand, the "Use" buttons fill a website page's title and fixed address, and the live line
// shows where the page will be on the website.
const toSlug = (text) => String(text || '')
    .toLowerCase()
    .normalize('NFKD').replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-+|-+$/g, '');

document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-cms-page-form]');
    if (!form) return;

    const title = form.querySelector('[data-page-title]');
    const slug = form.querySelector('[data-page-slug]');
    const url = form.querySelector('[data-page-url]');
    const base = url.textContent.trim().replace(/\/[^/]*$/, '');

    const showUrl = () => { url.textContent = `${base}/${slug.value || toSlug(title.value) || '…'}`; };

    title.addEventListener('input', () => {
        if (!slug.dataset.slugTouched) slug.value = toSlug(title.value);
        showUrl();
    });
    slug.addEventListener('input', () => {
        slug.dataset.slugTouched = '1';
        slug.value = slug.value.toLowerCase().replace(/[^a-z0-9-]/g, '-').replace(/-{2,}/g, '-');
        showUrl();
    });

    form.querySelectorAll('[data-page-preset]').forEach((button) => {
        button.addEventListener('click', () => {
            title.value = button.dataset.title;
            slug.value = button.dataset.slug;
            slug.dataset.slugTouched = '1';
            showUrl();
            title.focus();
        });
    });

    showUrl();
});
