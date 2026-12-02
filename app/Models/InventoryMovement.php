<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    protected $fillable = [
        'part_id', 'type', 'quantity_change', 'quantity_before', 'quantity_after',
        'job_card_id', 'reference', 'notes', 'created_by',
    ];

    public function part() { return $this->belongsTo(Part::class); }
}
