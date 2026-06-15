<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
</head>
<body style="margin:0; padding:0; background-color:#275160; font-family: Arial, sans-serif;">


  <table width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
      <td align="center" style="padding:40px 10px;">

      <!-- Glass Card -->
      <table width="600" cellpadding="0" cellspacing="0" border="0" 
        style="
          background: rgba(255,255,255,0.15);
          backdrop-filter: blur(10px);
          -webkit-backdrop-filter: blur(10px);
          border-radius:16px;
          border:1px solid rgba(255,255,255,0.2);
          box-shadow:0 8px 32px rgba(0,0,0,0.15);
          overflow:hidden;
        ">

        <!-- Header -->
        <tr>
          <td style="
            background: linear-gradient(135deg, #265367, #706127);
            padding:20px;
            color:#ffffff;
            font-size:20px;
            font-weight:bold;
            text-align:center;
            letter-spacing:1px;
          ">
            📩 New Contact Message
          </td>
        </tr>

        <!-- Content -->
        <tr>
          <td style="padding:30px; color:#ffffff;">

            <p style="margin:0 0 20px; font-size:15px;">
              You’ve received a new message from your website contact form.
            </p>

            <!-- Info Box -->
            <table width="100%" cellpadding="10" cellspacing="0" border="0" 
              style="
                background: rgba(255,255,255,0.1);
                border-radius:12px;
                border:1px solid rgba(255,255,255,0.15);
              ">

              <tr>
                <td style="color:#e0e0e0; font-size:14px;">
                  <strong style="color:#ffffff;">Name:</strong><br>
                  {{ $contact->name }}
                </td>
              </tr>

              <tr>
                <td style="color:#e0e0e0; font-size:14px;">
                  <strong style="color:#ffffff;">Email:</strong><br>
                  {{$contact->email}}
                </td>
              </tr>

            </table>

            <!-- Message -->
            <div style="
              margin-top:20px;
              padding:15px;
              background: rgba(255,255,255,0.08);
              border-radius:12px;
              border:1px solid rgba(255,255,255,0.15);
              color:#ffffff;
              font-size:14px;
              line-height:1.6;
            ">
              <strong>Message:</strong><br><br>
              {{$contact->message}}
            </div>

                      <!-- Info Box -->
            <table width="100%" cellpadding="10" cellspacing="0" border="0" 
              style="
                background: rgba(255,255,255,0.1);
                border-radius:12px;
                border:1px solid rgba(255,255,255,0.15);
              ">

              <tr>
                <td style="color:#e0e0e0; font-size:14px;">
                  <strong style="color:#ffffff;">User Time:</strong><br>
                  {{ $contact->user_time }}
                </td>
              </tr>

              <tr>
                <td style="color:#e0e0e0; font-size:14px;">
                  <strong style="color:#ffffff;">User TimeZone:</strong><br>
                  {{$contact->user_timezone}}
                </td>
              </tr>

            </table>

            <!-- Footer -->
            <p style="margin-top:25px; font-size:13px; color:#e0e0e0;">
              Reply directly to this email to respond to the sender.
            </p>

          </td>
        </tr>

        <!-- Bottom -->
        <tr>
          <td style="
            text-align:center;
            padding:15px;
            font-size:12px;
            color:#e0e0e0;
            background: rgba(0,0,0,0.1);
          ">
            &copy; {{ now()->year }} Higher Studies • All rights reserved
          </td>
        </tr>

      </table>
    </tr>
  </td>
 
</body>
</html>