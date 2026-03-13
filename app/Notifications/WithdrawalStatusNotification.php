<?php

namespace App\Notifications;

use App\Models\Withdrawal;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WithdrawalStatusNotification extends Notification
{
    use Queueable;

    public $withdrawal;

    public function __construct(Withdrawal $withdrawal)
    {
        $this->withdrawal = $withdrawal;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $statusLabel = match($this->withdrawal->status) {
            'approved' => 'Disetujui',
            'paid' => 'Dicairkan',
            'rejected' => 'Ditolak',
            default => 'Diproses'
        };

        return (new MailMessage)
                    ->subject('Status Penarikan Dana: ' . $statusLabel)
                    ->line('Permintaan penarikan dana Anda sebesar Rp ' . number_format($this->withdrawal->amount, 0, ',', '.') . ' telah ' . strtolower($statusLabel) . '.')
                    ->action('Lihat Keuangan', route('professional.finance.index'));
    }

    public function toArray($notifiable)
    {
        $statusLabel = match($this->withdrawal->status) {
            'approved' => 'disetujui',
            'paid' => 'dicairkan',
            'rejected' => 'ditolak',
            default => 'diproses'
        };

        return [
            'withdrawal_id' => $this->withdrawal->id,
            'message' => 'Penarikan dana Rp ' . number_format($this->withdrawal->amount, 0, ',', '.') . ' ' . $statusLabel . '.',
            'url' => route('professional.finance.index'),
        ];
    }
}