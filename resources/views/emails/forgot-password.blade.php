<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Code - G-Errand</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f8fa;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .email-container {
            max-width: 600px;
            width: 100%;
            margin: 20px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            border-top: 6px solid #11764B; /* Primary Color Border */
        }

        .header {
            background-color: #ffffff;
            padding: 30px 40px;
            border-bottom: 1px solid #e0e6ea;
            text-align: center;
        }
        .header h1 {
            color: #11764B;
            font-size: 30px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.8px;
        }

        .content {
            padding: 40px;
            text-align: left;
        }
        .content p {
            font-size: 16px;
            margin-bottom: 18px;
            color: #444;
        }
        .content strong {
            font-weight: 600;
            color: #333;
        }

        .reset-code-wrapper {
            margin: 30px auto;
            background-color: #f1faf6;
            padding: 25px 30px;
            border-radius: 10px;
            border: 1px solid #bde8d5;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            width: fit-content;
            max-width: calc(100% - 80px);
        }
        .reset-code-wrapper .icon svg {
            width: 32px;
            height: 32px;
            fill: #11764B;
        }
        .reset-code {
            color: #11764B;
            font-size: 48px;
            font-weight: 700;
            letter-spacing: 5px;
            padding: 0 10px;
            text-align: center;
        }

        .expiry-info {
            font-size: 14px;
            color: #777;
            margin-top: 20px;
            text-align: center;
        }
        .expiry-info strong {
            color: #555;
        }

        .footer {
            background-color: #f9fbfd;
            padding: 30px 40px;
            border-top: 1px solid #e0e6ea;
            text-align: center;
            font-size: 13px;
            color: #777;
        }
        .footer a {
            color: #11764B;
            text-decoration: none;
            font-weight: 600;
        }
        .footer a:hover {
            text-decoration: underline;
        }
        .footer .confidentiality-notice {
            margin-top: 20px;
            font-size: 11px;
            color: #999;
        }

        @media only screen and (max-width: 600px) {
            .email-container {
                margin: 10px;
                border-radius: 8px;
            }
            .header, .content, .footer {
                padding: 25px;
            }
            .header h1 {
                font-size: 26px;
            }
            .content p {
                font-size: 15px;
            }
            .reset-code-wrapper {
                padding: 20px;
                margin: 25px 0;
                flex-direction: column;
                gap: 10px;
            }
            .reset-code {
                font-size: 42px;
                letter-spacing: 4px;
            }
            .expiry-info {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>G-Errand APP</h1>
        </div>
        <div class="content">
            <p>Hello, <strong>{{ $username }}</strong>,</p>
            <p>We’ve received a request to reset the password for your G-Errand account. Please use the unique verification code below:</p>

            <div class="reset-code-wrapper">
                <span class="icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 1a5 5 0 00-5 5v2H5a2 2 0 00-2 2v10a2 2 0 002 2h14a2 2 0 002-2V10a2 2 0 00-2-2h-2V6a5 5 0 00-5-5zm0 2a3 3 0 013 3v2H9V6a3 3 0 013-3zm0 9c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                    </svg>
                </span>
                <div class="reset-code">{{ $code }}</div>
            </div>

            <p class="expiry-info">This code will expire in <strong>10 minutes</strong>. Please use it promptly.</p>
            <p>If you did not request this, simply ignore this email.</p>
            <p>Thank you for choosing G-Errand.</p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} G-Errand. All rights reserved.</p>
            <p>G-Errand HQ, 123 Tech Avenue, Silicon City, CA 90210, USA</p>
            <p>Need help? Visit our <a href="#">Support Center</a>.</p>
            <p class="confidentiality-notice">This email contains confidential information. Unauthorized use is prohibited.</p>
        </div>
    </div>
</body>
</html>