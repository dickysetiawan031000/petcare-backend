<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePetBoardingRequest;
use App\Http\Requests\UpdatePetBoardingRequest;
use App\Http\Resources\PetBoardingResource;
use App\Models\PetBoarding;

class PetBoardingController extends Controller
{
    public function index()
    {
        $petBoardings = PetBoarding::latest()->paginate(10);
        return PetBoardingResource::collection($petBoardings);
    }

    public function store(StorePetBoardingRequest $request)
    {
        $petBoarding = PetBoarding::create($request->validated());
        return new PetBoardingResource($petBoarding);
    }

    public function show(PetBoarding $petBoarding)
    {
        return new PetBoardingResource($petBoarding);
    }

    public function update(UpdatePetBoardingRequest $request, PetBoarding $petBoarding)
    {
        $petBoarding->update($request->validated());
        return new PetBoardingResource($petBoarding);
    }

    public function destroy(PetBoarding $petBoarding)
    {
        $petBoarding->delete();
        return response()->json(['message' => 'Pet boarding deleted successfully']);
    }
}
