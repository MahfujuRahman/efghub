/**
 * Admin layout behaviour: the sidebar slides in on small screens.
 * Registers its handlers on the shared `data-action` map from core.js.
 */

const sidebar = () => document.getElementById('admin-sidebar');
const overlay = () => document.querySelector('[data-sidebar-overlay]');

const setSidebarOpen = (open) => {
    sidebar()?.classList.toggle('-translate-x-full', !open);
    overlay()?.classList.toggle('hidden', !open);
    document.querySelectorAll('[data-action="toggle-sidebar"]').forEach((button) => {
        button.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
};

window.adminActions['toggle-sidebar'] = () => {
    setSidebarOpen(sidebar()?.classList.contains('-translate-x-full') ?? false);
};

window.adminActions['close-sidebar'] = () => setSidebarOpen(false);

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setSidebarOpen(false);
    }
});
