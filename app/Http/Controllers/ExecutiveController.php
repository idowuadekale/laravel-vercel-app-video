<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\AdministrationYear;
use App\Models\Executive;
use App\Models\Secretary;
use Illuminate\Http\Request;

class ExecutiveController extends Controller
{
    use ManagesRecords;

    private function rules(): array
    {
        return [
            'campus' => ['required', \Illuminate\Validation\Rule::in(array_keys(config('fellowship.campuses')))],
            'name' => 'required|string|max:150',
            'position' => 'required|string|max:150',
            'instagram' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    // Display order on the public page; anything else comes after, A-Z.
    private const POSITION_ORDER = [
        'President', 'Vice President', 'Chapter Secretary', 'Prayer Coordinator',
        'Female Coordinator', 'Evangelism Coordinator', 'Assistant Chapter Secretary',
    ];

    public function index()
    {
        $case = 'CASE';
        foreach (self::POSITION_ORDER as $i => $position) {
            $case .= ' WHEN position = ? THEN '.($i + 1);
        }
        $case .= ' ELSE '.(count(self::POSITION_ORDER) + 1).' END';

        $executives = Executive::orderByRaw($case, self::POSITION_ORDER)->orderBy('position')->get();
        $secretaries = Secretary::orderBy('id')->get();
        $AdmYear = AdministrationYear::first();

        return view('executives.index', compact('executives', 'secretaries', 'AdmYear'));
    }

    public function createEx()
    {
        return view('executives.create', [
            'executives' => Executive::latest()->paginate(10),
            'executivesAuth' => $this->lastTouched(Executive::class),
        ]);
    }

    public function addEntry(Request $request)
    {
        $this->storeRecord(Executive::class, $request, $this->rules());

        return back()->with('success', 'Record created successfully');
    }

    public function editEx(Executive $executive)
    {
        return view('executives.edit', compact('executive'));
    }

    public function saveEntry(Executive $executive, Request $request)
    {
        $this->updateRecord($executive, $request, $this->rules());

        return redirect()->route('executives.create')->with('success', 'Record updated successfully!');
    }

    public function destroy(Executive $executive)
    {
        $this->deleteRecord($executive);

        return redirect()->route('executives.create')->with('success', 'Record deleted successfully!');
    }
}
