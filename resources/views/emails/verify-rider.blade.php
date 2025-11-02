<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Verify Your G-Errand Rider Account</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
      color: #333;
      background-color: #f7f7f7;
    }
    .container {
      margin: 20px auto;
      max-width: 600px;
      padding: 20px;
      border-radius: 8px;
      background-color: #ffffff;
      box-shadow: 0 0 15px rgba(0,0,0,0.05);
      line-height: 1.8;
    }
    .header {
      border-bottom: 1px solid #eee;
      padding-bottom: 15px;
      text-align: center;
    }
    .header a {
      font-size: 1.8em;
      color: #11764B;
      text-decoration: none;
      font-weight: 700;
    }
    .otp {
      background: #11764B;
      margin: 25px auto;
      width: max-content;
      padding: 12px 30px;
      font-size: 32px;
      color: #fff;
      border-radius: 8px;
      font-weight: bold;
      letter-spacing: 3px;
    }
    .footer {
      color: #888;
      font-size: 0.8em;
      line-height: 1.6;
      font-weight: 300;
      margin-top: 30px;
      border-top: 1px solid #eee;
      padding-top: 20px;
      text-align: center;
    }
    .email-info {
      color: #666;
      font-size: 13px;
      line-height: 18px;
      text-align: center;
      margin-top: 15px;
    }
    .email-info a {
      text-decoration: none;
      color: #11764B;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <a href="#">G-Errand Rider Program</a>
    </div>

    <p style="margin-top: 25px;"><strong>Dear {{ $user->name }},</strong></p>

    <p>
      Welcome to the <strong>G-Errand Rider Team</strong>! We’re thrilled to have you partner with us. <br>
      To secure your account, please use the One-Time Password (OTP) below to verify your email address.
    </p>

    <div class="otp">{{ $otp }}</div>

    <p style="font-size: 0.9em; margin-top: 25px;">
      <strong>Note:</strong> This OTP is valid for only <strong>10 minutes</strong>.<br><br>
      If you didn’t sign up to be a G-Errand Rider, please ignore this message.<br>
      <strong>Do not share this code with anyone.</strong>
    </p>

    <p style="margin-top: 30px;">Best regards,<br><strong>The G-Errand Partner Team</strong></p>

    <div class="footer">
      <p>This is an automated email — replies are not monitored.</p>
      <p>Need help? Visit our <a href="#">Rider Support Center</a></p>
    </div>
  </div>

  <div class="email-info">
    <span>&copy; {{ now()->year }} G-Errand Technologies. All rights reserved.</span>
  </div>
</body>
</html>
