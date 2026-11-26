<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    use ManagesRecords;

    private const RULES = [
        'title' => 'required|string|max:250',
        'body' => 'required|string',
        'image_url' => 'nullable|url',
        'tag' => 'nullable|string|max:100',
    ];

    public function index()
    {
        return view('announcements.index', ['announcements' => Announcement::latest()->paginate(12)]);
    }

    public function create()
    {
        return view('announcements.create', [
            'announcements' => Announcement::latest()->paginate(10),
            'announcementsAuth' => $this->lastTouched(Announcement::class),
        ]);
    }

    public function store(Request $request)
    {
        $this->storeRecord(Announcement::class, $request, self::RULES, $this->withSlug());

        return back()->with('success', 'Record created successfully');
    }

    public function show(Announcement $announcement)
    {
        return view('announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $this->updateRecord($announcement, $request, self::RULES, $this->withSlug());

        return redirect()->route('announcements.create')->with('success', 'Record updated successfully!');
    }

    public function delete(Announcement $announcement)
    {
        $this->deleteRecord($announcement);

        return redirect()->route('announcements.create')->with('success', 'Record deleted successfully!');
    }

    // The slug is created once. Re-generating it on every edit used to break links people had already shared.
    private function withSlug(): callable
    {
        return fn (array $data, ?Announcement $existing) => $existing
            ? $data
            : $data + ['slug' => Str::slug($data['title']).'-'.uniqid()];
    }
}
