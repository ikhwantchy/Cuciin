<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'pickup_address' => 'required|string|max:500',
            'delivery_address' => 'nullable|string|max:500',
            'pickup_required' => 'boolean',
            'delivery_required' => 'boolean',
            'services' => 'required|array|min:1',
            'services.*.service_id' => 'required|exists:services,id',
            'services.*.quantity' => 'required|numeric|min:0.1',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    public function messages()
    {
        return [
            'services.required' => 'Please select at least one service.',
            'services.*.service_id.required' => 'Please select a valid service.',
            'services.*.quantity.required' => 'Please enter a quantity for each service.',
            'services.*.quantity.min' => 'Quantity must be at least 0.1.',
        ];
    }
}