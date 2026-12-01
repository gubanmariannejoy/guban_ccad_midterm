<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BuyerCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $contact = $this->input('contact_no');

        if (! is_string($contact)) {
            return;
        }

        $digits = preg_replace('/\D+/', '', $contact) ?? '';

        $this->merge(['contact_no' => $digits]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'contact_no' => ['required', 'string', 'regex:/^09[0-9]{9}$/'],
            'address' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', Rule::in(['Cash', 'GCash'])],
            'dispatch_date' => ['nullable', 'date', 'after_or_equal:today', 'before_or_equal:2027-12-31'],
        ];
    }

    public function messages(): array
    {
        return [
            'contact_no.regex' => 'Enter exactly 11 digits, starting with 09.',
        ];
    }
}
