<x-app-layout>
    <x-slot name="header">Attendance</x-slot>

    <x-admin.card title="Programs" subtitle="Open a program to get its check-in QR code and see who attended.">
        @if ($programs->isEmpty())
            <x-admin.empty text="No programs yet. Add one under Programs." />
        @else
            <div class="-mx-3 overflow-x-auto">
                <table class="tbl">
                    <thead><tr><th>Program</th><th>Date</th><th>Check-in</th><th>Present</th><th>Total</th><th class="text-right">&nbsp;</th></tr></thead>
                    <tbody>
                        @foreach ($programs as $program)
                            <tr>
                                <td><a href="{{ route('attendance.show', $program) }}" class="font-semibold hover:text-brand-600">{{ $program->name }}</a></td>
                                <td class="whitespace-nowrap text-brand-950/60">{{ \Carbon\Carbon::parse($program->date)->format('d M Y') }}</td>
                                <td><span class="badge {{ $program->checkin_open ? 'bg-emerald-100 text-emerald-700' : 'bg-brand-50 text-brand-950/50' }}">{{ $program->checkin_open ? 'Open' : 'Closed' }}</span></td>
                                <td class="font-semibold">{{ $program->present }}</td>
                                <td class="text-brand-950/60">{{ $program->total }}</td>
                                <td class="text-right"><a href="{{ route('attendance.show', $program) }}" class="btn btn-outline btn-sm">Manage</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $programs->links('vendor.pagination.site') }}
        @endif
    </x-admin.card>
</x-app-layout>
