<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'       => ['sometimes', 'required', 'string', 'min:5', 'max:255'],
            'description' => ['sometimes', 'required', 'string', 'min:50'],
            'files'       => ['nullable', 'array', 'max:5'],
            'files.*'     => ['nullable', 'file', 'mimes:pdf,doc,docx,png,jpg,jpeg,zip', 'max:10240'],
            'action'      => ['required', 'in:draft,pending'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.min'         => 'Project title must be at least 5 characters.',
            'description.min'   => 'Description must be at least 50 characters.',
            'files.max'         => 'You may upload a maximum of 5 files.',
            'files.*.mimes'     => 'Allowed file types: PDF, DOC, DOCX, PNG, JPG, ZIP.',
            'files.*.max'       => 'Each file may not exceed 10MB.',
        ];
    }
}
