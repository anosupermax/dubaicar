<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    protected $fillable = [
        'dispute_number', 'customer_id', 'return_job_id', 'job_card_id',
        'parties', 'description', 'status', 'resolution', 'resolved_by', 'resolved_at',
    ];

    protected $casts = ['parties' => 'array', 'resolved_at' => 'datetime'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function evidence() { return $this->hasMany(DisputeEvidence::class); }

    public static function nextNumber(): string
    {
        $year = date('Y');
        $last = static::where('dispute_number', 'like', "DCC-DSP-{$year}-%")->orderByDesc('id')->first();
        $n = $last ? ((int) substr($last->dispute_number, -6) + 1) : 1;
        return sprintf('DCC-DSP-%s-%06d', $year, $n);
    }
}
