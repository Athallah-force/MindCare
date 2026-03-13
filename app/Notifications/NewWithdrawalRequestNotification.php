<?php

namespace App\Notifications;

use App\Models\Withdrawal;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewWithdrawalRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $withdrawal;

    public function __construct(Withdrawal $withdrawal)
    {
        $this->withdrawal = $withdrawal;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Permintaan Penarikan Dana Baru')
                    ->greeting('Halo Admin,')
                    ->line('Profesional ' . $this->withdrawal->professional->name . ' telah mengajukan permintaan penarikan dana.')
                    ->line('Jumlah: Rp ' . number_format($this->withdrawal->amount, 0, ',', '.'))
                    ->action('Tinjau Permintaan', route('admin.finance.index'))
                    ->line('Segera proses permintaan ini melalui dashboard admin.');
    }

    public function toArray($notifiable)
    {
        return [
            'withdrawal_id' => $this->withdrawal->id,
            'message' => 'Permintaan penarikan dana baru dari ' . $this->withdrawal->professional->name . ' sebesar Rp ' . number_format($this->withdrawal->amount, 0, ',', '.'),
            'url' => route('admin.finance.index'),
        ];
    }
}