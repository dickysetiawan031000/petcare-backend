<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePetBoardingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'boarding_number' => 'required|string|unique:pet_boardings,boarding_number',
            'photo' => 'nullable|string',
            'animal_type' => 'required|string',
            'animal_name' => 'required|string',
            'owner_name' => 'required|string',
            'owner_phone' => 'required|string',
            'owner_email' => 'required|email',
            'start_time' => 'required|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
            'price' => 'required|numeric|min:0',
            'status' => 'in:ongoing,completed,cancelled',
        ];
    }
}
