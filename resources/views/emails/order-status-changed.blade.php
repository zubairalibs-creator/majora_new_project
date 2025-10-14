{{-- <p>Hi {{ $order->user->name ?? 'Customer' }},</p>
<p>Your order #{{ $order->order_number }} status has changed from <strong>{{ ucfirst($oldStatus) }}</strong> to <strong>{{ ucfirst($order->status) }}</strong>.</p>
<p>Total Amount: ${{ $order->total_amount }}</p> --}}

<p>Hi {{ $order->user->name ?? 'Customer' }},</p>

<p>Your order <strong>#{{ $order->order_number }}</strong> status has changed from 
<strong>{{ ucfirst($oldStatus) }}</strong> to 
<strong>{{ ucfirst($order->status) }}</strong>.</p>

<p><strong>Tracking Status:</strong> {{ ucfirst($trackingStatus) }}</p>
<p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>

<p>Thank you for shopping with us!</p>