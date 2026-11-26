<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Program;
use App\Services\AuditService;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        return view('attendance.index', [
            'programs' => Program::withCount([
                'attendances as total',
                'attendances as present' => fn ($q) => $q->whereNull('checked_out_at'),
            ])->orderByDesc('date')->orderByDesc('time')->paginate(15),
        ]);
    }

    public function show(Request $request, Program $program)
    {
        $q = trim((string) $request->query('q'));
        $all = $program->attendances();

        $checkedOut = (clone $all)->whereNotNull('checked_out_at')->get(['checked_in_at', 'checked_out_at']);
        $average = $checkedOut->count()
            ? (int) round($checkedOut->avg(fn ($a) => $a->checked_in_at->diffInMinutes($a->checked_out_at)))
            : null;

        return view('attendance.show', [
            'program' => $program,
            'attendees' => $program->attendances()
                ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', '%'.$q.'%')->orWhere('department', 'like', '%'.$q.'%')))
                ->orderByDesc('checked_in_at')
                ->paginate(50)
                ->withQueryString(),
            'total' => (clone $all)->count(),
            'present' => (clone $all)->whereNull('checked_out_at')->count(),
            'average' => $average,
            'q' => $q,
            'url' => route('checkin.show', $program->checkin_token),
        ]);
    }

    public function toggle(Program $program)
    {
        $program->checkin_open = ! $program->checkin_open;
        $program->save();
        AuditService::log('updated', $program, ['checkin_open' => $program->checkin_open]);

        return back()->with('success', $program->checkin_open ? 'Check-in is now open.' : 'Check-in is closed.');
    }

    public function checkoutAll(Program $program)
    {
        $count = $program->attendances()->whereNull('checked_out_at')->update(['checked_out_at' => now()]);

        return back()->with('success', $count.' '.\Illuminate\Support\Str::plural('person', $count).' checked out.');
    }

    public function manual(Request $request, Program $program)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:120',
            'department' => 'nullable|string|max:120',
            'level' => 'nullable|in:'.implode(',', Attendance::LEVELS),
        ]);

        $attendance = Attendance::firstOrNew(['program_id' => $program->id, 'name_key' => Attendance::keyFor($data['name'])]);
        if (! $attendance->exists) {
            $attendance->fill([
                'name' => Attendance::cleanName($data['name']),
                'department' => $data['department'] ?? null,
                'level' => $data['level'] ?? null,
                'checked_in_at' => now(),
            ]);
        }
        $attendance->checked_out_at = null;
        $attendance->save();

        return back()->with('success', $attendance->name.' added.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return back()->with('success', 'Record removed.');
    }

    public function export(Program $program)
    {
        $tz = 'Africa/Lagos';

        return response()->streamDownload(function () use ($program, $tz) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Name', 'Department', 'Level', 'Checked in', 'Checked out', 'Minutes present']);
            $program->attendances()->orderBy('checked_in_at')->chunk(500, function ($rows) use ($out, $tz) {
                foreach ($rows as $a) {
                    fputcsv($out, [
                        $a->name, $a->department, $a->level,
                        $a->checked_in_at?->timezone($tz)->format('Y-m-d H:i'),
                        $a->checked_out_at?->timezone($tz)->format('Y-m-d H:i'),
                        $a->minutesPresent(),
                    ]);
                }
            });
            fclose($out);
        }, 'attendance-'.$program->slug.'.csv', ['Content-Type' => 'text/csv']);
    }
}
