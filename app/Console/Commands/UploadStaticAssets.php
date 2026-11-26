<?php

namespace App\Console\Commands;

use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class UploadStaticAssets extends Command
{
    protected $signature = 'assets:upload {--dir=_upload/img : Folder with the optimised images}';

    protected $description = 'Upload the static site images to Cloudinary (folder "static/"). Safe to re-run: existing images are overwritten.';

    public function handle(): int
    {
        $dir = base_path($this->option('dir'));

        if (! File::isDirectory($dir)) {
            $this->error("Folder not found: {$dir}");

            return self::FAILURE;
        }

        $files = collect(File::allFiles($dir))
            ->filter(fn ($f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp', 'svg']));

        $this->info("Uploading {$files->count()} images to Cloudinary...");
        $failed = 0;

        foreach ($files as $file) {
            // "hero/top4.jpg" -> public_id "static/hero/top4"
            $relative = str_replace('\\', '/', $file->getRelativePathname());
            $publicId = 'static/'.preg_replace('/\.[a-z0-9]+$/i', '', $relative);

            try {
                Cloudinary::upload($file->getRealPath(), [
                    'public_id' => $publicId,
                    'overwrite' => true,
                    'invalidate' => true,
                    'resource_type' => 'image',
                ]);
                $this->line("  ✓ {$publicId}");
            } catch (\Throwable $e) {
                $failed++;
                $this->error("  ✗ {$publicId}: ".$e->getMessage());
            }
        }

        $failed
            ? $this->warn("Done with {$failed} failure(s). Re-run to retry.")
            : $this->info('All images uploaded. Open the site and check the images load.');

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
