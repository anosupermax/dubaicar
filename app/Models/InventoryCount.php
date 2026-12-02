<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryCount extends Model
{
    protected $fillable = ['count_date', 'manager_on_duty', 'status', 'manager_notes', 'accountant_verification', 'owner_review', 'created_by'];

    protected $casts = ['count_date' => 'date'];

    public function items() { return $this->hasMany(InventoryCountItem::class); }
}
