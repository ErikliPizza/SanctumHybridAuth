<?php

namespace App\Http\Requests\Role;

use App\Http\Requests\BaseFormRequest;

class UpdateRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:roles,name,' . $this->route('role')->id,
            ],
            'guard_name' => [
                'sometimes',
                'string',
                'max:255',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Rol adı',
            'guard_name' => 'Guard adı',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => ':attribute alanı zorunludur.',
            'name.string' => ':attribute metin olmalıdır.',
            'name.max' => ':attribute en fazla :max karakter olabilir.',
            'name.unique' => 'Bu :attribute zaten tanımlı.',

            'guard_name.string' => ':attribute metin olmalıdır.',
            'guard_name.max' => ':attribute en fazla :max karakter olabilir.',
        ];
    }
}