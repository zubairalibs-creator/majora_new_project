{{-- <x-mail::message>
# Introduction

The body of your message.

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message> --}}

<p>Hi {{ $order->user->name ?? 'Customer' }},</p>
<p>Your order #{{ $order->id }} tracking status has been updated.</p>
<p><strong>Current Tracking Status:</strong> {{ ucfirst($order->tracking_status) }}</p>
<p>Thank you for shopping with us!</p>