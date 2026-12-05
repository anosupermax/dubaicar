<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class KycVerification extends Model
{
    use Prunable;

    protected $fillable = [
        'created_by',
        'loan_application_id',
        'bvn',
        'nin',
        'bvn_response',
        'nin_response',
        'bvn_verified',
        'nin_verified',
        'consented_at',
        'checked_at',
    ];

    protected $casts = [
        'bvn' => 'encrypted',
        'nin' => 'encrypted',
        'bvn_response' => 'encrypted:array',
        'nin_response' => 'encrypted:array',
        'bvn_verified' => 'boolean',
        'nin_verified' => 'boolean',
        'consented_at' => 'datetime',
        'checked_at' => 'datetime',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function loanApplication()
    {
        return $this->belongsTo(LoanApplication::class);
    }

    public function prunable(): Builder
    {
        $retentionDays = max(1, (int) config('services.lumiid.retention_days', 365));

        return static::where('checked_at', '<=', now()->subDays($retentionDays));
    }
}
