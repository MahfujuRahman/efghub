/*
 * Runs before the admin page paints (an external file, so it works under a strict CSP):
 * applies the saved colour theme and sidebar state so nothing flashes on load.
 * The toggles that change them live in resources/js/admin/helpers/layout.js.
 */
(function () {
    try {
        var theme = localStorage.getItem('bk-admin-theme');
        var dark = theme ? theme === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;

        if (dark) {
            document.documentElement.classList.add('dark');
        }

        if (localStorage.getItem('bk-admin-sidebar') === 'collapsed') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    } catch (e) {
        /* storage blocked: stay on the light, expanded default */
    }
})();
