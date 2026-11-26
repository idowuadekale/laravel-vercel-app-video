<x-app-layout>
    <x-slot name="header">New newsletter</x-slot>

    <x-admin.card title="Compose">
        <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            <x-admin.input name="subject" label="Subject" :required="true" maxlength="255" class="sm:col-span-2" />
            <x-admin.unsplash name="image_url" label="Cover image" class="sm:col-span-2" />
            <x-admin.image name="image" label="Attached image" hint="Optional picture shown inside the email." class="sm:col-span-2" />
            <x-admin.rich name="content" label="Message" :required="true" class="sm:col-span-2" />
            <div class="form-actions flex items-center justify-between gap-3 sm:col-span-2">
                <a href="{{ route('templates.index') }}" class="btn btn-outline btn-sm"><x-icon name="arrow-left" class="h-3.5 w-3.5" /> Cancel</a>
                <x-admin.submit>Save newsletter</x-admin.submit>
            </div>
        </form>
    </x-admin.card>
</x-app-layout>
