<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Application Status Update</title>
</head>
<body>
    {{ $commonbrochurerequest }}
  <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8f9fa; padding:20px; font-family: Arial, sans-serif;">
    <tr>
      <td align="center">
        
        <!-- Container -->
        <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:10px; overflow:hidden;">
          
          <!-- Header -->
          <tr>
            <td style="background:#275160; color:#ffffff; padding:20px; text-align:center;">
              <h2 style="margin:0;">Brochure Request</h2>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:25px; color:#333333;">

              <table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">
                
                <tr style="background:#f1f1f1;">
                  <td style="font-weight:bold;">Name</td>
                  <td>{{ $name }}</td>
                </tr>

                <tr>
                  <td style="font-weight:bold;">Email</td>
                  <td>{{ $email }}</td>
                </tr>

                <tr style="background:#f1f1f1;">
                  <td style="font-weight:bold;">Contact Number</td>
                  <td>{{ $contact }}</td>
                </tr>

                <tr>
                  <td style="font-weight:bold;">Country</td>
                  <td>{{ $country }}</td>
                </tr>

              </table>

            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f8f9fa; text-align:center; padding:15px; font-size:12px; color:#777;">
              © {{ now()->year }} Higher Studies
            </td>
          </tr>

        </table>

      </td>
    </tr>
  </table>
</body>