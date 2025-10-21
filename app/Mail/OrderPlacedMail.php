<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderPlacedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $cart;

    public function __construct($order, $cart)
    {
        $this->order = $order;
        $this->cart = $cart;
    }

    public function build()
    {
        return $this->subject('✅ Your Order has been Placed!')
                    ->view('emails.order_placed');
    }
}
