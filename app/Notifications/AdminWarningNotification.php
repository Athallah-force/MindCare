<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminWarningNotification extends Notification
{
    use Queueable;

    public $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    public function via($notifiable)
    {
        // Mengirim ke database (agar muncul di lonceng notifikasi)
        // Tambahkan 'mail' ke array jika ingin mengirim email juga
        return ['database', 'mail'];
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Peringatan Pelanggaran',
            'message' => $this->message,
            'type' => 'warning',
            'url' => '#', // Tidak ada link spesifik, hanya pesan
        ];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Peringatan Penting dari Admin MindCare')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Akun Anda telah menerima peringatan berikut dari Administrator:')
            ->line('"' . $this->message . '"')
            ->line('Mohon perhatikan Syarat & Ketentuan kami untuk menghindari pembatasan akun.')
            ->action('Buka Dashboard', url('/dashboard'));
    }
}
