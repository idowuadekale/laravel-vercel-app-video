<?php

namespace App\Http\Controllers;

use App\Models\Subscribe;
use App\Services\AuditService;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        return view('subscribers.index', [
            'subscribers' => Subscribe::query()
                ->when($q !== '', fn ($query) => $query->where('email', 'like', '%'.$q.'%'))
                ->latest('id')
                ->paginate(25)
                ->withQueryString(),
            'total' => Subscribe::count(),
            'q' => $q,
        ]);
    }

    public function export()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Email', 'Subscribed']);
            Subscribe::orderBy('id')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $s) {
                    fputcsv($out, [$s->email, ($s->subscribed_at ?? $s->created_at)?->format('Y-m-d H:i')]);
                }
            });
            fclose($out);
        }, 'subscribers-'.date('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function destroy(Subscribe $subscriber)
    {
        $old = $subscriber->toArray();
        $subscriber->delete();
        AuditService::deleted($subscriber, $old);

        return back()->with('success', 'Subscriber removed.');
    }
}
