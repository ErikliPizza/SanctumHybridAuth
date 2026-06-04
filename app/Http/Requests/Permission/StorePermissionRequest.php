<?php

namespace App\Http\Requests\Permission;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class StorePermissionRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('permissions', 'name')],
            'description' => ['nullable', 'string', 'max:255'],
            'action' => ['nullable', 'string', 'max:255'],
            'role_id' => ['nullable', 'integer', 'exists:roles,id'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'İzin Adı',
            'description' => 'Açıklama',
            'action' => 'İşlem',
            'role_id' => 'Rol',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Bu izin adı zaten kayıtlı.',
        ];
    }
}
