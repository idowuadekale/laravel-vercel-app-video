@php
    $sans = "-apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif";
    $cover = email_img($image_url ?? null, 1200);
    $attached = email_img($image ?? null, 1200);
    $preheader = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $content)))), 110, '...');
@endphp
<x-mail.layout :title="$subject" :preheader="$preheader" :email="$email ?? null">
    @if ($cover)
        <img src="{{ $cover }}" width="600" alt="" style="display:block;width:100%;height:auto;">
    @endif
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"><tr><td class="px" style="padding:36px 40px 8px;">
        <p style="margin:0 0 12px;font-family:{{ $sans }};font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:#c22022;">From the fellowship</p>
        <h1 class="h1" style="margin:0 0 22px;font-family:Georgia,'Times New Roman',serif;font-size:32px;line-height:1.15;font-weight:700;color:#1a1c4f;">{{ $subject }}</h1>
        <div class="rich" style="font-family:{{ $sans }};font-size:16px;line-height:1.75;color:#3b3d5c;">{!! $content !!}</div>
    </td></tr>
    @if ($attached)
        <tr><td class="px" style="padding:12px 40px 0;"><a href="{{ $attached }}"><img src="{{ $attached }}" width="520" alt="" style="display:block;width:100%;height:auto;border-radius:12px;"></a></td></tr>
    @endif
    <tr><td class="px" style="padding:30px 40px 12px;" align="left">
        <a href="{{ url('/') }}" style="display:inline-block;background:#1a1c4f;color:#ffffff;font-family:{{ $sans }};font-size:15px;font-weight:600;text-decoration:none;padding:14px 30px;border-radius:999px;">Visit our website</a>
        <a href="{{ route('programs.index') }}" style="display:inline-block;margin-left:8px;color:#303281;font-family:{{ $sans }};font-size:15px;font-weight:600;text-decoration:none;padding:14px 8px;">See programs &rarr;</a>
    </td></tr>
    <tr><td class="px" style="padding:10px 40px 38px;font-family:{{ $sans }};font-size:15px;line-height:1.7;color:#3b3d5c;">
        God bless you.<br><strong style="color:#1a1c4f;">{{ config('app.name') }}</strong>
    </td></tr></table>
</x-mail.layout>
