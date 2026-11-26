<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\Birthday;
use Illuminate\Http\Request;

class BirthdayController extends Controller
{
    use ManagesRecords;

    private const RULES = [
        'name' => 'required|string|max:250',
        'department' => 'required|string',
        'faculty' => 'required|string',
        'unit' => 'required|string',
        'dob' => 'required|date',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    ];

    public function index(Request $request)
    {
        $today = now('Africa/Lagos');
        $month = min(12, max(1, (int) $request->query('month', $today->month)));

        return view('birthdays.public', [
            'birthdays' => Birthday::whereMonth('dob', $month)->orderByRaw('DAY(dob)')->orderBy('name')->get(),
            'month' => $month,
            'today' => $today,
        ]);
    }

    public function create()
    {
        return view('birthdays.create', ['birthdays' => Birthday::latest()->paginate(10)]);
    }

    public function store(Request $request)
    {
        $this->storeRecord(Birthday::class, $request, self::RULES);

        return back()->with('success', 'Record created successfully');
    }

    public function edit(Birthday $birthday)
    {
        return view('birthdays.edit', compact('birthday'));
    }

    public function update(Request $request, Birthday $birthday)
    {
        $this->updateRecord($birthday, $request, self::RULES);

        return redirect()->route('birthdays.create')->with('success', 'Record updated successfully!');
    }

    public function delete(Birthday $birthday)
    {
        $this->deleteRecord($birthday);

        return redirect()->route('birthdays.create')->with('success', 'Record deleted successfully!');
    }
}
