<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Email Verification Code</title>
</head>
<body style="margin:0;padding:24px;background-color:#f4f8fb;font-family:Arial,Helvetica,sans-serif;color:#1b2a3b;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e6edf4;">
    <tr>
      <td style="background:#0a2540;padding:22px 26px;color:#ffffff;">
        <div style="font-size:12px;letter-spacing:1.2px;text-transform:uppercase;color:#1fbf75;font-weight:bold;">Vishwajeet Banking Point</div>
        <h1 style="margin:6px 0 0;font-size:20px;line-height:1.3;color:#ffffff;">Email Verification Code</h1>
      </td>
    </tr>
    <tr>
      <td style="padding:26px;text-align:center;">
        <p style="margin:0 0 16px;font-size:14px;color:#5d6b7c;line-height:1.6;">
          Use the 6-digit verification code below to verify your email address for your <strong>{{ $purposeLabel }}</strong>:
        </p>
        <div style="display:inline-block;padding:14px 28px;margin:8px 0 18px;background:#e6f8ef;border:2px solid #1fbf75;border-radius:12px;font-size:28px;font-weight:bold;letter-spacing:6px;color:#0a2540;">
          {{ $otp }}
        </div>
        <p style="margin:0 0 10px;font-size:13px;color:#5d6b7c;">
          This code expires in <strong>10 minutes</strong>. Do not share it with anyone.
        </p>
        <p style="margin:0;font-size:12px;color:#7a8899;">
          If you did not request this verification code, you can safely ignore this email.
        </p>
      </td>
    </tr>
    <tr>
      <td style="background:#f4f8fb;padding:14px 26px;font-size:12px;color:#5d6b7c;text-align:center;">
        Vishwajeet Banking Point &bull; Banking Guidance Built on Experience and Trust
      </td>
    </tr>
  </table>
</body>
</html>
