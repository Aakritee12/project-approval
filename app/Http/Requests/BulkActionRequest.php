<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkActionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids'    => ['required', 'array', 'min:1'],
            'ids.*'  => ['required', 'integer', 'exists:projects,id'],
            'action' => ['required', 'in:approve,reject,delete'],
            'reason' => ['required_if:action,reject', 'nullable', 'string', 'min:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'ids.required'      => 'No projects selected.',
            'ids.min'           => 'Select at least one project.',
            'ids.*.exists'      => 'One or more selected projects do not exist.',
            'action.required'   => 'Please select a bulk action.',
            'action.in'         => 'Invalid bulk action.',
            'reason.required_if'=> 'A rejection reason is required when rejecting projects.',
            'reason.min'        => 'Rejection reason must be at least 20 characters.',
        ];
    }
}
