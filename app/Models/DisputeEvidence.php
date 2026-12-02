<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisputeEvidence extends Model
{
    protected $table = 'dispute_evidence';
    protected $fillable = ['dispute_id', 'type', 'file_path', 'notes'];
}
