<?php

namespace App\Modules\PollutionTest\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePollutionTestRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'registration_number' => 'required|string|max:20',
            'vehicle_type'        => 'required|string|max:20',
            'fuel_type'           => 'required|string|max:20',
            'make'                => 'nullable|string|max:100',
            'vehicle_model'       => 'nullable|string|max:100',
            'year_of_manufacture' => 'nullable|integer|min:1980|max:' . (date('Y') + 1),
            'engine_capacity_cc'  => 'nullable|integer|min:50|max:20000',
            'emission_standard'   => 'nullable|string|max:20',
            'owner_name'          => 'nullable|string|max:255',
            'owner_phone'         => 'required|string|max:20',
            'owner_address'       => 'nullable|string|max:500',

            'center_id'           => 'required|exists:centers,id',
            'analyser_id'         => 'nullable|exists:analysers,id',
            'test_date'           => 'required|date|before_or_equal:today',
            'test_time'           => 'nullable|date_format:H:i',
            'odometer_reading'    => 'nullable|integer|min:0',

            // Petrol/CNG/LPG
            'co_percentage'       => 'nullable|numeric|min:0|max:20',
            'hc_ppm'              => 'nullable|numeric|min:0|max:50000',
            'co2_percentage'      => 'nullable|numeric|min:0|max:20',
            'o2_percentage'       => 'nullable|numeric|min:0|max:25',
            'lambda'              => 'nullable|numeric|min:0|max:5',
            'co_high_idle'        => 'nullable|numeric|min:0|max:20',
            'hc_high_idle'        => 'nullable|numeric|min:0|max:50000',

            // Diesel
            'smoke_opacity'       => 'nullable|numeric|min:0|max:200',
            'smoke_unit'          => 'nullable|in:HSU,%',

            'result_override'     => 'nullable|in:fail',
            'cert_duration'       => 'nullable|integer|min:1|max:60',
            'cert_unit'           => 'nullable|in:months,years',
            'expiry_notes'        => 'nullable|string|max:500',
            'payment_type'        => 'required|in:cash,card,upi,online,free',
            'payment_amount'      => 'required_unless:payment_type,free|nullable|numeric|min:0|max:99999',
            'remarks'             => 'nullable|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'registration_number.required' => 'Vehicle registration number is required.',
            'center_id.required'           => 'Please select a center.',
            'test_date.required'           => 'Test date is required.',
            'owner_phone.required'         => 'Owner mobile number is required.',
            'payment_type.required'        => 'Please select a payment type.',
            'payment_amount.required_unless'=> 'Payment amount is required.',
        ];
    }
}
