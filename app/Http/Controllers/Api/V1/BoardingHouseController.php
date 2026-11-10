<?php

namespace App\Http\Controllers\Api\V1;

use App\Permissions\V1\Abilities;
use App\Http\Filters\V1\BoardingHouseFilter;
use App\Http\Requests\Api\V1\ReplaceBoardingHouseRequest;
use App\Http\Requests\Api\V1\StoreBoardingHouseRequest;
use App\Http\Requests\Api\V1\UpdateBoardingHouseRequest;
use App\Http\Resources\V1\BoardingHouseResource;
use App\Models\BoardingHouse;
use Illuminate\Http\Request;

class BoardingHouseController extends APIController
{
    /**
     * Get all boarding houses.
     */
    public function index(Request $request, BoardingHouseFilter $filters)
    {
        $query = $filters->apply(BoardingHouse::query());

        if ($this->shouldInclude('user')) {
            $query->with('user');
        }

        $boardingHouses = $query->paginate();

        return $this->ok(
            'Boarding houses retrieved successfully.',
            BoardingHouseResource::collection($boardingHouses)
                ->resolve($request)
        );
    }

    /**
     * Create a boarding house.
     */
    
public function store(StoreBoardingHouseRequest $request)
{
    $attributes = $request->attributes();

    $abilities = auth()->payload()->get('abilities', []);

    if (!in_array(
        Abilities::MANAGE_BOARDING_HOUSES,
        $abilities,
        true
    )) {
        $attributes['user_id'] = auth()->id();
    } elseif (!isset($attributes['user_id'])) {
        $attributes['user_id'] = auth()->id();
    }

    $boardingHouse = BoardingHouse::create($attributes);

    return $this->success(
        'Boarding house created successfully.',
        (new BoardingHouseResource($boardingHouse))
            ->resolve($request),
        201
    );
}


    /**
     * Get a single boarding house.
     */
    public function show(string $id)
    {
        $query = BoardingHouse::query();

        if ($this->shouldInclude('user')) {
            $query->with('user');
        }

        $boardingHouse = $query->find($id);

        if (!$boardingHouse) {
            return $this->error(
                'Boarding house not found.',
                404
            );
        }

        return $this->ok(
            'Boarding house retrieved successfully.',
            (new BoardingHouseResource($boardingHouse))
                ->resolve(request())
        );
    }

    /**
     * Replace an entire boarding house using PUT.
     */
    public function replace(
        ReplaceBoardingHouseRequest $request,
        string $id
    ) {
        $boardingHouse = BoardingHouse::find($id);

        if (!$boardingHouse) {
            return $this->error(
                'Boarding house not found.',
                404
            );
        }

        if (!$this->isAble('update', $boardingHouse)) {
            return $this->notAuthorized();
        }

        $boardingHouse->update($request->attributes());

        return $this->ok(
            'Boarding house replaced successfully.',
            (new BoardingHouseResource($boardingHouse->fresh()))
                ->resolve($request)
        );
    }

    /**
     * Partially update a boarding house using PATCH.
     */
    public function update(
        UpdateBoardingHouseRequest $request,
        string $id
    ) {
        $boardingHouse = BoardingHouse::find($id);

        if (!$boardingHouse) {
            return $this->error(
                'Boarding house not found.',
                404
            );
        }

        if (!$this->isAble('update', $boardingHouse)) {
            return $this->notAuthorized();
        }

        $boardingHouse->update($request->attributes());

        return $this->ok(
            'Boarding house updated successfully.',
            (new BoardingHouseResource($boardingHouse->fresh()))
                ->resolve($request)
        );
    }

    /**
     * Delete a boarding house.
     */
    public function destroy(string $id)
    {
        $boardingHouse = BoardingHouse::find($id);

        if (!$boardingHouse) {
            return $this->error(
                'Boarding house not found.',
                404
            );
        }

        if (!$this->isAble('delete', $boardingHouse)) {
            return $this->notAuthorized();
        }

        $boardingHouse->delete();

        return $this->ok(
            'Boarding house deleted successfully.'
        );
    }
}
