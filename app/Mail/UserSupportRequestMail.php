<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class UserSupportRequestMail extends Mailable
{
    use Queueable, SerializesModels;
    public $data;
    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build(){
        $mail = $this->subject('New Seller Support Request')
            ->view('emails.user_support_request')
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
