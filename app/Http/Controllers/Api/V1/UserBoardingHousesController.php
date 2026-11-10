<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\Api\V1\StoreBoardingHouseRequest;
use App\Http\Filters\V1\BoardingHouseFilter;
use App\Http\Resources\V1\BoardingHouseResource;
use App\Models\BoardingHouse;
use App\Models\User;
use App\Permissions\V1\Abilities;

class UserBoardingHousesController extends APIController
{
    public function index(User $user, BoardingHouseFilter $filters)
    {
        $abilities = auth()->payload()->get('abilities', []);

        $isManager = in_array(
            Abilities::MANAGE_BOARDING_HOUSES,
            $abilities,
            true
        );

        // Regular users can only view their own boarding houses.
        if (!$isManager && (int) auth()->id() !== (int) $user->id) {
            return $this->notAuthorized();
        }

        $boardingHouses = $filters->apply(
            BoardingHouse::where('user_id', $user->id)
        )->paginate();

        return BoardingHouseResource::collection($boardingHouses);
    }

    public function store(StoreBoardingHouseRequest $request, User $user)
    {
        $abilities = auth()->payload()->get('abilities', []);

        $isManager = in_array(
            Abilities::MANAGE_BOARDING_HOUSES,
            $abilities,
            true
        );

        // Only managers or the owner can create under this user.
        if (!$isManager && (int) auth()->id() !== (int) $user->id) {
            return $this->notAuthorized();
        }

        $attributes = $request->attributes();

        // The route user determines the owner.
        unset($attributes['user_id']);

        $boardingHouse = $user->boardingHouses()->create($attributes);

        return $this->success(
            'Boarding house created successfully.',
            (new BoardingHouseResource($boardingHouse))
                ->resolve($request),
            201
        );
    }
}
