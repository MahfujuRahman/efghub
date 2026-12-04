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
const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Opens or closes a group. It slides (height + fade); `hidden` still marks a closed group, so the
 * collapsed icon rail and the page-load state keep working the same way.
 */
const setMenuOpen = (button, open) => {
    const submenu = button.nextElementSibling;

    button.setAttribute('aria-expanded', open ? 'true' : 'false');
    button.querySelector('.submenu-chevron')?.classList.toggle('is-open', open);

    if (!submenu || !submenu.classList.contains('hidden') === open) {
        return;
    }

    submenu.getAnimations().forEach((animation) => animation.cancel());

    if (open) {
        submenu.classList.remove('hidden');
    }

    if (reducedMotion()) {
        submenu.classList.toggle('hidden', !open);

        return;
    }

    const duration = 220;
    const height = `${submenu.scrollHeight}px`;
    const frames = open
        ? [{ height: '0px', opacity: 0, overflow: 'hidden' }, { height, opacity: 1, overflow: 'hidden' }]
        : [{ height, opacity: 1, overflow: 'hidden' }, { height: '0px', opacity: 0, overflow: 'hidden' }];

    submenu.animate(frames, { duration, easing: 'cubic-bezier(0.22, 1, 0.36, 1)' });

    // Hidden on a timer, not on the animation's finish event: a background tab pauses animations.
    if (!open) {
        setTimeout(() => {
            if (button.getAttribute('aria-expanded') === 'false') {
                submenu.classList.add('hidden');
            }
        }, duration);
    }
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

/* ===================== Theme and collapsible sidebar ===================== */

/**
 * Light / dark theme and the desktop icon rail. The saved choice is applied before first paint by
 * public/assets/admin/js/admin-theme.js; these only flip it and remember it.
 */
const remember = (key, value) => {
    try {
        localStorage.setItem(key, value);
    } catch (error) {
        /* storage blocked: the choice just lasts for this page */
    }
};

window.adminActions['toggle-theme'] = () => {
    remember('bk-admin-theme', document.documentElement.classList.toggle('dark') ? 'dark' : 'light');
};

window.adminActions['toggle-collapse'] = () => {
    remember('bk-admin-sidebar', document.documentElement.classList.toggle('sidebar-collapsed') ? 'collapsed' : 'expanded');
};

/* ===================== Topbar: clock, menus, alerts, search ===================== */

// Text from the server is escaped before it is put into innerHTML.
const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
}[char]));

const onReady = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback);
    } else {
        callback();
    }
};

// The admin's own local time, ticking once a second.
const initClock = () => {
    const clock = document.querySelector('[data-clock]');

    if (!clock) {
        return;
    }

    const timeElement = clock.querySelector('[data-clock-time]');
    const dateElement = clock.querySelector('[data-clock-date]');
    const tick = () => {
        const now = new Date();
        timeElement.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        dateElement.textContent = now.toLocaleDateString([], { weekday: 'short', day: '2-digit', month: 'short' });
    };

    tick();
    setInterval(tick, 1000);
};

// Bell and account menus: opening one closes the other; an outside click or Escape closes both.
const initMenus = () => {
    const pairs = [['[data-alerts-toggle]', '[data-alerts-panel]'], ['[data-account-toggle]', '[data-account-panel]']]
        .map(([toggle, panel]) => ({ toggle: document.querySelector(toggle), panel: document.querySelector(panel) }))
        .filter((pair) => pair.toggle && pair.panel);

    const closeAll = (except = null) => pairs.forEach(({ panel }) => {
        if (panel !== except) {
            panel.classList.add('hidden');
        }
    });

    pairs.forEach(({ toggle, panel }) => {
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const willOpen = panel.classList.contains('hidden');
            closeAll(panel);
            panel.classList.toggle('hidden', !willOpen);
        });
        panel.addEventListener('click', (event) => event.stopPropagation());
    });

    document.addEventListener('click', () => closeAll());
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAll();
            document.querySelector('[data-search-panel]')?.classList.add('hidden');
        }
    });
};

