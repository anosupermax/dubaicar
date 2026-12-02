<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleSwap extends Model
{
    protected $fillable = [
        'customer_id', 'customer_vehicle_desc', 'customer_vehicle_value_kobo',
        'dcc_vehicle_desc', 'dcc_vehicle_value_kobo', 'difference_kobo',
        'difference_paid_by', 'payment_status', 'documents_path', 'status',
    ];

    public function customer() { return $this->belongsTo(Customer::class); }
}
