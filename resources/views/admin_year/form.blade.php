<x-app-layout>
    <x-slot name="header">Administration year</x-slot>

    <x-admin.card title="Current administration" subtitle="Shown on the Executives page, e.g. 2025 – 2026.">
        <form action="{{ route('admin-year.storeOrUpdate') }}" method="POST" autocomplete="off" class="grid gap-5 sm:grid-cols-2">
            @csrf
            <x-admin.input name="year1" label="From year" type="number" :value="$adminYear?->year1" :required="true" min="1987" max="2100" placeholder="2025" />
            <x-admin.input name="year2" label="To year" type="number" :value="$adminYear?->year2" :required="true" min="1987" max="2100" placeholder="2026" />
            <div class="form-actions flex justify-end sm:col-span-2"><x-admin.submit>Save</x-admin.submit></div>
        </form>
    </x-admin.card>
</x-app-layout>
