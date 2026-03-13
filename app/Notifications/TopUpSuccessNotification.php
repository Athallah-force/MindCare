<?php

namespace App\Notifications;

use App\Models\TopUp;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TopUpSuccessNotification extends Notification
{
    use Queueable;

    protected $topUp;

    public function __construct(TopUp $topUp)
    {
        $this->topUp = $topUp;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->subject('Top Up Berhasil - MindCare')
                    ->greeting('Halo ' . $notifiable->name)
                    ->line('Top Up saldo sebesar Rp ' . number_format($this->topUp->amount, 0, ',', '.') . ' berhasil diproses.')
                    ->line('Saldo dompet Anda telah bertambah.')
                    ->action('Cek Dompet', route('client.topup.index'))
                    ->line('Terima kasih.');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Top Up Berhasil',
            'message' => 'Saldo sebesar Rp ' . number_format($this->topUp->amount, 0, ',', '.') . ' telah masuk ke dompet Anda.',
            'amount' => $this->topUp->amount,
            'type' => 'topup_success'
        ];
    }
}