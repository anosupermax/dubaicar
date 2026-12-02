<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LoanCar extends Model
{
    private const DEMO_IMAGE_FALLBACKS = [
        'loan-cars/demo-bmw-m5.jpg' => 'images/car-bmw.jpg',
        'loan-cars/demo-bmw-4-series.jpg' => 'images/car-bmw.jpg',
        'loan-cars/demo-ford-mustang.jpg' => 'images/car-mustang.jpg',
        'loan-cars/demo-porsche-panamera.jpg' => 'images/car-porsche.jpg',
    ];

    public const ADDITIONAL_PAYMENT_CATEGORIES = [
        'annual_maintenance_cost' => 'Annual maintenance cost',
        'vehicle_registration' => 'Vehicle registration',
        'insurance_fees' => 'Insurance fees',
        'service_charge' => 'Service charge',
        'spare_key' => 'Spare key',
        'tracker' => 'Tracker',
        'credit_life_insurance' => 'Credit life insurance',
        'logbook_transfer' => 'Logbook Transfer',
        'warranty' => 'Warranty',
    ];

    protected $fillable = [
        'make', 'model', 'year', 'color', 'mileage', 'description',
        'price_kobo', 'image_path', 'is_active', 'additional_payments',
    ];

    protected $casts = [
        'price_kobo' => 'integer',
        'is_active' => 'boolean',
        'additional_payments' => 'array',
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(LoanApplication::class);
    }

    public function getDisplayImageAttribute(): string
    {
        $imagePath = ltrim($this->image_path, '/');

        return asset(self::DEMO_IMAGE_FALLBACKS[$imagePath] ?? 'storage/' . $imagePath);
    }
}
