<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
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
            'customer_note' => ['nullable', 'string', 'max:500'],
            'idempotency_key' => ['nullable', 'string', 'size:64'],
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.menu_item_id' => ['nullable', 'integer', 'exists:menu_items,id'],
            'items.*.menu_variation_id' => ['nullable', 'integer', 'exists:menu_variations,id'],
            'items.*.addon_option_ids' => ['nullable', 'array', 'max:20'],
            'items.*.addon_option_ids.*' => ['integer', 'distinct', 'exists:addon_options,id'],
            'items.*.combo_id' => ['nullable', 'integer', 'exists:combos,id'],
            'items.*.combo_selections' => ['nullable', 'array'],
            'items.*.combo_selections.*' => ['array'],
            'items.*.combo_selections.*.*' => ['integer', 'distinct', 'exists:menu_items,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:50'],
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
