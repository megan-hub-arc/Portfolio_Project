<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Any visitor may send a message to the owner.
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Trim the text fields so a message of only spaces counts as empty.
        $cleaned = [];
        foreach (['name', 'email', 'message'] as $field) {
            $value = $this->input($field);
            if (is_string($value)) {
                $cleaned[$field] = trim($value);
            }
        }

        $this->merge($cleaned);
    }

    /**
     * Validation rules for the contact form fields.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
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
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please write a message.',
            'message.max' => 'Please keep the message under 2000 characters.',
        ];
    }
}
