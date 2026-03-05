<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class StoreCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'customer';
    }

    public function rules(): array
    {
        return [
            'merchant_id'   => ['required', 'integer', 'exists:merchants,id'],
            'delivery_date' => ['required', 'date', 'after_or_equal:today'],
            'notes'         => ['nullable', 'string', 'max:1000'],

            // items: menu_item_id => qty
            'qty'           => ['required', 'array'],
            'qty.*'         => ['nullable', 'integer', 'min:0', 'max:10000'],
        ];
    }
}