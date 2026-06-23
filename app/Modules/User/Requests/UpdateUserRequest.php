<?php

namespace App\Modules\User\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id;

        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', "unique:users,email,{$userId}"],
            'password' => ['nullable', 'string', 'confirmed', Password::min(8)],
            'phone'    => ['nullable', 'string', 'max:20'],
            'role'     => ['required', 'string', 'in:super-admin,admin,inspector,analyst,industry-user,user'],
        ];
    }
}
