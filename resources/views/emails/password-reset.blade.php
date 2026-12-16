<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password - {{ $siteName }}</title>
</head>
<body style="margin:0; padding:0; background-color:#FAF7F5; font-family:'Helvetica Neue', Helvetica, Arial, sans-serif; color:#2D1A20; -webkit-font-smoothing:antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#FAF7F5; padding:40px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="max-width:600px; width:100%; background-color:#FFFFFF; border:1px solid #EADFE2; box-shadow:0 12px 36px rgba(74, 21, 37, 0.08);">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background-color:#4A1525; padding:32px 24px; border-bottom:3px solid #C8A97E;">
                            <p style="margin:0 0 6px 0; font-size:11px; letter-spacing:3px; text-transform:uppercase; color:#C8A97E; font-weight:600;">
                                Account Security
                            </p>
                            <h1 style="margin:0; font-family:Georgia, 'Times New Roman', serif; font-size:26px; font-weight:700; color:#FFFFFF; letter-spacing:1px;">
                                {{ $siteName }}
                            </h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:40px 36px 32px 36px;">
                            <h2 style="margin:0 0 14px 0; font-family:Georgia, 'Times New Roman', serif; font-size:22px; font-weight:600; color:#1F1216;">
                                Password Reset Request
                            </h2>
                            <p style="margin:0 0 16px 0; font-size:15px; line-height:1.65; color:#5A464C;">
                                Hello {{ $userName }},
                            </p>
                            <p style="margin:0 0 28px 0; font-size:15px; line-height:1.65; color:#5A464C;">
                                We received a request to reset the password for your {{ $siteName }} account. Click the button below to proceed. This link will expire in <strong>60 minutes</strong>.
                            </p>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 28px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}"
                                           style="display:inline-block; background-color:#690624; color:#FFFFFF; text-decoration:none; font-size:14px; font-weight:600; letter-spacing:1.2px; text-transform:uppercase; padding:14px 34px; border:1px solid #690624;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 10px 0; font-size:13px; line-height:1.6; color:#6B5B60;">
                                If the button above does not work, copy and paste this link into your browser:
                            </p>
                            <p style="margin:0 0 20px 0; font-size:12px; line-height:1.5; color:#690624; word-break:break-all;">
                                {{ $resetUrl }}
                            </p>
                            <p style="margin:0; font-size:13px; line-height:1.6; color:#8A797E;">
                                If you did not request a password reset, no further action is required and your account remains secure.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color:#FAF7F5; padding:22px 24px; border-top:1px solid #EADFE2;">
                            <p style="margin:0 0 4px 0; font-size:12px; color:#6B5B60;">
                                &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.
                            </p>
                            <p style="margin:0; font-size:11px; color:#9A8A8F; letter-spacing:0.5px;">
                                Curated with discretion &amp; care.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
