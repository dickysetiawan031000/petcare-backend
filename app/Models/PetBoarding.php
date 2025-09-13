<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetBoarding extends Model
{
    protected $fillable = [
        'boarding_number',
        'photo',
        'animal_type',
        'animal_name',
        'owner_name',
        'owner_phone',
        'owner_email',
        'start_time',
        'end_time',
        'price',
        'status',
    ];
}
