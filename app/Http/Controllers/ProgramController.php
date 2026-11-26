<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    use ManagesRecords;

    private const RULES = [
        'date' => 'required|date',
        'time' => 'required',
        'name' => 'required|string|max:250',
        'semester' => 'required|string|max:100',
        'details' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        'rsvp' => 'nullable|url',
    ];

    public function index()
    {
        return view('programs.index', ['programs' => Program::latest()->paginate(12)]);
    }

    public function createPro()
    {
        return view('programs.create', [
            'programs' => Program::latest()->paginate(10),
            'programsAuth' => $this->lastTouched(Program::class),
        ]);
    }

    public function addEntry(Request $request)
    {
        $this->storeRecord(Program::class, $request, self::RULES, $this->prepare());

        return back()->with('success', 'Record created successfully');
    }

    public function editPro(Program $program)
    {
        return view('programs.edit', compact('program'));
    }

    public function saveEntry(Program $program, Request $request)
    {
        $this->updateRecord($program, $request, self::RULES, $this->prepare());

        return redirect()->route('programs.create')->with('success', 'Record updated successfully!');
    }

    public function showPro(Program $program)
    {
        return view('programs.show', compact('program'));
    }

    public function destroyPro(Program $program)
    {
        $this->deleteRecord($program);

        return redirect()->route('programs.create')->with('success', 'Record deleted successfully!');
    }

    // Normalise the time, and create the slug once (editing no longer changes the public link).
    private function prepare(): callable
    {
        return function (array $data, ?Program $existing) {
            $data['time'] = date('H:i:s', strtotime($data['time']));

            if (! $existing) {
                $data['slug'] = Str::slug($data['name']).'-'.uniqid();
            }

            return $data;
        };
    }
}
