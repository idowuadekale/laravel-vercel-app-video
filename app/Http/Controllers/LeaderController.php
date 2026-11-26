<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\Leader;
use Illuminate\Http\Request;

class LeaderController extends Controller
{
    use ManagesRecords;

    private const RULES = [
        'name' => 'required|string|max:250',
        'class' => 'required|string',
        'position' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    ];

    public function index()
    {
        return view('leaders.index', ['leaders' => Leader::latest()->paginate(20)]);
    }

    public function create()
    {
        return view('leaders.create', ['leaders' => Leader::latest()->paginate(10)]);
    }

    public function store(Request $request)
    {
        $this->storeRecord(Leader::class, $request, self::RULES);

        return back()->with('success', 'Record created successfully');
    }

    public function edit(Leader $leader)
    {
        return view('leaders.edit', compact('leader'));
    }

    public function update(Request $request, Leader $leader)
    {
        $this->updateRecord($leader, $request, self::RULES);

        return redirect()->route('leaders.create')->with('success', 'Record updated successfully!');
    }

    public function delete(Leader $leader)
    {
        $this->deleteRecord($leader);

        return redirect()->route('leaders.create')->with('success', 'Record deleted successfully!');
    }
}
