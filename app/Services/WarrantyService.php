<?php

namespace App\Services;

use App\Models\JobCard;
use App\Models\Payment;
use App\Models\Warranty;
use Carbon\Carbon;

class WarrantyService
{
    public function canActivate(JobCard $job): array
    {
        $depositRequired = (int) round($job->final_cost_kobo * 0.6);
        $paid = $job->totalPaidKobo();
        if ($paid < $depositRequired) {
            return [false, 'Warranty cannot be activated because the 60% deposit (' . Money::format($depositRequired) . ') has not been verified. Only ' . Money::format($paid) . ' has been received.'];
        }
        if (! in_array($job->status, ['Quality Check', 'Ready for Delivery', 'Delivered'])) {
            return [false, 'Warranty cannot be activated until the qualifying repair is completed and quality-checked. Current job status: ' . $job->status . '.'];
        }
        return [true, 'Ready to activate.'];
    }

    public function activate(JobCard $job, string $repair, string $component, $user): Warranty
    {
        [$ok, $msg] = $this->canActivate($job);
        if (! $ok) throw new \DomainException($msg);
        $start = now()->toDateString();
        return Warranty::create([
            'warranty_number' => Warranty::nextNumber(),
            'customer_id' => $job->customer_id,
            'vehicle_id' => $job->vehicle_id,
            'job_card_id' => $job->id,
            'repair_description' => $repair,
            'covered_component' => $component,
            'start_date' => $start,
            'expiry_date' => Carbon::parse($start)->addYear()->toDateString(),
            'status' => 'Active',
            'terms' => '1 Year warranty on qualifying AC repair. Covers the stated component only. Void if tampered with by unauthorized workshops.',
            'activated_by' => $user->id,
        ]);
    }
}
