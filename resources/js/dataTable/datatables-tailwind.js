/**
 * DataTables — Tailwind integration (social-cart-app).
 *
 * The DataTables core runs from the global jQuery plugin loaded classically in
 * `admin/layout/partials/scripts.blade.php`
 * (public/assets/admin/js/jquery-3.7.1.min.js + jquery.dataTables.min.js),
 * so `$.fn.DataTable` exists before Yajra's `->scripts()` initialises the table.
 *
 * Visual styling lives in `resources/css/datatables.css` (scoped to `.dt-dark`).
 * This module only sets global defaults + the list filters. The Filter / Reset
 * buttons are `data-action` buttons (no inline onclick) handled through
 * window.adminActions (resources/js/admin/helpers/core.js).
 */
(function () {
    const jq = window.jQuery;

    if (jq && jq.fn && jq.fn.dataTable) {
        Object.assign(jq.fn.dataTable.defaults, {
            autoWidth: false,
            responsive: true,
        });
    }

    window.getDataTable = function (selector) {
        const j = window.jQuery;
        return j && j.fn.DataTable && j.fn.DataTable.isDataTable(selector)
            ? j(selector).DataTable()
            : null;
    };

    window.reloadDataTable = function (selector) {
        const table = window.getDataTable(selector);
        if (table) {
            table.ajax.reload(null, false); // keep current page
        }
    };

    /* ── Filters ─────────────────────────────────────────────────────────
       Any `<select|input class="filterable" id="foo">` becomes a server-side
       filter: its value is stored in `window.dtFilters.foo` and merged into
       every DataTables ajax request (preXhr.dt), so the DataTable `query()`
       can read it via `request('foo')`.
       - changing a .filterable control reloads automatically
       - data-action="filter"       → manual reload
       - data-action="reset-filter" → clear controls + reload
    */
    if (jq) {
        window.dtFilters = window.dtFilters || {};

        const reloadTables = function () {
            jq('table.dataTable').each(function () {
                if (jq.fn.DataTable && jq.fn.DataTable.isDataTable(this)) {
                    jq(this).DataTable().ajax.reload(null, false);
                }
            });
        };

        // merge active filters into every server-side request
        jq(document).on('preXhr.dt', function (e, settings, data) {
            Object.assign(data, window.dtFilters);
        });

        // store a filter value (keyed by the control's id) and reload
        jq(document).on('change', '.filterable', function () {
            if (this.id) {
                window.dtFilters[this.id] = this.value;
            }
            reloadTables();
        });

        if (window.adminActions) {
            window.adminActions.filter = reloadTables;

            window.adminActions['reset-filter'] = function () {
                window.dtFilters = {};
                jq('.filterable').val('');
                reloadTables();
            };
        }
    }
})();
