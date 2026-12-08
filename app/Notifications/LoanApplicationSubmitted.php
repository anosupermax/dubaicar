<?php

namespace App\Notifications;

use App\Models\LoanApplication;
use Illuminate\Notifications\Notification;

class LoanApplicationSubmitted extends Notification
{
    public function __construct(private LoanApplication $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New car loan application',
            'body' => $this->application->full_name.' applied for '.$this->application->car_interest.'.',
            'type' => 'info',
            'link' => route('loan-applications.show', $this->application),
        ];
    }
}
