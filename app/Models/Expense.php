<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = ['expense_date', 'category', 'description', 'amount_kobo', 'payment_method', 'reference', 'recorded_by', 'receipt_path'];

    protected $casts = ['expense_date' => 'date'];
}
