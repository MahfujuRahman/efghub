// x-form.textarea with :quill="true": a rich-text editor kept in sync with the
// hidden textarea that the form actually submits. Each editor is a
// [data-quill] element with data-textarea (the textarea id), data-placeholder and
// an optional data-toolbar ("page" = only what the website shows; default = full).

const FULL_TOOLBAR = [
    [{ header: [1, 2, 3, 4, 5, 6, false] }],
    [{ font: [] }],
    [{ size: ['small', false, 'large', 'huge'] }],
    ['bold', 'italic', 'underline', 'strike'],
    [{ color: [] }, { background: [] }],
    [{ script: 'sub' }, { script: 'super' }],
    [{ list: 'ordered' }, { list: 'bullet' }],
    [{ indent: '-1' }, { indent: '+1' }],
    [{ align: [] }],
    ['blockquote', 'code-block'],
    ['link', 'image', 'video'],
    ['clean'],
];

// CMS pages (Terms, Privacy, About...): the website drops colours, fonts, images and
// video, so the editor does not offer them.
const PAGE_TOOLBAR = [
    [{ header: [2, 3, false] }],
    ['bold', 'italic', 'underline'],
    [{ list: 'ordered' }, { list: 'bullet' }],
    [{ indent: '-1' }, { indent: '+1' }],
    [{ align: [] }],
    ['blockquote', 'link'],
    ['clean'],
];

const TOOLBARS = { page: PAGE_TOOLBAR };

const initQuillEditors = () => {
    const editors = document.querySelectorAll('[data-quill]');
    if (!editors.length) return;

    if (typeof window.Quill === 'undefined') {
        console.error('Quill is not loaded');
        return;
    }

    editors.forEach((container) => {
        if (container.classList.contains('ql-container')) return;

        const textarea = document.getElementById(container.dataset.textarea);
        const quill = new window.Quill(container, {
            theme: 'snow',
            placeholder: container.dataset.placeholder || 'Enter text here...',
            modules: { toolbar: TOOLBARS[container.dataset.toolbar] || FULL_TOOLBAR },
        });

        // Load saved HTML through Quill's clipboard converter: setting root.innerHTML drops
        // <ul> lists (Quill 2 has no UL blot) and its user text-change would save the damage.
        const loadHtml = (html) => quill.setContents(quill.clipboard.convert({ html }), 'silent');

        if (textarea && textarea.value) {
            loadHtml(textarea.value);
        }

        quill.on('text-change', () => {
            if (textarea) textarea.value = quill.root.innerHTML;
        });

        // If the textarea is changed from outside (e.g. a form reset), show it in the editor.
        if (textarea) {
            new MutationObserver(() => {
                if (textarea.value !== quill.root.innerHTML) {
                    loadHtml(textarea.value);
                }
            }).observe(textarea, { attributes: true, childList: true, characterData: true });
        }
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initQuillEditors);
} else {
    initQuillEditors();
}
