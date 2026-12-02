<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarrantyClaim extends Model
{
    protected $fillable = [
        'warranty_id', 'warranty_number', 'customer_id', 'vehicle_id',
        'original_job_card_id', 'return_job_card_id', 'complaint', 'diagnosis',
        'technician_id', 'cause', 'decision', 'cost_kobo', 'status',
    ];

    public function warranty() { return $this->belongsTo(Warranty::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
}
