<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id', 'action', 'record_type', 'record_id',
        'old_data', 'new_data', 'reason', 'ip_address',
    ];

    protected $casts = ['old_data' => 'array', 'new_data' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function record(?User $user, string $action, string $recordType, $recordId, $old = null, $new = null, ?string $reason = null): void
    {
        static::create([
            'user_id' => $user?->id,
            'action' => $action,
            'record_type' => $recordType,
            'record_id' => (string) $recordId,
            'old_data' => $old,
            'new_data' => $new,
            'reason' => $reason,
            'ip_address' => request()?->ip(),
        ]);
    }
}
