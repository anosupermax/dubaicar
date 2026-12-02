<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobCardItem extends Model
{
    protected $fillable = ['job_card_id', 'part_id', 'description', 'quantity', 'unit_price_kobo', 'total_kobo', 'type'];

    public function jobCard() { return $this->belongsTo(JobCard::class); }
    public function part() { return $this->belongsTo(Part::class); }
}
