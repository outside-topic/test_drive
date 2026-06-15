<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Application Received</title>
</head>

<body style="margin:0; padding:0; background:#f8f9fa; font-family:Inter, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f8f9fa; padding:40px 0;">
    <tr>
        <td align="center">

            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 30px rgba(0,0,0,0.1);">

                <!-- Header -->
                <tr>
                    <td style="background:#275160; padding:20px; text-align:center; color:#fff;">
                        <h2 style="margin:0; font-family:Outfit, sans-serif;">New Partner Application</h2>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:25px; color:#333333;">

                        <p style="margin-bottom:20px;">A new partnership application has been submitted.</p>

                        <table width="100%" style="border-collapse:collapse; font-size:14px;">

                            <tr>
                                <td style="padding:8px 0; font-weight:bold;">Full Name:</td>
                                <td>{{ $data['fullname'] }}</td>
                            </tr>

                            <tr>
                                <td style="padding:8px 0; font-weight:bold;">Email:</td>
                                <td>{{ $data['email'] }}</td>
                            </tr>

                            <tr>
                                <td style="padding:8px 0; font-weight:bold;">Phone:</td>
                                <td>{{ $data['phone'] }}</td>
                            </tr>

                            <tr>
                                <td style="padding:8px 0; font-weight:bold;">Country:</td>
                                <td>{{ $data['country'] }}</td>
                            </tr>

                            <tr>
                                <td style="padding:8px 0; font-weight:bold;">Organization:</td>
                                <td>{{ $data['organization'] }}</td>
                            </tr>

                            <tr>
                                <td style="padding:8px 0; font-weight:bold;">Business Type:</td>
                                <td>{{ $data['business_type'] }}</td>
                            </tr>

                            <tr>
                                <td style="padding:8px 0; font-weight:bold;">Website:</td>
                                <td>{{ $data['website'] }}</td>
                            </tr>

                            <tr>
                                <td style="padding:8px 0; font-weight:bold;">Address:</td>
                                <td>{{ $data['address'] }}</td>
                            </tr>

                        </table>

                        <p style="margin-top:25px; color:#852341;">
                            Please review and take necessary action.
                        </p>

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