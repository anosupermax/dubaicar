<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ToolCheck extends Model
{
    protected $fillable = ['tool_id', 'checked_by', 'status', 'condition', 'notes'];
    public function tool() { return $this->belongsTo(Tool::class); }
}
