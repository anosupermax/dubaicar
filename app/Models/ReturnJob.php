<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnJob extends Model
{
    protected $fillable = [
        'return_number', 'original_job_card_id', 'new_job_card_id', 'customer_id', 'vehicle_id',
        'return_date', 'new_mileage', 'fuel_level', 'new_damage', 'customer_complaint',
        'original_complaint', 'new_diagnosis', 'cause', 'cause_explanation',
        'manager_explanation', 'technician_explanation', 'decision', 'decision_by',
        'decision_at', 'cost_kobo', 'who_pays', 'status',
    ];

    protected $casts = ['return_date' => 'date', 'decision_at' => 'datetime'];

    public const CAUSES = ['Workshop Fault', 'Customer Fault', 'New Fault', 'Parts Failure'];

    public function originalJob() { return $this->belongsTo(JobCard::class, 'original_job_card_id'); }
    public function newJob() { return $this->belongsTo(JobCard::class, 'new_job_card_id'); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function evidence() { return $this->hasMany(ReturnJobEvidence::class); }

    public static function nextNumber(): string
    {
        $year = date('Y');
        $last = static::where('return_number', 'like', "DCC-RJ-{$year}-%")->orderByDesc('id')->first();
        $n = $last ? ((int) substr($last->return_number, -6) + 1) : 1;
        return sprintf('DCC-RJ-%s-%06d', $year, $n);
    }
}
