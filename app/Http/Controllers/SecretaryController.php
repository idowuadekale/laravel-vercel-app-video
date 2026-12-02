<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\Secretary;
use Illuminate\Http\Request;

class SecretaryController extends Controller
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

    public function createSec()
    {
        return view('secretaries.create', [
            'secretaries' => Secretary::latest()->paginate(10),
            'secretariesAuth' => $this->lastTouched(Secretary::class),
        ]);
    }

    public function addEntry(Request $request)
    {
        $this->storeRecord(Secretary::class, $request, $this->rules());

        return back()->with('success', 'Record created successfully');
    }

    public function editSec(Secretary $secretary)
    {
        return view('secretaries.edit', compact('secretary'));
    }

    public function saveEntry(Secretary $secretary, Request $request)
    {
        $this->updateRecord($secretary, $request, $this->rules());

        return redirect()->route('secretaries.create')->with('success', 'Record updated successfully!');
    }

    public function destroySec(Secretary $secretary)
    {
        $this->deleteRecord($secretary);

        return redirect()->route('secretaries.create')->with('success', 'Record deleted successfully!');
    }
}
