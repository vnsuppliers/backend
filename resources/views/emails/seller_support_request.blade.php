<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Seller Support Request</title>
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
        }
        h1 {
            color: #1a202c;
            margin-bottom: 10px;
            text-align: center;
        }
        p {
            font-size: 15px;
            color: #555;
            margin: 8px 0;
        }
        .box {
            margin: 20px 0;
            padding: 15px;
            background-color: #f9fafb;
            border-left: 4px solid #3b82f6;
            border-radius: 6px;
        }
        .label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 4px;
        }
        .value {
            font-size: 15px;
            color: #111827;
            font-weight: 500;
        }
        .footer {
            font-size: 12px;
            color: #999;
            margin-top: 30px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>New Seller Support Request</h1>

        <p>A seller has raised a new support request. Details are below:</p>

        <div class="box">
            <div class="label">Issue</div>
            <div class="value">{{ $issue }}</div>
        </div>

        <div class="box">
            <div class="label">Description</div>
            <div class="value">{{ $description }}</div>
        </div>

        @if(!empty($email))
            <div class="box">
                <div class="label">Email</div>
                <div class="value">{{ $email }}</div>
            </div>
        @endif

        @if(!empty($mobile_number))
            <div class="box">
                <div class="label">Mobile Number</div>
                <div class="value">{{ $mobile_number }}</div>
            </div>
        @endif

        @if(!empty($attachment))
            <div class="box">
                <div class="label">Attachment</div>
                <div class="value">
                    📎 <a href="{{ asset('storage/seller_support_uploads/' . $attachment) }}"
                    target="_blank"
                    style="color:#3b82f6;text-decoration:none;">
                        View Attachment
                    </a>
                </div>
            </div>
        @endif

        <div class="footer">
            This email was generated automatically from the Seller Support System.
        </div>
    </div>
</body>
</html>
