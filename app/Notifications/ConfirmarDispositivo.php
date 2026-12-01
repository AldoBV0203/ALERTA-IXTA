<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConfirmarDispositivo extends Notification
{
    public function __construct(
        private string $urlConfirmar,
        private string $urlRechazar
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('¿Intentas entrar desde otro dispositivo? — ALERTA IXTA')
            ->view('emails.confirmar-dispositivo', [
                'urlConfirmar' => $this->urlConfirmar,
                'urlRechazar' => $this->urlRechazar,
            ]);
    }
}