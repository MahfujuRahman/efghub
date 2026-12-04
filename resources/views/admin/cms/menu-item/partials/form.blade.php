{{-- Create / edit a menu link. $item is null when creating; ?location= preselects where it goes. --}}
@php
    $selectedLocation = $item?->location?->value ?? request()->query('location', 'individual_main');
    $iconOptions = array_combine($icons, array_map('ucfirst', $icons));
@endphp
<form action="{{ $item ? route('admin.menu-item.update', $item->id) : route('admin.menu-item.store') }}" method="POST" class="axios_form">
    @csrf
    <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
        <x-form.select name="location" :options="$locations" :selected="$selectedLocation" :label="__('Shown in')" :req="true" col="col-span-12 md:col-span-6" />
        <x-form.input name="label" :value="$item?->label" :label="__('Link text')" :req="true" :placeholder="__('e.g. Services and accounts')" col="col-span-12 md:col-span-6 mb-4" />
        <x-form.input name="url" :value="$item?->url" :label="__('Link to')" :req="true" :placeholder="__('/faq or https://…')" list="site-paths" col="col-span-12 md:col-span-6 mb-4" />
        <x-form.select name="icon" :options="$iconOptions" :selected="$item?->icon ?? 'document'" :label="__('Icon (help tiles only)')" col="col-span-12 md:col-span-3" />
        <x-form.input name="sort_order" type="number" :value="$item?->sort_order ?? 0" :label="__('Sort order')" col="col-span-12 md:col-span-3 mb-4" min="0" />
        <x-form.status name="status" :label="__('Status')" :selected="$item?->status ?? 'active'" col="col-span-12 md:col-span-6" />
    </div>

    {{-- Suggestions for "Link to": the website's own pages. --}}
    <datalist id="site-paths">
        @foreach (['/', '/individual', '/corporate', '/individual/services', '/corporate/services', '/individual/open-account', '/corporate/open-account', '/about', '/contact', '/faq', '/security', '/privacy', '/terms', '/install', '/apply', '/login'] as $path)
            <option value="{{ $path }}"></option>
        @endforeach
    </datalist>
    <p class="-mt-1 mb-4 text-xs text-muted">{{ __('Start typing “/” to pick a website page, or paste a full https:// link. Lower sort order shows first.') }}</p>

    <x-submit-button :label="$item ? __('Update Link') : __('Add Link')" class="mt-2" />
</form>
