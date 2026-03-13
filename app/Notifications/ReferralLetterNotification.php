<?php

namespace App\Notifications;

use App\Models\ReferralLetter;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReferralLetterNotification extends Notification
{
    use Queueable;

    public $referralLetter;

    public function __construct(ReferralLetter $referralLetter)
    {
        $this->referralLetter = $referralLetter;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Surat Rujukan Baru - MindCare')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Anda telah menerima surat rujukan baru dari ' . $this->referralLetter->professional->name . '.')
            ->line('Tujuan: ' . $this->referralLetter->destination_facility)
            ->line('Diagnosis: ' . $this->referralLetter->diagnosis)
            ->action('Lihat Surat Rujukan', route('client.referrals.index'))
            ->line('Semoga lekas sembuh dan kesehatan mental Anda semakin membaik.');
    }

    public function toArray($notifiable)
    {
        return [
            'referral_id' => $this->referralLetter->id,
            'message' => 'Surat rujukan baru dari ' . $this->referralLetter->professional->name,
            'url' => route('client.referrals.index'),
        ];
    }
}