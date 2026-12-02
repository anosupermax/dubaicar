<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'plate_number' => 'required|string|max:30',
            'vin' => 'nullable|string|max:50',
            'make' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'year' => 'required|integer|min:1990|max:2027',
            'vehicle_type' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:50',
            'mileage' => 'nullable|string|max:50',
            'fuel_level' => 'nullable|string|max:50',
            'transmission' => 'nullable|string|max:50',
            'engine' => 'nullable|string|max:100',
            'condition' => 'nullable|string',
            'accident_history' => 'nullable|string',
            'previous_repairs' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }
}
