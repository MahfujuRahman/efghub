{{--
    Collapsible filter panel above a DataTable (social-cart-app x-filter-panel). The filters go in the slot
    (x-filter.select); `filterSection` is required: the toggle-filter action and the DataTable filter wiring
    (resources/js/dataTable/datatables-tailwind.js) both key off it. No inline onclick.
--}}
<div id="filterSection" class="filterSection mb-4 max-h-0 overflow-hidden opacity-0 transition-all duration-500">
    <div class="rounded-sm border border-line bg-card p-4">
        <div class="flex flex-wrap items-end gap-4">
            {{ $slot }}

            <div class="ml-auto flex gap-2 pb-3">
                <button type="button" data-action="filter"
                        class="rounded-sm bg-accent px-4 py-2.5 text-sm font-semibold text-on-accent transition-colors hover:bg-accent-hover">
                    {{ __('Filter') }}
                </button>
                <button type="button" data-action="reset-filter"
                        class="rounded-sm border border-line bg-chip px-4 py-2.5 text-sm font-semibold text-body transition-colors hover:bg-chip-hover hover:text-heading">
                    {{ __('Reset') }}
                </button>
            </div>
        </div>
    </div>
</div>
