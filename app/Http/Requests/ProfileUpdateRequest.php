<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->filled('grc_id') && is_string($this->grc_id)) {
            $this->merge(['grc_id' => preg_replace('/\s+/', '', $this->grc_id)]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        $rules = [
            'fname' => ['nullable', 'string', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255'],
        ];

        // Member ID is editable ONLY IF the user does not already have a GRC Member ID
        if (empty($this->user()->grc_id)) {
            $rules['grc_id'] = [
                'nullable',
                'string',
                'regex:/^\d{8,10}$/',
                Rule::unique('users', 'grc_id')->ignore($this->user()->id),
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'grc_id.regex' => 'GRC Member ID must be 8 to 10 digits only.',
            'grc_id.unique' => 'This GRC Member ID is already registered.',
        ];
    }
}
