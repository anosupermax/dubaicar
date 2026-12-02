<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FinancingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'job_card_id' => 'nullable|exists:job_cards,id',
            'total_cost' => 'required|numeric|min:1000',
            'start_date' => 'required|date',
            'guarantor_name' => 'nullable|string|max:255',
            'guarantor_phone' => 'nullable|string|max:30',
            'guarantor_address' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }
}
