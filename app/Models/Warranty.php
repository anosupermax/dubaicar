<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warranty extends Model
{
    protected $fillable = [
        'warranty_number', 'customer_id', 'vehicle_id', 'job_card_id',
        'repair_description', 'covered_component', 'start_date', 'expiry_date',
        'status', 'terms', 'activated_by',
    ];

    protected $casts = ['start_date' => 'date', 'expiry_date' => 'date'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function jobCard() { return $this->belongsTo(JobCard::class); }
    public function claims() { return $this->hasMany(WarrantyClaim::class); }

    public function isValid(): bool
    {
        return $this->status === 'Active' && now()->toDateString() <= $this->expiry_date->toDateString();
    }

    public static function nextNumber(): string
    {
        $year = date('Y');
        $last = static::where('warranty_number', 'like', "DCC-WAR-{$year}-%")->orderByDesc('id')->first();
        $n = $last ? ((int) substr($last->warranty_number, -6) + 1) : 1;
        return sprintf('DCC-WAR-%s-%06d', $year, $n);
    }
}
