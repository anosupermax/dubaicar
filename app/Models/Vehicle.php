<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'customer_id', 'plate_number', 'vin', 'make', 'model', 'year',
        'vehicle_type', 'color', 'mileage', 'fuel_level', 'transmission',
        'engine', 'condition', 'accident_history', 'previous_repairs', 'notes',
        'status', 'for_sale', 'sale_price_kobo',
    ];

    protected $casts = ['for_sale' => 'boolean'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function inspections() { return $this->hasMany(VehicleInspection::class); }
    public function photos() { return $this->hasMany(VehiclePhoto::class); }
    public function jobCards() { return $this->hasMany(JobCard::class); }

    public function isEligibleFor6040(): bool
    {
        return app(\App\Services\FinancingService::class)->isEligible($this->make, (int) $this->year);
    }
}
