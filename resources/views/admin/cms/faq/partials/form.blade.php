{{-- Create / edit an FAQ. $faq is null when creating. The answer is rich text (shown as HTML on the website, cleaned on save). --}}
<form action="{{ $faq ? route('admin.faq.update', $faq->id) : route('admin.faq.store') }}" method="POST" class="axios_form">
    @csrf
    <div class="grid grid-cols-1 gap-x-6 md:grid-cols-12">
        <x-form.input name="question" :value="$faq?->question" :label="__('Question')" :req="true" col="col-span-12 mb-4" />
        <x-form.textarea name="answer" text-area-id="faqAnswer" :value="$faq?->answer" :label="__('Answer')" :quill="true" toolbar="page" :req="true" col="col-span-12" />
        <x-form.select name="category" :options="$categories" :selected="$faq?->category" :label="__('Category')" :placeholder="__('Choose a category')" :req="true" col="col-span-12 md:col-span-4" />
        <x-form.input name="sort_order" type="number" :value="$faq?->sort_order ?? 0" :label="__('Sort order')" col="col-span-12 md:col-span-4 mb-4" min="0" />
        <x-form.status name="status" :label="__('Status')" :selected="$faq?->status ?? 'active'" col="col-span-12 md:col-span-4" />
    </div>
    <x-submit-button :label="$faq ? __('Update FAQ') : __('Create FAQ')" class="mt-2" />
</form>
