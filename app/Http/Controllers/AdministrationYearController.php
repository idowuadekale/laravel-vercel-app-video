<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\AdministrationYear;
use Illuminate\Http\Request;

class AdministrationYearController extends Controller
{
    use ManagesRecords;

    public function index()
    {
        return view('admin_year.form', ['adminYear' => AdministrationYear::first()]);
    }

    public function storeOrUpdate(Request $request)
    {
        $this->saveSingleton(AdministrationYear::class, $request, [
            'year1' => 'required|digits:4',
            'year2' => 'required|digits:4|gt:year1',
        ]);

        return back()->with('success', 'Record saved successfully.');
    }
}
