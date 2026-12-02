<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technician extends Model
{
    protected $fillable = ['user_id', 'name', 'phone', 'specialization', 'employment_date', 'status'];

    protected $casts = ['employment_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function assignments() { return $this->hasMany(JobCard::class, 'technician_id'); }
}
