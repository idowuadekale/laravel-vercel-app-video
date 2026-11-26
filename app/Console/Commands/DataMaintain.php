<?php

namespace App\Console\Commands;

use App\Services\ArchiveService;
use Illuminate\Console\Command;

class DataMaintain extends Command
{
    protected $signature = 'data:maintain {--snapshot : also create a full snapshot now}';

    protected $description = 'Prune expired data, archive old rows to the backup destination, optionally take a snapshot.';

    public function handle(ArchiveService $archive): int
    {
        $this->info('Pruned: '.json_encode($archive->prune()));

        foreach ($archive->run(60) as $r) {
            $this->line(sprintf('%-24s %-9s %s', $r['table'], $r['status'], $r['detail'] ?? ''));
        }

        if ($this->option('snapshot') || $archive->snapshotDue()) {
            $s = $archive->snapshot();
            $this->line('snapshot: '.$s['status'].' '.$s['detail']);
        }

        return self::SUCCESS;
    }
}
