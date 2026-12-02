<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancingDocument extends Model
{
    protected $fillable = ['financing_agreement_id', 'type', 'file_path', 'original_name'];
}
