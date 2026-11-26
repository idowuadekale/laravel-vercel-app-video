<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/** Server-side proxy for the Unsplash image picker, so the API key never reaches the browser. */
class UnsplashController extends Controller
{
    public function search(Request $request)
    {
        $query = trim((string) $request->query('q'));
        $key = config('services.unsplash.key');

        if ($query === '') {
            return response()->json(['results' => []]);
        }

        if (! $key) {
            return response()->json(['error' => 'Image search is not configured (UNSPLASH_ACCESS_KEY is missing).'], 503);
        }

        $response = Http::timeout(10)->get('https://api.unsplash.com/search/photos', [
            'query' => $query,
            'per_page' => 24,
            'client_id' => $key,
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Image search is unavailable right now.'], 502);
        }

        return response()->json([
            'results' => collect($response->json('results', []))->map(fn ($img) => [
                'thumb' => $img['urls']['small'] ?? null,
                // 1080px version: much lighter than "full" and plenty for banners
                'url' => $img['urls']['regular'] ?? null,
                'by' => $img['user']['name'] ?? '',
            ])->filter(fn ($i) => $i['thumb'] && $i['url'])->values(),
        ]);
    }
}
