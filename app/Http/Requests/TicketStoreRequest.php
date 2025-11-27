<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'ticket_type' => ['required', 'in:1,2,3'],
            'transport_mode' => ['required', 'in:air,land,sea'],
            'product' => ['required', 'string', 'max:150'],
            'country_origin' => ['required', 'string', 'max:120'],
            'country_destination' => ['required', 'string', 'max:120'],
        ];
    }
}
