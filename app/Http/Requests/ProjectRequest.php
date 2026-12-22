<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Only the portfolio owner may add or change projects.
        return Gate::allows('manage-projects');
    }

    protected function prepareForValidation(): void
    {
        // Trim the text fields so a title of only spaces counts as empty.
        $cleaned = [];
        foreach (['title', 'description', 'category', 'project_url', 'technologies', 'image_url'] as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $cleaned[$field] = trim($value);
            }
        }

        // An optional field left blank is saved as NULL.
        foreach (['project_url', 'technologies', 'image_url'] as $field) {
            if (($cleaned[$field] ?? null) === '') {
                $cleaned[$field] = null;
            }
        }

        $this->merge($cleaned);
    }

    /**
     * Validation rules for the project fields.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'category' => ['required', 'string', 'max:100'],
            'project_url' => ['nullable', 'url:http,https', 'max:255'],
            'technologies' => ['nullable', 'string', 'max:255'],
            // A full http(s) URL, or a path inside public/ that starts with a slash.
            'image_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/)\S+$/'],
        ];
    }

    /**
     * Friendly error messages shown under each field.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a project title.',
            'description.required' => 'Please describe the project.',
            'category.required' => 'Please enter a category.',
            'project_url.url' => 'The project link must be a valid http or https URL.',
            'image_url.regex' => 'The image must be a full http(s) URL or a path that starts with /.',
        ];
    }
}
