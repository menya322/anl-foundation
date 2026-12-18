<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Support\Campaigns;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonationPledgeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Strip thousands separators so "50,000" is accepted. */
    protected function prepareForValidation(): void
    {
        if (is_string($this->amount)) {
            $this->merge(['amount' => preg_replace('/[^\d]/', '', $this->amount)]);
        }
    }

    public function rules(): array
    {
        return [
            'website' => ['prohibited'], // honeypot (<x-honeypot/>)
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^[0-9 +()\-]{7,20}$/'],
            'amount' => ['required', 'integer', 'min:1000', 'max:1000000000'],
            'method' => ['required', Rule::enum(PaymentMethod::class)],
            'campaign_slug' => ['nullable', 'string', Rule::in(array_column(Campaigns::all(), 'slug'))],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'website.prohibited' => 'Your submission could not be sent. Please try again.',
            'phone.regex' => 'Enter a valid phone number, for example +256 700 000000.',
            'amount.min' => 'The minimum pledge is UGX 1,000.',
            'amount.integer' => 'Enter the amount in whole shillings.',
        ];
    }

    public function attributes(): array
    {
        return [
            'method' => 'payment method',
            'campaign_slug' => 'campaign',
        ];
    }
}
