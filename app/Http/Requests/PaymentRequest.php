<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'payment_reference' => 'required|string|max:100|unique:payments,payment_reference',
            'customer_id' => 'nullable|exists:customers,id',
            'vehicle_id' => 'nullable|exists:vehicles,id',
            'job_card_id' => 'nullable|exists:job_cards,id',
            'financing_agreement_id' => 'nullable|exists:financing_agreements,id',
            'payment_schedule_id' => 'nullable|exists:payment_schedules,id',
            'vehicle_sale_id' => 'nullable|exists:vehicle_sales,id',
            'payment_type' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:Cash,Transfer,POS,Online',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ];
    }
}
