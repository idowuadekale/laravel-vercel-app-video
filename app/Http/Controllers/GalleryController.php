<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    use ManagesRecords;

    private const RULES = [
        'name' => 'required|string|max:150',
        'date' => 'required|date',
        'live' => 'nullable|url',
        'link' => 'required|url',
    ];

    public function index()
    {
        return view('galleries.index', ['galleries' => Gallery::paginate(10)]);
    }

    public function createGallery()
    {
        return view('galleries.create', [
            'galleries' => Gallery::latest()->paginate(10),
            'galleriesAuth' => $this->lastTouched(Gallery::class),
        ]);
    }

    public function storeGallery(Request $request)
    {
        $this->storeRecord(Gallery::class, $request, self::RULES);

        return back()->with('success', 'Record created successfully');
    }

    public function editGallery(Gallery $gallery)
    {
        return view('galleries.edit', compact('gallery'));
    }

    public function updateGallery(Request $request, Gallery $gallery)
    {
        $this->updateRecord($gallery, $request, self::RULES);

        return redirect()->route('galleries.create')->with('success', 'Record updated successfully!');
    }

    public function deleteGallery(Gallery $gallery)
    {
        $this->deleteRecord($gallery);

        return redirect()->route('galleries.create')->with('success', 'Record deleted successfully!');
    }
}
