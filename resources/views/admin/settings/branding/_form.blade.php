<form action="{{ route('admin.branding.update') }}" method="POST" enctype="multipart/form-data" class="axios_form">
    <fieldset class="contents space-y-6" @cannot('branding.update') disabled @endcannot>
    @cannot('branding.update')
        <div class="rounded-sm border border-warning/30 bg-warning/10 px-4 py-3 text-sm text-warning">{{ __('You can view these settings, but you do not have permission to change them.') }}</div>
    @endcannot

    @csrf

    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-lg font-semibold text-heading">{{ __('Branding') }}</h2>
            <p class="mt-0.5 text-sm text-muted">{{ __('Site name, logo and favicon of the website and this admin panel.') }}</p>
        </div>
        @can('branding.update')
            <x-submit-button :label="__('Save Changes')" />
        @endcan
    </div>

    <div class="rounded-sm border border-line bg-card p-6">
        <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
            <x-form.input name="site_name" :value="$branding['site_name']" :label="__('Site name')" :req="true" col="col-span-12 md:col-span-6" />
        </div>
        <p class="mt-2 text-xs text-muted">{{ __('Shown in the website header, page titles and the admin sidebar.') }}</p>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Logo --}}
        <div class="rounded-sm border border-line bg-card p-6">
            <h3 class="mb-1 text-sm font-semibold text-heading">{{ __('Logo') }}</h3>
            <p class="text-xs text-muted">{{ __('Shown on the website and in the admin sidebar. Leave empty to keep the text wordmark.') }}</p>

            <x-form.media-selector
                name="logo"
                preview-id="logoPreview"
                size="sm"
                accept=".png,.jpg,.jpeg,.webp"
                :hint="__('PNG, JPG or WEBP · max 2MB')"
                :saved-image="$branding['logo']?->url"
                :delete-route="route('admin.branding.remove-logo')"
            />
        </div>

        {{-- Favicon --}}
        <div class="rounded-sm border border-line bg-card p-6">
            <h3 class="mb-1 text-sm font-semibold text-heading">{{ __('Favicon') }}</h3>
            <p class="text-xs text-muted">{{ __('The browser tab icon. Leave empty to keep the built-in icon.') }}</p>

            <x-form.media-selector
                name="favicon"
                preview-id="faviconPreview"
                size="sm"
                accept=".png,.ico"
                :hint="__('PNG or ICO · max 512KB')"
                :saved-image="$branding['favicon']?->url"
                :delete-route="route('admin.branding.remove-favicon')"
            />
        </div>
    </div>
    <p class="text-[11px] text-faint">{{ __('Browsers cache favicons aggressively — a hard refresh may be needed to see a change.') }}</p>
    </fieldset>
</form>
