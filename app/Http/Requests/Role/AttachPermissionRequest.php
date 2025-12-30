<?php

namespace App\Http\Requests\Role;

use App\Http\Requests\BaseFormRequest;

class AttachPermissionRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'permissionId' => ['required', 'integer', 'exists:permissions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'permissionId.required' => 'Yetki alanı zorunludur',
            'permissionId.exists' => 'Geçersiz yetki seçildi',
        ];
    }
}