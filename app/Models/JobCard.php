<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobCard extends Model
{
    protected $fillable = [
        'job_card_number', 'customer_id', 'vehicle_id', 'plate_number',
        'technician_id', 'workshop_manager_id', 'service_adviser_id',
        'service_adviser_name', 'service_assistant_name', 'location',
        'day_work', 'content', 'extra',
        'date_in', 'expected_delivery', 'actual_delivery', 'mileage', 'fuel_level',
        'customer_complaint', 'diagnosis', 'scanner_result',
        'recommended_work', 'approved_work',
        'estimated_cost_kobo', 'final_cost_kobo', 'status',
        'ac_temp_before', 'ac_temp_after', 'ac_test_method',
        'test_drive_done', 'test_drive_notes',
        'qc_completed_at', 'qc_by', 'qc_notes',
        'delivery_checklist', 'delivered_at', 'created_by',
        'is_return', 'parent_job_card_id', 'is_warranty_job',
    ];

    protected $casts = [
        'date_in' => 'date', 'expected_delivery' => 'date', 'actual_delivery' => 'date',
        'qc_completed_at' => 'datetime', 'delivered_at' => 'datetime',
        'test_drive_done' => 'boolean', 'is_return' => 'boolean', 'is_warranty_job' => 'boolean',
        'delivery_checklist' => 'array',
    ];

    public const STATUSES = ['Received','Diagnosis','Awaiting Customer Approval','Approved','In Progress','Awaiting Parts','Quality Check','Ready for Delivery','Delivered','Returned','Cancelled'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function technician() { return $this->belongsTo(Technician::class); }
    public function serviceAdviser() { return $this->belongsTo(User::class, 'service_adviser_id'); }
    public function items() { return $this->hasMany(JobCardItem::class); }
    public function photos() { return $this->hasMany(VehiclePhoto::class, 'job_card_id'); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function financing() { return $this->hasOne(FinancingAgreement::class); }
    public function warranty() { return $this->hasOne(Warranty::class); }
    public function returnJobs() { return $this->hasMany(ReturnJob::class, 'original_job_card_id'); }

    public function totalPaidKobo(): int { return (int) $this->payments()->where('status', 'Confirmed')->sum('amount_kobo'); }
    public function balanceKobo(): int { return max(0, (int) $this->final_cost_kobo - $this->totalPaidKobo()); }

    public static function nextNumber(string $prefix = 'DCC-JC'): string
    {
        $year = date('Y');
        $last = static::where('job_card_number', 'like', "{$prefix}-{$year}-%")->orderByDesc('id')->first();
        $n = $last ? ((int) substr($last->job_card_number, -6) + 1) : 1;
        return sprintf('%s-%s-%06d', $prefix, $year, $n);
    }
}
