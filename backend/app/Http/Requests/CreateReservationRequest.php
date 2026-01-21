<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // auth handled by route + policy in controller
    }

    public function rules(): array
    {
        return [
            'venue_id' => ['nullable','integer','exists:venues,id'], // managers default to their venue
            'customer_name' => ['required','string','max:120'],
            'customer_email' => ['nullable','email','max:190'],
            'customer_phone' => ['nullable','string','max:30'],
            'start_at' => ['required','date'],
            'end_at' => ['required','date','after:start_at'],
        ];
    }
}

