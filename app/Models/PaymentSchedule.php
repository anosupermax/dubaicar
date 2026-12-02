<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSchedule extends Model
{
    protected $table = 'payment_schedules';
    protected $fillable = [
        'financing_agreement_id', 'installment_number', 'due_date',
        'amount_kobo', 'amount_paid_kobo', 'status', 'paid_at',
    ];

    protected $casts = ['due_date' => 'date', 'paid_at' => 'datetime'];

    public function agreement() { return $this->belongsTo(FinancingAgreement::class, 'financing_agreement_id'); }
    public function payments() { return $this->hasMany(Payment::class, 'payment_schedule_id'); }

    public function refreshStatus(): void
    {
        if (in_array($this->status, ['Waived', 'Cancelled'])) return;
        if ($this->amount_paid_kobo >= $this->amount_kobo) $this->status = 'Paid';
        elseif ($this->amount_paid_kobo > 0) $this->status = now()->toDateString() > $this->due_date->toDateString() ? 'Overdue' : 'Partially Paid';
        else $this->status = now()->toDateString() > $this->due_date->toDateString() ? 'Overdue' : 'Pending';
        $this->save();
    }
}
