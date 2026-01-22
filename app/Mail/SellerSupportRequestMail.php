<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SellerSupportRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $mail = $this->subject('New Seller Support Request')
            ->view('emails.seller_support_request')
            ->with([
                'issue' => $this->data['issue'] ?? null,
                'description' => $this->data['description'] ?? null,
                'email' => $this->data['email'] ?? null,
                'mobile_number' => $this->data['mobile_number'] ?? null,
                'attachments' => $this->data['attachments'] ?? [],
            ]);

        /** Attach files */
        if (!empty($this->data['attachments'])) {
            foreach ($this->data['attachments'] as $file) {
                $mail->attach(
                    public_path('assets/images/seller_service_uploads/' . $file),
                    [
                        'as' => $file,
                    ]
                );
            }
        }

        return $mail;
    }
}
