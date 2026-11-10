<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Permissions\V1\Abilities;
use App\Traits\ApiResponses;

class UserController extends APIController
{
    use ApiResponses;

    /**
     * Get all users with optional boarding houses.
     */
    public function index()
    {
        $abilities = auth()->payload()->get('abilities', []);

        $isManager = in_array(
            Abilities::MANAGE_BOARDING_HOUSES,
            $abilities,
            true
        );

        if (!$isManager) {
            return $this->notAuthorized();
        }

        $query = User::query();

        if ($this->shouldInclude('boardingHouses')) {
            $query->with('boardingHouses');
        }

        $users = $query->get();

        return $this->ok(
            'Users retrieved successfully.',
            UserResource::collection($users)->resolve(request())
        );
    }

    /**
     * Get a single user with optional boarding houses.
     */
    public function show(string $id)
    {
        $abilities = auth()->payload()->get('abilities', []);

        $isManager = in_array(
            Abilities::MANAGE_BOARDING_HOUSES,
            $abilities,
            true
        );

        if (!$isManager && (int) auth()->id() !== (int) $id) {
            return $this->notAuthorized();
        }

        $query = User::query();

        if ($this->shouldInclude('boardingHouses')) {
            $query->with('boardingHouses');
        }

        $user = $query->find($id);

        if (!$user) {
            return $this->error('User not found.', 404);
        }

        return $this->ok(
            'User retrieved successfully.',
            (new UserResource($user))->resolve(request())
        );
    }
}
