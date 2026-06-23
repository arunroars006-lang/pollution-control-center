<?php

namespace App\Modules\Calibration\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCalibrationRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'analyser_id'       => 'required|exists:analysers,id',
            'calibration_date'  => 'required|date|before_or_equal:today',
            'calibration_type'  => 'required|string|max:50',
            'technician_name'   => 'nullable|string|max:255',
            'reference_gas'     => 'nullable|string|max:255',
            'reading_before'    => 'nullable|numeric',
            'reading_after'     => 'nullable|numeric',
            'expected_value'    => 'nullable|numeric',
            'tolerance_limit'   => 'nullable|numeric|min:0',
            'result'            => 'required|in:pass,fail,conditional',
            'next_due_date'     => 'nullable|date|after:calibration_date',
            'certificate_number'=> 'nullable|string|max:100',
            'remarks'           => 'nullable|string|max:2000',
        ];
    }
}
