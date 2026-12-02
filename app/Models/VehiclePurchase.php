<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehiclePurchase extends Model
{
    protected $fillable = [
        'seller_name', 'seller_phone', 'make', 'model', 'year', 'vin', 'plate_number',
        'mileage', 'inspection_notes', 'offer_price_kobo', 'agreed_price_kobo',
        'payment_status', 'ownership_documents_path', 'status',
    ];
}
