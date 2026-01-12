<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Password - Sleepy Panda</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e;
            color: #ffffff;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #16213e;
            border-radius: 10px;
            padding: 30px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #0fb9b1;
        }
        .otp-box {
            background-color: #0fb9b1;
            color: #ffffff;
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            letter-spacing: 10px;
            margin: 20px 0;
        }
        .message {
            text-align: center;
            color: #a0a0a0;
            line-height: 1.6;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🐼 Sleepy Panda</div>
        </div>
        
        <div class="message">
            <h2>Reset Password</h2>
            <p>Anda telah meminta untuk mereset password akun Anda.</p>
            <p>Gunakan kode OTP berikut untuk melanjutkan:</p>
        </div>
        
        <div class="otp-box">
            {{ $otp }}
        </div>
        
        <div class="message">
            <p>Kode ini akan kadaluarsa dalam 15 menit.</p>
            <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Sleepy Panda. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
