<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNewsletterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'website' => ['prohibited'],
            'email' => ['required', 'email', 'max:190'],
        ];
    }

    public function messages(): array
    {
        return [
            'website.prohibited' => 'Your subscription could not be processed. Please try again.',
        ];
    }
}
