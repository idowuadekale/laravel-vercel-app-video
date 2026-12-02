<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Services\AuditService;
use Illuminate\Http\Request;

/** Admin inbox for messages sent through the Contact page. */
class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');

        $messages = ContactMessage::query()
            ->when(mb_strlen($q) >= 3, fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', '%'.$q.'%')
                ->orWhere('email', 'like', '%'.$q.'%')->orWhere('subject', 'like', '%'.$q.'%')->orWhere('phone', 'like', '%'.$q.'%')))
            ->when($status === 'new', fn ($query) => $query->whereNull('read_at'))
            ->when($status === 'replied', fn ($query) => $query->whereNotNull('replied_at'))
            ->when($status === 'open', fn ($query) => $query->whereNull('replied_at'))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('messages.index', [
            'messages' => $messages,
            'q' => $q,
            'status' => $status,
            'counts' => [
                'all' => ContactMessage::count(),
                'new' => ContactMessage::whereNull('read_at')->count(),
                'replied' => ContactMessage::whereNotNull('replied_at')->count(),
            ],
        ]);
    }

    public function show(ContactMessage $message)
    {
        if (! $message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return view('messages.show', ['message' => $message]);
    }

    public function toggleReplied(ContactMessage $message)
    {
        $message->update(['replied_at' => $message->replied_at ? null : now(), 'read_at' => $message->read_at ?: now()]);

        return back()->with('success', $message->replied_at ? 'Marked as replied.' : 'Marked as not replied.');
    }

    public function destroy(ContactMessage $message)
    {
        $old = $message->toArray();
        $message->delete();
        AuditService::deleted($message, $old);

        return redirect()->route('messages.index')->with('success', 'Message deleted.');
    }
}
