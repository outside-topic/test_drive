{{-- {{ dd($applicationFormApply->education) }} --}}

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Application</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0" style="padding:20px;">
        <tr>
            <td align="center">

                <!-- Card -->
                <table cellpadding="0" cellspacing="0" style="background:#ffffff; overflow:hidden; width: 100%;">

                    <!-- Header -->
                    <tr>
                        <td style="background:#265367; color:#ffffff; padding:20px; text-align:center;">
                            <h2 style="margin:0;">New Application Received</h2>
                            <p style="margin:5px 0 0;">A user has submitted an application</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:20px;">

                            <!-- Application Info -->
                            <h4 style="color:#265367;">Application Details</h4>
                            <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">
                                <tr style="background:#f8f9fa;">
                                    <td><strong>ID</strong></td>
                                    <td>{{ $applicationFormApply->id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Name</strong></td>
                                    <td>{{ $applicationFormApply->name }}</td>
                                </tr>
                                <tr style="background:#f8f9fa;">
                                    <td><strong>Email</strong></td>
                                    <td>{{ $applicationFormApply->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Country</strong></td>
                                    <td>{{ $applicationFormApply->country }}</td>
                                </tr>
                                <tr style="background:#f8f9fa;">
                                    <td><strong>Course Name</strong></td>
                                    <td>{{ $applicationFormApply->course->name }}</td>
                                </tr>
                            </table>

                            <!-- Professional -->
                            <h4 style="margin-top:20px; color:#265367;">Professional Info</h4>
                            <table width="100%" cellpadding="8" cellspacing="0">
                                <tr style="background:#f8f9fa;">
                                    <td><strong>Work Experience</strong></td>
                                    <td>{{ $applicationFormApply->work_experience }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Designation</strong></td>
                                    <td>{{ $applicationFormApply->designation }}</td>
                                </tr>
                                <tr style="background:#f8f9fa;">
                                    <td><strong>Organization</strong></td>
                                    <td>{{ $applicationFormApply->organization }}</td>
                                </tr>
                            </table>

                            <!-- Education -->
                            <h4 style="margin-top:20px; color:#265367;">Education</h4>
                            <table width="100%" cellpadding="8" cellspacing="0">
                                <tr style="background:#f8f9fa;">
                                    <td><strong>Education</strong></td>
                                    <td>
                                        @foreach ($applicationFormApply->education as $edu)                                            
                                            <div class="pill bg-dark py-1 px-2 text-white" style="border-radius: 5px;">{{$edu}}</div>
                                        @endforeach
                                    </td>
                                </tr>
                            </table>

                            <!-- Contact -->
                            <h4 style="margin-top:20px; color:#265367;">Contact & Meta</h4>
                            <table width="100%" cellpadding="8" cellspacing="0">
                                <tr style="background:#f8f9fa;">
                                    <td><strong>WhatsApp</strong></td>
                                    <td>{{ $applicationFormApply->whatsapp }}</td>
                                </tr>
                                <tr>
                                    <td><strong>User Time</strong></td>
                                    <td>{{ $applicationFormApply->user_time }}</td>
                                </tr>
                                <tr style="background:#f8f9fa;">
                                    <td><strong>Timezone</strong></td>
                                    <td>{{ $applicationFormApply->user_timezone }}</td>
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