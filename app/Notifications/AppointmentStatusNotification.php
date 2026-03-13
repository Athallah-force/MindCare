<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentStatusNotification extends Notification
{
    use Queueable;

    protected $appointment;
    protected $status;

    public function __construct(Appointment $appointment, $status)
    {
        $this->appointment = $appointment;
        $this->status = $status;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        $statusMsg = $this->status === 'confirmed' ? 'dikonfirmasi' : 'dibatalkan';
        $color = $this->status === 'confirmed' ? 'success' : 'error';

        return (new MailMessage)
                    ->subject('Update Status Janji Temu - MindCare')
                    ->greeting('Halo ' . $notifiable->name)
                    ->line("Janji temu Anda dengan " . $this->appointment->professional->name . " telah " . $statusMsg . ".")
                    ->action('Lihat Detail', route('client.appointments.index'))
                    ->line('Terima kasih telah menggunakan MindCare.');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Status Janji Temu Diperbarui',
            'message' => "Janji temu dengan " . $this->appointment->professional->name . " telah " . ($this->status === 'confirmed' ? 'dikonfirmasi' : 'dibatalkan') . ".",
            'appointment_id' => $this->appointment->id,
            'status' => $this->status,
            'type' => 'appointment_status'
        ];
    }
}