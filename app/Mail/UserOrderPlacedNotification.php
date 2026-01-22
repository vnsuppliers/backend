<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserOrderPlacedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    /**
     * Create a new message instance.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }


    public function build()
    {
        return $this
            ->subject('Order Confirmed - ' . $this->data['order_id'])
            ->view('emails.user_order_placed')
            ->with(['data' => $this->data]);
    }
}
