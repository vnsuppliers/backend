<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderShipped extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $pdfPath;

    public function __construct($order, $pdfPath = null)
    {
        $this->order = $order;
        $this->pdfPath = $pdfPath;
    }

    public function build()
    {
        $mail = $this
            ->subject('Order Confirmed - ' . $this->order->tracking_number)
            ->view('emails.order_shipped')
            ->with(['order' => $this->order]);

        // Attach PDF if available
        if ($this->pdfPath && file_exists($this->pdfPath)) {
            $mail->attach($this->pdfPath, [
                'as' => 'Invoice_' . $this->order->order_id . '.pdf',
                'mime' => 'application/pdf',
            ]);
        }

        return $mail;
    }
}
