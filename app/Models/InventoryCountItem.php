<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryCountItem extends Model
{
    protected $fillable = ['inventory_count_id', 'part_id', 'expected_quantity', 'actual_quantity', 'difference', 'reason'];
    public function part() { return $this->belongsTo(Part::class); }
}
