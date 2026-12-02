<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function record(array $data, $user): Payment
    {
        if (Payment::where('payment_reference', $data['payment_reference'])->exists()) {
            throw new \DomainException('Payment cannot be confirmed because the payment reference "' . $data['payment_reference'] . '" has already been used. Each payment must have a unique reference.');
        }
        return DB::transaction(function () use ($data, $user) {
            $payment = Payment::create([
                'receipt_number' => Payment::nextReceipt(),
                'payment_reference' => $data['payment_reference'],
                'customer_id' => $data['customer_id'] ?? null,
                'vehicle_id' => $data['vehicle_id'] ?? null,
                'job_card_id' => $data['job_card_id'] ?? null,
                'financing_agreement_id' => $data['financing_agreement_id'] ?? null,
                'payment_schedule_id' => $data['payment_schedule_id'] ?? null,
                'vehicle_sale_id' => $data['vehicle_sale_id'] ?? null,
                'payment_type' => $data['payment_type'],
                'amount_kobo' => (int) $data['amount_kobo'],
                'payment_method' => $data['payment_method'],
                'payment_date' => $data['payment_date'] ?? now()->toDateString(),
                'received_by' => $user->id,
                'status' => 'Confirmed',
                'notes' => $data['notes'] ?? null,
            ]);
            if (! empty($data['payment_schedule_id'])) {
                $schedule = PaymentSchedule::find($data['payment_schedule_id']);
                if ($schedule) {
                    $schedule->amount_paid_kobo += (int) $data['amount_kobo'];
                    $schedule->paid_at = now();
                    $schedule->refreshStatus();
                }
            }
            AuditLog::record($user, 'Payment Created', 'Payment', $payment->id, null, $payment->toArray());
            return $payment;
        });
    }

    public function updateWithAudit(Payment $payment, array $data, $user, string $reason): Payment
    {
        if (empty($reason)) {
            throw new \DomainException('A reason is required to modify a payment record.');
        }
        $old = $payment->toArray();
        if (isset($data['payment_reference']) && $data['payment_reference'] !== $payment->payment_reference) {
            if (Payment::where('payment_reference', $data['payment_reference'])->exists()) {
                throw new \DomainException('Another payment already uses this reference. Payment references must be unique.');
            }
        }
        $payment->update($data);
        AuditLog::record($user, 'Payment Edited', 'Payment', $payment->id, $old, $payment->fresh()->toArray(), $reason);
        return $payment;
    }
}
