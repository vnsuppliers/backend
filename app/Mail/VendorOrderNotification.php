<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorOrderNotification extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    /**
     * Create a new message instance.
     */
    public function __construct(array $data)
    {
        $this->data =$data;
    }

    public function build(){
        return $this
           ->subject('New Order Received - ' . $this->data['order_id'])
            ->view('emails.order_placed_notification_to_vendor')
            ->with(['data' => $this->data]);
    }

}
