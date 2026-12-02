@php
    $sans = "-apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
    $digits = \App\Models\ContactMessage::digits($gift->phone);
@endphp
<x-mail.layout title="New gift notice" :preheader="$gift->displayName().' says a gift was sent.'">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td class="px" style="padding:36px 40px 10px;">
        <p style="margin:0 0 12px;font-family:{{ $sans }};font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:#c22022;">Gift notice</p>
        <h1 class="h1" style="margin:0 0 20px;font-family:Georgia,'Times New Roman',serif;font-size:28px;line-height:1.2;font-weight:700;color:#1a1c4f;">{{ $gift->displayName() }} says a gift was sent</h1>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#faf8f3;border-radius:12px;"><tr><td style="padding:16px 20px;font-family:{{ $sans }};font-size:14px;line-height:1.9;color:#3b3d5c;">
            <strong style="color:#1a1c4f;">Amount:</strong> {{ $gift->amount ? '&#8358;'.number_format($gift->amount) : 'not stated' }}<br>
            @if ($digits)<strong style="color:#1a1c4f;">WhatsApp:</strong> <a href="https://wa.me/{{ $digits }}" style="color:#303281;">{{ $gift->phone }}</a><br>@endif
            <strong style="color:#1a1c4f;">Receipt:</strong> {{ $gift->receipt ? 'shown below' : 'none uploaded' }}
        </td></tr></table>
        <p style="margin:18px 0 0;font-family:{{ $sans }};font-size:14px;line-height:1.7;color:#7b7d99;">Please compare it with your bank alert, then confirm it in the admin.</p>
    </td></tr>
    @if ($gift->receipt)
        <tr><td class="px" style="padding:14px 40px 0;"><a href="{{ $gift->receipt }}"><img src="{{ email_img($gift->receipt, 900) }}" width="520" alt="Receipt" style="display:block;width:100%;height:auto;border-radius:12px;"></a></td></tr>
    @endif
    <tr><td class="px" style="padding:26px 40px 40px;"><a href="{{ route('gifts.index') }}" style="display:inline-block;background:#1a1c4f;color:#ffffff;font-family:{{ $sans }};font-size:15px;font-weight:600;text-decoration:none;padding:13px 26px;border-radius:999px;">Open gift notices</a></td></tr></table>
</x-mail.layout>
