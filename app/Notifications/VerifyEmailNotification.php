<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends VerifyEmail
{
    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject('Confirma tu correo · Sonrisa Dental')
            ->greeting('¡Te damos la bienvenida a Sonrisa!')
            ->line('Confirma tu dirección de correo para activar el espacio de tu clínica.')
            ->action('Confirmar correo', $url)
            ->line('Este enlace vence en 60 minutos. Si no creaste esta cuenta, puedes ignorar este mensaje.');
    }
}
