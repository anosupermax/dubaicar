<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehiclePhoto extends Model
{
    protected $fillable = ['vehicle_id', 'inspection_id', 'job_card_id', 'return_job_id', 'type', 'file_path', 'caption'];

    public function vehicle() { return $this->belongsTo(Vehicle::class); }
}
