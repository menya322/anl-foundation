<?php

namespace App\Http\Requests;

use App\Enums\InvolvementType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvolvementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'website' => ['prohibited'],
            'type' => ['required', Rule::enum(InvolvementType::class)],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^[0-9 +()\-]{7,20}$/'],
            'district' => ['nullable', 'string', 'max:120'],
            'organisation' => ['nullable', 'string', 'max:200'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'website.prohibited' => 'Your submission could not be sent. Please try again.',
            'phone.regex' => 'Enter a valid phone number, for example +256 700 000000.',
        ];
    }
}
