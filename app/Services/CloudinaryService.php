<?php

namespace App\Services;

use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Http\UploadedFile;

class CloudinaryService
{
    /** Upload an image and return its secure URL. */
    public function upload(UploadedFile $file, string $folder = 'imageUpload'): string
    {
        return Cloudinary::upload($file->getRealPath(), [
            'folder' => $folder,
            // stored size is capped, so the Cloudinary quota is never wasted on huge originals
            'width' => 1600,
            'height' => 1600,
            'crop' => 'limit',
            'quality' => 'auto:good',
        ])->getSecurePath();
    }

    /**
     * Delete an image by its stored URL. Never throws, and never touches the
     * static site images (public ids starting with "static/").
     */
    public function delete(?string $url): void
    {
        if (! $url || ! str_contains($url, 'res.cloudinary.com')) {
            return;
        }

        try {
            if (preg_match('~/image/upload/(?:v\d+/)?(.+)\.[a-z0-9]+$~i', $url, $m) && ! str_starts_with($m[1], 'static/')) {
                Cloudinary::destroy($m[1]);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
