<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration Confirmed</title>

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
        border-left: 4px solid #275160;
        padding: 15px;
        margin: 20px 0;
        border-radius: 8px;
    }

    .highlight {
        font-weight: bold;
        color: #275160;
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
            <h1>Registration Application Recieved</h1>
        </div>

        <!-- CONTENT -->
        <div class="content">

            <span class="badge">Account Registration Application</span>

            <p>Hello,</p>

            <p>
                Your registration application has been successfully submitted.
            </p>

            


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