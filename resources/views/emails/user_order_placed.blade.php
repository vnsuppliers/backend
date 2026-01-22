<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmation</title>
<style>
  body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    background-color: #f3f3f3;
    color: #333333;
  }
  .container {
    width: 100%;
    padding: 20px 0;
    background-color: #f3f3f3;
  }
  .email-card {
    max-width: 600px;
    margin: 0 auto;
    background-color: #ffffff;
    border-radius: 6px;
    overflow: hidden;
    border: 1px solid #e0e0e0;
  }
  .header {
    background-color: #232f3e;
    color: #ffffff;
    padding: 20px;
    text-align: center;
    font-size: 22px;
    font-weight: bold;
  }
  .body {
    padding: 25px 30px;
  }
  .body p {
    line-height: 1.6;
    margin: 10px 0;
  }
  .order-info {
    background-color: #f6f6f6;
    padding: 15px;
    border-radius: 6px;
    margin: 20px 0;
  }
  .order-info p {
    margin: 5px 0;
  }
  .items-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
  }
  .items-table th,
  .items-table td {
    border-bottom: 1px solid #ddd;
    padding: 10px;
    text-align: left;
  }
  .items-table th {
    background-color: #f0f0f0;
  }
  .btn {
    display: inline-block;
    background-color: #ff9900;
    color: #ffffff !important;
    text-decoration: none;
    padding: 12px 25px;
    border-radius: 4px;
    font-weight: bold;
    margin-top: 15px;
  }
  .footer {
    font-size: 12px;
    color: #888888;
    text-align: center;
    padding: 15px;
  }
</style>
</head>
<body>
  <div class="container">
    <div class="email-card">
      <div class="header">
        Your Order is Confirmed
      </div>
      <div class="body">
        <p>Hello <strong>{{ $data['customer_name'] }}</strong>,</p>
        <p>Thank you for your purchase! Your order <strong>{{ $data['order_id'] }}</strong> has been confirmed.</p>

        <div class="order-info">
          <p><strong>Payment Method:</strong> {{ strtoupper($data['payment_method']) }}</p>
          <p><strong>Total Amount:</strong> ₹{{ $data['total'] }}</p>

          @if(isset($data['shipping_address']))
          <p><strong>Shipping Address:</strong><br>
            <strong>Name: </strong> {{ $data['shipping_address']['full_name'] }}<br>
            <strong>Address:</strong> {{ $data['shipping_address']['address1'] }}<br>
            @if(!empty($data['shipping_address']['address2']))
              {{ $data['shipping_address']['address2'] }}<br>
            @endif
            {{ $data['shipping_address']['city'] }}, {{ $data['shipping_address']['state'] }} - {{ $data['shipping_address']['postal_code'] }}<br>
            {{ $data['shipping_address']['country'] }}
          </p>
          @endif
        </div>

        @if(!empty($data['items']))
        <table class="items-table">
          <thead>
            <tr>
              <th>Item</th>
              <th>Qty</th>
              <th>Price</th>
            </tr>
          </thead>
          <tbody>
            @foreach($data['items'] as $item)
            <tr>
              <td>{{ $item['title'] }}</td>
              <td>{{ $item['quantity'] }}</td>
              <td>₹{{ $item['price'] }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
        @endif

        <a href="{{ url('/orders/' . $data['order_id']) }}" class="btn">View Your Order</a>
      </div>
      <div class="footer">
        &copy; {{ date('Y') }} YourCompany. All rights reserved.<br>
        If you did not place this order, please contact our support immediately.
      </div>
    </div>
  </div>
</body>
</html>
