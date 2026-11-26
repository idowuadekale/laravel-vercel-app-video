<?php

namespace App\Http\Controllers;

use App\Models\ArchiveRun;
use App\Models\ErrorLog;
use App\Services\ArchiveService;
use App\Services\HealthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Throwable;

/** Developer > Health: is everything working, what is broken, how full is the database, backups. */
class HealthController extends Controller
{
    public function index(HealthService $health)
    {
        $checks = $health->checks();

        try {
            $usage = $health->databaseUsage();
        } catch (Throwable $e) {
            $usage = null;
        }

        return view('developer.health', [
            'checks' => $checks,
            'summary' => $health->summary($checks),
            'usage' => $usage,
            'health' => $health,
            'errorLogs' => Schema::hasTable('error_logs') ? ErrorLog::whereNull('resolved_at')->orderByDesc('last_seen_at')->limit(30)->get() : collect(),
            'resolvedCount' => Schema::hasTable('error_logs') ? ErrorLog::whereNotNull('resolved_at')->count() : 0,
            'runs' => Schema::hasTable('archive_runs') ? ArchiveRun::latest()->limit(12)->get() : collect(),
            'destination' => (new ArchiveService)->destination()?->name(),
            'retention' => config('retention.tables'),
        ]);
    }

    public function testMail(Request $request)
    {
        try {
            Mail::raw('This is a test message from the LASU C&S website health page. If you can read it, email works.', fn ($m) => $m->to($request->user()->email)->subject('Website test email'));
        } catch (Throwable $e) {
            return back()->with('error', 'Email failed: '.substr($e->getMessage(), 0, 160));
        }

        return back()->with('success', 'Test email sent to '.$request->user()->email.'. Check that inbox (and spam).');
    }

    public function archive(ArchiveService $archive)
    {
        $pruned = $archive->prune();
        $results = $archive->run(8);

        $lines = collect($results)->filter(fn ($r) => $r['status'] !== 'nothing')->map(fn ($r) => $r['table'].': '.$r['detail'])->all();

        return back()->with(collect($results)->contains('status', 'failed') ? 'error' : 'success', $lines ? implode(' ', $lines) : 'Nothing needed archiving. Cleaned '.array_sum($pruned).' expired entries.');
    }

    public function snapshot(ArchiveService $archive)
    {
        $result = $archive->snapshot();

        return back()->with($result['status'] === 'ok' ? 'success' : 'error', $result['detail']);
    }

    public function resolve(ErrorLog $error)
    {
        $error->update(['resolved_at' => now()]);

        return back()->with('success', 'Marked as resolved. It will come back if it happens again.');
    }

    public function clearResolved()
    {
        ErrorLog::whereNotNull('resolved_at')->delete();

        return back()->with('success', 'Resolved errors cleared.');
    }
}
