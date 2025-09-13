<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePetBoardingRequest extends FormRequest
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
            'boarding_number' => 'sometimes|string|unique:pet_boardings,boarding_number,' . $this->pet_boarding->id,
            'photo' => 'nullable|string',
            'animal_type' => 'sometimes|string',
            'animal_name' => 'sometimes|string',
            'owner_name' => 'sometimes|string',
            'owner_phone' => 'sometimes|string',
            'owner_email' => 'sometimes|email',
            'start_time' => 'sometimes|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
            'price' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:ongoing,completed,cancelled',
        ];
    }
}
