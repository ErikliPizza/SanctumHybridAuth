<?php

namespace App\Http\Requests\Permission;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdatePermissionRequest extends BaseFormRequest
{
    public function rules(): array
    {
        $permissionId = $this->route('permission')?->id;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('permissions', 'name')->ignore($permissionId)],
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
