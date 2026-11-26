<x-app-layout>
    <x-slot name="header">Developer dashboard</x-slot>
    <x-slot name="actions">
        <a href="{{ route('developer.createSuper') }}" class="btn btn-outline btn-sm"><x-icon name="plus" class="h-3.5 w-3.5" /> Super admin</a>
        <a href="{{ route('superadmin.create') }}" class="btn btn-dark btn-sm"><x-icon name="plus" class="h-3.5 w-3.5" /> Admin</a>
    </x-slot>

    <div class="grid gap-8">
        <x-admin.card title="Protected settings" subtitle="Only you can change these. They appear on the public website.">
            <form method="POST" action="{{ route('developer.settings.update') }}" class="grid gap-5 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <x-admin.input name="map" label="Map link (Google Maps embed link)" type="url" :value="$landing?->map" class="sm:col-span-2" placeholder="https://www.google.com/maps/embed?pb=..." hint="Google Maps: Share, then Embed a map, then copy only the link inside src=&quot;...&quot;. Shown on the Contact page." />
                <x-admin.input name="old_site_label" label="Previous website name" :value="\App\Models\Setting::value('old_site_label')" maxlength="60" placeholder="Our first website (2015)" hint="The text of the footer link." />
                <x-admin.input name="old_site_url" label="Previous website link" type="url" :value="\App\Models\Setting::value('old_site_url')" placeholder="https://old-fellowship-site.example.com" hint="Leave both blank to hide the link." />
                <div class="form-actions flex justify-end sm:col-span-2"><x-admin.submit>Save settings</x-admin.submit></div>
            </form>
        </x-admin.card>

        <x-admin.card title="Super admins" :subtitle="$supers->count().' account'.($supers->count() === 1 ? '' : 's')">
            @if ($supers->isEmpty())
                <x-admin.empty text="No super admins yet." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Name</th><th>Email</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($supers as $super)
                                <tr>
                                    <td><span class="font-semibold">{{ $super->name }}</span></td>
                                    <td class="text-brand-950/70">{{ $super->email }}</td>
                                    <td><x-admin.actions :edit="route('developer.accounts.edit', $super)" :delete="route('developer.destroy-super', $super->id)" :message="'Remove '.$super->name.' and their access?'" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-admin.card>

        <x-admin.card title="Admins" :subtitle="$admins->count().' account'.($admins->count() === 1 ? '' : 's')">
            @if ($admins->isEmpty())
                <x-admin.empty text="No admins yet." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>Name</th><th>Email</th><th class="text-right">Actions</th></tr></thead>
                        <tbody>
                            @foreach ($admins as $admin)
                                <tr>
                                    <td><span class="font-semibold">{{ $admin->name }}</span></td>
                                    <td class="text-brand-950/70">{{ $admin->email }}</td>
                                    <td><x-admin.actions :edit="route('developer.accounts.edit', $admin)" :delete="route('superadmin.destroy', $admin->id)" :message="'Remove '.$admin->name.' and their access?'" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
