<?php

if (! function_exists('cld')) {
    /**
     * Cloudinary URL for a static site image (uploaded by `php artisan assets:upload`).
     *
     *   cld('hero/top4')        -> uses the default width from config/static_images.php
     *   cld('hero/top4', 600)   -> force a width
     *
     * f_auto + q_auto make Cloudinary serve AVIF/WebP at the right quality for each browser.
     */
    function cld(string $id, ?int $width = null): string
    {
        $cloud = config('services.cloudinary.cloud');
        $width = $width ?? config("static_images.widths.$id");

        $t = ['f_auto', 'q_auto'];
        if ($width) {
            $t[] = 'c_limit';
            $t[] = 'w_'.$width;
        }

        return sprintf('https://res.cloudinary.com/%s/image/upload/%s/static/%s', $cloud, implode(',', $t), $id);
    }
}

if (! function_exists('cloud_img')) {
    /**
     * Optimised version of an image stored in the database (admin uploads are saved as full-size originals).
     * Cloudinary URLs get auto format/quality and a max width; anything else is returned unchanged.
     */
    function cloud_img(?string $url, int $width = 800): string
    {
        if (! $url) {
            return cld('gallery/no-image', $width);
        }

        if (! str_contains($url, 'res.cloudinary.com') || str_contains($url, '/image/upload/f_auto')) {
            return $url;
        }

        return preg_replace('~/image/upload/~', '/image/upload/f_auto,q_auto,c_limit,w_'.$width.'/', $url, 1);
    }
}

if (! function_exists('asset_v')) {
    /** asset() with a cache-busting ?v=<content hash> (safe with long-lived caching). */
    function asset_v(string $path): string
    {
        $file = public_path($path);

        return asset($path).(is_file($file) ? '?v='.substr(md5_file($file), 0, 10) : '');
    }
}

if (! function_exists('og_img')) {
    /** 1200x630 JPEG for link previews (WhatsApp, Facebook, X). Non-Cloudinary URLs are returned unchanged. */
    function og_img(?string $url): string
    {
        if (! $url) {
            return og_img(cld('hero/top4', 1200));
        }

        if (! str_contains($url, 'res.cloudinary.com') || ! str_contains($url, '/image/upload/')) {
            return $url;
        }

        $url = preg_replace('~/image/upload/(?:[a-z]{1,3}_[^/]+/)*~', '/image/upload/', $url, 1);

        return preg_replace('~/image/upload/~', '/image/upload/f_jpg,q_70,c_fill,g_auto,w_1200,h_630/', $url, 1);
    }
}

if (! function_exists('youtube_embed')) {
    /** Embeddable (privacy-friendly) YouTube URL for a watch / share / live / shorts / playlist link, or null. */
    function youtube_embed(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|live/|shorts/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/'.$m[1].'?autoplay=1&rel=0&modestbranding=1';
        }

        if (preg_match('~youtube\.com/playlist\?(?:.*&)?list=([A-Za-z0-9_-]+)~', $url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/videoseries?list='.$m[1].'&autoplay=1&rel=0';
        }

        return null;
    }
}

if (! function_exists('cld_email')) {
    /** Static site image as PNG/JPG for emails (many mail apps cannot show WebP/AVIF). */
    function cld_email(string $id, int $width = 600, string $format = 'png'): string
    {
        return sprintf('https://res.cloudinary.com/%s/image/upload/f_%s,q_auto,c_limit,w_%d/static/%s', config('services.cloudinary.cloud'), $format, $width, $id);
    }
}

if (! function_exists('email_img')) {
    /** Uploaded (Cloudinary) image as a resized JPG for emails. Other URLs are returned unchanged. */
    function email_img(?string $url, int $width = 1200): ?string
    {
        if (! $url) {
            return null;
        }

        if (! str_contains($url, 'res.cloudinary.com') || ! str_contains($url, '/image/upload/')) {
            return $url;
        }

        $url = preg_replace('~/image/upload/(?:[a-z]{1,3}_[^/]+/)*~', '/image/upload/', $url, 1);

        return preg_replace('~/image/upload/~', '/image/upload/f_jpg,q_75,c_limit,w_'.$width.'/', $url, 1);
    }
}
