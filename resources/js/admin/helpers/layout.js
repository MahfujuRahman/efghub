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

/**
 * Sidebar groups (x-sidebar.group, social-cart-app toggleMenu): opening one closes the
 * other open ones, except the group holding the current page (data-active).
 */
const setMenuOpen = (button, open) => {
    button.setAttribute('aria-expanded', open ? 'true' : 'false');
    button.querySelector('.submenu-chevron')?.classList.toggle('rotate-90', open);
    button.nextElementSibling?.classList.toggle('hidden', !open);
};

window.adminActions['toggle-menu'] = (button) => {
    const willOpen = button.nextElementSibling?.classList.contains('hidden') ?? false;

    if (willOpen) {
        document.querySelectorAll('#admin-sidebar [data-sidebar-group]').forEach((group) => {
            if (group.contains(button) || group.hasAttribute('data-active')) {
                return;
            }

            const otherButton = group.querySelector(':scope > button');

            if (otherButton) {
                setMenuOpen(otherButton, false);
            }
        });
    }

    setMenuOpen(button, willOpen);
};

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        setSidebarOpen(false);
    }
});
