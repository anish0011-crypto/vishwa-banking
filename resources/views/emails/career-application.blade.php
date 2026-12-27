<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>New Team Application</title>
</head>
<body style="margin:0;padding:24px;background-color:#f4f8fb;font-family:Arial,Helvetica,sans-serif;color:#1b2a3b;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e6edf4;">
    <tr>
      <td style="background:#0a2540;padding:22px 26px;color:#ffffff;">
        <div style="font-size:12px;letter-spacing:1.2px;text-transform:uppercase;color:#1fbf75;font-weight:bold;">Vishwajeet Banking Point</div>
        <h1 style="margin:6px 0 0;font-size:20px;line-height:1.3;color:#ffffff;">New Join Team Application</h1>
      </td>
    </tr>
    <tr>
      <td style="padding:24px 26px;">
        <p style="margin:0 0 18px;font-size:14px;color:#5d6b7c;">A candidate has applied to join your team. All submitted details are below:</p>
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;font-size:14px;">
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;width:36%;font-weight:bold;color:#0a2540;">Application ID</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">#{{ $application->id }}</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Full Name</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">{{ $application->name }}</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Email Address</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">
              <a href="mailto:{{ $application->email }}" style="color:#15a362;text-decoration:none;font-weight:bold;">{{ $application->email }}</a>
            </td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Mobile Number</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">
              <a href="tel:+91{{ $application->phone }}" style="color:#15a362;text-decoration:none;font-weight:bold;">{{ $application->phone }}</a>
            </td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Address</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">{{ $application->address }}</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Area Pin Code</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">{{ $application->pin_code }}</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Resume / CV</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">
              @if(filled($resumeOriginalName ?? $application->resume_original_name))
                {{ $resumeOriginalName ?? $application->resume_original_name }} (Attached)
              @else
                Not uploaded
              @endif
            </td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;vertical-align:top;">About Applicant</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;white-space:pre-line;">{{ $application->about }}</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;font-weight:bold;color:#0a2540;">Submitted At</td>
            <td style="padding:10px 12px;border-bottom:1px solid #eef2f6;">{{ optional($application->created_at)?->timezone('Asia/Kolkata')->format('d M Y, h:i A') }} IST</td>
          </tr>
          <tr>
            <td style="padding:10px 12px;font-weight:bold;color:#0a2540;">IP Address</td>
            <td style="padding:10px 12px;">{{ $application->ip_address ?: 'N/A' }}</td>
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
