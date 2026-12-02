<?php

namespace App\Notifications;

use App\Models\PaymentSchedule;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public PaymentSchedule $schedule, public string $tone) {}

    public function via($notifiable): array { return ['mail', 'database']; }

    public function toMail($notifiable): MailMessage
    {
        $a = $this->schedule->amount_kobo / 100;
        $subject = match ($this->tone) {
            'before' => "Payment Reminder: Installment {$this->schedule->installment_number} due {$this->schedule->due_date->toDateString()}",
            'today' => "Payment Due Today: Installment {$this->schedule->installment_number}",
            default => "Payment Overdue: Installment {$this->schedule->installment_number}",
        };
        return (new MailMessage)->subject('[Dubai Car Clinic] ' . $subject)
            ->line("Amount: ₦" . number_format($a, 2))
            ->line("Due date: {$this->schedule->due_date->toDateString()}")
            ->line('Please contact Dubai Car Clinic Ltd, Abuja to settle this installment.');
    }

    public function toArray($notifiable): array
    {
        return ['title' => 'Installment ' . $this->schedule->installment_number . ' ' . $this->tone, 'schedule_id' => $this->schedule->id];
    }
}
