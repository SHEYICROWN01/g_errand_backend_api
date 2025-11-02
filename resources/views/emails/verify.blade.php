<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Verify Your G-Errand Account</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
      color: #333;
      background-color: #fff;
    }

    .container {
      margin: 0 auto;
      max-width: 600px;
      padding: 20px;
      border-radius: 8px;
      background-color: #ffffff;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      line-height: 1.8;
    }

    .header {
      border-bottom: 1px solid #eee;
      padding-bottom: 10px;
    }

    .header a {
      font-size: 1.6em;
      color: #11764B;
      text-decoration: none;
      font-weight: 700;
    }

    .otp {
      background: linear-gradient(to right, #11764B, #11764B);
      margin: 0 auto;
      width: max-content;
      padding: 12px 24px;
      font-size: 28px;
      color: #fff;
      border-radius: 6px;
      font-weight: bold;
      letter-spacing: 2px;
    }

    .footer {
      color: #888;
      font-size: 0.8em;
      line-height: 1.6;
      font-weight: 300;
      margin-top: 30px;
      border-top: 1px solid #eee;
      padding-top: 15px;
    }

    .email-info {
      color: #666;
      font-size: 13px;
      line-height: 18px;
      text-align: center;
      margin-top: 10px;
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
      <a href="#">Verify Your G-Errand Identity</a>
    </div>

    <p><strong>Dear {{ $user->name }},</strong></p>

    <p>
      Welcome to <strong>G-Errand</strong>! We’re excited to have you on board. <br>
      For security reasons, please use the One-Time Password (OTP) below to verify your email address.
    </p>

    <div class="otp">{{ $otp }}</div>

    <p style="font-size: 0.9em; margin-top: 20px;">
      <strong>Note:</strong> This OTP is valid for only <strong>9 minutes</strong>.<br><br>
      If you didn’t sign up for a G-Errand account, please ignore this message.<br>
      <strong>Do not share this code with anyone.</strong>
    </p>

    <p style="margin-top: 30px;">Warm regards,<br><strong>The G-Errand Team</strong></p>

    <div class="footer">
      <p>This is an automated email — replies are not monitored.</p>
      <p>Need help? Visit <a href="#">www.g-errand.com</a></p>
    </div>
  </div>

  <div class="email-info">
    <span>&copy; {{ now()->year }} G-Errand Technologies. All rights reserved.</span>
  </div>
</body>
</html>