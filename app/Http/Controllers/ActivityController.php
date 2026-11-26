<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    use ManagesRecords;

    private const RULES = [
        'day' => 'required|string|max:250',
        'title' => 'required|string|max:250',
        'body' => 'required|string',
        'time1' => 'required',
        'time2' => 'required',
    ];

    public function createAct()
    {
        return view('activities.create', [
            'activities' => Activity::latest()->paginate(10),
            'activitiesAuth' => $this->lastTouched(Activity::class),
        ]);
    }

    public function addEntry(Request $request)
    {
        $this->storeRecord(Activity::class, $request, self::RULES, $this->formatTimes());

        return back()->with('success', 'Record created successfully');
    }

    public function editAct(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    public function saveEntry(Activity $activity, Request $request)
    {
        $this->updateRecord($activity, $request, self::RULES, $this->formatTimes());

        return redirect()->route('activities.create')->with('success', 'Record updated successfully!');
    }

    public function destroy(Activity $activity)
    {
        $this->deleteRecord($activity);

        return redirect()->route('activities.create')->with('success', 'Record deleted successfully!');
    }

    private function formatTimes(): callable
    {
        return function (array $data) {
            $data['time1'] = date('H:i:s', strtotime($data['time1']));
            $data['time2'] = date('H:i:s', strtotime($data['time2']));

            return $data;
        };
    }
}
