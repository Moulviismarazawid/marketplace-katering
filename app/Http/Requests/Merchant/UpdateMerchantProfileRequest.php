<?php

namespace App\Http\Requests\Merchant;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMerchantProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'merchant';
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required','string','max:150'],
            'address'      => ['nullable','string','max:1000'],
            'city'         => ['nullable','string','max:80'],
            'phone'        => ['nullable','string','max:30'],
            'description'  => ['nullable','string','max:2000'],
            'is_active'    => ['nullable','boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // checkbox: kalau tidak ada, anggap false
        if (!$this->has('is_active')) {
            $this->merge(['is_active' => 0]);
        }
    }
}