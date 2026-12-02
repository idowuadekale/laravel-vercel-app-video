@props(['title' => null, 'preheader' => '', 'email' => null])
@php
    $title = $title ?: config('app.name');
    $landing = \App\Models\LandingPage::first();
    $social = \App\Models\SocialMedia::first();
    $links = collect(['Facebook' => $social?->facebook, 'Instagram' => $social?->instagram, 'X' => $social?->twitter, 'YouTube' => $social?->youtube, 'LinkedIn' => $social?->linkedin, 'TikTok' => $social?->tiktok])->filter();
    $sans = "-apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="x-apple-disable-message-reformatting">
<meta name="color-scheme" content="light">
<title>{{ $title }}</title>
<style>
    body { margin: 0; padding: 0; background: #f3f1ea; -webkit-text-size-adjust: 100%; }
    img { border: 0; max-width: 100%; height: auto; line-height: 100%; outline: none; text-decoration: none; }
    a { color: #303281; }
    .rich p { margin: 0 0 16px; }
    .rich ul, .rich ol { margin: 0 0 16px; padding-left: 22px; }
    .rich li { margin-bottom: 6px; }
    .rich a { color: #303281; text-decoration: underline; }
    .rich strong { color: #1a1c4f; }
    @media only screen and (max-width: 620px) {
        .container { width: 100% !important; }
        .px { padding-left: 22px !important; padding-right: 22px !important; }
        .h1 { font-size: 26px !important; line-height: 1.2 !important; }
    }
</style>
</head>
<body style="margin:0;padding:0;background:#f3f1ea;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;mso-hide:all;">{{ $preheader }}&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f3f1ea;">
<tr><td align="center" style="padding:24px 12px;">
    <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:100%;">
        <tr><td class="px" style="background:#1a1c4f;border-radius:18px 18px 0 0;padding:24px 32px;">
            <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
                <td style="background:#ffffff;border-radius:12px;padding:6px 12px;"><a href="{{ url('/') }}"><img src="{{ cld_email('logo/lasu_cns_logo', 300, 'png') }}" width="130" alt="{{ config('app.name') }}" style="display:block;width:130px;height:auto;"></a></td>
                <td style="padding-left:14px;font-family:{{ $sans }};font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#f3d27a;line-height:1.5;">Cherubim &amp; Seraphim<br>Campus Fellowship</td>
            </tr></table>
        </td></tr>
        <tr><td style="height:4px;background:#ecbf4b;font-size:0;line-height:0;">&nbsp;</td></tr>
        <tr><td style="background:#ffffff;">{{ $slot }}</td></tr>
        <tr><td class="px" style="background:#ffffff;border-top:1px solid #ece8dc;border-radius:0 0 18px 18px;padding:26px 32px 30px;font-family:{{ $sans }};font-size:12px;line-height:1.7;color:#7b7d99;text-align:center;">
            @if ($links->isNotEmpty())
                <p style="margin:0 0 14px;">@foreach ($links as $label => $href)<a href="{{ $href }}" style="color:#303281;text-decoration:none;font-weight:600;margin:0 8px;">{{ $label }}</a>@endforeach</p>
            @endif
            <p style="margin:0 0 4px;color:#1a1c4f;font-weight:600;">{{ config('app.name') }}</p>
            @if ($landing?->address)<p style="margin:0;">{{ $landing->address }}</p>@endif
            @if ($landing?->phone || $landing?->email)<p style="margin:0;">{{ collect([$landing?->phone, $landing?->email])->filter()->join(' · ') }}</p>@endif
            @if ($email)
                <p style="margin:16px 0 0;">You are receiving this because <strong>{{ $email }}</strong> subscribed to our newsletter.<br>
                    <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('unsubscribe', ['email' => $email]) }}" style="color:#7b7d99;text-decoration:underline;">Unsubscribe</a></p>
            @endif
            <p style="margin:14px 0 0;color:#a4a6bd;">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </td></tr>
    </table>
</td></tr>
</table>
</body>
</html>
