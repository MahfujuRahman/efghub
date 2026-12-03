/**
 * Admin portal entry (Blade). Shares bootstrap.js with the SPA (axios defaults,
 * window.$toast, window.Swal); everything else here is admin-only so the public
 * SPA never loads it.
 */
import './bootstrap.js';
import '@fortawesome/fontawesome-free/css/all.min.css';
import './admin/helpers/core.js';
import './admin/helpers/layout.js';
import './admin/helpers/cms-page-form.js';
import './admin/helpers/quill-editor.js';
import './admin/helpers/media-selector.js';
import './dataTable/datatables-tailwind.js';
