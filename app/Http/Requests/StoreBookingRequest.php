<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/[\s().-]+/', '', (string) $this->input('customer_phone', ''));
        $phone = preg_replace('/^(?:\+91|91|0)(?=[6-9]\d{9}$)/', '', (string) $phone);

        $this->merge([
            'customer_phone' => $phone,
        ]);
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'digits:10', 'regex:/^[6-9]\d{9}$/'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'party_type' => ['required', Rule::in(array_keys(config('kafe.party_types')))],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'event_time' => ['required', Rule::in(array_keys(config('kafe.booking_time_slots')))],
            'guest_count' => ['required', 'integer', 'min:1', 'max:200'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_phone.digits' => 'Please enter a valid 10-digit Indian mobile number.',
            'customer_phone.regex' => 'Please enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.',
        ];
    }
}
