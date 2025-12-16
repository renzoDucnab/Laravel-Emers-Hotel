<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactFormNotification extends Notification
{
    use Queueable;

    public $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('New Contact Form Submission')
                    ->line('Name: ' . $this->details['name'])
                    ->line('Email: ' . $this->details['email'])
                    ->line('Subject: ' . $this->details['subject'])
                    ->line('Message: ' . $this->details['message']);
    }

    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
