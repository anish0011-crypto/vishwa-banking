<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Contact Enquiry</title>
</head>
<body style="margin:0;padding:24px;background-color:#f4f8fb;font-family:Arial,Helvetica,sans-serif;color:#1b2a3b;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e6edf4;">
    <tr>
      <td style="background:#0a2540;padding:22px 26px;color:#ffffff;">
        <div style="font-size:12px;letter-spacing:1.2px;text-transform:uppercase;color:#1fbf75;font-weight:bold;">Vishwajeet Banking Point</div>
        <h1 style="margin:6px 0 0;font-size:20px;line-height:1.3;color:#ffffff;">New Contact Enquiry Received</h1>
      </td>
    </tr>
    <tr>
      <td style="padding:24px 26px;">
        <p style="margin:0 0 18px;font-size:14px;color:#5d6b7c;">A visitor has submitted an enquiry on the website. All details are below:</p>
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;font-size:14px;">
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;width:36%;font-weight:bold;color:#0a2540;">Enquiry ID</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">#{{ $enquiry->id }}</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Full Name</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">{{ $enquiry->name }}</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Email Address</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">
              @if(filled($visitorEmail ?? $enquiry->email))
                <a href="mailto:{{ $visitorEmail ?? $enquiry->email }}" style="color:#15a362;text-decoration:none;font-weight:bold;">{{ $visitorEmail ?? $enquiry->email }}</a>
              @else
                N/A
              @endif
            </td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Mobile Number</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">
              <a href="tel:+91{{ $enquiry->phone }}" style="color:#15a362;text-decoration:none;font-weight:bold;">{{ $enquiry->phone }}</a>
            </td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Service Requested</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">{{ $enquiry->service }}</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;vertical-align:top;">Message</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;white-space:pre-line;">{{ $enquiry->message }}</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Submitted At</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">{{ optional($enquiry->created_at)?->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;font-weight:bold;color:#0a2540;">IP Address</td>
            <td style="padding:10px 12px;">{{ $enquiry->ip_address ?: 'N/A' }}</td>
          </tr>
        </table>
      </td>
    </tr>
    <tr>
      <td style="background:#f4f8fb;padding:14px 26px;font-size:12px;color:#5d6b7c;text-align:center;">
        This notification was automatically sent from Vishwajeet Banking Point.
      </td>
    </tr>
  </table>
</body>
</html>
