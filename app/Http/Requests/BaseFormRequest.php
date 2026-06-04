<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base FormRequest class for common request functionality.
 *
 * This class can be extended to add common authorization or validation logic
 * that should be shared across multiple form requests.
 */
abstract class BaseFormRequest extends FormRequest
{
    /**
     * Indicates if the validator should stop on the first rule failure.
     *
     * Since our exception handler only displays the first validation error
     * as a flash message, we stop validation on the first failure for better performance.
     *
     * @var bool
     */
    protected $stopOnFirstFailure = false;

    /**
     * Determine if the user is authorized to make this request.
     *
     * Override this method in child classes to implement specific authorization logic.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get custom attributes for validator errors.
     *
     * Override this method in child classes to provide custom attribute names.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [];
    }
}

