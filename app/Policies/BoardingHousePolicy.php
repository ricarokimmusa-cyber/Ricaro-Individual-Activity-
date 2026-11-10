<?php

namespace App\Policies;

use App\Models\BoardingHouse;
use App\Models\User;
use App\Permissions\V1\Abilities;

class BoardingHousePolicy
{
    /**
     * Check whether the current JWT has the given ability.
     */
    private function hasAbility(string $ability): bool
    {
        $abilities = auth()->payload()->get('abilities', []);

        return in_array($ability, $abilities, true);
    }

    /**
     * Determine whether the user can update the boarding house.
     */
    public function update(User $user, BoardingHouse $boardingHouse): bool
    {
        if ($this->hasAbility(Abilities::MANAGE_BOARDING_HOUSES)) {
            return true;
        }

        return $this->hasAbility(Abilities::UPDATE_BOARDING_HOUSES)
            && $user->id === $boardingHouse->user_id;
    }

    /**
     * Determine whether the user can delete the boarding house.
     */
    public function delete(User $user, BoardingHouse $boardingHouse): bool
    {
        if ($this->hasAbility(Abilities::MANAGE_BOARDING_HOUSES)) {
            return true;
        }

        return $this->hasAbility(Abilities::DELETE_BOARDING_HOUSES)
            && $user->id === $boardingHouse->user_id;
    }
}
