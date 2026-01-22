<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelComeNotification extends Notification
{
    use Queueable;

    protected $subject;
    protected $email_body;

    public function __construct($subject, $email_body)
    {
        $this->subject = $subject;
        $this->email_body = $email_body;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject($this->subject)
            ->view('emails.welcomeEmail', ['email_body' => $this->email_body]);
    }

    public function toArray($notifiable)
    {
        return [];
    }
}
