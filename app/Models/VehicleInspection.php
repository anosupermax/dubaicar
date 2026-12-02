<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleInspection extends Model
{
    protected $fillable = [
        'vehicle_id', 'customer_id', 'job_card_id', 'plate_number', 'chassis_number',
        'mileage', 'fuel_level', 'car_make', 'car_model', 'car_year', 'car_color',
        'accident_history', 'spare_tyre', 'jack', 'wheel_spanner', 'body_condition',
        'dents', 'scratches', 'existing_damage', 'customer_complaint', 'inspected_by',
    ];

    protected $casts = ['car_year' => 'integer'];

    public function vehicle() { return $this->belongsTo(Vehicle::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function photos() { return $this->hasMany(VehiclePhoto::class, 'inspection_id'); }
}
