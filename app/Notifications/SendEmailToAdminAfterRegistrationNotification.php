<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendEmailToAdminAfterRegistrationNotification extends Notification
{
    use Queueable;

    public $code, $email, $name;

    public function __construct($code, $email, $name)
    {
        $this->code = $code;
        $this->email = $email;
        $this->name = $name;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $url = url("/validate-account/{$this->email}/{$this->code}");

        return (new MailMessage)
            ->subject("Votre compte administrateur - ".config('app.name'))
            ->greeting("Bonjour {$this->name},")
            ->line("Votre compte administrateur a été créé.")
            ->line("📧 Email : {$this->email}")
            ->line("🔑 Code de validation : {$this->code} (valable 24h)")
            ->action('Activer mon compte', $url)
            ->line('Merci de votre confiance !');
    }
}
