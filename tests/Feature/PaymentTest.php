<?php

namespace Tests\Feature;

use App\Models\JobCard;
use App\Models\Payment;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_requires_unique_reference(): void
    {
        $user = User::factory()->create(['role' => 'accountant']);
        $service = app(PaymentService::class);
        $payload = [
            'payment_reference' => 'TRF-001', 'payment_type' => '60% Deposit',
            'amount_kobo' => 60000000, 'payment_method' => 'Transfer', 'payment_date' => now()->toDateString(),
        ];
        $service->record($payload, $user);
        $this->expectException(\DomainException::class);
        $service->record($payload, $user);
    }

    public function test_job_balance_reflects_transactions(): void
    {
        $user = User::factory()->create(['role' => 'accountant']);
        $customer = \App\Models\Customer::create(['full_name' => 'Test', 'phone' => '08000000001']);
        $vehicle = \App\Models\Vehicle::create(['customer_id' => $customer->id, 'plate_number' => 'TST-001', 'make' => 'Toyota', 'model' => 'Camry', 'year' => 2020]);
        $job = JobCard::create([
            'job_card_number' => JobCard::nextNumber(), 'customer_id' => $customer->id, 'vehicle_id' => $vehicle->id,
            'plate_number' => 'TST-001', 'date_in' => now()->toDateString(), 'customer_complaint' => 'Test',
            'final_cost_kobo' => 100000000, 'status' => 'Approved',
        ]);
        app(PaymentService::class)->record([
            'payment_reference' => 'TRF-002', 'customer_id' => $customer->id, 'job_card_id' => $job->id,
            'payment_type' => '60% Deposit', 'amount_kobo' => 60000000, 'payment_method' => 'Transfer',
            'payment_date' => now()->toDateString(),
        ], $user);
        $this->assertSame(40000000, $job->fresh()->balanceKobo());
    }

    public function test_payment_update_requires_reason(): void
    {
        $user = User::factory()->create(['role' => 'accountant']);
        $payment = Payment::create([
            'receipt_number' => 'DCC-RCT-2026-000001', 'payment_reference' => 'REF-X',
            'payment_type' => 'Other', 'amount_kobo' => 1000, 'payment_method' => 'Cash',
            'payment_date' => now()->toDateString(), 'status' => 'Confirmed',
        ]);
        $this->expectException(\DomainException::class);
        app(PaymentService::class)->updateWithAudit($payment, ['notes' => 'x'], $user, '');
    }
}
