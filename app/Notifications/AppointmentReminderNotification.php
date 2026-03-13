<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $appointment;
    public $type; // 'h-1' or '1h'

    public function __construct(Appointment $appointment, $type)
    {
        $this->appointment = $appointment;
        $this->type = $type;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $timeString = $this->type === 'h-1' ? 'besok' : 'segera dimulai (dalam 1 jam)';
        
        return (new MailMessage)
                    ->subject('Pengingat Janji Temu - MindCare')
                    ->line('Halo ' . $notifiable->name)
                    ->line('Ini adalah pengingat bahwa sesi konsultasi Anda ' . $timeString . '.')
                    ->line('Waktu: ' . $this->appointment->date . ' Pukul ' . \Carbon\Carbon::parse($this->appointment->time)->format('H:i'))
                    ->action('Lihat Detail', route('client.appointments.show', $this->appointment->id));
    }

    public function toArray($notifiable)
    {
        return [
            'appointment_id' => $this->appointment->id,
            'message' => 'Pengingat: Janji temu Anda ' . ($this->type === 'h-1' ? 'besok' : 'akan segera dimulai') . '.',
            'url' => route('client.appointments.show', $this->appointment->id),
        ];
    }
}