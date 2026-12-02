<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancingAgreement extends Model
{
    protected $fillable = [
        'agreement_number', 'customer_id', 'vehicle_id', 'job_card_id',
        'total_cost_kobo', 'deposit_kobo', 'balance_kobo', 'monthly_amount_kobo',
        'start_date', 'duration_months', 'status', 'guarantor_name', 'guarantor_phone',
        'guarantor_address', 'agreement_document_path', 'approved_by', 'approved_at', 'notes',
    ];

    protected $casts = ['start_date' => 'date', 'approved_at' => 'datetime'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function jobCard() { return $this->belongsTo(JobCard::class); }
    public function schedules() { return $this->hasMany(PaymentSchedule::class); }
    public function documents() { return $this->hasMany(FinancingDocument::class); }

    public static function nextNumber(): string
    {
        $year = date('Y');
        $last = static::where('agreement_number', 'like', "DCC-FIN-{$year}-%")->orderByDesc('id')->first();
        $n = $last ? ((int) substr($last->agreement_number, -6) + 1) : 1;
        return sprintf('DCC-FIN-%s-%06d', $year, $n);
    }
}
