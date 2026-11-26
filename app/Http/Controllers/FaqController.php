<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    use ManagesRecords;

    private const RULES = [
        'title' => 'required|string|max:250',
        'body' => 'required|string',
    ];

    public function createFaq()
    {
        return view('faqs.create', [
            'faqs' => Faq::latest()->paginate(10),
            'faqsAuth' => $this->lastTouched(Faq::class),
        ]);
    }

    public function addEntry(Request $request)
    {
        $this->storeRecord(Faq::class, $request, self::RULES);

        return back()->with('success', 'Record created successfully');
    }

    public function editFaq(Faq $faq)
    {
        return view('faqs.edit', compact('faq'));
    }

    public function saveEntry(Faq $faq, Request $request)
    {
        $this->updateRecord($faq, $request, self::RULES);

        return redirect()->route('faqs.create')->with('success', 'Record updated successfully!');
    }

    public function destroy(Faq $faq)
    {
        $this->deleteRecord($faq);

        return redirect()->route('faqs.create')->with('success', 'Record deleted successfully!');
    }
}
