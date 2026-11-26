<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ArchiveService;
use App\Services\HealthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Scheduled jobs. Vercel Cron calls these with "Authorization: Bearer <CRON_SECRET>". */
class CronController extends Controller
{
    public function daily(Request $request, ArchiveService $archive, HealthService $health)
    {
        $this->authorizeCron($request);

        $out = ['pruned' => $archive->prune()];

        // warn the developer once a week when the database is getting full
        try {
            $usage = $health->databaseUsage();
            $out['db_percent'] = $usage['percent'];
            if ($usage['percent'] >= 85 && Cache::add('db-size-alert', 1, 7 * 86400)) {
                $this->mailDevelopers('Database almost full', "The website database is {$usage['percent']}% full ({$health->mb($usage['used'])} of {$health->mb($usage['limit'])}).\nOpen ".url('/developer/health').' and run the archive.');
            }
        } catch (Throwable $e) {
        }

        return response()->json($out);
    }

    public function monthly(Request $request, ArchiveService $archive)
    {
        $this->authorizeCron($request);

        $out = ['archive' => $archive->run(6)];
        if ($archive->snapshotDue()) {
            $out['snapshot'] = $archive->snapshot();
        }

        return response()->json($out);
    }

    private function authorizeCron(Request $request): void
    {
        $secret = config('services.cron.secret');
        abort_unless($secret && hash_equals('Bearer '.$secret, (string) $request->header('Authorization')), 403);
    }

    private function mailDevelopers(string $subject, string $text): void
    {
        $to = User::where('role', 'developer')->pluck('email')->all();
        if ($to) {
            Mail::raw($text, fn ($m) => $m->to($to)->subject($subject));
        }
    }
}
