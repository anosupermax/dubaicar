<?php

namespace App\Console\Commands;

use App\Models\PaymentSchedule;
use App\Models\User;
use App\Notifications\PaymentReminderNotification;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendPaymentReminders extends Command
{
    protected $signature = 'dcc:payment-reminders';
    protected $description = 'Send payment reminders: 3 days before, on due date, and overdue.';

    public function handle(NotificationService $service): int
    {
        $today = now()->toDateString();
        $in3 = now()->addDays(3)->toDateString();
        $owners = User::whereIn('role', ['owner', 'accountant'])->get();

        // Mark overdue
        PaymentSchedule::where('due_date', '<', $today)
            ->whereNotIn('status', ['Paid', 'Waived', 'Cancelled'])
            ->where('status', '!=', 'Overdue')
            ->update(['status' => 'Overdue']);

        $send = function ($query, string $tone, string $label) use ($owners, $service) {
            $count = 0;
            foreach ($query as $schedule) {
                $customer = $schedule->agreement->customer ?? null;
                foreach ($owners as $owner) {
                    $owner->notify(new PaymentReminderNotification($schedule, $tone));
                }
                if ($customer?->phone) {
                    $service->viaWhatsApp($customer->phone, "Dubai Car Clinic: {$label} Installment {$schedule->installment_number} of " . number_format($schedule->amount_kobo / 100, 2) . " NGN due {$schedule->due_date->toDateString()}.");
                }
                $count++;
            }
            $this->info("{$label}: {$count} reminders queued.");
        };

        $send(PaymentSchedule::with('agreement.customer')->where('due_date', $in3)->whereNotIn('status', ['Paid', 'Waived', 'Cancelled'])->get(), 'before', 'Payment Reminder (3 days)');
        $send(PaymentSchedule::with('agreement.customer')->where('due_date', $today)->whereNotIn('status', ['Paid', 'Waived', 'Cancelled'])->get(), 'today', 'Payment Due Today');
        $send(PaymentSchedule::with('agreement.customer')->where('status', 'Overdue')->get(), 'overdue', 'Payment Overdue');

        return self::SUCCESS;
    }
}