// Pending-work counts for the bell, refreshed every minute while the tab is visible.
const initAlerts = () => {
    const badge = document.querySelector('[data-alerts-badge]');
    const list = document.querySelector('[data-alerts-list]');
    const totalElement = document.querySelector('[data-alerts-total]');

    if (!badge || !list?.dataset.url) {
        return;
    }

    const load = () => window.axios.get(list.dataset.url)
        .then(({ data }) => {
            badge.textContent = data.total > 99 ? '99+' : data.total;
            badge.classList.toggle('hidden', data.total === 0);

            if (totalElement) {
                totalElement.textContent = data.total ? `${data.total} open` : '';
            }

            if (!data.items.length) {
                list.innerHTML = '<p class="px-4 py-8 text-center text-sm text-muted">Nothing needs attention.</p>';

                return;
            }

            list.innerHTML = data.items.map((item) => `
                <a href="${escapeHtml(item.route)}" class="flex items-center gap-3 border-b border-line px-4 py-3 transition-colors last:border-0 hover:bg-chip">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-chip text-muted">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="${escapeHtml(item.icon)}"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm text-heading">${escapeHtml(item.label)}</span>
                        <span class="block text-xs text-muted">${escapeHtml(item.hint)}</span>
                    </span>
                    <span class="shrink-0 rounded-md bg-chip px-2 py-1 text-xs font-bold text-heading">${escapeHtml(item.count)}</span>
                </a>
            `).join('');
        })
        .catch(() => { /* a dropped poll is not worth showing */ });

    load();
    setInterval(() => {
        if (document.visibilityState === 'visible') {
            load();
        }
    }, 60000);
};

const initSearch = () => {
    const wrap = document.querySelector('[data-admin-search]');

    if (!wrap?.dataset.url) {
        return;
    }

    const input = wrap.querySelector('[data-search-input]');
    const panel = wrap.querySelector('[data-search-panel]');
    const results = wrap.querySelector('[data-search-results]');
    let timer = null;
    let lastQuery = '';

    const render = (groups, query) => {
        if (!groups.length) {
            results.innerHTML = `<p class="px-3 py-6 text-center text-sm text-muted">No matches for “${escapeHtml(query)}”</p>`;

            return;
        }

        results.innerHTML = groups.map((group) => `
            <p class="px-3 pb-1 pt-2 text-[10px] font-bold uppercase tracking-wider text-faint">${escapeHtml(group.label)}</p>
            ${group.rows.map((row) => `
                <a href="${escapeHtml(row.url)}" class="flex items-center justify-between gap-3 rounded-lg px-3 py-2 transition-colors hover:bg-chip">
                    <span class="truncate text-sm text-body">${escapeHtml(row.title)}</span>
                    <span class="shrink-0 text-xs text-faint">${escapeHtml(row.meta)}</span>
                </a>
            `).join('')}
        `).join('');
    };

    const run = () => {
        const query = input.value.trim();

        if (query.length < 2) {
            panel.classList.add('hidden');
            lastQuery = '';

            return;
        }

        if (query === lastQuery) {
            return;
        }

        lastQuery = query;

        window.axios.get(wrap.dataset.url, { params: { q: query } })
            .then(({ data }) => {
                render(data.groups || [], query);
                panel.classList.remove('hidden');
            })
            .catch(() => { /* ignore */ });
    };

    // Debounced, so typing does not fire a request per keystroke.
    input.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(run, 250);
    });
    input.addEventListener('focus', () => {
        if (input.value.trim().length >= 2) {
            panel.classList.remove('hidden');
        }
    });
    wrap.addEventListener('click', (event) => event.stopPropagation());
    document.addEventListener('click', () => panel.classList.add('hidden'));

    // "/" jumps to the search box, as in most admin tools.
    document.addEventListener('keydown', (event) => {
        const typing = ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName) || document.activeElement?.isContentEditable;

        if (event.key === '/' && !typing) {
            event.preventDefault();
            input.focus();
        }
    });
};

onReady(() => {
    initClock();
    initMenus();
    initAlerts();
    initSearch();
});
