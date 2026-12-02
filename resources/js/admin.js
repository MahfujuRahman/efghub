/**
 * Admin portal entry (Blade). Shares bootstrap.js with the SPA (axios defaults,
 * window.$toast, window.Swal); everything else here is admin-only so the public
 * SPA never loads it.
 */
import './bootstrap.js';
import './admin/helpers/core.js';
import './admin/helpers/layout.js';
