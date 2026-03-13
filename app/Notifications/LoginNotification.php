<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LoginNotification extends Notification
{
    use Queueable;

    public function __construct()
    {
        //
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Pemberitahuan Login Baru - MindCare')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Kami mendeteksi login baru ke akun MindCare Anda.')
            ->line('Waktu: ' . now()->format('d M Y H:i'))
            ->line('Jika ini adalah Anda, silakan abaikan pesan ini.')
            ->line('Jika Anda tidak merasa melakukan login, segera ganti password Anda.')
            ->action('Ke Dashboard', url('/client/dashboard'));
    }
}
