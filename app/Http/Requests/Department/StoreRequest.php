<?php

namespace App\Http\Requests\Department;

use App\Http\Requests\BaseFormRequest;

class StoreRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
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
            'name.required' => ':attribute alanı zorunludur.',
            'name.string' => ':attribute metin olmalıdır.',
            'name.max' => ':attribute en fazla :max karakter olabilir.',
            'name.unique' => ':attribute daha önce kullanılmış.',
            'description.string' => ':attribute metin olmalıdır.',
        ];
    }
}