<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    protected $fillable = ['tool_id', 'name', 'condition', 'assigned_to', 'location', 'last_checked_at', 'status'];

    protected $casts = ['last_checked_at' => 'datetime'];

    public function checks() { return $this->hasMany(ToolCheck::class); }
}
