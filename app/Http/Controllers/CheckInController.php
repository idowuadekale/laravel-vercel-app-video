<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Program;
use Illuminate\Http\Request;

/** Public side of program attendance: attendees scan the program's QR code, check in and later check out. */
class CheckInController extends Controller
{
    public function show(Request $request, string $token)
    {
        $program = $this->program($token);

        return view('checkin.show', [
            'program' => $program,
            'mine' => $this->mine($request, $program),
        ]);
    }

    public function in(Request $request, string $token)
    {
        $program = $this->program($token);

        if ($request->filled('website')) { // honeypot: real people never fill this
            return redirect()->route('checkin.show', $token);
        }

        if (! $program->checkin_open) {
            return redirect()->route('checkin.show', $token)->with('error', 'Check-in is not open right now.');
        }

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
        $attendance->checked_out_at = null; // coming back after stepping out
        $attendance->save();

        return redirect()->route('checkin.show', $token)
            ->withCookie(cookie('att_'.$program->id, $attendance->id, 60 * 24))
            ->with('success', 'You are checked in. Welcome!');
    }

    public function out(Request $request, string $token)
    {
        $program = $this->program($token);
        $attendance = $this->mine($request, $program);

        if (! $attendance) { // another phone: match by the name used to check in
            $data = $request->validate(['name' => 'required|string|max:120']);
            $attendance = Attendance::where('program_id', $program->id)->where('name_key', Attendance::keyFor($data['name']))->first();

            if (! $attendance) {
                return back()->withErrors(['name' => 'We could not find that name. Type it the way you checked in.'])->withInput();
            }
        }

        if (! $attendance->checked_out_at) {
            $attendance->update(['checked_out_at' => now()]);
        }

        return redirect()->route('checkin.show', $token)
            ->withCookie(cookie('att_'.$program->id, $attendance->id, 60 * 24))
            ->with('success', 'You are checked out. Thank you for coming!');
    }

    private function program(string $token): Program
    {
        return Program::where('checkin_token', $token)->firstOrFail();
    }

    private function mine(Request $request, Program $program): ?Attendance
    {
        $id = (int) $request->cookie('att_'.$program->id);

        return $id ? Attendance::where('program_id', $program->id)->find($id) : null;
    }
}
