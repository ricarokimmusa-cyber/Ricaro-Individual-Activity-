<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Validation\Rule;

class StoreBoardingHouseRequest extends BaseBoardingHouseRequest
{
    public function rules(): array
    {
        $user = $this->user();

        $abilities = auth()->payload()->get('abilities', []);

        $isManager = in_array(
            Abilities::MANAGE_BOARDING_HOUSES,
            $abilities,
            true
        );

        $userIdRule = $isManager
            ? ['sometimes', 'integer', Rule::exists('users', 'id')]
            : ['sometimes', 'integer', Rule::in([$user->id])];

        return [
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact_number' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'user_id' => $userIdRule,
        ];
    }
}
