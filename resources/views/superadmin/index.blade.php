@php $isDev = auth()->user()->role === 'developer'; @endphp
<x-app-layout>
    <x-slot name="header">Admin accounts</x-slot>
    @if ($isDev)
        <x-slot name="actions">
            <a href="{{ route('developer.dashboard') }}" class="btn btn-outline btn-sm">Developer dashboard</a>
            <a href="{{ route('superadmin.create') }}" class="btn btn-dark btn-sm"><x-icon name="plus" class="h-3.5 w-3.5" /> New admin</a>
        </x-slot>
    @endif

    <x-admin.card title="Admins" :subtitle="$isDev ? $admins->count().' '.\Illuminate\Support\Str::plural('admin', $admins->count()) : $admins->count().' '.\Illuminate\Support\Str::plural('admin', $admins->count()).' (view only). Only the developer can add, change or remove accounts.'">
        @if ($admins->isEmpty())
            <x-admin.empty text="No admins yet." />
        @else
            <div class="-mx-3 overflow-x-auto">
                <table class="tbl">
                    <thead><tr><th>#</th><th>Name</th><th>Email</th>@if ($isDev)<th class="text-right">Actions</th>@endif</tr></thead>
                    <tbody>
                        @foreach ($admins as $admin)
                            <tr>
                                <td class="text-brand-950/40">{{ $loop->iteration }}</td>
                                <td><span class="font-semibold">{{ $admin->name }}</span></td>
                                <td class="text-brand-950/70">{{ $admin->email }}</td>
                                @if ($isDev)
                                    <td><x-admin.actions :edit="route('developer.accounts.edit', $admin)" :delete="route('superadmin.destroy', $admin->id)" :message="'Remove '.$admin->name.' and their access?'" /></td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-admin.card>
</x-app-layout>
