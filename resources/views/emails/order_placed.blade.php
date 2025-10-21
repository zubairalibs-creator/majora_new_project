<h2>Hi {{ $order->first_name }},</h2>
<p>Thank you for your order! Your order number is <b>{{ $order->order_number }}</b>.</p>

<h4>Order Summary:</h4>
<ul>
@foreach($cart as $item)
    <li>{{ $item['name'] }} - {{ $item['quantity'] }} x ${{ $item['price'] }}</li>
@endforeach
</ul>

<p>Total Amount: <b>${{ $order->total_amount }}</b></p>
<p>We will notify you when your order is shipped.</p>