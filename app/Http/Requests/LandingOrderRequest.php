<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LandingOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $digits = strtr((string) $this->input('phone'), ['০' => '0', '১' => '1', '২' => '2', '৩' => '3', '৪' => '4', '৫' => '5', '৬' => '6', '৭' => '7', '৮' => '8', '৯' => '9']);
        $digits = preg_replace('/\D+/', '', $digits);

        if (str_starts_with($digits, '880')) {
            $digits = '0'.substr($digits, 3);
        }

        $this->merge(['phone' => $digits]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^01[3-9]\d{8}$/'],
            'address' => ['required', 'string', 'min:8', 'max:500'],
            'zone' => ['required', Rule::in(['inside_dhaka', 'outside_dhaka'])],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name',
            'phone.required' => 'Please enter your mobile number',
            'phone.regex' => 'Enter a valid 11-digit mobile number',
            'address.required' => 'Please enter your full address',
            'address.min' => 'Please enter your full address',
        ];
    }
}
