<?php

namespace App\Services;

use App\Models\ArchiveRun;
use App\Services\Backup\BackupDestination;
use App\Services\Backup\CloudinaryRawDestination;
use App\Services\Backup\GoogleDriveDestination;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Keeps the database small forever: old rows of the tables that keep growing are exported (gzip CSV) to the backup
 * destination and ONLY THEN deleted. If the upload fails, nothing is deleted.
 */
class ArchiveService
{
    public function destination(): ?BackupDestination
    {
        foreach ([new GoogleDriveDestination, new CloudinaryRawDestination] as $destination) {
            if ($destination->configured()) {
                return $destination;
            }
        }

        return null;
    }

    /** Export + remove old rows. $budgetSeconds keeps a run inside the serverless time limit; the rest follows next run. */
    public function run(int $budgetSeconds = 7): array
    {
        $destination = $this->destination();
        if (! $destination) {
            return [['table' => '-', 'status' => 'skipped', 'detail' => 'No backup destination is configured, so nothing was removed.']];
        }

        $started = microtime(true);
        $results = [];

        foreach (config('retention.tables') as $table => $cfg) {
            if (! Schema::hasTable($table)) {
                continue;
            }
            if (microtime(true) - $started > $budgetSeconds) {
                $results[] = ['table' => $table, 'status' => 'deferred', 'detail' => 'Out of time, will continue in the next run.'];
                continue;
            }
            $results[] = $this->archiveTable($destination, $table, $cfg);
        }

        return $results;
    }

    private function archiveTable(BackupDestination $destination, string $table, array $cfg): array
    {
        $rows = DB::table($table)
            ->where($cfg['column'], '<', now()->subMonths($cfg['months']))
            ->orderBy('id')
            ->limit(config('retention.rows_per_run'))
            ->get();

        if ($rows->isEmpty()) {
            return ['table' => $table, 'status' => 'nothing', 'detail' => 'Nothing older than '.$cfg['months'].' months.', 'rows' => 0];
        }

        $gz = gzencode($this->toCsv($rows), 9);
        $name = sprintf('%s_%s-%s_%s.csv.gz', $table, $rows->first()->id, $rows->last()->id, now()->format('Ymd-His'));

        try {
            $remote = $destination->put($name, $gz);
        } catch (Throwable $e) {
            $this->record('archive', $table, $rows->count(), strlen($gz), $destination->name(), $name, null, 'failed', $e->getMessage());

            return ['table' => $table, 'status' => 'failed', 'detail' => $e->getMessage(), 'rows' => 0];
        }

        // the file is safely stored, only now remove the rows
        foreach ($rows->pluck('id')->chunk(500) as $ids) {
            DB::table($table)->whereIn('id', $ids->all())->delete();
        }
        $this->record('archive', $table, $rows->count(), strlen($gz), $destination->name(), $remote['name'], $remote['id'], 'ok');

        return ['table' => $table, 'status' => 'ok', 'detail' => $rows->count().' rows archived to '.$destination->name().'.', 'rows' => $rows->count()];
    }

    /** One full copy of the important tables (no passwords). Nothing is deleted. */
    public function snapshot(): array
    {
        $destination = $this->destination();
        if (! $destination) {
            return ['status' => 'skipped', 'detail' => 'No backup destination is configured.'];
        }

        $hidden = config('retention.snapshot.hidden_columns');
        $tables = [];
        foreach (config('retention.snapshot.tables') as $table) {
            if (Schema::hasTable($table)) {
                $tables[$table] = DB::table($table)->get()->map(fn ($row) => Arr::except((array) $row, $hidden))->all();
            }
        }

        $json = json_encode(['created_at' => now()->toIso8601String(), 'site' => config('app.url'), 'tables' => $tables], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
        $gz = gzencode($json, 9);
        $name = 'snapshot_'.now()->format('Ymd-His').'.json.gz';

        try {
            $remote = $destination->put($name, $gz);
        } catch (Throwable $e) {
            $this->record('snapshot', null, 0, strlen($gz), $destination->name(), $name, null, 'failed', $e->getMessage());

            return ['status' => 'failed', 'detail' => $e->getMessage()];
        }

        $this->record('snapshot', null, array_sum(array_map('count', $tables)), strlen($gz), $destination->name(), $remote['name'], $remote['id'], 'ok');

        return ['status' => 'ok', 'detail' => 'Snapshot saved to '.$destination->name().' ('.round(strlen($gz) / 1024).' KB).'];
    }

    public function snapshotDue(): bool
    {
        return ! ArchiveRun::where('kind', 'snapshot')->where('status', 'ok')->where('created_at', '>', now()->subDays(20))->exists();
    }

    /** Housekeeping that needs no backup: expired cache entries, old reset tokens, old error logs. */
    public function prune(): array
    {
        $done = [];

        if (Schema::hasTable('cache')) {
            $done['cache'] = DB::table('cache')->where('expiration', '<', time())->delete();
        }
        foreach (['password_resets', 'password_reset_tokens'] as $table) {
            if (Schema::hasTable($table)) {
                $done[$table] = DB::table($table)->where('created_at', '<', now()->subDays(2))->delete();
            }
        }
        if (Schema::hasTable('error_logs')) {
            $done['error_logs'] = DB::table('error_logs')->where('last_seen_at', '<', now()->subDays(config('retention.error_log_days')))->delete();
        }
        if (Schema::hasTable('archive_runs')) {
            $done['archive_runs'] = DB::table('archive_runs')->where('created_at', '<', now()->subMonths(24))->delete();
        }

        return $done;
    }

    private function toCsv($rows): string
    {
        $out = fopen('php://temp', 'r+');
        fputcsv($out, array_keys((array) $rows->first()));
        foreach ($rows as $row) {
            fputcsv($out, array_map(fn ($v) => is_scalar($v) || $v === null ? $v : json_encode($v), (array) $row));
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $csv;
    }

    private function record(string $kind, ?string $table, int $rows, int $bytes, string $destination, ?string $name, ?string $remoteId, string $status, ?string $error = null): void
    {
        try {
            ArchiveRun::create([
                'kind' => $kind, 'table_name' => $table, 'rows' => $rows, 'bytes' => $bytes, 'destination' => $destination,
                'remote_name' => $name, 'remote_id' => $remoteId, 'status' => $status, 'error' => $error ? substr($error, 0, 300) : null,
            ]);
        } catch (Throwable $e) {
        }
    }
}
