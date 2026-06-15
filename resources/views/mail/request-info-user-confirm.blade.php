<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Course Information Request</title>
<style>

    body {
        margin: 0;
        padding: 0;
        background: #f8f9fa;
    }

    .email-wrapper {
        width: 100%;
        padding: 40px 0;
        background: #f8f9fa;
    }

    .email-container {
        max-width: 650px;
        margin: auto;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 30px rgba(0,0,0,0.1);
    }

    .header {
        background: #275160;
        padding: 25px;
        text-align: center;
        color: white;
    }

    .header h1 {
        margin: 0;
        font-size: 22px;
    }

    .content {
        padding: 30px;
        color: #333;
    }

    .badge {
        display: inline-block;
        background: #d4af37;
        color: #000;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .course-box {
        background: #f8f9fa;
        padding: 15px;
        border-left: 4px solid #852341;
        margin: 20px 0;
        border-radius: 8px;
    }

    .footer {
        text-align: center;
        padding: 20px;
        font-size: 13px;
        color: #777;
        background: #fafafa;
    }

    .btn {
        display: inline-block;
        background: #852341;
        color: #fff;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 6px;
        margin-top: 20px;
    }

    .btn:hover {
        opacity: 0.9;
    }
</style>
</head>

<body>

<div class="email-wrapper">
    <div class="email-container">

        <!-- Header -->
        <div class="header">
            <h1>We Received Your Request</h1>
        </div>

        <!-- Content -->
        <div class="content">

            <span class="badge">Course Information Request</span>

            <p>Hi <strong>{{ $userName ?? 'Hi There' }}</strong>,</p>

            <p>
                Thank you for reaching out to us. We have successfully received your request for detailed information about the following course:
            </p>

            <div class="course-box">
                <strong>Course Name:</strong> {{ $courseName }}
            </div>

            <p>
                Our team will review your request and get back to you shortly with complete details including syllabus, duration, and enrollment process.
            </p>

            <p>
                If you have any urgent questions, feel free to reply to this email.
            </p>

            <a href="https://higherstudies.uk" class="btn">Visit Our Website</a>

        </div>

        <!-- Footer -->
        <div class="footer">
            © {{ date('Y') }} Your Institution Name. All rights reserved.
        </div>

    </div>
</div>

</body>
</html>