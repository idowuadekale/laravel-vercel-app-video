<?php

namespace App\Http\Controllers;

use App\Mail\GiftNoticeMail;
use App\Models\GiftNotice;
use App\Models\LandingPage;
use App\Services\AuditService;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class GiftController extends Controller
{
    /** Public: "I have sent my gift" (name, amount and receipt photo, all optional, nothing complicated). */
    public function store(Request $request, CloudinaryService $cloud)
    {
        if ($request->filled('website')) { // honeypot
            return back()->with('success', 'Thank you! God bless you.');
        }

        $data = $request->validate([
            'name' => 'nullable|string|max:150',
            'amount' => 'nullable|numeric|min:1|max:999999999',
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'receipt' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'receipt.image' => 'Please choose a photo or screenshot of the receipt.',
            'receipt.max' => 'That picture is too large. Please try another one.',
        ]);

        $gift = GiftNotice::create([
            'name' => $data['name'] ?? null,
            'amount' => isset($data['amount']) ? (int) round($data['amount']) : null,
            'phone' => $data['phone'] ?? null,
            'receipt' => $request->hasFile('receipt') ? $cloud->upload($request->file('receipt'), 'receipts') : null,
            'ip' => $request->ip(),
        ]);

        try {
            $landing = LandingPage::first();
            $receiver = $landing && ! empty($landing->email) ? $landing->email : config('app.mail');
            if ($receiver) {
                Mail::to($receiver)->send(new GiftNoticeMail($gift));
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', 'Thank you'.($gift->name ? ', '.$gift->name : '').'! We have received your gift notice. God bless you richly.');
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');

        $gifts = GiftNotice::query()
            ->when(mb_strlen($q) >= 3, fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', '%'.$q.'%')->orWhere('phone', 'like', '%'.$q.'%')))
            ->when($status === 'new', fn ($query) => $query->whereNull('confirmed_at'))
            ->when($status === 'confirmed', fn ($query) => $query->whereNotNull('confirmed_at'))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('gifts.index', [
            'gifts' => $gifts,
            'q' => $q,
            'status' => $status,
            'counts' => ['all' => GiftNotice::count(), 'new' => GiftNotice::whereNull('confirmed_at')->count(), 'confirmed' => GiftNotice::whereNotNull('confirmed_at')->count()],
            'confirmedTotal' => (int) GiftNotice::whereNotNull('confirmed_at')->sum('amount'),
        ]);
    }

    public function confirm(GiftNotice $gift)
    {
        $gift->update($gift->confirmed_at ? ['confirmed_at' => null, 'confirmed_by' => null] : ['confirmed_at' => now(), 'confirmed_by' => auth()->id()]);
        AuditService::log('updated', $gift, ['new' => ['confirmed' => (bool) $gift->confirmed_at]]);

        return back()->with('success', $gift->confirmed_at ? 'Gift confirmed.' : 'Confirmation removed.');
    }

    public function destroy(GiftNotice $gift, CloudinaryService $cloud)
    {
        $old = $gift->toArray();
        $cloud->delete($gift->receipt);
        $gift->delete();
        AuditService::deleted($gift, $old);

        return back()->with('success', 'Gift notice deleted.');
    }
}
