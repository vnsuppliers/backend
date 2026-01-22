<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Cancelled</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
        }
        h1 {
            color: #d9534f;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            text-align: left;
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        .total {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Order Cancelled</h1>

        <p>Hi {{ ($seller->first_name ?? '') }} {{ ($seller->last_name ?? '') ?: 'Seller' }},</p>

        <p>
            The order <strong>#{{ $order->order_id }}</strong>
            has been <strong>cancelled by the customer</strong>.
        </p>

        <h2>Cancellation Details</h2>
        <table>
            <tr>
                <th>Reason</th>
                <td>{{ $reason }}</td>
            </tr>

            @if(!empty($description))
            <tr>
                <th>Description</th>
                <td>{{ $description }}</td>
            </tr>
            @endif
        </table>

        <h2>Order Summary</h2>
        <table>
            <tr>
                <th>Total Amount</th>
                <td class="total">₹{{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </table>

        <p style="margin-top: 20px;">
            Please take necessary action from your seller dashboard.
        </p>

        <p>
            Thanks,<br>
            {{ env('APP_NAME')  }}
        </p>
    </div>
</body>
</html>
