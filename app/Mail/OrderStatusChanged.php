<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $oldStatus;
    public $trackingStatus;

    public function __construct(Order $order, $oldStatus)
    {
        $this->order = $order;
        $this->oldStatus = $oldStatus;
        $this->trackingStatus = $order->tracking_status ?? 'Pending';
    }

    public function build()
    {
        return $this->subject('Your Order Status Updated')
                    ->view('emails.order-status-changed')
                    ->with([
                        'order' => $this->order,
                        'oldStatus' => $this->oldStatus,
                        'trackingStatus' => $this->trackingStatus,
                    ]);
    }
}
