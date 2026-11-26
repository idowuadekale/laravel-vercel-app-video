<x-app-layout>
    <x-slot name="header">Edit FAQ</x-slot>

    <x-admin.card title="Edit FAQ">
        <form action="{{ route('faqs.saveEntry', $faq) }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @method('PUT')
                <x-admin.input name="title" label="Question" type="text" :value="$faq->title" required maxlength="250" class="sm:col-span-2" />
                <x-admin.rich name="body" label="Answer" :value="$faq->body" required class="sm:col-span-2" />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('faqs.create') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save changes</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
