<?php

namespace App\Http\Controllers;

use App\Models\AuditTrail;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        return view('audit.index', [
            'logs' => $this->filtered($request)->latest('id')->paginate(25)->withQueryString(),
            'users' => AuditTrail::whereNotNull('user_name')->distinct()->orderBy('user_name')->pluck('user_name'),
            'models' => AuditTrail::distinct()->orderBy('model')->pluck('model'),
            'filters' => $request->only(['user', 'action', 'model', 'from', 'to']),
        ]);
    }

    public function export(Request $request)
    {
        $query = $this->filtered($request)->latest('id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Time', 'User', 'Action', 'Model', 'Model ID', 'Changes', 'IP', 'Device']);

            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $log) {
                    fputcsv($out, [
                        $log->created_at?->format('Y-m-d H:i:s'),
                        $log->user_name,
                        $log->action,
                        $log->model,
                        $log->model_id,
                        json_encode($log->changes, JSON_UNESCAPED_UNICODE),
                        $log->ip_address,
                        $log->device,
                    ]);
                }
            });

            fclose($out);
        }, 'audit-trail-'.date('Ymd-His').'.csv', ['Content-Type' => 'text/csv']);
    }

    private function filtered(Request $request)
    {
        return AuditTrail::query()
            ->when($request->filled('user'), fn ($q) => $q->where('user_name', $request->user))
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->action))
            ->when($request->filled('model'), fn ($q) => $q->where('model', $request->model))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->from))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->to));
    }
}
