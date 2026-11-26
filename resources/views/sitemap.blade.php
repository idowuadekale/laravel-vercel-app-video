<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($urls as $u)
    <url>
        <loc>{{ $u[0] }}</loc>
@isset($u[3])
        <lastmod>{{ $u[3]->toAtomString() }}</lastmod>
@endisset
        <changefreq>{{ $u[2] }}</changefreq>
        <priority>{{ number_format($u[1], 1) }}</priority>
    </url>
@endforeach
</urlset>
