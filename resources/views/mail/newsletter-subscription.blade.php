<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $subject }}</title>
    <style type="text/css">
        body,
        table,
        td,
        a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
            -ms-interpolation-mode: bicubic;
        }

        body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f0f2f5;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
        }

        @media only screen and (max-width: 620px) {
            .wrapper {
                width: 100% !important;
                padding: 10px !important;
            }

            .content-block {
                padding: 25px 20px !important;
            }

            .header-block {
                padding: 25px 20px !important;
            }

            .footer-block {
                padding: 20px !important;
            }

            .logo-img {
                max-width: 50px !important;
            }

            h1 {
                font-size: 20px !important;
            }
        }
    </style>
</head>

<body style="margin:0; padding:0; background-color:#f0f2f5;">
    <table width="100%" cellspacing="0" cellpadding="0" style="background-color:#f0f2f5;">
        <tr>
            <td align="center" style="padding: 30px 15px;">

                <table class="wrapper" width="600" cellspacing="0" cellpadding="0"
                    style="background-color:#ffffff; border-radius:12px; overflow:hidden;
               box-shadow: 0 4px 20px rgba(0,0,0,0.08); max-width:600px; width:100%;">

                    <!-- HEADER -->
                    <tr>
                        <td class="header-block"
                            style="background: linear-gradient(135deg, #2e0e8c 0%, #4f46e5 100%);
                       padding: 30px 40px; text-align:center;">

                            {{-- Logo — must be a full public URL for emails to load it --}}
                            @php
                                $logoUrl =
                                    config('app.logo_url') ?? // set in config/app.php
                                    'https://res.cloudinary.com/YOUR_CLOUD/image/upload/your_logo.png';
                            @endphp

                            <img class="logo-img" src="{{ $logoUrl }}" alt="{{ config('app.name') }} Logo"
                                style="width:60px; height:60px; border-radius:50%;
                           border:3px solid rgba(255,255,255,0.3);
                           display:inline-block; margin-bottom:12px;">

                            <h1
                                style="color:#ffffff; margin:0; font-size:22px;
                           font-family:'Helvetica Neue', Helvetica, Arial, sans-serif;
                           font-weight:700; letter-spacing:0.5px;">
                                {{ config('app.name') }}
                            </h1>
                            <p
                                style="color:rgba(255,255,255,0.75); margin:5px 0 0; font-size:13px;
                          font-family:'Helvetica Neue', Helvetica, Arial, sans-serif;">
                                Fellowship Newsletter
                            </p>
                        </td>
                    </tr>

                    <!-- OPTIONAL BANNER IMAGE (Cloudinary full URL) -->
                    @if (!empty($image_url))
                        <tr>
                            <td style="padding:0; line-height:0;">
                                <img src="{{ $image_url }}" alt="Newsletter Banner" width="600"
                                    style="width:100%; max-width:600px; height:auto; display:block;">
                            </td>
                        </tr>
                    @endif

                    <!-- MAIN CONTENT -->
                    <tr>
                        <td class="content-block"
                            style="padding:40px; font-family:'Helvetica Neue', Helvetica, Arial, sans-serif;">

                            <h2
                                style="margin:0 0 20px; font-size:24px; color:#1a1a2e;
                           font-weight:700; line-height:1.3;">
                                {{ $subject }}
                            </h2>

                            <div
                                style="width:50px; height:3px;
                            background:linear-gradient(135deg, #2e0e8c, #4f46e5);
                            border-radius:2px; margin-bottom:25px;">
                            </div>

                            <div style="font-size:15px; line-height:1.8; color:#4a4a4a;">
                                {!! $content !!}
                            </div>

                            <!-- FLYER — $image is already a full Cloudinary URL -->
                            @if (!empty($image))
                                <table width="100%" cellspacing="0" cellpadding="0" style="margin-top:30px;">
                                    <tr>
                                        <td align="center"
                                            style="background-color:#f8f7ff; border-radius:10px; padding:25px;
                                   border:1px solid #e8e6ff;">
                                            <p
                                                style="margin:0 0 12px; font-size:13px; color:#6b7280;
                                      text-transform:uppercase; letter-spacing:1px; font-weight:600;">
                                                📌 Attached Flyer
                                            </p>
                                            <a href="{{ $image }}" target="_blank">
                                                <img src="{{ $image }}" alt="Event Flyer"
                                                    style="max-width:300px; width:100%; height:auto; display:block;
                                           margin:0 auto 15px; border-radius:8px;
                                           border:1px solid #ddd;">
                                            </a>
                                            <a href="{{ $image }}" target="_blank"
                                                style="display:inline-block; padding:10px 24px;
                                       background:linear-gradient(135deg, #2e0e8c, #4f46e5);
                                       color:#ffffff; border-radius:6px; text-decoration:none;
                                       font-size:14px; font-weight:600;">
                                                View / Download Flyer
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                        </td>
                    </tr>

                    <!-- DIVIDER -->
                    <tr>
                        <td style="padding:0 40px;">
                            <div style="height:1px; background-color:#e5e7eb;"></div>
                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td class="footer-block"
                            style="padding:25px 40px; text-align:center;
                       font-family:'Helvetica Neue', Helvetica, Arial, sans-serif;">
                            <p style="margin:0 0 15px; font-size:13px; color:#9ca3af; font-style:italic;">
                                "Remember now your Creator in the days of your youth." — Eccl. 12:1
                            </p>
                            <p style="margin:0 0 8px; font-size:12px; color:#9ca3af;">
                                <a href="{{ config('app.url') }}"
                                    style="color:#4f46e5; text-decoration:none; font-weight:600;">
                                    Visit Our Website
                                </a>
                                &nbsp;&nbsp;|&nbsp;&nbsp;
                                <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('unsubscribe', ['email' => $email]) }}"
                                    style="color:#9ca3af; text-decoration:none;">
                                    Unsubscribe
                                </a>
                            </p>
                            <p style="margin:10px 0 0; font-size:11px; color:#d1d5db;">
                                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
