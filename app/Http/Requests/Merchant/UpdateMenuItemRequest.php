<?php

namespace App\Http\Requests\Merchant;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'merchant';
    }

    public function rules(): array
    {
        return [
            'name'        => ['required','string','max:150'],
            'description' => ['nullable','string','max:2000'],
            'price'       => ['required','integer','min:0'],
            'category'    => ['nullable','string','max:80'],
            'is_active'   => ['nullable','boolean'],
            'photo'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:10240'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (!$this->has('is_active')) {
            $this->merge(['is_active' => 0]);
        }
    }
}