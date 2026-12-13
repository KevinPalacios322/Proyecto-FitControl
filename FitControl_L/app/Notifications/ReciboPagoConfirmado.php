<?php

namespace App\Notifications;

use App\Models\Pago;
use App\Services\ReciboService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReciboPagoConfirmado extends Notification
{
    use Queueable;
    public function __construct(private readonly Pago $pago) {}
    public function via(object $notifiable): array { return ['mail']; }
    public function toMail(object $notifiable): MailMessage
    {
        $archivo = 'recibo-'.$this->pago->numero_recibo.'.pdf';
        return (new MailMessage)->subject('Recibo de pago '.$this->pago->numero_recibo)->greeting('Pago confirmado')
            ->line('Adjuntamos tu recibo de pago de FitControl.')->line('Monto: L '.number_format($this->pago->monto, 2))
            ->attachData(app(ReciboService::class)->pdf($this->pago)->output(), $archivo, ['mime' => 'application/pdf']);
    }
}
