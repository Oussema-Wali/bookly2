<?php

namespace App\Http\Requests;

class UpdateAppointmentRequest extends StoreAppointmentRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'ADMIN';
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'status' => 'required|in:PENDING,CONFIRMED,CANCELLED',
        ]);
    }
}