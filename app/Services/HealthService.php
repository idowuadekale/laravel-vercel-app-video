<?php

namespace App\Services;

use App\Models\ArchiveRun;
use App\Models\ErrorLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Throwable;

/** Everything the Developer > Health page shows. Each check returns ['name', 'status' => ok|warn|fail, 'detail', 'hint'?]. */
class HealthService
{
    public function checks(): array
    {
        return [
            $this->database(),
            $this->databaseSize(),
            $this->cache(),
            $this->mail(),
            $this->cloudinary(),
            $this->errors(),
            $this->newsletter(),
            $this->backups(),
            $this->pwa(),
            $this->configuration(),
        ];
    }

    public function summary(array $checks): array
    {
        $fail = count(array_filter($checks, fn ($c) => $c['status'] === 'fail'));
        $warn = count(array_filter($checks, fn ($c) => $c['status'] === 'warn'));

        return ['fail' => $fail, 'warn' => $warn, 'ok' => count($checks) - $fail - $warn];
    }

    /** @return array{used: int, limit: int, percent: float, tables: array} */
    public function databaseUsage(): array
    {
        $tables = DB::select(
            'SELECT table_name AS name, table_rows AS row_count, (data_length + index_length) AS bytes FROM information_schema.tables WHERE table_schema = ? ORDER BY bytes DESC',
            [DB::connection()->getDatabaseName()]
        );
        $used = (int) array_sum(array_map(fn ($t) => (int) $t->bytes, $tables));
        $limit = max(1, (int) config('retention.db_limit_mb')) * 1048576;

        return ['used' => $used, 'limit' => $limit, 'percent' => round($used / $limit * 100, 2), 'tables' => $tables];
    }

    private function database(): array
    {
        try {
            $t = microtime(true);
            DB::select('select 1');
            $ms = round((microtime(true) - $t) * 1000);

            return ['name' => 'Database connection', 'status' => $ms > 1500 ? 'warn' : 'ok', 'detail' => 'Connected, answered in '.$ms.' ms.'];
        } catch (Throwable $e) {
            return ['name' => 'Database connection', 'status' => 'fail', 'detail' => 'Cannot connect: '.substr($e->getMessage(), 0, 120)];
        }
    }

    private function databaseSize(): array
    {
        try {
            $u = $this->databaseUsage();
            $status = $u['percent'] >= 85 ? 'fail' : ($u['percent'] >= 70 ? 'warn' : 'ok');

            return [
                'name' => 'Database space',
                'status' => $status,
                'detail' => $this->mb($u['used']).' of '.$this->mb($u['limit']).' used ('.$u['percent'].'%).',
                'hint' => $status === 'ok' ? null : 'Run the archive below, or ask for a bigger plan.',
            ];
        } catch (Throwable $e) {
            return ['name' => 'Database space', 'status' => 'warn', 'detail' => 'Could not read the database size on this host.'];
        }
    }

    private function cache(): array
    {
        try {
            Cache::put('health-check', 'ok', 60);

            return Cache::get('health-check') === 'ok'
                ? ['name' => 'Cache and rate limits', 'status' => 'ok', 'detail' => 'Working (driver: '.config('cache.default').').']
                : ['name' => 'Cache and rate limits', 'status' => 'warn', 'detail' => 'Cache did not return the test value (driver: '.config('cache.default').').'];
        } catch (Throwable $e) {
            return ['name' => 'Cache and rate limits', 'status' => 'fail', 'detail' => 'Cache error: '.substr($e->getMessage(), 0, 120), 'hint' => 'Run php artisan migrate (creates the cache table) and set CACHE_DRIVER=database.'];
        }
    }

    private function mail(): array
    {
        $mailer = config('mail.default');
        $host = config('mail.mailers.smtp.host');
        $user = config('mail.mailers.smtp.username');

        if ($mailer === 'log' || $mailer === 'array') {
            return ['name' => 'Email', 'status' => 'warn', 'detail' => 'Mailer is "'.$mailer.'": emails are NOT being sent.'];
        }
        if ($mailer === 'smtp' && (! $host || ! $user)) {
            return ['name' => 'Email', 'status' => 'fail', 'detail' => 'SMTP host or username is missing.', 'hint' => 'Fill the MAIL_* variables.'];
        }

        return ['name' => 'Email', 'status' => 'ok', 'detail' => 'Configured ('.$mailer.($host ? ' via '.$host : '').'). Use "Send test email" to confirm delivery.'];
    }

    private function cloudinary(): array
    {
        $cloud = config('services.cloudinary.cloud');
        $key = config('services.cloudinary.key');
        $secret = config('services.cloudinary.secret');

        if (! $cloud || ! $key || ! $secret) {
            return ['name' => 'Cloudinary (images)', 'status' => 'fail', 'detail' => 'CLOUDINARY_URL is not set.'];
        }

        try {
            $res = Http::withBasicAuth($key, $secret)->timeout(6)->get("https://api.cloudinary.com/v1_1/{$cloud}/usage");
            if ($res->failed()) {
                return ['name' => 'Cloudinary (images)', 'status' => 'fail', 'detail' => 'Cloudinary rejected the credentials ('.$res->status().').'];
            }

            $percent = $res->json('credits.used_percent');
            $storage = $res->json('storage.usage');
            $detail = 'Connected ('.($res->json('plan') ?? 'plan unknown').')'
                .($storage !== null ? ', images use '.$this->mb((int) $storage) : '')
                .($percent !== null ? ', '.$percent.'% of this month\'s credits used' : '').'.';
            $status = $percent === null ? 'ok' : ($percent >= 90 ? 'fail' : ($percent >= 70 ? 'warn' : 'ok'));

            return ['name' => 'Cloudinary (images)', 'status' => $status, 'detail' => $detail];
        } catch (Throwable $e) {
            return ['name' => 'Cloudinary (images)', 'status' => 'warn', 'detail' => 'Could not reach Cloudinary right now.'];
        }
    }

