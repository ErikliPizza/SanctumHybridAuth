<?php

namespace App\Http\Requests\Role;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateRoleRequest extends BaseFormRequest
{
    public function rules(): array
    {
        $roleId = $this->route('role')?->id;

        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($roleId)],
            'description' => ['required', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Rol Adı',
            'description' => 'Açıklama',
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'Bu rol adı zaten kayıtlı.',
        ];
    }
}
