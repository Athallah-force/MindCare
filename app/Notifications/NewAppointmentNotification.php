<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewAppointmentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $appointment;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        $clientName = $this->appointment->client->name ?? 'Seorang klien';
        $appointmentDate = \Carbon\Carbon::parse($this->appointment->date)->translatedFormat('l, d F Y');
        $appointmentTime = \Carbon\Carbon::parse($this->appointment->time)->format('H:i');

        return (new MailMessage)
                    ->subject('Anda Menerima Janji Temu Baru - MindCare')
                    ->greeting('Halo ' . $notifiable->name . ',')
                    ->line('Anda baru saja menerima permintaan janji temu baru.')
                    ->line('Berikut adalah detailnya:')
                    ->line('**Nama Klien:** ' . $clientName)
                    ->line('**Jadwal:** ' . $appointmentDate . ' pukul ' . $appointmentTime)
                    ->line('Mohon segera konfirmasi atau tolak permintaan ini melalui dashboard Anda.')
                    ->action('Lihat Permintaan Janji Temu', route('professional.appointments.index'))
                    ->line('Terima kasih telah menggunakan layanan kami.');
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
            'title' => 'Janji Temu Baru',
            'message' => 'Anda menerima permintaan janji temu baru dari ' . ($this->appointment->client->name ?? 'seorang klien') . '.',
            'type' => 'info',
            'url' => route('professional.appointments.index', ['status' => 'pending']),
        ];
    }
}