    private function errors(): array
    {
        if (! Schema::hasTable('error_logs')) {
            return ['name' => 'Errors', 'status' => 'warn', 'detail' => 'Error log not set up yet. Run php artisan migrate.'];
        }

        $open = ErrorLog::whereNull('resolved_at')->count();
        $recent = ErrorLog::whereNull('resolved_at')->where('last_seen_at', '>', now()->subDay())->count();

        if ($recent > 0) {
            return ['name' => 'Errors', 'status' => 'fail', 'detail' => $recent.' unresolved error'.($recent > 1 ? 's' : '').' in the last 24 hours ('.$open.' open in total).', 'hint' => 'See the list below.'];
        }

        return $open > 0
            ? ['name' => 'Errors', 'status' => 'warn', 'detail' => $open.' older unresolved error'.($open > 1 ? 's' : '').'. None in the last 24 hours.']
            : ['name' => 'Errors', 'status' => 'ok', 'detail' => 'No unresolved errors.'];
    }

    private function newsletter(): array
    {
        if (! Schema::hasTable('newsletter_deliveries')) {
            return ['name' => 'Newsletter delivery', 'status' => 'ok', 'detail' => 'Nothing sent yet.'];
        }

        $failed = DB::table('newsletter_deliveries')->where('status', 'failed')->where('created_at', '>', now()->subDays(30))->count();

        return $failed > 0
            ? ['name' => 'Newsletter delivery', 'status' => 'warn', 'detail' => $failed.' email'.($failed > 1 ? 's' : '').' failed to send in the last 30 days.', 'hint' => 'Open the newsletter and use Retry failed.']
            : ['name' => 'Newsletter delivery', 'status' => 'ok', 'detail' => 'No failed deliveries in the last 30 days.'];
    }

    private function backups(): array
    {
        $destination = (new ArchiveService)->destination();
        if (! $destination) {
            return ['name' => 'Backups and archive', 'status' => 'fail', 'detail' => 'No backup destination is configured.', 'hint' => 'Follow BACKUP_SETUP.md.'];
        }

        $last = Schema::hasTable('archive_runs') ? ArchiveRun::where('status', 'ok')->latest()->first() : null;
        $failed = Schema::hasTable('archive_runs') ? ArchiveRun::where('status', 'failed')->where('created_at', '>', now()->subDays(7))->count() : 0;
        $where = $destination->name() === 'drive' ? 'Google Drive' : 'Cloudinary (connect Google Drive for off-site copies)';

        if ($failed > 0) {
            return ['name' => 'Backups and archive', 'status' => 'fail', 'detail' => $failed.' backup upload(s) failed in the last 7 days. Destination: '.$where.'.', 'hint' => 'Rows are only deleted after a successful upload, so no data was lost.'];
        }

        return [
            'name' => 'Backups and archive',
            'status' => $destination->name() === 'drive' ? 'ok' : 'warn',
            'detail' => 'Destination: '.$where.'. '.($last ? 'Last successful backup '.$last->created_at->diffForHumans().'.' : 'No backup has run yet.'),
        ];
    }

    private function pwa(): array
    {
        $files = ['manifest.json', 'serviceworker.js', 'offline.html', 'icons/icon-192.png', 'icons/icon-512.png', 'icons/icon-maskable-512.png'];
        $missing = array_values(array_filter($files, fn ($f) => ! is_file(public_path($f))));

        if ($missing) {
            return ['name' => 'Installable app (PWA)', 'status' => 'fail', 'detail' => 'Missing: '.implode(', ', $missing).'.'];
        }

        $sw = (string) @file_get_contents(public_path('serviceworker.js'));
        preg_match("/VERSION = '([^']+)'/", $sw, $m);

        return ['name' => 'Installable app (PWA)', 'status' => 'ok', 'detail' => 'Manifest, icons, offline page and service worker present (version '.($m[1] ?? '?').').'];
    }

    private function configuration(): array
    {
        $issues = [];
        if (app()->environment('production')) {
            if (config('app.debug')) {
                $issues[] = 'APP_DEBUG is ON in production (set it to false)';
            }
            if (! str_starts_with((string) config('app.url'), 'https://')) {
                $issues[] = 'APP_URL is not https';
            }
            if (config('session.driver') === 'file') {
                $issues[] = 'SESSION_DRIVER=file will log people out on Vercel (use cookie)';
            }
            if (config('cache.default') === 'file') {
                $issues[] = 'CACHE_DRIVER=file does not work across Vercel instances (use database)';
            }
        }
        if (! config('app.key')) {
            $issues[] = 'APP_KEY is missing';
        }

        return $issues
            ? ['name' => 'Settings', 'status' => 'fail', 'detail' => implode('. ', $issues).'.']
            : ['name' => 'Settings', 'status' => 'ok', 'detail' => 'Environment "'.app()->environment().'", PHP '.PHP_VERSION.', Laravel '.app()->version().'.'];
    }

    public function mb(int $bytes): string
    {
        return $bytes >= 1073741824 ? round($bytes / 1073741824, 2).' GB' : round($bytes / 1048576, 1).' MB';
    }
}
