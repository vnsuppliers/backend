<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $order->order_id }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 20px; }
        .section { margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Invoice</h2>
        <p>Order ID: {{ $order->order_id }}</p>
        <p>Tracking: {{ $order->tracking_number }}</p>
    </div>

    <div class="section">
        <h4>Customer:</h4>
        <p>{{ $order->full_name }}</p>
        <p>{{ $order->address1 }}, {{ $order->address2 }}, {{ $order->city }}, {{ $order->state }}, {{ $order->postal_code }}</p>
        <p>Phone: {{ $order->phone }}</p>
        <p>Email: {{ $order->customer_email }}</p>
    </div>

    <div class="section">
        <h4>Items:</h4>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>₹{{ number_format($item->price,2) }}</td>
                    <td>₹{{ number_format($item->total,2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <p class="total">Grand Total: ₹{{ number_format($order->total,2) }}</p>
    </div>
</body>
</html>
