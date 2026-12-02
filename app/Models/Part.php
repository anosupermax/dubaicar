<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    protected $fillable = [
        'name', 'part_number', 'category_id', 'vehicle_make', 'vehicle_model',
        'supplier_id', 'cost_price_kobo', 'selling_price_kobo', 'quantity',
        'reorder_level', 'location', 'is_high_risk',
    ];

    protected $casts = ['is_high_risk' => 'boolean'];

    public function category() { return $this->belongsTo(PartCategory::class, 'category_id'); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function movements() { return $this->hasMany(InventoryMovement::class); }

    public function getStockStatusAttribute(): string
    {
        if ($this->quantity <= 0) return 'Out of Stock';
        if ($this->quantity <= $this->reorder_level) return 'Low Stock';
        return 'In Stock';
    }
}
