<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AuditTrail;
use App\Models\Birthday;
use App\Models\Executive;
use App\Models\Gallery;
use App\Models\Program;
use App\Models\Secretary;
use App\Models\Subscribe;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $canEdit = in_array($user->role, ['developer', 'admin'], true);
        $canAudit = in_array($user->role, ['developer', 'super'], true);

        $stats = [];
        $nextProgram = null;

        if ($canEdit) {
            $stats = [
                ['Upcoming programs', Program::whereDate('date', '>=', today())->count(), 'calendar', route('programs.create')],
                ['Announcements', Announcement::count(), 'bell', route('announcements.create')],
                ['Newsletter subscribers', Subscribe::count(), 'mail', route('templates.index')],
                ['Executives', Executive::count() + Secretary::count(), 'users', route('executives.create')],
                ['Gallery albums', Gallery::count(), 'image', route('galleries.create')],
                ['Birthdays', Birthday::count(), 'gift', route('birthdays.create')],
            ];

            // inbox tiles (skipped quietly until the tables exist)
            try {
                $stats[] = ['New messages', \App\Models\ContactMessage::whereNull('read_at')->count(), 'mail', route('messages.index')];
                $stats[] = ['Gifts to confirm', \App\Models\GiftNotice::whereNull('confirmed_at')->count(), 'gift', route('gifts.index')];
            } catch (\Throwable $e) {
            }

            $nextProgram = Program::whereDate('date', '>=', today())->orderBy('date')->orderBy('time')->first();
        }

        $recent = $canAudit ? AuditTrail::latest()->take(6)->get() : collect();

        return view('dashboard', compact('stats', 'nextProgram', 'recent', 'canEdit', 'canAudit'));
    }
}
