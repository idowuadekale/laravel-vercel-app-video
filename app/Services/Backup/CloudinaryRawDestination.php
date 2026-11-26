<?php

namespace App\Services\Backup;

use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use RuntimeException;

/** Fallback destination until Google Drive is connected: stores the file as a "raw" asset in Cloudinary. */
class CloudinaryRawDestination implements BackupDestination
{
    public function name(): string
    {
        return 'cloudinary';
    }

    public function configured(): bool
    {
        return filled(config('services.cloudinary.cloud')) && filled(config('services.cloudinary.key')) && filled(config('services.cloudinary.secret'));
    }

    public function put(string $filename, string $gzData): array
    {
        $tmp = tempnam(sys_get_temp_dir(), 'arc');
        file_put_contents($tmp, $gzData);

        try {
            $result = Cloudinary::upload($tmp, [
                'resource_type' => 'raw',
                'public_id' => 'backups/'.$filename,
                'overwrite' => false,
            ]);
            $url = $result->getSecurePath();
        } finally {
            @unlink($tmp);
        }

        if (! $url) {
            throw new RuntimeException('Cloudinary did not confirm the upload.');
        }

        return ['id' => $url, 'name' => $filename];
    }
}
