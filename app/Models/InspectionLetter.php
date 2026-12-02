<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionLetter extends Model
{
    protected $fillable = [
        'reference',
        'car_name',
        'vin',
        'rating',
        'car_price',
        'customer_name',
        'customer_phone',
        'customer_email',
        'car_photo_path',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'car_price' => 'decimal:2',
        ];
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
