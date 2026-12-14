<?php

namespace App\Notifications;

use App\Models\SolicitudTutoria;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TutoringStatusChanged extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(private readonly SolicitudTutoria $solicitud)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Actualización de tu tutoría')
            ->greeting('Hola, '.$notifiable->nombre)
            ->line('El estado de tu solicitud de tutoría cambió a: '.$this->solicitud->estado.'.')
            ->line('Fecha: '.$this->solicitud->fecha_hora->format('d/m/Y H:i'))
            ->action('Consultar mis tutorías', rtrim((string) config('services.web.base_url'), '/').'/dashboard')
            ->line('Este mensaje fue generado automáticamente por Tutorías UAS.');
    }
}
