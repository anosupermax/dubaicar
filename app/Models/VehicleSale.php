<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleSale extends Model
{
    protected $fillable = [
        'stock_number', 'make', 'model', 'year', 'vin', 'plate_number', 'color',
        'mileage', 'description', 'image_path', 'price_kobo', 'deposit_kobo', 'balance_kobo',
        'owner_full_name', 'owner_phone', 'owner_address',
        'buyer_customer_id', 'buyer_name', 'buyer_phone', 'sale_price_kobo',
        'payment_status', 'sale_status', 'sale_date', 'sales_officer_id', 'documents',
    ];

    protected $casts = ['sale_date' => 'date', 'documents' => 'array'];

    public function buyer() { return $this->belongsTo(Customer::class, 'buyer_customer_id'); }
    public function payments() { return $this->hasMany(Payment::class); }

    /** Public URL for the listing photo, with a gallery fallback. */
    public function getDisplayImageAttribute(): string
    {
        if ($this->image_path) {
            if (str_starts_with($this->image_path, 'http')) return $this->image_path;
            if (str_starts_with($this->image_path, 'storage/')) return asset($this->image_path);
            return asset($this->image_path);
        }
        $pool = ['images/car-bmw.jpg', 'images/car-red.jpg', 'images/car-porsche.jpg', 'images/car-mustang.jpg', 'images/car-audi.jpg', 'images/car-white.jpg'];
        return asset($pool[((int) $this->id) % count($pool)]);
    }
}
