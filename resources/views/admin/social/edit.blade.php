<x-app-layout>
    <x-slot name="header">Social links</x-slot>

    <x-admin.card title="Social handles" subtitle="Shown as icons in the home page banner and the footer. Leave blank to hide an icon.">
        <form action="{{ route('social.update') }}" method="POST" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            @foreach ([
                ['facebook', 'Facebook', 'https://facebook.com/...'],
                ['twitter', 'X (Twitter)', 'https://x.com/...'],
                ['instagram', 'Instagram', 'https://instagram.com/...'],
                ['linkedin', 'LinkedIn', 'https://linkedin.com/...'],
                ['youtube', 'YouTube channel', 'https://youtube.com/...'],
                ['tiktok', 'TikTok', 'https://tiktok.com/...'],
            ] as [$field, $label, $placeholder])
                <x-admin.input :name="$field" :label="$label" type="url" :value="$social?->{$field}" :placeholder="$placeholder" />
            @endforeach
            <x-admin.input name="video_link" label="Welcome video link" type="url" :value="$social?->video_link" placeholder="https://youtube.com/watch?v=..." hint="Adds a Watch button to the home page banner." class="sm:col-span-2" />
            <div class="form-actions flex justify-end sm:col-span-2"><x-admin.submit>Save changes</x-admin.submit></div>
        </form>
    </x-admin.card>
</x-app-layout>
