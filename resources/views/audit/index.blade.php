@php
    $badge = ['created' => 'bg-emerald-100 text-emerald-700', 'updated' => 'bg-brand-100 text-brand-700', 'deleted' => 'bg-cross-500/10 text-cross-700'];
    $flat = fn ($v) => is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string) $v;
@endphp
<x-app-layout>
    <x-slot name="header">Audit trail</x-slot>
    <x-slot name="actions">
        <a href="{{ route('audit.export', $filters) }}" class="btn btn-outline btn-sm"><x-icon name="download" class="h-3.5 w-3.5" /> Export CSV</a>
    </x-slot>

    <div class="grid gap-6">
        <x-admin.card>
            <form method="GET" action="{{ route('audit.index') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-6 lg:items-end">
                <div>
                    <label for="user" class="field-label">User</label>
                    <select id="user" name="user" class="field-input"><option value="">All</option>@foreach ($users as $u)<option value="{{ $u }}" @selected(($filters['user'] ?? '') === $u)>{{ $u }}</option>@endforeach</select>
                </div>
                <div>
                    <label for="action" class="field-label">Action</label>
                    <select id="action" name="action" class="field-input"><option value="">All</option>@foreach (['created', 'updated', 'deleted'] as $a)<option value="{{ $a }}" @selected(($filters['action'] ?? '') === $a)>{{ ucfirst($a) }}</option>@endforeach</select>
                </div>
                <div>
                    <label for="model" class="field-label">Record type</label>
                    <select id="model" name="model" class="field-input"><option value="">All</option>@foreach ($models as $m)<option value="{{ $m }}" @selected(($filters['model'] ?? '') === $m)>{{ $m }}</option>@endforeach</select>
                </div>
                <div>
                    <label for="from" class="field-label">From</label>
                    <input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="field-input">
                </div>
                <div>
                    <label for="to" class="field-label">To</label>
                    <input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="field-input">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-dark btn-sm flex-1">Filter</button>
                    @if (array_filter($filters))<a href="{{ route('audit.index') }}" class="btn btn-outline btn-sm">Reset</a>@endif
                </div>
            </form>
        </x-admin.card>

        <x-admin.card :title="number_format($logs->total()).' '.\Illuminate\Support\Str::plural('entry', $logs->total())">
            @if ($logs->isEmpty())
                <x-admin.empty text="No activity matches these filters." />
            @else
                <div class="-mx-3 overflow-x-auto">
                    <table class="tbl">
                        <thead><tr><th>When</th><th>User</th><th>Action</th><th>Record</th><th>Details</th><th>IP</th></tr></thead>
                        <tbody>
                            @foreach ($logs as $log)
                                @php
                                    $changes = is_array($log->changes) ? $log->changes : [];
                                    $isUpdate = isset($changes['new']);
                                    $rows = $isUpdate ? $changes['new'] : ($changes['created_fields'] ?? $changes['deleted_fields'] ?? $changes);
                                @endphp
                                <tr class="align-top">
                                    <td class="whitespace-nowrap text-brand-950/60">{{ $log->created_at->format('d M Y') }}<span class="block text-xs">{{ $log->created_at->format('h:i A') }}</span></td>
                                    <td class="font-semibold">{{ $log->user_name }}</td>
                                    <td><span class="badge {{ $badge[$log->action] ?? 'bg-brand-50 text-brand-700' }}">{{ ucfirst($log->action) }}</span></td>
                                    <td class="whitespace-nowrap">{{ $log->model }} <span class="text-brand-950/40">#{{ $log->model_id }}</span></td>
                                    <td class="min-w-[14rem]">
                                        @if ($rows)
                                            <details class="text-xs">
                                                <summary class="cursor-pointer font-semibold text-brand-700">{{ count($rows) }} {{ \Illuminate\Support\Str::plural('field', count($rows)) }}</summary>
                                                <dl class="mt-2 space-y-1">
                                                    @foreach ($rows as $key => $value)
                                                        @continue(in_array($key, ['created_at', 'updated_at', 'id'], true))
                                                        <div class="break-words"><dt class="inline font-semibold">{{ $key }}:</dt>
                                                            <dd class="inline text-brand-950/70">
                                                                @if ($isUpdate)<span class="text-cross-600 line-through">{{ \Illuminate\Support\Str::limit($flat($changes['old'][$key] ?? ''), 60) }}</span> &rarr; @endif{{ \Illuminate\Support\Str::limit($flat($value), 90) }}
                                                            </dd>
                                                        </div>
                                                    @endforeach
                                                </dl>
                                            </details>
                                        @else
                                            <span class="text-brand-950/30">&ndash;</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap text-xs text-brand-950/60" title="{{ $log->device }}">{{ $log->ip_address }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $logs->links('vendor.pagination.site') }}
            @endif
        </x-admin.card>
    </div>
</x-app-layout>
