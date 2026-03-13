<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentSuccessNotification extends Notification
{
    use Queueable;

    public $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $professionalName = $this->appointment->professional->name ?? 'Profesional';
        $appointmentDate = \Carbon\Carbon::parse($this->appointment->date)->format('d M Y');
        $appointmentTime = \Carbon\Carbon::parse($this->appointment->time)->format('H:i');

        return (new MailMessage)
            ->subject('Pembayaran Berhasil - MindCare')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Pembayaran Anda untuk sesi konsultasi telah berhasil dikonfirmasi.')
            ->line('Detail Sesi:')
            ->line('Profesional: ' . $professionalName)
            ->line('Jadwal: ' . $appointmentDate . ' pukul ' . $appointmentTime)
            ->line('Status saat ini: Menunggu Konfirmasi Profesional')
            ->action('Lihat Detail Janji Temu', route('client.appointments.show', $this->appointment->id));
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Pembayaran Berhasil',
            'message' => 'Pembayaran untuk sesi dengan ' . ($this->appointment->professional->name ?? 'Profesional') . ' berhasil.',
            'type' => 'success',
            'url' => route('client.appointments.show', $this->appointment->id),
        ];
    }
}
