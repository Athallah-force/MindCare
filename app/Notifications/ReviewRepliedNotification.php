<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewRepliedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $review;
    public $replier; // 'admin' or 'professional'

    public function __construct(Review $review, $replier)
    {
        $this->review = $review;
        $this->replier = $replier;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        $replierName = $this->replier === 'admin' ? 'Admin MindCare' : $this->review->professional->name;

        return (new MailMessage)
                    ->subject('Balasan Baru pada Ulasan Anda')
                    ->line('Ulasan Anda telah dibalas oleh ' . $replierName . '.')
                    ->action('Lihat Balasan', route('client.appointments.show', $this->review->appointment_id));
    }

    public function toArray($notifiable)
    {
        return [
            'review_id' => $this->review->id,
            'message' => ($this->replier === 'admin' ? 'Admin' : $this->review->professional->name) . ' membalas ulasan Anda.',
            'url' => route('client.appointments.show', $this->review->appointment_id),
        ];
    }
}