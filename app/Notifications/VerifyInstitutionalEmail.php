<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class VerifyInstitutionalEmail extends Notification implements ShouldQueue
{
    use Queueable;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes((int) config('auth.verification.expire', 60)),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ],
        );

        return (new MailMessage)
            ->subject('Verifica tu correo institucional')
            ->greeting('¡Hola, '.$notifiable->nombre.'!')
            ->line('Confirma que esta cuenta te pertenece para comenzar a usar Tutorías UAS.')
            ->action('Verificar correo', $url)
            ->line('El enlace vence en 60 minutos. Si no creaste esta cuenta, puedes ignorar este mensaje.');
    }
}
