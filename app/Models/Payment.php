<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'receipt_number', 'payment_reference', 'customer_id', 'vehicle_id', 'job_card_id',
        'financing_agreement_id', 'payment_schedule_id', 'vehicle_sale_id',
        'payment_type', 'amount_kobo', 'payment_method', 'payment_date',
        'received_by', 'status', 'notes',
    ];

    protected $casts = ['payment_date' => 'date'];

    public const METHODS = ['Cash', 'Transfer', 'POS', 'Online'];
    public const TYPES = ['60% Deposit', '40% Balance', 'Full Service Payment', 'Car Sale', 'Car Deposit', 'Other'];

    public function customer() { return $this->belongsTo(Customer::class); }
    public function jobCard() { return $this->belongsTo(JobCard::class); }
    public function schedule() { return $this->belongsTo(PaymentSchedule::class, 'payment_schedule_id'); }

    public static function nextReceipt(): string
    {
        $year = date('Y');
        $last = static::where('receipt_number', 'like', "DCC-RCT-{$year}-%")->orderByDesc('id')->first();
        $n = $last ? ((int) substr($last->receipt_number, -6) + 1) : 1;
        return sprintf('DCC-RCT-%s-%06d', $year, $n);
    }
}
