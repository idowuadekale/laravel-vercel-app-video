<?php

namespace App\Services\Backup;

interface BackupDestination
{
    /** short name stored in the log: drive | cloudinary */
    public function name(): string;

    public function configured(): bool;

    /**
     * Store a gzip file. Must throw if it was not stored for certain (rows are only deleted after success).
     *
     * @return array{id: string, name: string}
     */
    public function put(string $filename, string $gzData): array;
}
