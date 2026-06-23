<?php

namespace App\Modules\UserCenter\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyncCentersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'centers'   => ['nullable', 'array'],
            'centers.*' => ['integer', 'exists:centers,id'],
        ];
    }
}
