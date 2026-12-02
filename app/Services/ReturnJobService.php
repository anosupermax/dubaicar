<?php

namespace App\Services;

use App\Models\JobCard;
use App\Models\ReturnJob;
use Carbon\Carbon;

class ReturnJobService
{
    public function windowDays(JobCard $original): int
    {
        return $original->is_warranty_job ? 365 : 7;
    }

    public function isWithinWindow(JobCard $original, ?string $returnDate = null): bool
    {
        $delivered = $original->delivered_at ?? $original->actual_delivery ?? $original->created_at;
        $return = $returnDate ? Carbon::parse($returnDate) : now();
        // Carbon 3 returns signed floats from diffInDays — use absolute elapsed days.
        $elapsed = abs((float) $return->diffInDays(Carbon::parse($delivered), true));
        return $elapsed <= $this->windowDays($original);
    }

    public function createFromOriginal(JobCard $original, array $data): ReturnJob
    {
        $returnJob = ReturnJob::create([
            'return_number' => ReturnJob::nextNumber(),
            'original_job_card_id' => $original->id,
            'customer_id' => $original->customer_id,
            'vehicle_id' => $original->vehicle_id,
            'return_date' => $data['return_date'] ?? now()->toDateString(),
            'new_mileage' => $data['new_mileage'] ?? null,
            'fuel_level' => $data['fuel_level'] ?? null,
            'new_damage' => $data['new_damage'] ?? null,
            'customer_complaint' => $data['customer_complaint'],
            'original_complaint' => $original->customer_complaint,
            'new_diagnosis' => $data['new_diagnosis'] ?? null,
            'cause' => $data['cause'] ?? null,
            'cause_explanation' => $data['cause_explanation'] ?? null,
            'status' => 'Open',
        ]);

        $newJob = JobCard::create([
            'job_card_number' => JobCard::nextNumber('DCC-RJ'),
            'customer_id' => $original->customer_id,
            'vehicle_id' => $original->vehicle_id,
            'plate_number' => $original->plate_number,
            'date_in' => now()->toDateString(),
            'mileage' => $data['new_mileage'] ?? $original->mileage,
            'fuel_level' => $data['fuel_level'] ?? null,
            'customer_complaint' => $data['customer_complaint'],
            'status' => 'Received',
            'is_return' => true,
            'parent_job_card_id' => $original->id,
            'created_by' => auth()->id(),
        ]);
        $returnJob->update(['new_job_card_id' => $newJob->id]);
        return $returnJob->fresh();
    }

    public function whoPays(string $cause): string
    {
        return match ($cause) {
            'Workshop Fault' => 'Workshop (FREE repair)',
            'Customer Fault' => 'Customer pays',
            'New Fault' => 'Customer pays (new Job Card + quotation)',
            'Parts Failure' => 'Per warranty / supplier claim',
            default => 'To be determined by Owner review',
        };
    }
}
