<p>Hi {{ $order->customer->name }},</p>
<p>Your order #{{ $order->order_number }} status has changed from <strong>{{ ucfirst($oldStatus) }}</strong> to <strong>{{ ucfirst($order->status) }}</strong>.</p>
<p>Total Amount: ${{ $order->total_amount }}</p>
