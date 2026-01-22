<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderCancellationMailToSeller extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $seller;
    public $reason;
    public $description;

    public function __construct($order, $seller, $reason, $description)
    {
        $this->order = $order;
        $this->seller = $seller;
        $this->reason = $reason;
        $this->description = $description;
    }

    public function build()
    {
        return $this->subject('Order Cancelled - Order #' . $this->order->order_id)
            ->view('emails.order_cancelled_to_seller');
    }
}

