<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class JobCardRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'technician_id' => 'nullable|exists:technicians,id',
            'service_adviser_name' => 'nullable|string|max:255',
            'service_assistant_name' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'day_work' => 'nullable|string|max:255',
            'content' => 'nullable|string|max:255',
            'extra' => 'nullable|string|max:255',
            'date_in' => 'required|date',
            'expected_delivery' => 'nullable|date|after_or_equal:date_in',
            'mileage' => 'nullable|string|max:50',
            'fuel_level' => 'nullable|string|max:50',
            'customer_complaint' => 'required|string',
            'diagnosis' => 'nullable|string',
            'scanner_result' => 'nullable|string',
            'recommended_work' => 'nullable|string',
            'approved_work' => 'nullable|string',
            'estimated_cost' => 'nullable|numeric|min:0',
            'final_cost' => 'nullable|numeric|min:0',
            'status' => 'nullable|string',
            'ac_temp_before' => 'nullable|string|max:20',
            'ac_temp_after' => 'nullable|string|max:20',
            'ac_test_method' => 'nullable|string|max:255',
            'items' => 'nullable|array|max:40',
            'items.*' => 'array',
            'items.*.description' => 'nullable|string|max:255',
            'items.*.quantity' => 'nullable|integer|min:1',
            'items.*.unit_price' => 'nullable|numeric|min:0',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ((array) $this->input('items', []) as $index => $item) {
                if (! is_array($item)) {
                    continue;
                }
                $description = trim((string) ($item['description'] ?? ''));
                $quantity = $item['quantity'] ?? null;
                $unitPrice = $item['unit_price'] ?? null;

                if ($description === '' && ($quantity === null || $quantity === '') && ($unitPrice === null || $unitPrice === '')) {
                    continue;
                }

                if ($description === '') {
                    $validator->errors()->add("items.{$index}.description", 'Enter a material or work description for this item.');
                }
                if ($quantity === null || $quantity === '') {
                    $validator->errors()->add("items.{$index}.quantity", 'Enter a quantity for this item.');
                }
                if ($unitPrice === null || $unitPrice === '') {
                    $validator->errors()->add("items.{$index}.unit_price", 'Enter a price for this item.');
                }
            }
        });
    }
}
