<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Application Status Update</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:20px;">
        <tr>
            <td align="center">

                <!-- Card -->
                <table cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:10px; overflow:hidden; width: 100%;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#265367; color:#ffffff; padding:20px; text-align:center;">
                            <h2 style="margin:0;">Applied For Request Information</h2>
                            <p style="margin:5px 0 0;">New application record for admin review</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:20px;">

                            <h4 style="color:#265367;">Application Details</h4>
                            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">

                                <tr style="background:#f8f9fa;">
                                    <td><strong>ID</strong></td>
                                    <td>{{ $requestinfoapp->id }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Course Name</strong></td>
                                    <td>{{ $requestinfoapp->course->name }}</td>
                                </tr>

                                <tr style="background:#f8f9fa;">
                                    <td><strong>Name</strong></td>
                                    <td>{{ $requestinfoapp->name }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td>{{ $requestinfoapp->email }}</td>
                                </tr>

                                <tr style="background:#f8f9fa;">
                                    <td><strong>User Time</strong></td>
                                    <td>{{ $requestinfoapp->user_time }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Timezone</strong></td>
                                    <td>{{ $requestinfoapp->user_timezone }}</td>
                                </tr>

                                <tr style="background:#f8f9fa;">
                                    <td><strong>Contact No</strong></td>
                                    <td>{{ $requestinfoapp->contact_no }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Country</strong></td>
                                    <td>{{ $requestinfoapp->country }}</td>
                                </tr>

                                <tr style="background:#f8f9fa;">
                                    <td><strong>Designation</strong></td>
                                    <td>{{ $requestinfoapp->designation }}</td>
                                </tr>

                                <tr>
                                    <td><strong>Organization</strong></td>
                                    <td>{{ $requestinfoapp->organization }}</td>
                                </tr>

                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background:#f1f1f1; text-align:center; padding:15px; font-size:12px; color:#777;">
                            © {{ now()->year }} Higher Studies — All rights reserved
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>