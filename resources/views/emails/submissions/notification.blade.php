<!doctype html>
<html lang="en-GB" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="format-detection" content="telephone=no,date=no,address=no,email=no">
    <title>ZIPROH — {{ $notificationTitle }}</title>
    <!--[if mso]><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml><![endif]-->
</head>
<body style="margin:0;padding:0;width:100%;background-color:#f2f5fa;color:#182d43;font-family:Arial,Helvetica,sans-serif;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;">
    <div style="display:none;font-size:1px;line-height:1px;color:#f2f5fa;max-height:0;max-width:0;opacity:0;overflow:hidden;mso-hide:all;">{{ $notificationTitle }} received through the ZIPROH website.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#f2f5fa" style="width:100%;border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;">
        <tr>
            <td align="center" style="padding:24px 12px;">
                <!--[if mso]><table role="presentation" width="640" cellspacing="0" cellpadding="0" border="0"><tr><td><![endif]-->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%;max-width:640px;border-collapse:collapse;mso-table-lspace:0pt;mso-table-rspace:0pt;background-color:#ffffff;">
                    <tr>
                        <td bgcolor="#2e6fff" style="padding:28px 24px;background-color:#2e6fff;">
                            <p style="margin:0 0 8px;color:#ffffff;font-size:26px;line-height:32px;font-weight:bold;letter-spacing:1px;">ZIPROH</p>
                            <p style="margin:0;color:#ffffff;font-size:14px;line-height:22px;">{{ $notificationLabel }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 24px 20px;">
                            <h1 style="margin:0 0 12px;color:#182d43;font-size:24px;line-height:32px;font-weight:bold;">{{ $notificationTitle }}</h1>
                            <p style="margin:0;color:#526278;font-size:15px;line-height:24px;">{{ $notificationDescription }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 24px 24px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" bgcolor="#edf3ff" style="width:100%;border-collapse:collapse;background-color:#edf3ff;">
                                <tr><td style="padding:16px;">
                                    <p style="margin:0 0 6px;color:#254f9c;font-size:12px;line-height:18px;font-weight:bold;">SUBMISSION REFERENCE</p>
                                    <p style="margin:0;color:#182d43;font-size:14px;line-height:22px;word-break:break-all;overflow-wrap:anywhere;">{{ $reference }}</p>
                                </td></tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 24px 12px;">
                            <h2 style="margin:0;color:#182d43;font-size:18px;line-height:26px;font-weight:bold;">Submitted information</h2>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 24px 24px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%;table-layout:fixed;border-collapse:collapse;">
                                @foreach($fields as $field => $value)
                                    @php
                                        $label = match ($field) {
                                            'name' => 'Name', 'email' => 'Email address', 'phone' => 'Telephone number',
                                            'organisation' => 'Organisation', 'role' => 'Role', 'org_type' => 'Organisation type',
                                            'help_with' => 'Enquiry topic', 'message' => 'Message',
                                            'contact_method' => 'Preferred contact method',
                                            'consent' => 'Consent to be contacted', 'full_name' => 'Full name',
                                            'interest' => 'Area of interest', 'partnership_type' => 'Partnership type',
                                            'town' => 'Town or region', 'area' => 'Role or area of interest',
                                            'employer' => 'Current role or employer', 'right_to_work' => 'Right to work in the UK',
                                            'registration' => 'Professional registration', 'motivation' => 'Motivation',
                                            'linkedin' => 'LinkedIn profile', 'coverage' => 'Geographical coverage',
                                            'background' => 'Professional background', 'experience' => 'Years of experience',
                                            'regulated_experience' => 'Regulated care experience', 'specialisms' => 'Specialisms',
                                            'mock_experience' => 'Mock inspection experience', 'dbs' => 'DBS status',
                                            'insurance' => 'Professional insurance', 'availability' => 'Availability',
                                            'expertise' => 'Expertise', 'conflict' => 'Conflict-of-interest declaration',
                                            default => (string) str($field)->headline(),
                                        };
                                        $displayValue = is_bool($value) ? ($value ? 'Yes' : 'No') : (filled($value) ? $value : 'Not provided');
                                    @endphp
                                    <tr><td style="padding:16px 0;border-bottom:1px solid #e4eaf2;vertical-align:top;">
                                        <p style="margin:0 0 6px;color:#526278;font-size:13px;line-height:20px;font-weight:bold;">{{ $label }}</p>
                                        <p style="margin:0;color:#182d43;font-size:15px;line-height:24px;word-wrap:break-word;overflow-wrap:anywhere;word-break:break-word;">{!! nl2br(e($displayValue)) !!}</p>
                                    </td></tr>
                                @endforeach
                            </table>
                            <p style="margin:20px 0 0;color:#526278;font-size:13px;line-height:21px;">Reply to this email to respond directly to the person who submitted this form.</p>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor="#f8fafc" style="padding:22px 24px;border-top:1px solid #e4eaf2;background-color:#f8fafc;">
                            <p style="margin:0 0 6px;color:#182d43;font-size:14px;line-height:22px;font-weight:bold;">ZIPROH Limited</p>
                            <p style="margin:0;color:#526278;font-size:12px;line-height:20px;">This notification contains information submitted through the ZIPROH website. Please handle personal information with care.</p>
                            <p style="margin:12px 0 0;color:#526278;font-size:12px;line-height:20px;">&copy; {{ date('Y') }} ZIPROH Limited. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
                <!--[if mso]></td></tr></table><![endif]-->
            </td>
        </tr>
    </table>
</body>
</html>
