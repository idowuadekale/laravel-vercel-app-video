@php $sans = "-apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif"; @endphp
<x-mail.layout title="Reset your password" preheader="Use this link to choose a new password.">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td class="px" style="padding:40px 40px 10px;">
        <p style="margin:0 0 12px;font-family:{{ $sans }};font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:#c22022;">Account security</p>
        <h1 class="h1" style="margin:0 0 18px;font-family:Georgia,'Times New Roman',serif;font-size:30px;line-height:1.15;font-weight:700;color:#1a1c4f;">Reset your password</h1>
        <p style="margin:0 0 14px;font-family:{{ $sans }};font-size:16px;line-height:1.75;color:#3b3d5c;">Hello {{ $name }}, we received a request to reset the password of your {{ config('app.name') }} admin account.</p>
        <p style="margin:0 0 26px;font-family:{{ $sans }};font-size:16px;line-height:1.75;color:#3b3d5c;">Press the button to choose a new one. The link works for {{ $minutes }} minutes.</p>
        <a href="{{ $url }}" style="display:inline-block;background:#1a1c4f;color:#ffffff;font-family:{{ $sans }};font-size:15px;font-weight:600;text-decoration:none;padding:14px 30px;border-radius:999px;">Choose a new password</a>
        <p style="margin:26px 0 0;font-family:{{ $sans }};font-size:13px;line-height:1.7;color:#7b7d99;">If you did not ask for this, you can safely ignore this email. Nothing will change.<br><br>Button not working? Copy this link into your browser:<br><a href="{{ $url }}" style="color:#303281;word-break:break-all;">{{ $url }}</a></p>
    </td></tr><tr><td style="height:30px;">&nbsp;</td></tr></table>
</x-mail.layout>
