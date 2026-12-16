<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Contact Inquiry</title>
</head>
<body style="margin:0;padding:24px;background-color:#FAF8F5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif;color:#3B332B;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;margin:0 auto;background-color:#FFFFFF;border:1px solid #E5DFD5;">
        <tr>
            <td style="padding:24px 28px;border-bottom:1px solid #E5DFD5;background-color:#F2EFE9;">
                <p style="margin:0;font-size:11px;letter-spacing:0.18em;text-transform:uppercase;color:#716353;">
                    {{ $siteName }}
                </p>
                <h1 style="margin:6px 0 0;font-size:20px;font-weight:600;color:#3B332B;">
                    New Contact Form Inquiry
                </h1>
            </td>
        </tr>
        <tr>
            <td style="padding:24px 28px;">
                <table width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;line-height:1.6;">
                    <tr>
                        <td style="padding:6px 0;width:110px;color:#716353;font-weight:600;">Name:</td>
                        <td style="padding:6px 0;color:#3B332B;">{{ $contactMessage->name }}</td>
                    </tr>
                    <tr>
                        <td style="padding:6px 0;color:#716353;font-weight:600;">Email:</td>
                        <td style="padding:6px 0;color:#3B332B;">
                            <a href="mailto:{{ $contactMessage->email }}" style="color:#3B332B;">{{ $contactMessage->email }}</a>
                        </td>
                    </tr>
                    @if (!empty($contactMessage->phone))
                    <tr>
                        <td style="padding:6px 0;color:#716353;font-weight:600;">Phone:</td>
                        <td style="padding:6px 0;color:#3B332B;">{{ $contactMessage->phone }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding:6px 0;color:#716353;font-weight:600;">Sent at:</td>
                        <td style="padding:6px 0;color:#594F44;">{{ $contactMessage->created_at?->format('Y-m-d H:i') }}</td>
                    </tr>
                </table>

                <div style="margin-top:20px;padding:16px;background-color:#FAF8F5;border:1px solid #E5DFD5;">
                    <p style="margin:0 0 8px;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:#716353;font-weight:600;">
                        Message
                    </p>
                    <p style="margin:0;font-size:14px;line-height:1.65;color:#3B332B;white-space:pre-line;">{{ $contactMessage->message }}</p>
                </div>

                <div style="margin-top:24px;">
                    <a href="{{ url('/admin/messages') }}"
                       style="display:inline-block;padding:10px 20px;background-color:#716353;color:#FAF8F5;text-decoration:none;font-size:12px;letter-spacing:0.14em;text-transform:uppercase;font-weight:600;">
                        View in Admin Inbox
                    </a>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>

