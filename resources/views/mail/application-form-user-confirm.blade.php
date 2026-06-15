<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Application Received</title>

<style>
    body {
        margin: 0;
        padding: 0;
        background: #f8f9fa;
        font-family: 'Inter', sans-serif;
    }

    .wrapper {
        padding: 40px 0;
        background: #f8f9fa;
    }

    .container {
        max-width: 650px;
        margin: auto;
        background: #ffffff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 30px rgba(0,0,0,0.08);
    }

    .header {
        background: #275160;
        color: #ffffff;
        text-align: center;
        padding: 28px;
    }

    .header h1 {
        margin: 0;
        font-size: 22px;
        font-family: 'Outfit', sans-serif;
    }

    .content {
        padding: 30px;
        color: #333333;
    }

    .badge {
        display: inline-block;
        background: #d4af37;
        color: #000000;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .box {
        background: #f8f9fa;
        border-left: 4px solid #852341;
        padding: 15px;
        margin: 20px 0;
        border-radius: 8px;
    }

    .steps {
        margin-top: 20px;
        padding-left: 18px;
    }

    .steps li {
        margin-bottom: 8px;
    }

    .btn {
        display: inline-block;
        background: #852341;
        color: #ffffff;
        padding: 12px 18px;
        border-radius: 6px;
        text-decoration: none;
        margin-top: 20px;
    }

    .btn:hover {
        opacity: 0.9;
    }

    .footer {
        text-align: center;
        padding: 18px;
        font-size: 12px;
        color: #777777;
        background: #fafafa;
    }
</style>
</head>

<body>

<div class="wrapper">
    <div class="container">

        <!-- HEADER -->
        <div class="header">
            <h1>Application Successfully Received</h1>
        </div>

        <!-- CONTENT -->
        <div class="content">

            <span class="badge">Course Application</span>

            <p>Hello {{ $userName }} ,</p>

            <p>
                Thank you for submitting your course application. We have successfully received your details and our admissions team is currently reviewing your submission.
            </p>

            <div class="box">
                <strong>Course Name:</strong> {{ $courseName }} <br>
                <strong>Application Status:</strong> Received & Under Review<br>
                <strong>Next Step:</strong> Our team will contact you soon
            </div>

            <p><strong>What happens next?</strong></p>

            <ul class="steps">
                <li>We verify your application details</li>
                <li>Our team reviews eligibility</li>
                <li>You may receive a confirmation email or call</li>
                <li>Final enrollment instructions will be shared</li>
            </ul>

            <a href="https://higherstudies.uk" class="btn">Visit Website</a>

        </div>

        <!-- FOOTER -->
        <div class="footer">
            © {{ now()->year }} Your Institution Name. All rights reserved.
        </div>

    </div>
</div>

</body>
</html>