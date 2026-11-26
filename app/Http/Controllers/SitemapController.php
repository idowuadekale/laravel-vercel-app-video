<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Program;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = collect([
            [route('welcome'), 1.0, 'weekly'],
            [route('aboutus'), 0.7, 'monthly'],
            [route('programs.index'), 0.9, 'weekly'],
            [route('announcements.index'), 0.8, 'weekly'],
            [route('executives.index'), 0.6, 'monthly'],
            [route('leaders.index'), 0.5, 'monthly'],
            [route('galleries.index'), 0.6, 'monthly'],
            [route('birthdays.index'), 0.4, 'monthly'],
            [route('contact'), 0.5, 'yearly'],
        ]);

        foreach (Program::latest()->take(200)->get() as $program) {
            $urls->push([route('programs.show', $program), 0.7, 'monthly', $program->updated_at]);
        }
        foreach (Announcement::latest()->take(200)->get() as $announcement) {
            $urls->push([route('announcements.show', $announcement), 0.6, 'monthly', $announcement->updated_at]);
        }

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }
}
