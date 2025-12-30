<?php

namespace App\Http\Requests\Department;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                Rule::unique('departments', 'name')->ignore($this->id),
            ],
            'description' => ['nullable', 'string'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Departman adı',
            'description' => 'Açıklama',
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => ':attribute metin olmalıdır.',
            'name.max' => ':attribute en fazla :max karakter olabilir.',
            'name.unique' => 'Bu :attribute daha önce kullanılmış.',
            'description.string' => ':attribute metin olmalıdır.',
        ];
    }
}