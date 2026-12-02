<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnJobEvidence extends Model
{
    protected $table = 'return_job_evidence';
    protected $fillable = ['return_job_id', 'type', 'file_path', 'notes'];
}
