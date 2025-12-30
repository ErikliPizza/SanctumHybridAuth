<?php

namespace App\Http\Requests\Permission;

use App\Http\Requests\BaseFormRequest;

class StoreRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:permissions,name',
            ],
            'description' => [
                'sometimes',
                'nullable',
                'string',
                'max:500',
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
            'name' => 'Yetki adı',
            'description' => 'Yetki açıklaması',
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

            'description.string' => ':attribute metin olmalıdır.',
            'description.max' => ':attribute en fazla :max karakter olabilir.',

            'guard_name.string' => ':attribute metin olmalıdır.',
            'guard_name.max' => ':attribute en fazla :max karakter olabilir.',
        ];
    }
}