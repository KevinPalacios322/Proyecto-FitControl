<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CredencialesConfirmadas extends Notification
{
    use Queueable;

    public function __construct(private readonly string $username, private readonly string $password)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Tus credenciales de FitControl')
            ->greeting('Correo confirmado')
            ->line('Tu cuenta ya esta activa. Estas son tus credenciales temporales:')
            ->line('Usuario: '.$this->username)
            ->line('Contrasena temporal: '.$this->password)
            ->action('Iniciar sesion', route('login'))
            ->line('Por seguridad, cambia tu contrasena despues de ingresar.');
    }
}
