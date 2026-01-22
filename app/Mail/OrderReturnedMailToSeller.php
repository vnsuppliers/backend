<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderReturnedMailToSeller extends Mailable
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
        return $this->subject('Order Returned - Order #' . $this->order->order_id)
            ->view('emails.order_returned_to_seller');
    }
}
