<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Application Received</title>
</head>

<body style="margin:0; padding:0; background:#f8f9fa; font-family:Inter, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f8f9fa; padding:40px 0;">
    <tr>
        <td align="center">

            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 30px rgba(0,0,0,0.1);">

                <!-- Header -->
                <tr>
                    <td style="background:#275160; padding:25px; text-align:center; color:#fff;">
                        <h2 style="margin:0; font-family:Outfit, sans-serif;">Application Received</h2>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:25px; color:#333333;">

                        <p>Hi <strong>{{ $data['fullname'] }}</strong>,</p>

                        <p>
                            Thank you for your application. We have successfully received your submission and our team will review it shortly.
                        </p>

                        <div style="background:#f8f9fa; padding:15px; border-left:4px solid #d4af37; margin:20px 0;">
                            <p style="margin:0;">
                                <strong>Application Details:</strong><br>
                                Organization: {{ $data['organization'] }}<br>
                                Country: {{ $data['country'] }}<br>
                                Business Type: {{ $data['business_type'] }}
                            </p>
                        </div>

                        <p>
                            We will contact you soon if any additional information is required.
                        </p>

                        <p style="color:#852341; font-weight:bold;">
                            — Team Your Organization
                        </p>

                    </td>
                </tr>

                <!-- Button -->
                <tr>
                    <td align="center" style="padding-bottom:25px;">
                        <a href="https://higherstudies.uk"
                           style="background:#852341; color:#fff; padding:12px 25px; text-decoration:none; border-radius:6px; display:inline-block;">
                            Visit Website
                        </a>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background:#275160; text-align:center; padding:15px; color:#fff; font-size:12px;">
                        © {{ date('Y') }} Higher Studies. All Rights Reserved.
                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>