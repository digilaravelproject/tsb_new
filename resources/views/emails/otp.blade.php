<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Login OTP - {{ $siteName }}</title>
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
                                Discreet Luxury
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
                                Your Verification Code
                            </h2>
                            <p style="margin:0 0 24px 0; font-size:15px; line-height:1.65; color:#5A464C;">
                                Use the one-time password below to securely sign in to your {{ $siteName }} account. This code is valid for <strong>5 minutes</strong>.
                            </p>

                            <!-- OTP Box -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin:0 0 28px 0;">
                                <tr>
                                    <td align="center" style="background-color:#FDF8F9; border:1px solid #E5CFD5; padding:24px 16px;">
                                        <span style="display:inline-block; font-family:'Courier New', Courier, monospace; font-size:34px; font-weight:700; letter-spacing:10px; color:#690624; padding-left:10px;">
                                            {{ $otp }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 12px 0; font-size:13px; line-height:1.6; color:#6B5B60;">
                                For your privacy and security, never share this verification code with anyone. Our team will never ask you for your OTP.
                            </p>
                            <p style="margin:0; font-size:13px; line-height:1.6; color:#8A797E;">
                                If you did not request this code, you may safely ignore this email.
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
