{{-- Create / edit the SEO meta of one website route. $seoMeta is null when creating. --}}
<form action="{{ $seoMeta ? route('admin.seo-meta.update', $seoMeta->id) : route('admin.seo-meta.store') }}" method="POST" class="axios_form">
    @csrf
    <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
        <x-form.input name="page_key" :value="$seoMeta?->page_key" :label="__('Page key')" :placeholder="__('e.g. home, individual, contact')" :req="true" col="col-span-12 md:col-span-6 mb-4" />
        <x-form.input name="canonical_url" type="url" :value="$seoMeta?->canonical_url" :label="__('Canonical URL')" :placeholder="__('Empty = the page\'s own address')" col="col-span-12 md:col-span-6 mb-4" />
        <x-form.input name="meta_title" :value="$seoMeta?->meta_title" :label="__('Title')" col="col-span-12 mb-1" />
        <p class="col-span-12 mb-4 text-xs text-muted">{{ __('The headline in search results. Best under 60 characters.') }}</p>
        <x-form.textarea name="meta_description" :value="$seoMeta?->meta_description" :label="__('Description')" rows="3" col="col-span-12" />
        <p class="col-span-12 -mt-3 mb-4 text-xs text-muted">{{ __('The text under the headline. Best under 160 characters.') }}</p>
        <x-form.input name="meta_keywords" :value="$seoMeta?->meta_keywords" :label="__('Keywords')" :placeholder="__('Optional, separated by commas')" col="col-span-12 mb-4" />
    </div>
    <x-submit-button :label="__('Save')" class="mt-2" />
</form>
