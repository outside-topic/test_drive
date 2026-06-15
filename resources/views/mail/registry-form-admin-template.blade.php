<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Message Received</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, sans-serif;">

    <table cellpadding="0" cellspacing="0" style="padding:20px; width: 100%;">
        <tr>
            <td align="center">

                <!-- Card -->
                <table cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:10px; overflow:hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#265367; color:#ffffff; padding:20px; text-align:center;">
                            <h2 style="margin:0;">New Message From Registration Form</h2>
                            <p style="margin:5px 0 0;">From registration Alert</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:20px;">

                            <h4 style="color:#265367;">User Information</h4>
                            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">

                                <tr style="background:#f8f9fa;">
                                    <td><strong>ID</strong></td>
                                    <td>{{ $registryformdata->id }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Name</strong></td>
                                    <td>{{ $registryformdata->name }}</td>
                                </tr>

                                <tr style="background:#f8f9fa;">
                                    <td><strong>Email</strong></td>
                                    <td>{{ $registryformdata->email }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Subject</strong></td>
                                    <td><a href="/course/{{ $registryformdata->course->id }}/{{ $registryformdata->course->slug }}"></a> {{ $registryformdata->course->name }}</td>
                                </tr>

                                <tr style="background:#f8f9fa;">
                                    <td><strong>Message</strong></td>
                                    <td>
                                        {{ $registryformdata->message }}
                                    </td>
                                </tr>

                                <tr>
                                    <td><strong>User Time</strong></td>
                                    <td>{{ $registryformdata->user_time }}</td>
                                </tr>

                                <tr style="background:#f8f9fa;">
                                    <td><strong>Timezone</strong></td>
                                    <td>{{ $registryformdata->user_timezone }}</td>
                                </tr>

                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f1f1f1; text-align:center; padding:15px; font-size:12px; color:#777;">
                            © {{ now()->year }} Your System — All rights reserved
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>