<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PetBoardingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'boarding_number' => $this->boarding_number,
            'photo' => $this->photo,
            'animal_type' => $this->animal_type,
            'animal_name' => $this->animal_name,
            'owner' => [
                'name' => $this->owner_name,
                'phone' => $this->owner_phone,
                'email' => $this->owner_email,
            ],
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'price' => $this->price,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
        ];
    }
}
