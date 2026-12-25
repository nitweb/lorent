<?php

namespace App\Http\Requests;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => User::normalizePhone($this->input('phone')),
            'name' => trim((string) $this->input('name')),
            'email' => trim((string) $this->input('email')),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^01[3-9][0-9]{8}$/'],
            'email' => ['required', 'email', 'max:150'],
            'zone' => ['required', Rule::in(array_keys(app(CartService::class)->zones()))],
            'address' => ['required', 'string', 'max:500'],
            'note' => ['nullable', 'string', 'max:500'],
            'pay' => ['required', Rule::in(['cod'])],
            'terms' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid mobile number, like 01XXXXXXXXX.',
            'zone.required' => 'Please choose your delivery area.',
            'zone.in' => 'Please choose your delivery area.',
            'terms.accepted' => 'Please accept the terms to place your order.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'full name',
            'phone' => 'mobile number',
            'email' => 'email address',
            'address' => 'full address',
        ];
    }
}
