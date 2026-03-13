<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Selamat Datang di MindCare!')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Selamat datang di MindCare. Akun Anda telah berhasil dibuat.')
            ->line('Kami siap membantu perjalanan kesehatan mental Anda.')
            ->action('Mulai Eksplorasi', url('/dashboard'))
            ->line('Terima kasih telah bergabung bersama kami.');
    }
}
