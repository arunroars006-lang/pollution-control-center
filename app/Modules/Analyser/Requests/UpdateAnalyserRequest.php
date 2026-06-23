<?php

namespace App\Modules\Analyser\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnalyserRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $id = $this->route('analyser')?->id ?? 0;

        return [
            'name'                       => 'required|string|max:255',
            'type'                       => 'required|string|max:50',
            'model'                      => 'nullable|string|max:100',
            'manufacturer'               => 'nullable|string|max:100',
            'serial_number'              => "required|string|max:100|unique:analysers,serial_number,{$id}",
            'center_id'                  => 'required|exists:centers,id',
            'location'                   => 'nullable|string|max:255',
            'installation_date'          => 'nullable|date',
            'last_calibrated_at'         => 'nullable|date',
            'calibration_interval_days'  => 'required|integer|in:30,60,90,180,365',
            'is_active'                  => 'nullable|boolean',
            'notes'                      => 'nullable|string|max:2000',
        ];
    }
}
