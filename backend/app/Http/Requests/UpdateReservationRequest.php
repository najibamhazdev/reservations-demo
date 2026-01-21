<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['sometimes','string','max:120'],
            'customer_email' => ['sometimes','nullable','email','max:190'],
            'customer_phone' => ['sometimes','nullable','string','max:30'],
            'start_at' => ['sometimes','date'],
            'end_at' => ['sometimes','date'],
            'status' => ['sometimes','in:pending,confirmed,cancelled'],
        ];
    }
}
