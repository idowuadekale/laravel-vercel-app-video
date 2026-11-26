<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesRecords;
use App\Mail\SubscriberUpdate;
use App\Models\EmailTemplate;
use App\Models\NewsletterDelivery;
use App\Models\Subscribe;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class TemplateController extends Controller
{
    use ManagesRecords;

    private const RULES = [
        'subject' => 'required|string|max:255',
        'content' => 'required|string',
        'image_url' => 'nullable|url',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
    ];

    public function index()
    {
        return view('templates.index', [
            'templates' => EmailTemplate::latest()->paginate(15),
            'subscriberCount' => Subscribe::count(),
            'delivered' => NewsletterDelivery::where('status', 'sent')->selectRaw('email_template_id, count(*) as c')->groupBy('email_template_id')->pluck('c', 'email_template_id'),
        ]);
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(Request $request)
    {
        $this->storeRecord(EmailTemplate::class, $request, self::RULES, $this->withSlug(), 'mail');

        return redirect()->route('templates.index')->with('success', 'Record created successfully.');
    }

    public function show(EmailTemplate $template)
    {
        return view('templates.show', [
            'template' => $template,
            'subscriberCount' => Subscribe::count(),
            'delivered' => collect([$template->id => NewsletterDelivery::where('email_template_id', $template->id)->where('status', 'sent')->count()]),
        ]);
    }

    public function edit(EmailTemplate $template)
    {
        return view('templates.edit', compact('template'));
    }

    public function update(Request $request, EmailTemplate $template)
    {
        $this->updateRecord($template, $request, self::RULES, $this->withSlug(), 'mail');

        return redirect()->route('templates.index')->with('success', 'Record updated successfully.');
    }

    public function destroy(EmailTemplate $template)
    {
        $this->deleteRecord($template);

        return redirect()->route('templates.index')->with('success', 'Record deleted successfully.');
    }

    /**
     * Sends the newsletter to the next few subscribers who have not received it yet and reports progress.
     * The admin page calls this repeatedly until nothing remains (keeps every request short on Vercel).
     */
    public function send(Request $request, EmailTemplate $template)
    {
        $batch = max(1, (int) config('services.newsletter.batch'));

        $recipients = Subscribe::whereNotIn('email', NewsletterDelivery::where('email_template_id', $template->id)->select('email'))
            ->orderBy('id')
            ->take($batch)
            ->get();

        foreach ($recipients as $subscriber) {
            $key = ['email_template_id' => $template->id, 'email' => $subscriber->email];

            try {
                Mail::to($subscriber->email)->send(new SubscriberUpdate(
                    $template->subject,
                    $template->content,
                    $template->image_url,
                    $template->image,
                    $subscriber->email
                ));
                NewsletterDelivery::updateOrCreate($key, ['status' => 'sent', 'error' => null]);
            } catch (\Throwable $e) {
                report($e);
                NewsletterDelivery::updateOrCreate($key, ['status' => 'failed', 'error' => Str::limit($e->getMessage(), 250, '')]);
            }
        }

        $progress = $this->progress($template, $recipients->count());

        if ($progress['processed'] > 0 && $progress['remaining'] === 0) {
            AuditService::log('sent', $template, ['delivered' => $progress['sent'], 'failed' => $progress['failed']]);
        }

        if ($request->expectsJson()) {
            return response()->json($progress);
        }

        return redirect()->route('templates.index')->with(
            'success',
            "Sent {$progress['sent']} of {$progress['total']}".($progress['remaining'] ? ' so far. Use the send button again to continue.' : '.')
        );
    }

    /** Forget failed deliveries so they are tried again on the next send. */
    public function retryFailed(Request $request, EmailTemplate $template)
    {
        NewsletterDelivery::where('email_template_id', $template->id)->where('status', 'failed')->delete();

        return $request->expectsJson() ? response()->json($this->progress($template, 0)) : back();
    }

    private function progress(EmailTemplate $template, int $processed): array
    {
        $rows = NewsletterDelivery::where('email_template_id', $template->id);
        $sent = (clone $rows)->where('status', 'sent')->count();
        $failed = (clone $rows)->where('status', 'failed')->count();
        $total = Subscribe::count();

        return [
            'total' => $total,
            'sent' => $sent,
            'failed' => $failed,
            'processed' => $processed,
            'remaining' => max(0, $total - $sent - $failed),
        ];
    }

    // Created once, so editing a newsletter does not change its link.
    private function withSlug(): callable
    {
        return fn (array $data, ?EmailTemplate $existing) => $existing
            ? $data
            : $data + ['slug' => Str::slug($data['subject']).'-'.uniqid()];
    }
}
