<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PedidoConfirmado extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    protected $pedido;

    public function __construct($pedido)
    {
        $this->pedido = $pedido;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Confirmación de tu pedido')
            ->greeting('¡Gracias por tu compra!')
            ->line('Tu pedido ha sido recibido y está siendo procesado.')
            ->line('Número de pedido: '.$this->pedido->idpedido)
            ->line('Total: $'.number_format($this->pedido->total, 0, ',', '.'))
            ->line('Fecha: '.$this->pedido->fecha_pedido)
            ->line('Te avisaremos cuando tu pedido sea enviado.')
            ->salutation('Saludos, equipo de Mikel Cajas');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
