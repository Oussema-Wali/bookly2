<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array(
            $this->user()?->role,
            ['ADMIN', 'CUSTOMER'],
            true
        );
    }

    public function rules(): array
    {
        return [
            'client_id' => $this->user()->role === 'ADMIN'
                ? [
                    'required',
                    'integer',
                    Rule::exists('users', 'id')
                        ->where('role', 'CUSTOMER'),
                ]
                : 'prohibited',

            'service_id' => 'required|integer|exists:services,id',
            'date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'time' => 'required|date_format:H:i',
        ];
    }
}