{{--
    Create / edit a banner. $banner is null when creating. Image on the left, fields on the right (social-cart layout).
    Opened from Website → Home page: ?position= / ?segment= preselect the section, and saving goes back there.
--}}
@php
    $fromHomePage = request()->query('back') === 'home-page';
@endphp
<form action="{{ $banner ? route('admin.banner.update', $banner->id) : route('admin.banner.store') }}" method="POST" enctype="multipart/form-data" class="axios_form">
    @csrf
    @if ($fromHomePage)
        <input type="hidden" name="back" value="home-page">
        <input type="hidden" name="back_segment" value="{{ request()->query('segment') }}">
    @endif
    <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
        <x-form.media-selector
            name="image"
            :label="__('Banner image')"
            preview-id="bannerImagePreview"
            size="video"
            :hint="__('PNG, JPG or WEBP · max 4MB')"
            :saved-image="$banner?->media?->url"
            col="col-span-12 md:col-span-4 mb-4"
        />

        <div class="col-span-12 md:col-span-8">
            <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
                <x-form.input name="title" :value="$banner?->title" :label="__('Title')" :req="true" col="col-span-12 md:col-span-6 mb-4" />
                <x-form.input name="subtitle" :value="$banner?->subtitle" :label="__('Subtitle')" col="col-span-12 md:col-span-6 mb-4" />
                <x-form.input name="button_text" :value="$banner?->button_text" :label="__('Button text')" :placeholder="__('e.g. Open an account')" col="col-span-12 md:col-span-6 mb-4" />
                <x-form.input name="link_url" :value="$banner?->link_url" :label="__('Link URL')" :placeholder="__('/apply or https://…')" col="col-span-12 md:col-span-6 mb-4" />
                <x-form.select name="position" :options="$positions" :selected="$banner?->position ?? request()->query('position', 'hero')" :label="__('Position')" :req="true" col="col-span-12 md:col-span-6" />
                <x-form.select name="segment" :options="$segments" :selected="$banner?->segment ?? request()->query('segment', 'both')" :label="__('Segment')" :req="true" col="col-span-12 md:col-span-6" />
                <x-form.input name="starts_at" type="datetime-local" :value="$banner?->starts_at?->format('Y-m-d\TH:i')" :label="__('Starts at')" col="col-span-12 md:col-span-6 mb-4" />
                <x-form.input name="ends_at" type="datetime-local" :value="$banner?->ends_at?->format('Y-m-d\TH:i')" :label="__('Ends at')" col="col-span-12 md:col-span-6 mb-4" />
                <x-form.input name="sort_order" type="number" :value="$banner?->sort_order ?? 0" :label="__('Sort order')" col="col-span-12 md:col-span-6 mb-4" min="0" />
                <x-form.status name="status" :label="__('Status')" :selected="$banner?->status ?? 'active'" col="col-span-12 md:col-span-6" />
            </div>
        </div>
    </div>
    <x-submit-button :label="$banner ? __('Update Banner') : __('Create Banner')" class="mt-2" />
</form>
