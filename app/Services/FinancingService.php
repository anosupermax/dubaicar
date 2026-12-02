<?php

namespace App\Services;

use App\Models\FinancingAgreement;
use App\Models\PaymentSchedule;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class FinancingService
{
    public const ELIGIBLE_MAKES = ['Mercedes-Benz', 'Toyota'];
    public const MIN_YEAR = 2014;
    public const MAX_YEAR = 2026;
    public const DEPOSIT_PCT = 60;
    public const DURATION = 12;

    public function isEligible(?string $make, ?int $year): bool
    {
        if (! $make || ! $year) return false;
        $makeOk = in_array(trim($make), self::ELIGIBLE_MAKES, true)
            || in_array(strtolower(trim($make)), ['mercedes-benz', 'mercedes', 'benz', 'toyota'], true);
        // normalize common variants
        $m = strtolower(trim($make));
        $makeOk = in_array($m, ['mercedes-benz', 'mercedes benz', 'mercedes', 'benz', 'toyota'], true);
        return $makeOk && $year >= self::MIN_YEAR && $year <= self::MAX_YEAR;
    }

    public function eligibilityMessage(?string $make, ?int $year): string
    {
        if ($this->isEligible($make, $year)) return 'Eligible for the 60/40 Service Now, Pay Later plan.';
        return 'This vehicle is not eligible for the 60/40 Service Now, Pay Later plan. Eligible vehicles: Mercedes-Benz and Toyota models from 2014 to 2026.';
    }

    /** Integer-only 60/40 split with remainder distributed to earliest installments. Returns [deposit, balance, monthly[], ] */
    public function split(int $totalKobo): array
    {
        $deposit = intdiv($totalKobo * 60, 100);
        $balance = $totalKobo - $deposit;
        $base = intdiv($balance, 12);
        $remainder = $balance - ($base * 12);
        $monthly = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthly[$i] = $base + ($i <= $remainder ? 1 : 0);
        }
        return [$deposit, $balance, $monthly];
    }

    public function createAgreement(array $data): FinancingAgreement
    {
        $vehicle = Vehicle::findOrFail($data['vehicle_id']);
        if (! $this->isEligible($vehicle->make, (int) $vehicle->year)) {
            throw new \DomainException($this->eligibilityMessage($vehicle->make, (int) $vehicle->year));
        }
        return DB::transaction(function () use ($data) {
            [$deposit, $balance, $monthly] = $this->split((int) $data['total_cost_kobo']);
            $start = Carbon::parse($data['start_date'])->startOfDay();
            $agreement = FinancingAgreement::create([
                'agreement_number' => FinancingAgreement::nextNumber(),
                'customer_id' => $data['customer_id'],
                'vehicle_id' => $data['vehicle_id'],
                'job_card_id' => $data['job_card_id'] ?? null,
                'total_cost_kobo' => (int) $data['total_cost_kobo'],
                'deposit_kobo' => $deposit,
                'balance_kobo' => $balance,
                'monthly_amount_kobo' => $monthly[1],
                'start_date' => $start->toDateString(),
                'duration_months' => 12,
                'status' => $data['status'] ?? 'Pending Approval',
                'guarantor_name' => $data['guarantor_name'] ?? null,
                'guarantor_phone' => $data['guarantor_phone'] ?? null,
                'guarantor_address' => $data['guarantor_address'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);
            foreach ($monthly as $i => $amount) {
                PaymentSchedule::create([
                    'financing_agreement_id' => $agreement->id,
                    'installment_number' => $i,
                    'due_date' => $start->copy()->addMonths($i - 1)->toDateString(),
                    'amount_kobo' => $amount,
                    'amount_paid_kobo' => 0,
                    'status' => 'Pending',
                ]);
            }
            return $agreement;
        });
    }
}
