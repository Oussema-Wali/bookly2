<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProviderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'ADMIN';
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                \Illuminate\Validation\Rule::exists('users', 'id')
                    ->where('role', 'CUSTOMER'),
                'unique:providers,user_id',
            ],
            'specialty' => 'required|string|max:150',
        ];
    }
}