@php
    $sans = "-apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
    $digits = \App\Models\ContactMessage::digits($data['phone'] ?? null);
@endphp
<x-mail.layout :title="'New message: '.$data['subject']" :preheader="$data['name'].' wrote to you through the website.'">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td class="px" style="padding:36px 40px 10px;">
        <p style="margin:0 0 12px;font-family:{{ $sans }};font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:#c22022;">New website message</p>
        <h1 class="h1" style="margin:0 0 20px;font-family:Georgia,'Times New Roman',serif;font-size:28px;line-height:1.2;font-weight:700;color:#1a1c4f;">{{ $data['subject'] }}</h1>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#faf8f3;border-radius:12px;"><tr><td style="padding:16px 20px;font-family:{{ $sans }};font-size:14px;line-height:1.8;color:#3b3d5c;">
            <strong style="color:#1a1c4f;">From:</strong> {{ $data['name'] }}<br>
            <strong style="color:#1a1c4f;">Email:</strong> <a href="mailto:{{ $data['email'] }}" style="color:#303281;">{{ $data['email'] }}</a>
            @if ($digits)<br><strong style="color:#1a1c4f;">WhatsApp:</strong> <a href="https://wa.me/{{ $digits }}" style="color:#303281;">{{ $data['phone'] }}</a>@endif
        </td></tr></table>
        <p style="margin:22px 0 0;font-family:{{ $sans }};font-size:16px;line-height:1.75;color:#3b3d5c;white-space:pre-line;">{{ $data['message'] }}</p>
    </td></tr>
    <tr><td class="px" style="padding:26px 40px 40px;">
        <a href="mailto:{{ $data['email'] }}?subject={{ rawurlencode('Re: '.$data['subject']) }}" style="display:inline-block;background:#1a1c4f;color:#ffffff;font-family:{{ $sans }};font-size:15px;font-weight:600;text-decoration:none;padding:13px 26px;border-radius:999px;">Reply by email</a>
        @if ($digits)<a href="https://wa.me/{{ $digits }}" style="display:inline-block;margin-left:8px;background:#25a244;color:#ffffff;font-family:{{ $sans }};font-size:15px;font-weight:600;text-decoration:none;padding:13px 26px;border-radius:999px;">Chat on WhatsApp</a>@endif
        @if (! empty($data['id']))<a href="{{ route('messages.show', $data['id']) }}" style="display:inline-block;margin-left:8px;color:#303281;font-family:{{ $sans }};font-size:15px;font-weight:600;text-decoration:none;padding:13px 8px;">Open in inbox &rarr;</a>@endif
    </td></tr></table>
</x-mail.layout>
