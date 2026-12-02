<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDocument extends Model
{
    protected $fillable = ['customer_id', 'type', 'file_path', 'original_name', 'mime', 'size', 'uploaded_by'];

    public function customer() { return $this->belongsTo(Customer::class); }
}
