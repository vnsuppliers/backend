<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your OTP Code</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f7;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 30px;
            text-align: center;
        }
        h1 { color: #1a202c; }
        p { font-size: 16px; color: #555; }
        .otp {
            display: inline-block;
            margin: 20px 0;
            padding: 15px 25px;
            font-size: 24px;
            font-weight: bold;
            color: #ffffff;
            background-color: #3b82f6;
            border-radius: 6px;
            letter-spacing: 4px;
        }
        .footer {
            font-size: 12px;
            color: #999;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login OTP</h1>
        <p>Your One-Time Password (OTP) to login is:</p>
        <div class="otp">{{ $otp }}</div>
        <p>Do not share it with anyone.</p>
        <div class="footer">If you didn't request this, please ignore this email.</div>
    </div>
</body>
</html>
