<?php

namespace App\Http\Requests\User;

use App\Enums\AccountStatus;
use App\Enums\TFA;
use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30', Rule::unique('users', 'phone')],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['integer', 'exists:permissions,id'],
            'tfa' => ['required', Rule::in(TFA::values())],
            'status' => ['required', Rule::in(AccountStatus::values())],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Ad Soyad',
            'phone' => 'Telefon',
            'email' => 'E-posta',
            'role_id' => 'Unvan',
            'tfa' => '2FA',
            'permission_ids' => 'İzinler',
            'status' => 'Durum',
            'password' => 'Şifre',
        ];
    }

    public function messages(): array
    {
        return [
            'tfa.in' => 'Seçilen 2FA değeri geçersiz.',
            'status.in' => 'Seçilen durum geçersiz.',
        ];
    }
}
