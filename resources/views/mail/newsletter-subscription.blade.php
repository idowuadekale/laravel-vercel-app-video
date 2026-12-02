@php $sans = "-apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif"; @endphp
<x-mail.layout title="Welcome to the family" preheader="You are subscribed. Here is what to expect from us." :email="$email ?? null">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td class="px" style="padding:40px 40px 10px;">
        <p style="margin:0 0 12px;font-family:{{ $sans }};font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:#c22022;">Subscription confirmed</p>
        <h1 class="h1" style="margin:0 0 18px;font-family:Georgia,'Times New Roman',serif;font-size:34px;line-height:1.15;font-weight:700;color:#1a1c4f;">Welcome to the family!</h1>
        <p style="margin:0 0 18px;font-family:{{ $sans }};font-size:16px;line-height:1.75;color:#3b3d5c;">Thank you for subscribing to the {{ config('app.name') }} newsletter. We are glad you are here, and we will keep you close to what God is doing in the fellowship.</p>
        <p style="margin:0 0 10px;font-family:{{ $sans }};font-size:13px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:#1a1c4f;">What you will receive</p>
    </td></tr>
    <tr><td class="px" style="padding:0 40px 8px;">
        @foreach ([['Program invitations', 'Dates, times and how to take part.'], ['Announcements', 'News and notices that matter to you.'], ['Encouragement', 'Words to help you grow in faith.']] as [$t, $d])
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:10px;"><tr>
                <td width="38" valign="top" style="padding-top:2px;"><div style="width:26px;height:26px;border-radius:13px;background:#fbefc4;color:#b8841a;font-family:{{ $sans }};font-size:15px;line-height:26px;text-align:center;font-weight:700;">&#10003;</div></td>
                <td style="font-family:{{ $sans }};font-size:15px;line-height:1.6;color:#3b3d5c;"><strong style="color:#1a1c4f;">{{ $t }}</strong><br>{{ $d }}</td>
            </tr></table>
        @endforeach
    </td></tr>
    <tr><td class="px" style="padding:22px 40px 40px;">
        <a href="{{ route('programs.index') }}" style="display:inline-block;background:#1a1c4f;color:#ffffff;font-family:{{ $sans }};font-size:15px;font-weight:600;text-decoration:none;padding:14px 30px;border-radius:999px;">See upcoming programs</a>
        <a href="{{ route('aboutus') }}" style="display:inline-block;margin-left:8px;color:#303281;font-family:{{ $sans }};font-size:15px;font-weight:600;text-decoration:none;padding:14px 8px;">About us &rarr;</a>
    </td></tr></table>
</x-mail.layout>
