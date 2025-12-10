<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomResetPasswordNotification extends Notification {

    /**
     * Le token de réinitialisation
     */
    public string $token;


    public function __construct(string $token) {
        $this->token = $token;
    }

    public function via(mixed $notifiable): array {
        return ['mail'];
    }

    public function toMail(mixed $notifiable): MailMessage {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject('🔑 Réinitialisation de votre mot de passe')
            ->greeting('Bonjour ' . $notifiable->name . ' 👋')
            ->line('Vous recevez cet email, car nous avons reçu une demande de réinitialisation de mot de passe pour votre compte.')
            ->action('Réinitialiser mon mot de passe', $url)
            ->line('Ce lien est valable 60 minutes.')
            ->line('Si vous n’avez pas fait cette demande, ignorez simplement cet email.');
    }
}
